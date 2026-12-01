<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Unit;

use Atrium\Gallery\Video\VideoLink;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The addresses editors paste, and the ones the site builds from them.
 */
final class VideoLinkTest extends TestCase
{
    private const YT = 'aqz-KE-bpKQ';

    private const RT = 'c6cc4d620b1d4338901770a44b3e82f4';

    /**
     * @return array<string,array{0:string,1:string,2:string,3?:array<string,string>}>
     */
    public static function links(): array
    {
        $yt = self::YT;
        $rt = self::RT;

        return [
            'youtube watch page' => ["https://www.youtube.com/watch?v={$yt}", 'youtube', $yt],
            'youtube without www' => ["https://youtube.com/watch?v={$yt}", 'youtube', $yt],
            'youtube mobile' => ["https://m.youtube.com/watch?v={$yt}&list=PL1", 'youtube', $yt],
            'youtube music' => ["https://music.youtube.com/watch?v={$yt}", 'youtube', $yt],
            'youtube short link' => ["https://youtu.be/{$yt}", 'youtube', $yt],
            'youtube short link with a slash' => ["https://youtu.be/{$yt}/", 'youtube', $yt],
            'youtube embed' => ["https://www.youtube.com/embed/{$yt}", 'youtube', $yt],
            'youtube without cookies' => ["https://www.youtube-nocookie.com/embed/{$yt}", 'youtube', $yt],
            'youtube shorts' => ["https://www.youtube.com/shorts/{$yt}", 'youtube', $yt],
            'youtube live' => ["https://www.youtube.com/live/{$yt}", 'youtube', $yt],
            'youtube old player' => ["https://www.youtube.com/v/{$yt}", 'youtube', $yt],
            'without a scheme' => ["youtube.com/watch?v={$yt}", 'youtube', $yt],
            'plain http' => ["http://youtube.com/watch?v={$yt}", 'youtube', $yt],
            'capitals in the host and the scheme' => ["HTTPS://WWW.YouTube.com/watch?v={$yt}", 'youtube', $yt],
            'spaces around' => ["  https://youtu.be/{$yt}\n", 'youtube', $yt],
            'spaces around, without a scheme' => [" youtu.be/{$yt} ", 'youtube', $yt],
            'a start in seconds' => ["https://youtu.be/{$yt}?t=90", 'youtube', $yt, ['start' => '90']],
            'a start with a unit' => ["https://youtu.be/{$yt}?t=90s", 'youtube', $yt, ['start' => '90']],
            'a start in minutes' => ["https://youtu.be/{$yt}?t=1m30s", 'youtube', $yt, ['start' => '90']],
            'a start in hours' => ["https://youtu.be/{$yt}?t=1h2m3s", 'youtube', $yt, ['start' => '3723']],
            'whole hours' => ["https://youtu.be/{$yt}?t=2h", 'youtube', $yt, ['start' => '7200']],
            'whole minutes' => ["https://youtu.be/{$yt}?t=2m", 'youtube', $yt, ['start' => '120']],
            'a start as embeds write it' => ["https://www.youtube.com/embed/{$yt}?start=12", 'youtube', $yt, ['start' => '12']],
            'a start of one second' => ["https://youtu.be/{$yt}?t=1", 'youtube', $yt, ['start' => '1']],
            'a start of nothing' => ["https://youtu.be/{$yt}?t=0", 'youtube', $yt],
            'a start that is no time' => ["https://youtu.be/{$yt}?t=soon", 'youtube', $yt],
            'a time with something after it' => ["https://youtu.be/{$yt}?t=5x", 'youtube', $yt],
            'a time with something before it' => ["https://youtu.be/{$yt}?t=x5", 'youtube', $yt],
            'a time longer than any video' => ["https://youtu.be/{$yt}?t=9999999999999999999h", 'youtube', $yt],
            'six digits of a time' => ["https://youtu.be/{$yt}?t=999999", 'youtube', $yt, ['start' => '999999']],
            'a list in the query' => ["https://www.youtube.com/watch?v={$yt}&t[]=5", 'youtube', $yt],
            'an address in the query' => ["youtu.be/{$yt}?ref=https://example.com", 'youtube', $yt],
            'a part after the address' => ["https://youtu.be/{$yt}#comments", 'youtube', $yt],
            'the time of the link before the one of an embed' => ["https://youtu.be/{$yt}?start=60&t=30", 'youtube', $yt, ['start' => '30']],
            'minutes alone with a unit' => ["https://youtu.be/{$yt}?t=1m", 'youtube', $yt, ['start' => '60']],
            'hours and seconds' => ["https://youtu.be/{$yt}?t=1h30s", 'youtube', $yt, ['start' => '3630']],

            'rutube' => ["https://rutube.ru/video/{$rt}/", 'rutube', $rt],
            'rutube without the last slash' => ["https://rutube.ru/video/{$rt}", 'rutube', $rt],
            'rutube in capitals' => ['https://rutube.ru/video/'.strtoupper($rt).'/', 'rutube', $rt],
            'rutube player' => ["https://rutube.ru/play/embed/{$rt}", 'rutube', $rt],
            'rutube shorts' => ["https://rutube.ru/shorts/{$rt}/", 'rutube', $rt],
            'rutube private' => ["https://rutube.ru/video/private/{$rt}/?p=AbC-1_x9", 'rutube', $rt, ['p' => 'AbC-1_x9']],
            'rutube key too short' => ["https://rutube.ru/video/{$rt}/?p=abc", 'rutube', $rt],
            'rutube key with other signs' => ["https://rutube.ru/video/{$rt}/?p=abc%22def", 'rutube', $rt],
            'rutube key with a line after it' => ["https://rutube.ru/video/{$rt}/?p=abcd%0A", 'rutube', $rt],
            'rutube key with other signs before it' => ["https://rutube.ru/video/{$rt}/?p=%21%21abcd", 'rutube', $rt],

            'vk' => ['https://vk.com/video-22822305_456241864', 'vk', '-22822305_456241864'],
            'vk of a person' => ['https://vk.com/video22822305_456241864', 'vk', '22822305_456241864'],
            'vk.ru' => ['https://vk.ru/video-1_2', 'vk', '-1_2'],
            'vk video' => ['https://vkvideo.ru/video-1_2', 'vk', '-1_2'],
            'vk mobile' => ['https://m.vk.com/video-1_2', 'vk', '-1_2'],
            'vk clip' => ['https://vk.com/clip-1_2', 'vk', '-1_2'],
            'vk over a list' => ['https://vk.com/videos-1?z=video-1_2%2Fpl_cat', 'vk', '-1_2'],
            'vk player' => ['https://vk.com/video_ext.php?oid=-1&id=2&hash=abc123def', 'vk', '-1_2', ['hash' => 'abc123def']],
            'vk player without a hash' => ['https://vkvideo.ru/video_ext.php?oid=-1&id=2', 'vk', '-1_2'],
            'vk hash that is none' => ['https://vk.com/video_ext.php?oid=-1&id=2&hash=<script>', 'vk', '-1_2'],
            'vk hash with a line after it' => ['https://vk.com/video_ext.php?oid=-1&id=2&hash=abc123%0A', 'vk', '-1_2'],
            'vk hash with other letters before it' => ['https://vk.com/video_ext.php?oid=-1&id=2&hash=zz123456', 'vk', '-1_2'],
            'vk hash in capitals' => ['https://vk.com/video_ext.php?oid=-1&id=2&hash=ABC123DEF', 'vk', '-1_2', ['hash' => 'ABC123DEF']],
        ];
    }

    /**
     * @param  array<string,string>  $params
     */
    #[DataProvider('links')]
    public function test_a_video_is_recognised(string $url, string $provider, string $id, array $params = []): void
    {
        $link = VideoLink::parse($url);

        $this->assertNotNull($link);
        $this->assertSame([$provider, $id, $params], [$link->provider, $link->id, $link->params]);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function strangers(): array
    {
        $yt = self::YT;
        $rt = self::RT;

        return [
            'nothing' => [''],
            'a word' => ['video'],
            'a number' => ['12345'],
            'another service' => ["https://vimeo.com/{$yt}"],
            'a look-alike host' => ["https://youtube.com.example.com/watch?v={$yt}"],
            'a host ending alike' => ["https://notyoutube.com/watch?v={$yt}"],
            'the service in the path' => ["https://example.com/youtube.com/watch?v={$yt}"],
            'the service as a user name' => ["https://youtube.com@example.com/watch?v={$yt}"],
            'a script' => ['javascript:alert(1)'],
            'a script with a service in it' => ["javascript://youtube.com/watch?v={$yt}"],
            'a file' => ["file://youtube.com/watch?v={$yt}"],
            'data' => ['data:text/html,<script>alert(1)</script>'],
            'text before the address' => ["see youtu.be/{$yt}"],
            'text after the address' => ["https://youtu.be/{$yt} now"],
            'a line before the address' => ["x\nhttps://youtu.be/{$yt}"],
            'a port that is none' => ["https://youtube.com:99999/watch?v={$yt}"],
            'a port' => ["https://youtube.com:443/watch?v={$yt}"],
            'another scheme' => ["ftp://youtu.be/{$yt}"],
            'a user name' => ["https://someone@youtu.be/{$yt}"],
            'youtube without an id' => ['https://www.youtube.com/watch'],
            'youtube home' => ['https://www.youtube.com/'],
            'youtube short id' => ['https://youtu.be/abc'],
            'youtube long id' => ["https://youtu.be/{$yt}x"],
            'youtube id with other signs' => ['https://youtu.be/aqz-KE-bpK!'],
            'youtube id with a line after it' => ["https://www.youtube.com/watch?v={$yt}%0A"],
            'youtube channel' => ['https://www.youtube.com/channel/UCabc'],
            'youtube more after the id' => ["https://www.youtube.com/embed/{$yt}/more"],
            'youtube more before the id' => ["https://www.youtube.com/x/embed/{$yt}"],
            'youtube id as a list' => ['https://www.youtube.com/watch?v[]=x'],
            'rutube home' => ['https://rutube.ru/'],
            'rutube short id' => ['https://rutube.ru/video/abc123/'],
            'rutube more after the id' => ["https://rutube.ru/video/{$rt}/more/"],
            'rutube more before' => ["https://rutube.ru/x/video/{$rt}/"],
            'rutube channel' => ["https://rutube.ru/channel/{$rt}/"],
            'vk page' => ['https://vk.com/durov'],
            'vk list' => ['https://vk.com/videos-1'],
            'vk video without a number' => ['https://vk.com/video-1'],
            'vk more after the id' => ['https://vk.com/video-1_2x'],
            'vk more before the id' => ['https://vk.com/xvideo-1_2'],
            'vk player without an id' => ['https://vk.com/video_ext.php?oid=-1'],
            'vk player with a word' => ['https://vk.com/video_ext.php?oid=-1&id=x'],
            'vk over a list that is no video' => ['https://vk.com/feed?z=photo-1_2'],
            'vk over a list, not at its start' => ['https://vk.com/feed?z=xvideo-1_2'],
        ];
    }

    #[DataProvider('strangers')]
    public function test_anything_else_is_no_video(string $url): void
    {
        $this->assertNull(VideoLink::parse($url));
    }

    /**
     * @return array<string,array{0:string,1:string,2:string}>
     */
    public static function addresses(): array
    {
        $yt = self::YT;
        $rt = self::RT;

        return [
            'youtube' => [
                "https://youtu.be/{$yt}",
                "https://www.youtube-nocookie.com/embed/{$yt}?autoplay=1&rel=0&playsinline=1",
                "https://www.youtube.com/watch?v={$yt}",
            ],
            'youtube from a time' => [
                "https://youtu.be/{$yt}?t=30",
                "https://www.youtube-nocookie.com/embed/{$yt}?autoplay=1&rel=0&playsinline=1&start=30",
                "https://www.youtube.com/watch?v={$yt}",
            ],
            'rutube' => [
                "https://rutube.ru/video/{$rt}/?utm_source=x",
                "https://rutube.ru/play/embed/{$rt}",
                "https://rutube.ru/video/{$rt}/",
            ],
            'rutube private' => [
                "https://rutube.ru/video/private/{$rt}/?p=secret",
                "https://rutube.ru/play/embed/{$rt}?p=secret",
                "https://rutube.ru/video/{$rt}/?p=secret",
            ],
            'vk' => [
                'https://vk.com/video-1_2',
                'https://vkvideo.ru/video_ext.php?oid=-1&id=2&autoplay=1',
                'https://vkvideo.ru/video-1_2',
            ],
            'vk with a hash' => [
                'https://vk.com/video_ext.php?oid=-1&id=2&hash=abc123&autoplay=0',
                'https://vkvideo.ru/video_ext.php?oid=-1&id=2&hash=abc123&autoplay=1',
                'https://vkvideo.ru/video-1_2',
            ],
        ];
    }

    #[DataProvider('addresses')]
    public function test_the_player_and_the_watch_page_are_built_from_the_id(string $pasted, string $embed, string $watch): void
    {
        $link = VideoLink::parse($pasted);

        $this->assertNotNull($link);
        $this->assertSame($embed, $link->embedUrl());
        $this->assertSame($watch, $link->watchUrl());
    }
}
