<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Video;

/**
 * A video on YouTube, VK Video or Rutube, recognised from the address an
 * editor pastes: a watch page, a short link, an embed or a player address.
 *
 * The addresses the site uses are built here from the service and the video's
 * id (plus what a private video needs to play: Rutube's `p`, VK's `hash`),
 * never taken from what was pasted.
 */
final class VideoLink
{
    public const YOUTUBE = 'youtube';

    public const RUTUBE = 'rutube';

    public const VK = 'vk';

    /**
     * @param  'youtube'|'rutube'|'vk'  $provider
     * @param  array<string,string>  $params  what the player needs besides the id
     */
    private function __construct(
        public readonly string $provider,
        public readonly string $id,
        public readonly array $params = [],
    ) {}

    public static function parse(string $url): ?self
    {
        // A host with a dot, with or without the scheme: no user, no port,
        // no spaces.
        $address = '#^(?:https?://)?(?<host>[^\s/?\#:@]+\.[a-z]+)(?<path>/[^\s?\#]*)?(?:\?(?<query>[^\s\#]*))?(?:\#\S*)?\z#i';

        if (preg_match($address, trim($url), $parts) !== 1) {
            return null;
        }

        $host = preg_replace('/^(www\.|m\.|music\.)/', '', strtolower($parts['host']));
        $path = rtrim($parts['path'] ?? '', '/');
        parse_str($parts['query'] ?? '', $query);
        $query = array_filter($query, 'is_string');

        return match ($host) {
            'youtube.com', 'youtube-nocookie.com', 'youtu.be' => self::youtube($host, $path, $query),
            'rutube.ru' => self::rutube($path, $query),
            'vk.com', 'vk.ru', 'vkvideo.ru' => self::vk($path, $query),
            default => null,
        };
    }

    /**
     * @param  array<array-key,string>  $query
     */
    private static function youtube(string $host, string $path, array $query): ?self
    {
        $inPath = preg_match('#^/(?:embed|shorts|live|v)/([^/]+)\z#', $path, $match) === 1 ? $match[1] : '';
        $id = $host === 'youtu.be' ? substr($path, 1) : ($query['v'] ?? $inPath);

        if (preg_match('/^[A-Za-z0-9_-]{11}\z/', $id) !== 1) {
            return null;
        }

        $start = self::seconds($query['t'] ?? $query['start'] ?? '');

        return new self(self::YOUTUBE, $id, $start === 0 ? [] : ['start' => (string) $start]);
    }

    /**
     * @param  array<array-key,string>  $query
     */
    private static function rutube(string $path, array $query): ?self
    {
        if (preg_match('#^/(?:video(?:/private)?|play/embed|shorts)/([0-9a-f]{32})\z#i', $path, $match) !== 1) {
            return null;
        }

        $private = $query['p'] ?? '';

        return new self(self::RUTUBE, strtolower($match[1]), preg_match('/^[A-Za-z0-9_-]{4,64}\z/', $private) === 1 ? ['p' => $private] : []);
    }

    /**
     * @param  array<array-key,string>  $query
     */
    private static function vk(string $path, array $query): ?self
    {
        // vk.com/videos-1?z=video-1_2: a video opened over a list.
        $candidate = $path === '/video_ext.php'
            ? 'video'.($query['oid'] ?? '').'_'.($query['id'] ?? '')
            : (preg_match('#^video-?\d+_\d+#', $query['z'] ?? '', $match) === 1 ? $match[0] : substr($path, 1));

        if (preg_match('#^(?:video|clip)(-?\d+_\d+)\z#', $candidate, $match) !== 1) {
            return null;
        }

        $hash = $query['hash'] ?? '';

        return new self(self::VK, $match[1], preg_match('/^[0-9a-f]{6,32}\z/i', $hash) === 1 ? ['hash' => $hash] : []);
    }

    /**
     * "90", "1m30s", "1h2m3s" into seconds; 0 for anything else.
     */
    private static function seconds(string $value): int
    {
        // The empty group at the end makes every part present, '' when it is
        // not written. Six digits are longer than any video, and a number
        // without a limit would not fit in an integer.
        if (preg_match('/^(?:(\d{1,6})h)?(?:(\d{1,6})m)?(?:(\d{1,6})s?)?()\z/', $value, $match) !== 1) {
            return 0;
        }

        return (int) $match[1] * 3600 + (int) $match[2] * 60 + (int) $match[3];
    }

    /**
     * The address of the player, loaded in a frame only after a visitor's
     * click.
     */
    public function embedUrl(): string
    {
        return match ($this->provider) {
            // youtube-nocookie: no cookies until the video plays.
            self::YOUTUBE => 'https://www.youtube-nocookie.com/embed/'.$this->id.'?'.http_build_query(
                ['autoplay' => 1, 'rel' => 0, 'playsinline' => 1, ...$this->params]
            ),
            self::RUTUBE => 'https://rutube.ru/play/embed/'.$this->id.($this->params === [] ? '' : '?'.http_build_query($this->params)),
            self::VK => 'https://vkvideo.ru/video_ext.php?'.http_build_query([
                'oid' => explode('_', $this->id)[0],
                'id' => explode('_', $this->id)[1],
                ...$this->params,
                'autoplay' => 1,
            ]),
        };
    }

    /**
     * The video on the service's own site.
     */
    public function watchUrl(): string
    {
        return match ($this->provider) {
            self::YOUTUBE => 'https://www.youtube.com/watch?v='.$this->id,
            self::RUTUBE => 'https://rutube.ru/video/'.$this->id.'/'.(isset($this->params['p']) ? '?p='.$this->params['p'] : ''),
            self::VK => 'https://vkvideo.ru/video'.$this->id,
        };
    }
}
