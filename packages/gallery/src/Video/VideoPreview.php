<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Video;

use Atrium\Admin\Support\MediaUrl;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * The preview picture of a linked video, copied to the site's own uploads so
 * that a visitor's browser asks nothing of the video service.
 *
 * YouTube serves it at a known address and Rutube names it in its public
 * description of a video; neither needs an API key. VK Video gives previews
 * only to registered applications, so the editor uploads one.
 */
final class VideoPreview
{
    public const DIRECTORY = 'gallery/previews';

    private const MAX_BYTES = 5 * 1024 * 1024;

    private const TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    /**
     * The stored preview, as an image field keeps it; null when the service
     * gives none or does not answer.
     */
    public function fetch(VideoLink $link): ?string
    {
        foreach ($this->addresses($link) as $address) {
            $stored = $this->store($this->get($address)?->body() ?? '', $link);

            if ($stored !== null) {
                return $stored;
            }
        }

        return null;
    }

    /**
     * Where the preview may be, the best first.
     *
     * @return array<int,string>
     */
    private function addresses(VideoLink $link): array
    {
        return match ($link->provider) {
            // Only videos uploaded in high definition have the first one.
            VideoLink::YOUTUBE => [
                "https://i.ytimg.com/vi/{$link->id}/maxresdefault.jpg",
                "https://i.ytimg.com/vi/{$link->id}/hqdefault.jpg",
            ],
            VideoLink::RUTUBE => $this->rutube($link),
            VideoLink::VK => [],
        };
    }

    /**
     * @return array<int,string>
     */
    private function rutube(VideoLink $link): array
    {
        $address = $this->get("https://rutube.ru/api/video/{$link->id}/", ['format' => 'json', ...$link->params])
            ?->json('thumbnail_url');

        return is_string($address) && str_starts_with($address, 'https://') ? [$address] : [];
    }

    /**
     * @param  array<string,string>|null  $query
     */
    private function get(string $address, ?array $query = null): ?Response
    {
        try {
            $response = Http::timeout(5)->connectTimeout(3)->get($address, $query);
        } catch (ConnectionException) {
            return null;
        }

        return $response->successful() ? $response : null;
    }

    /**
     * Keeps what was downloaded if it is a picture of a reasonable size.
     */
    private function store(string $content, VideoLink $link): ?string
    {
        $info = strlen($content) > self::MAX_BYTES ? false : @getimagesizefromstring($content);
        $extension = $info === false ? null : (self::TYPES[$info[2]] ?? null);

        if ($extension === null) {
            return null;
        }

        $disk = config()->string('atrium.uploads.disk', 'public');
        $path = self::DIRECTORY."/{$link->provider}-{$link->id}.{$extension}";

        Storage::disk($disk)->put($path, $content);

        return MediaUrl::forStored($disk, $path);
    }
}
