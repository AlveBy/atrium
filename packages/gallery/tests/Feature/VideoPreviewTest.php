<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\Tests\TestCase;
use Atrium\Gallery\Video\VideoLink;
use Atrium\Gallery\Video\VideoPreview;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The preview of a linked video, copied from the service to the uploads.
 */
final class VideoPreviewTest extends TestCase
{
    private const YT = 'aqz-KE-bpKQ';

    private const RT = 'c6cc4d620b1d4338901770a44b3e82f4';

    private const MAX_RES = 'https://i.ytimg.com/vi/aqz-KE-bpKQ/maxresdefault.jpg';

    private const HQ = 'https://i.ytimg.com/vi/aqz-KE-bpKQ/hqdefault.jpg';

    private function fetch(string $url): ?string
    {
        $link = VideoLink::parse($url);
        $this->assertNotNull($link);

        return app(VideoPreview::class)->fetch($link);
    }

    /**
     * @return array<int,string>
     */
    private function asked(): array
    {
        return Http::recorded()->map(static fn (array $pair): string => $pair[0]->url())->all();
    }

    public function test_the_large_youtube_preview_is_taken_when_there_is_one(): void
    {
        $picture = $this->jpeg(1280, 720);
        Http::fake([self::MAX_RES => Http::response($picture)]);

        $this->assertSame('/storage/gallery/previews/youtube-'.self::YT.'.jpg', $this->fetch('https://youtu.be/'.self::YT));
        $this->assertSame($picture, Storage::disk('public')->get('gallery/previews/youtube-'.self::YT.'.jpg'));
        $this->assertSame([self::MAX_RES], $this->asked());
    }

    /**
     * @return array<string,array{string,int}>
     */
    public static function useless(): array
    {
        return [
            'not found' => ['', 404],
            'a server error' => ['', 500],
            // The body of an error is no preview, whatever it looks like.
            'an error with a picture' => ['picture', 500],
            'a page instead of a picture' => ['<html></html>', 200],
            'nothing' => ['', 200],
        ];
    }

    #[DataProvider('useless')]
    public function test_the_next_youtube_preview_is_tried_when_the_large_one_is_useless(string $body, int $status): void
    {
        $picture = $this->jpeg();
        Http::fake([
            self::MAX_RES => Http::response($body === 'picture' ? $this->jpeg() : $body, $status),
            self::HQ => Http::response($picture),
        ]);

        $this->assertNotNull($this->fetch('https://youtu.be/'.self::YT));
        $this->assertSame($picture, Storage::disk('public')->get('gallery/previews/youtube-'.self::YT.'.jpg'));
        $this->assertSame([self::MAX_RES, self::HQ], $this->asked());
    }

    public function test_a_service_that_does_not_answer_gives_no_preview(): void
    {
        Http::fake(['*' => Http::failedConnection()]);

        $this->assertNull($this->fetch('https://youtu.be/'.self::YT));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_rutube_names_the_preview_in_its_description_of_the_video(): void
    {
        Http::fake([
            'rutube.ru/api/video/*' => Http::response(['thumbnail_url' => 'https://pic.rutube.ru/frame.png']),
            'pic.rutube.ru/*' => Http::response($this->png()),
        ]);

        $this->assertSame('/storage/gallery/previews/rutube-'.self::RT.'.png', $this->fetch('https://rutube.ru/video/'.self::RT.'/'));
        $this->assertSame([
            'https://rutube.ru/api/video/'.self::RT.'/?format=json',
            'https://pic.rutube.ru/frame.png',
        ], $this->asked());
    }

    public function test_a_private_rutube_video_is_asked_about_with_its_key(): void
    {
        Http::fake(['*' => Http::response([])]);

        $this->assertNull($this->fetch('https://rutube.ru/video/private/'.self::RT.'/?p=secret'));
        Http::assertSent(static fn (Request $request): bool => $request->url() === 'https://rutube.ru/api/video/'.self::RT.'/?format=json&p=secret');
        Http::assertSentCount(1);
    }

    /**
     * @return array<string,array{mixed,int}>
     */
    public static function descriptions(): array
    {
        return [
            'no preview named' => [['title' => 'x'], 200],
            'not an address' => [['thumbnail_url' => ['a']], 200],
            'a plain http address' => [['thumbnail_url' => 'http://pic.rutube.ru/frame.jpg'], 200],
            'an address in the middle' => [['thumbnail_url' => 'file:///x?https://pic.rutube.ru/frame.jpg'], 200],
            'not found' => [['thumbnail_url' => 'https://pic.rutube.ru/frame.jpg'], 404],
            'not json' => ['<html></html>', 200],
        ];
    }

    #[DataProvider('descriptions')]
    public function test_a_rutube_description_without_a_preview_gives_none(mixed $body, int $status): void
    {
        Http::fake(['rutube.ru/api/video/*' => Http::response($body, $status)]);

        $this->assertNull($this->fetch('https://rutube.ru/video/'.self::RT.'/'));
        Http::assertSentCount(1);
    }

    public function test_a_silent_rutube_gives_no_preview(): void
    {
        Http::fake(['*' => Http::failedConnection()]);

        $this->assertNull($this->fetch('https://rutube.ru/video/'.self::RT.'/'));
    }

    public function test_a_service_is_not_waited_for_long(): void
    {
        $waits = [];
        Http::fake(function (Request $request, array $options) use (&$waits) {
            $waits[] = [$options['timeout'] ?? null, $options['connect_timeout'] ?? null];

            return Http::response($this->jpeg());
        });

        $this->fetch('https://youtu.be/'.self::YT);

        $this->assertSame([[5, 3]], $waits);
    }

    public function test_vk_is_not_asked(): void
    {
        Http::fake();

        $this->assertNull($this->fetch('https://vk.com/video-1_2'));
        Http::assertNothingSent();
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function kinds(): array
    {
        return ['jpeg' => ['jpeg', 'jpg'], 'png' => ['png', 'png'], 'webp' => ['webp', 'webp']];
    }

    #[DataProvider('kinds')]
    public function test_the_file_is_named_after_what_it_is(string $type, string $extension): void
    {
        $image = imagecreatetruecolor(10, 10);
        ob_start();
        ('image'.$type)($image);
        Http::fake(['*' => Http::response((string) ob_get_clean())]);

        $this->assertSame('/storage/gallery/previews/youtube-'.self::YT.'.'.$extension, $this->fetch('https://youtu.be/'.self::YT));
    }

    public function test_a_gif_is_no_preview(): void
    {
        $image = imagecreatetruecolor(10, 10);
        ob_start();
        imagegif($image);
        Http::fake(['*' => Http::response((string) ob_get_clean())]);

        $this->assertNull($this->fetch('https://youtu.be/'.self::YT));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    /**
     * @return array<string,array{int,bool}>
     */
    public static function sizes(): array
    {
        return [
            'exactly five megabytes' => [5 * 1024 * 1024, true],
            'one byte more' => [5 * 1024 * 1024 + 1, false],
        ];
    }

    #[DataProvider('sizes')]
    public function test_a_picture_over_five_megabytes_is_not_kept(int $bytes, bool $kept): void
    {
        Http::fake(['*' => Http::response(str_pad($this->jpeg(), $bytes, "\0"))]);

        $this->assertSame($kept, $this->fetch('https://youtu.be/'.self::YT) !== null);
        $this->assertCount($kept ? 1 : 0, Storage::disk('public')->allFiles());
    }

    private function png(): string
    {
        $image = imagecreatetruecolor(10, 10);
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }
}
