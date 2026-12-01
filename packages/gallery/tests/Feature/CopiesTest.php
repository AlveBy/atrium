<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\Images\Copies;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The narrower webp copies of a picture.
 */
final class CopiesTest extends TestCase
{
    private function copies(): Copies
    {
        return new Copies;
    }

    /**
     * @return array{0:int,1:int}
     */
    private function dimensions(string $path): array
    {
        $info = getimagesizefromstring((string) Storage::disk('public')->get($path));
        $this->assertNotFalse($info);
        $this->assertSame(IMAGETYPE_WEBP, $info[2], $path);

        return [$info[0], $info[1]];
    }

    /**
     * @return array<string,array{int,array<int,int>}>
     */
    public static function widths(): array
    {
        return [
            'narrower than every copy' => [200, []],
            'exactly the narrowest' => [320, []],
            'one pixel wider' => [321, [320]],
            'between two' => [1000, [320, 640]],
            'exactly the widest' => [1920, [320, 640, 1280]],
            'wider than every copy' => [2400, [320, 640, 1280, 1920]],
        ];
    }

    /**
     * @param  array<int,int>  $expected
     */
    #[DataProvider('widths')]
    public function test_a_picture_gets_the_copies_narrower_than_itself(int $width, array $expected): void
    {
        $image = $this->picture('gallery/photo.jpg', $width, 200);

        $meta = $this->copies()->make($image);

        $this->assertSame(['path' => $image, 'width' => $width, 'height' => 200, 'widths' => $expected], $meta);
        $this->assertCount(count($expected), Storage::disk('public')->allFiles(Copies::DIRECTORY));

        foreach ($expected as $copy) {
            $this->assertSame([$copy, max(1, (int) round(200 * $copy / $width))], $this->dimensions("gallery/copies/{$copy}/gallery/photo.jpg.webp"));
        }
    }

    public function test_the_height_of_a_copy_is_rounded_and_never_nothing(): void
    {
        $this->copies()->make($this->picture('gallery/tall.jpg', 1000, 999));
        $this->assertSame([320, 320], $this->dimensions('gallery/copies/320/gallery/tall.jpg.webp'));

        $this->copies()->make($this->picture('gallery/strip.png', 2000, 1, 'png'));
        $this->assertSame([320, 1], $this->dimensions('gallery/copies/320/gallery/strip.png.webp'));
    }

    /**
     * @return array<string,array{string}>
     */
    public static function types(): array
    {
        return ['jpeg' => ['jpeg'], 'png' => ['png'], 'webp' => ['webp']];
    }

    #[DataProvider('types')]
    public function test_each_kind_of_picture_is_copied_as_webp(string $type): void
    {
        $meta = $this->copies()->make($this->picture("gallery/photo.{$type}", 700, 350, $type));

        $this->assertSame([320, 640], $meta['widths']);
        $this->assertSame([640, 320], $this->dimensions("gallery/copies/640/gallery/photo.{$type}.webp"));
    }

    public function test_a_transparent_picture_stays_transparent(): void
    {
        $image = imagecreatetruecolor(400, 400);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, (int) imagecolorallocatealpha($image, 0, 0, 0, 127));
        ob_start();
        imagepng($image);
        Storage::disk('public')->put('gallery/clear.png', (string) ob_get_clean());

        $this->copies()->make('gallery/clear.png');

        $copy = imagecreatefromstring((string) Storage::disk('public')->get('gallery/copies/320/gallery/clear.png.webp'));
        $this->assertNotFalse($copy);
        $this->assertSame(127, imagecolorsforindex($copy, (int) imagecolorat($copy, 10, 10))['alpha']);
    }

    public function test_a_picture_with_a_palette_is_copied_in_full_colour(): void
    {
        $image = imagecreate(400, 100);
        imagecolorallocate($image, 200, 40, 40);
        ob_start();
        imagepng($image);
        Storage::disk('public')->put('gallery/palette.png', (string) ob_get_clean());

        $this->assertSame([320], $this->copies()->make('gallery/palette.png')['widths']);

        $copy = imagecreatefromstring((string) Storage::disk('public')->get('gallery/copies/320/gallery/palette.png.webp'));
        $this->assertNotFalse($copy);
        $colour = imagecolorsforindex($copy, (int) imagecolorat($copy, 100, 15));
        $this->assertEqualsWithDelta(200, $colour['red'], 8);
        $this->assertEqualsWithDelta(40, $colour['green'], 8);
    }

    /**
     * A JPEG of 800×400 whose left half is white, saying how the phone was
     * held.
     */
    private function turned(int $orientation): string
    {
        $image = imagecreatetruecolor(800, 400);
        imagefilledrectangle($image, 0, 0, 399, 399, (int) imagecolorallocate($image, 255, 255, 255));
        ob_start();
        imagejpeg($image);
        $jpeg = (string) ob_get_clean();

        // An Exif block with one entry, Orientation (0x0112, a short).
        $tiff = 'II'.pack('vV', 42, 8).pack('v', 1).pack('vvVvv', 0x0112, 3, 1, $orientation, 0).pack('V', 0);
        $exif = "Exif\0\0".$tiff;
        Storage::disk('public')->put('gallery/phone.jpg', substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2));

        return '/storage/gallery/phone.jpg';
    }

    /**
     * @return array<string,array{int,int,int,string}>
     */
    public static function orientations(): array
    {
        // orientation, width, height, where the white half is then
        return [
            'upright' => [1, 800, 400, 'left'],
            'upside down' => [3, 800, 400, 'right'],
            'turned right' => [6, 400, 800, 'top'],
            'turned left' => [8, 400, 800, 'bottom'],
            'a mirrored one is left as it is' => [2, 800, 400, 'left'],
        ];
    }

    #[DataProvider('orientations')]
    public function test_a_copy_stands_the_way_the_picture_was_taken(int $orientation, int $width, int $height, string $white): void
    {
        $meta = $this->copies()->make($this->turned($orientation));

        $this->assertSame([$width, $height], [$meta['width'], $meta['height']]);
        $this->assertSame($width === 800 ? [320, 640] : [320], $meta['widths']);

        $copy = imagecreatefromstring((string) Storage::disk('public')->get('gallery/copies/320/gallery/phone.jpg.webp'));
        $this->assertNotFalse($copy);
        [$w, $h] = [imagesx($copy), imagesy($copy)];
        $this->assertSame($width === 800 ? [320, 160] : [320, 640], [$w, $h]);

        $points = ['left' => [$w / 4, $h / 2], 'right' => [$w * 3 / 4, $h / 2], 'top' => [$w / 2, $h / 4], 'bottom' => [$w / 2, $h * 3 / 4]];
        [$x, $y] = $points[$white];
        $this->assertGreaterThan(200, imagecolorsforindex($copy, (int) imagecolorat($copy, (int) $x, (int) $y))['red']);
    }

    public function test_a_picture_that_does_not_say_how_it_was_held_stays_as_it_is(): void
    {
        $meta = $this->copies()->make($this->picture('gallery/wide.png', 800, 400, 'png'));

        $this->assertSame([800, 400], [$meta['width'], $meta['height']]);
    }

    public function test_a_copy_made_before_is_kept(): void
    {
        $image = $this->picture('gallery/photo.jpg', 700, 350);
        Storage::disk('public')->put('gallery/copies/320/gallery/photo.jpg.webp', 'made before');

        $this->assertSame([320, 640], $this->copies()->make($image)['widths']);
        $this->assertSame('made before', Storage::disk('public')->get('gallery/copies/320/gallery/photo.jpg.webp'));
    }

    public function test_a_stored_value_without_the_web_path_is_a_file_of_the_disk_too(): void
    {
        $this->picture('demo/photo.jpg', 700, 350);

        $this->assertSame([320, 640], $this->copies()->make('demo/photo.jpg')['widths']);
        $this->assertTrue(Storage::disk('public')->exists('gallery/copies/320/demo/photo.jpg.webp'));
    }

    public function test_an_svg_or_a_text_gets_no_copies(): void
    {
        Storage::disk('public')->put('gallery/notes.jpg', 'not a picture');

        $this->assertSame(['path' => 'gallery/notes.jpg', 'width' => null, 'height' => null, 'widths' => []], $this->copies()->make('gallery/notes.jpg'));
        $this->assertSame([], Storage::disk('public')->allFiles(Copies::DIRECTORY));
    }

    public function test_a_gif_keeps_its_size_and_gets_no_copies(): void
    {
        $meta = $this->copies()->make($this->picture('gallery/moving.gif', 700, 350, 'gif'));

        $this->assertSame([700, 350, []], [$meta['width'], $meta['height'], $meta['widths']]);
        $this->assertSame([], Storage::disk('public')->allFiles(Copies::DIRECTORY));
    }

    public function test_a_broken_picture_gets_no_copies(): void
    {
        // The head of a PNG that says its size, and nothing to decode.
        Storage::disk('public')->put('gallery/broken.png', "\x89PNG\r\n\x1a\n".pack('N', 13).'IHDR'.pack('NNCCCCC', 700, 350, 8, 2, 0, 0, 0).pack('N', 0));

        $meta = $this->copies()->make('gallery/broken.png');

        $this->assertSame([700, 350, []], [$meta['width'], $meta['height'], $meta['widths']]);
        $this->assertSame([], Storage::disk('public')->allFiles(Copies::DIRECTORY));
    }

    /**
     * @return array<string,array{int,array<int,int>}>
     */
    public static function limits(): array
    {
        // A picture of 700 by 350 has 245 000 pixels.
        return [
            'exactly as many pixels as may be opened' => [245_000, [320, 640]],
            'one pixel too many' => [244_999, []],
        ];
    }

    /**
     * @param  array<int,int>  $widths
     */
    #[DataProvider('limits')]
    public function test_a_picture_too_big_to_open_gets_its_size_and_no_copies(int $limit, array $widths): void
    {
        $meta = (new Copies($limit))->make($this->picture('gallery/photo.jpg', 700, 350));

        $this->assertSame([700, 350, $widths], [$meta['width'], $meta['height'], $meta['widths']]);
        $this->assertCount(count($widths), Storage::disk('public')->allFiles(Copies::DIRECTORY));
    }

    public function test_a_copy_has_the_picture_up_to_its_edges(): void
    {
        $image = imagecreatetruecolor(400, 200);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, 230, 40, 40));
        ob_start();
        imagepng($image);
        Storage::disk('public')->put('gallery/red.png', (string) ob_get_clean());

        $this->copies()->make('gallery/red.png');

        $copy = imagecreatefromstring((string) Storage::disk('public')->get('gallery/copies/320/gallery/red.png.webp'));
        $this->assertNotFalse($copy);

        // A copy shifted by a pixel would be dark along one of its sides.
        foreach (['left' => [0, 80], 'right' => [319, 80], 'top' => [160, 0], 'bottom' => [160, 159]] as $side => [$x, $y]) {
            $this->assertEqualsWithDelta(230, imagecolorsforindex($copy, (int) imagecolorat($copy, $x, $y))['red'], 12, $side);
        }
    }

    /**
     * @return array<string,array{string}>
     */
    public static function elsewhere(): array
    {
        return [
            'another site' => ['https://example.com/photo.jpg'],
            'without a scheme' => ['//example.com/photo.jpg'],
            'a path from the web root' => ['/upload/photo.jpg'],
            'out of the disk' => ['/storage/../secret/photo.jpg'],
            'a file the disk does not have' => ['/storage/gallery/gone.jpg'],
        ];
    }

    #[DataProvider('elsewhere')]
    public function test_a_picture_that_is_not_on_the_disk_gets_no_copies(string $image): void
    {
        $this->picture('upload/photo.jpg', 700, 350);

        $this->assertSame(['path' => $image, 'width' => null, 'height' => null, 'widths' => []], $this->copies()->make($image));
        $this->assertSame([], Storage::disk('public')->allFiles(Copies::DIRECTORY));
    }

    public function test_the_address_of_a_copy_is_written_as_pictures_are(): void
    {
        $this->assertSame('/storage/gallery/copies/640/gallery/photo.jpg.webp', $this->copies()->address('/storage/gallery/photo.jpg', 640));
        $this->assertSame('/storage/gallery/copies/320/demo/photo.jpg.webp', $this->copies()->address('demo/photo.jpg', 320));
        $this->assertNull($this->copies()->address('https://example.com/photo.jpg', 640));
    }

    public function test_the_copies_of_a_remote_disk_have_its_address(): void
    {
        config()->set('atrium.uploads.disk', 'cloud');
        Storage::fake('cloud', ['url' => 'https://files.example.com']);
        config()->set('filesystems.disks.cloud', ['driver' => 's3', 'url' => 'https://files.example.com']);
        Storage::disk('cloud')->put('gallery/photo.jpg', $this->jpeg(700, 350));

        $meta = $this->copies()->make('https://files.example.com/gallery/photo.jpg');

        $this->assertSame([320, 640], $meta['widths']);
        $this->assertTrue(Storage::disk('cloud')->exists('gallery/copies/320/gallery/photo.jpg.webp'));
        $this->assertSame(
            'https://files.example.com/gallery/copies/320/gallery/photo.jpg.webp',
            $this->copies()->address('https://files.example.com/gallery/photo.jpg', 320),
        );
    }
}
