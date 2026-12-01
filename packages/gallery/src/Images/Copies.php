<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Images;

use Atrium\Admin\Support\MediaUrl;
use Atrium\Admin\Support\WebpCopy;
use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Narrower webp copies of a picture on the uploads disk, so that a page
 * downloads a picture of the size it shows. A copy is never wider than its
 * original, and it stands the right way up: a phone writes how it was held
 * into the file, which the copy would lose.
 */
final class Copies
{
    public const WIDTHS = [320, 640, 1280, 1920];

    public const DIRECTORY = 'gallery/copies';

    /** A bigger picture would exhaust PHP's memory. */
    private const MAX_PIXELS = 40_000_000;

    private const QUALITY = 82;

    private const TYPES = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

    /** The background a rotation fills corners with; a quarter turn leaves none. */
    private const NO_BACKGROUND = 0;

    public function __construct(private readonly int $maxPixels = self::MAX_PIXELS) {}

    /**
     * Makes the copies a picture lacks and tells about it: the picture they
     * belong to, its size as shown (null when it cannot be read: a picture of
     * another site, an SVG) and the widths of the copies.
     *
     * @return array{path:string,width:int|null,height:int|null,widths:array<int,int>}
     */
    public function make(string $image): array
    {
        $meta = ['path' => $image, 'width' => null, 'height' => null, 'widths' => []];
        $file = $this->file($image);

        // Null for a picture that is elsewhere or is not on the disk.
        $content = $file === null ? null : $this->disk()->get($file);

        if ($content === null) {
            return $meta;
        }

        $info = @getimagesizefromstring($content);

        if ($info === false) {
            return $meta;
        }

        $turn = $this->turn($content);
        [$meta['width'], $meta['height']] = $turn % 180 === 0 ? [$info[0], $info[1]] : [$info[1], $info[0]];

        if (! WebpCopy::supported() || ! in_array($info[2], self::TYPES, true) || $this->maxPixels < $info[0] * $info[1]) {
            return $meta;
        }

        // Null for a file the library cannot decode: an animated webp, a broken one.
        $source = @imagecreatefromstring($content);

        if ($source === false) {
            return $meta;
        }

        $source = $turn ? imagerotate($source, $turn, self::NO_BACKGROUND) : $source;

        foreach (array_filter(self::WIDTHS, static fn (int $width): bool => $width < $meta['width']) as $width) {
            $copy = self::path($file, $width);

            if (! $this->disk()->exists($copy)) {
                $this->disk()->put($copy, $this->scaled($source, $width));
            }

            $meta['widths'][] = $width;
        }

        return $meta;
    }

    /**
     * The address of a copy, as an image field keeps addresses.
     */
    public function address(string $image, int $width): ?string
    {
        $file = $this->file($image);

        return $file === null ? null : MediaUrl::forStored($this->diskName(), self::path($file, $width));
    }

    private static function path(string $file, int $width): string
    {
        return self::DIRECTORY."/{$width}/{$file}.webp";
    }

    /**
     * The file on the uploads disk behind a stored value; null for a picture
     * that is somewhere else.
     */
    private function file(string $image): ?string
    {
        $base = rtrim(MediaUrl::forStored($this->diskName(), ''), '/').'/';

        if (str_starts_with($image, $base)) {
            $image = substr($image, strlen($base));
        }

        return str_starts_with($image, '/') || str_contains($image, '://') || str_contains($image, '..') ? null : $image;
    }

    /**
     * How far to turn the picture, in degrees anticlockwise.
     */
    private function turn(string $content): int
    {
        // Without the exif extension, and for a file that says nothing of
        // itself, the picture stays as it is.
        $exif = function_exists('exif_read_data') ? @exif_read_data('data://application/octet-stream;base64,'.base64_encode($content)) : null;

        return match ($exif['Orientation'] ?? null) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };
    }

    private function scaled(GdImage $source, int $width): string
    {
        $height = max(1, (int) round(imagesy($source) * $width / imagesx($source)));
        $copy = imagecreatetruecolor($width, $height);

        // Transparent areas stay transparent instead of turning black.
        imagealphablending($copy, false);
        imagecopyresampled($copy, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));

        ob_start();
        imagewebp($copy, null, self::QUALITY);

        return (string) ob_get_clean();
    }

    private function diskName(): string
    {
        return (string) config('atrium.uploads.disk', 'public');
    }

    private function disk(): Filesystem
    {
        return Storage::disk($this->diskName());
    }
}
