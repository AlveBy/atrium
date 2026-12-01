<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\Images\Processor;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Defer\DeferredCallbackCollection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * What a saved picture or video gets after the response: copies and a
 * preview.
 */
final class ProcessorTest extends TestCase
{
    private const FILM = 'https://youtu.be/aqz-KE-bpKQ';

    private function deferred(): int
    {
        return app(DeferredCallbackCollection::class)->count();
    }

    public function test_a_new_photo_gets_its_copies_after_the_response(): void
    {
        $image = $this->picture('gallery/photo.jpg', 700, 350);
        $album = $this->album('Harbour', 'harbour');

        $item = $this->item($album, ['image' => $image]);

        $this->assertNull($item->fresh()?->image_meta);
        $this->assertSame(1, $this->deferred());

        app(DeferredCallbackCollection::class)->invoke();

        $this->assertSame(['path' => $image, 'width' => 700, 'height' => 350, 'widths' => [320, 640]], $this->sorted($item->fresh()?->image_meta));
        $this->assertTrue(Storage::disk('public')->exists('gallery/copies/640/gallery/photo.jpg.webp'));
        // Once is enough.
        $this->assertSame(0, $this->deferred());
    }

    public function test_a_photo_with_its_copies_is_left_alone_until_the_picture_changes(): void
    {
        $this->withoutDefer();
        $album = $this->album('Harbour', 'harbour');
        $item = $this->item($album, ['image' => $this->picture('gallery/one.jpg', 400, 200)]);
        $this->withDefer();

        $item->refresh()->update(['sort' => 3]);
        $this->assertSame(0, $this->deferred());

        $item->update(['image' => $this->picture('gallery/two.jpg', 700, 350)]);
        $this->assertSame(1, $this->deferred());
    }

    public function test_a_linked_video_without_a_preview_gets_the_one_of_the_service(): void
    {
        $this->withoutDefer();
        Http::fake(['*' => Http::response($this->jpeg(480, 360))]);

        $item = $this->item($this->album('Harbour', 'harbour'), ['video_url' => self::FILM])->fresh();

        $this->assertSame('/storage/gallery/previews/youtube-aqz-KE-bpKQ.jpg', $item?->image);
        $this->assertSame([320], $item->image_meta['widths'] ?? null);
        $this->assertSame(480, $item->image_meta['width'] ?? null);
        Http::assertSentCount(1);
    }

    public function test_a_linked_video_with_a_preview_asks_nothing(): void
    {
        $this->withoutDefer();
        Http::fake();
        $image = $this->picture('gallery/poster.jpg', 400, 200);

        $item = $this->item($this->album('Harbour', 'harbour'), ['video_url' => self::FILM, 'image' => $image])->fresh();

        $this->assertSame($image, $item?->image);
        $this->assertSame([320], $item->image_meta['widths'] ?? null);
        Http::assertNothingSent();
    }

    public function test_a_video_without_a_preview_to_get_stays_without_one(): void
    {
        $this->withoutDefer();
        Http::fake(['*' => Http::response('', 404)]);

        $item = $this->item($this->album('Harbour', 'harbour'), ['video_url' => self::FILM])->fresh();

        $this->assertNull($item?->image);
        $this->assertNull($item->image_meta);
    }

    public function test_a_video_file_without_a_preview_is_not_processed(): void
    {
        Http::fake();
        $this->item($this->album('Harbour', 'harbour'), ['video_file' => '/storage/gallery/film.mp4']);

        $this->assertSame(0, $this->deferred());
    }

    public function test_a_stored_address_that_is_no_video_asks_nothing(): void
    {
        $this->withoutDefer();
        Http::fake();

        $item = $this->item($this->album('Harbour', 'harbour'), ['video_url' => 'https://example.com/film'])->fresh();

        $this->assertNull($item?->image);
        Http::assertNothingSent();
    }

    public function test_an_item_or_an_album_deleted_in_the_meantime_is_skipped(): void
    {
        app(Processor::class)->item(999);
        app(Processor::class)->album(999);

        $this->assertSame(0, Item::query()->count());
        $this->assertSame(0, Album::query()->count());
    }

    public function test_a_cover_gets_its_copies_and_new_ones_when_it_changes(): void
    {
        $image = $this->picture('gallery/cover.jpg', 700, 350);

        $album = $this->album('Harbour', 'harbour', ['picture' => $image]);
        $this->assertSame(1, $this->deferred());
        app(DeferredCallbackCollection::class)->invoke();

        $this->assertSame([320, 640], $album->fresh()?->picture_meta['widths'] ?? null);

        $album->refresh()->update(['sort' => 3]);
        $this->assertSame(0, $this->deferred());

        $album->update(['picture' => $this->picture('gallery/other.jpg', 400, 200)]);
        $this->assertSame(1, $this->deferred());
    }

    public function test_the_cover_of_an_album_of_another_site_is_copied_too(): void
    {
        [, $second] = $this->twoSites();
        $album = $this->album('Hafen', 'hafen', ['site_id' => $second->id, 'picture' => $this->picture('gallery/cover.jpg', 700, 350)]);

        app(DeferredCallbackCollection::class)->invoke();

        $this->assertSame([320, 640], Album::query()->withoutGlobalScopes()->find($album->id)?->picture_meta['widths'] ?? null);
    }

    public function test_an_album_without_a_cover_is_not_processed(): void
    {
        $album = $this->album('Harbour', 'harbour');

        $this->assertSame(0, $this->deferred());

        app(Processor::class)->album($album->id);

        $this->assertNull($album->fresh()?->picture_meta);
    }

    /**
     * jsonb keeps the keys in an order of its own.
     *
     * @param  array<string,mixed>|null  $meta
     * @return array<string,mixed>
     */
    private function sorted(?array $meta): array
    {
        $this->assertNotNull($meta);

        return array_replace(['path' => null, 'width' => null, 'height' => null, 'widths' => null], $meta);
    }
}
