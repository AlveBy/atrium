<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Site\Gallery;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What the site makes of an album: the addresses of a picture at the widths it
 * is shown, the tiles and the cover.
 */
final class SiteGalleryTest extends TestCase
{
    private function gallery(): Gallery
    {
        return app(Gallery::class);
    }

    private function url(string $path): string
    {
        return $this->root().$path;
    }

    /**
     * @param  array<int,int>  $widths
     * @return array<string,mixed>
     */
    private function meta(string $image, ?int $width, ?int $height, array $widths): array
    {
        return ['path' => $image, 'width' => $width, 'height' => $height, 'widths' => $widths];
    }

    private function copy(int $width, string $file): string
    {
        return $this->url("/storage/gallery/copies/{$width}/{$file}.webp");
    }

    public function test_a_picture_is_offered_at_the_widths_of_its_copies_and_as_it_is(): void
    {
        $picture = $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', 1500, 1000, [320, 640, 1280]));

        $this->assertSame([
            'src' => $this->copy(640, 'a.jpg'),
            'srcset' => $this->copy(320, 'a.jpg').' 320w, '.$this->copy(640, 'a.jpg').' 640w, '.$this->copy(1280, 'a.jpg').' 1280w',
            'full' => $this->url('/storage/a.jpg'),
            'fullSrcset' => $this->copy(320, 'a.jpg').' 320w, '.$this->copy(640, 'a.jpg').' 640w, '.$this->copy(1280, 'a.jpg').' 1280w, '.$this->url('/storage/a.jpg').' 1500w',
            'width' => 1500,
            'height' => 1000,
        ], $picture);
    }

    public function test_a_tile_never_asks_for_more_than_it_can_show(): void
    {
        $picture = $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', 4000, 3000, [320, 640, 1280, 1920]));

        $this->assertNotNull($picture);
        $this->assertSame($this->copy(320, 'a.jpg').' 320w, '.$this->copy(640, 'a.jpg').' 640w, '.$this->copy(1280, 'a.jpg').' 1280w', $picture['srcset']);
        $this->assertSame($picture['srcset'].', '.$this->copy(1920, 'a.jpg').' 1920w', $picture['fullSrcset']);
        // The original is heavier than any screen needs.
        $this->assertSame($this->copy(1920, 'a.jpg'), $picture['full']);
    }

    /**
     * @return array<string,array{int,bool}>
     */
    public static function originals(): array
    {
        return ['as wide as the viewer' => [1920, true], 'a pixel wider' => [1921, false]];
    }

    #[DataProvider('originals')]
    public function test_the_original_is_offered_up_to_the_width_of_the_viewer(int $width, bool $offered): void
    {
        $picture = $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', $width, 100, [320, 640]));

        $this->assertNotNull($picture);
        $this->assertSame($offered ? $this->url('/storage/a.jpg') : $this->copy(640, 'a.jpg'), $picture['full']);
        $this->assertSame($offered, str_contains((string) $picture['fullSrcset'], "a.jpg {$width}w"));
    }

    public function test_the_widest_comes_last_whatever_order_the_copies_are_told_in(): void
    {
        $picture = $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', 500, 250, ['640', '320']));

        $this->assertNotNull($picture);
        // The original is narrower than the widest copy told of.
        $this->assertSame($this->copy(320, 'a.jpg').' 320w, '.$this->url('/storage/a.jpg').' 500w, '.$this->copy(640, 'a.jpg').' 640w', $picture['srcset']);
        $this->assertSame($this->copy(640, 'a.jpg'), $picture['full']);
    }

    public function test_a_small_picture_has_no_srcset(): void
    {
        $this->assertSame([
            'src' => $this->url('/storage/a.jpg'),
            'srcset' => null,
            'full' => $this->url('/storage/a.jpg'),
            'fullSrcset' => null,
            'width' => 200,
            'height' => 100,
        ], $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', 200, 100, [])));
    }

    /**
     * @return array<string,array{array<string,mixed>|null}>
     */
    public static function unknown(): array
    {
        return [
            'nothing told yet' => [null],
            'told of another picture' => [['path' => '/storage/before.jpg', 'width' => 900, 'height' => 600, 'widths' => [320, 640]]],
            'a size that is no number' => [['path' => '/storage/a.jpg', 'width' => '900', 'height' => '600', 'widths' => 'all']],
        ];
    }

    /**
     * @param  array<string,mixed>|null  $meta
     */
    #[DataProvider('unknown')]
    public function test_a_picture_nothing_is_known_of_is_shown_as_it_is(?array $meta): void
    {
        $this->assertSame([
            'src' => $this->url('/storage/a.jpg'),
            'srcset' => null,
            'full' => $this->url('/storage/a.jpg'),
            'fullSrcset' => null,
            'width' => null,
            'height' => null,
        ], $this->gallery()->picture('/storage/a.jpg', $meta));
    }

    public function test_a_space_in_a_file_name_does_not_cut_the_srcset(): void
    {
        $picture = $this->gallery()->picture('/storage/old photo.jpg', $this->meta('/storage/old photo.jpg', 900, 600, [320]));

        $this->assertNotNull($picture);
        $this->assertSame($this->url('/storage/gallery/copies/320/old%20photo.jpg.webp').' 320w, '.$this->url('/storage/old%20photo.jpg').' 900w', $picture['srcset']);
    }

    /**
     * @return array<string,array{string|null}>
     */
    public static function noPictures(): array
    {
        return ['none' => [null], 'empty' => [''], 'spaces' => ['  ']];
    }

    #[DataProvider('noPictures')]
    public function test_no_picture_gives_nothing(?string $image): void
    {
        $this->assertNull($this->gallery()->picture($image, null));
    }

    public function test_a_picture_of_another_server_is_offered_without_empty_widths(): void
    {
        $address = 'https://elsewhere.example/a.jpg';

        $this->assertSame([
            'src' => $address,
            'srcset' => null,
            'full' => $address,
            'fullSrcset' => null,
            'width' => 900,
            'height' => 600,
        ], $this->gallery()->picture($address, $this->meta($address, 900, 600, [320, 640])));
    }

    public function test_a_cdn_that_resizes_makes_the_widths_itself(): void
    {
        config()->set('atrium.cdn.images.driver', 'template');
        config()->set('atrium.cdn.images.template', 'https://img.example.com/{width}/{path}');
        config()->set('atrium.cdn.images.widths', [320, 640, 1280, 1920, 2560]);
        $address = static fn (int $width): string => "https://img.example.com/{$width}/storage/a.jpg";

        $this->assertSame([
            'src' => $address(640),
            'srcset' => "{$address(320)} 320w, {$address(640)} 640w, {$address(1280)} 1280w",
            'full' => $address(1920),
            'fullSrcset' => "{$address(320)} 320w, {$address(640)} 640w, {$address(1280)} 1280w, {$address(1920)} 1920w",
            'width' => 900,
            'height' => 600,
        ], $this->gallery()->picture('/storage/a.jpg', $this->meta('/storage/a.jpg', 900, 600, [320, 640])));
    }

    private function filled(): Album
    {
        $this->withoutDefer();
        Carbon::setTestNow('2026-03-05 12:00:00');
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['sort' => 1, 'image' => $this->picture('gallery/boat.jpg', 700, 350), 'caption' => ['en' => '  A boat  ']]);
        $this->item($album, ['sort' => 2, 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'image' => $this->picture('gallery/poster.jpg', 400, 200)]);
        $this->item($album, ['sort' => 3, 'video_file' => '/storage/gallery/film.mp4']);
        // Nothing to show: a link that is no video, without a picture.
        $this->item($album, ['sort' => 4, 'video_url' => 'https://example.com/film']);
        $this->item($album, ['sort' => 5, 'image' => $this->picture('gallery/sail.jpg', 200, 100), 'caption' => ['en' => '   ']]);

        return $album->refresh();
    }

    public function test_each_item_becomes_a_tile_of_its_kind(): void
    {
        $tiles = $this->gallery()->tiles($this->filled());
        $added = '2026-03-05T12:00:00+00:00';

        $this->assertSame(['photo', 'embed', 'video', 'photo'], array_column($tiles, 'kind'));
        $this->assertSame([$added, $added, $added, $added], array_column($tiles, 'added'));
        $this->assertSame(['A boat', null, null, null], array_column($tiles, 'caption'));
        $this->assertSame(['A boat', 'Harbour — video 2', 'Harbour — video 3', 'Harbour — photo 4'], array_column($tiles, 'alt'));
        $this->assertSame([
            $this->url('/storage/gallery/boat.jpg'),
            'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            $this->url('/storage/gallery/film.mp4'),
            $this->url('/storage/gallery/sail.jpg'),
        ], array_column($tiles, 'href'));
        $this->assertSame([null, 'https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ?autoplay=1&rel=0&playsinline=1', null, null], array_column($tiles, 'embed'));
        $this->assertSame([null, null, $this->url('/storage/gallery/film.mp4'), null], array_column($tiles, 'video'));
        $this->assertSame([700, 400, null, 200], array_map(static fn (array $tile): ?int => $tile['picture']['width'] ?? null, $tiles));
        $this->assertNull($tiles[2]['picture']);
        $this->assertSame($this->url('/storage/gallery/copies/640/gallery/boat.jpg.webp'), $tiles[0]['picture']['src'] ?? null);
    }

    public function test_a_tile_of_an_item_without_a_date_names_none(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['video_file' => '/storage/gallery/film.mp4'])->forceFill(['created_at' => null])->saveQuietly();

        $this->assertSame([null], array_column($this->gallery()->tiles($album->refresh()), 'added'));
    }

    public function test_a_video_file_comes_before_a_link_kept_beside_it(): void
    {
        $this->withoutDefer();
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['video_file' => '/storage/gallery/film.mp4', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'image' => $this->picture('gallery/poster.jpg', 400, 200)]);

        $tiles = $this->gallery()->tiles($album);

        $this->assertSame('video', $tiles[0]['kind']);
        $this->assertNull($tiles[0]['embed']);
        $this->assertSame($this->url('/storage/gallery/poster.jpg'), $tiles[0]['picture']['full'] ?? null);
    }

    public function test_the_texts_of_a_tile_are_in_the_visitors_language(): void
    {
        $this->withoutDefer();
        $album = Album::query()->create(['name' => ['en' => 'Harbour', 'de' => 'Hafen'], 'code' => ['en' => 'harbour']]);
        $this->item($album, ['sort' => 1, 'image' => $this->picture('gallery/boat.jpg', 200, 100), 'caption' => ['en' => 'A boat', 'de' => 'Ein Boot']]);
        $this->item($album, ['sort' => 2, 'image' => $this->picture('gallery/sail.jpg', 200, 100)]);

        app()->setLocale('de');
        $tiles = $this->gallery()->tiles($album->refresh());

        $this->assertSame(['Ein Boot', null], array_column($tiles, 'caption'));
        $this->assertSame(__('atrium-gallery::gallery.site.photo_alt', ['album' => 'Hafen', 'number' => 2]), $tiles[1]['alt']);
        $this->assertStringStartsWith('Hafen', $tiles[1]['alt']);
    }

    public function test_the_cover_is_the_chosen_picture(): void
    {
        $album = $this->filled();
        $album->update(['picture' => $this->picture('gallery/cover.jpg', 400, 200)]);

        $this->assertSame($this->url('/storage/gallery/cover.jpg'), $this->gallery()->cover($album->refresh())['full'] ?? null);
        $this->assertSame(400, $this->gallery()->cover($album)['width'] ?? null);
    }

    public function test_without_a_chosen_cover_the_first_picture_of_the_album_is_it(): void
    {
        $this->withoutDefer();
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['sort' => 1, 'video_file' => '/storage/gallery/film.mp4']);
        $this->item($album, ['sort' => 3, 'image' => $this->picture('gallery/second.jpg', 200, 100)]);
        $this->item($album, ['sort' => 2, 'image' => $this->picture('gallery/first.jpg', 300, 100)]);

        $cover = $this->gallery()->cover($album->refresh());

        $this->assertSame($this->url('/storage/gallery/first.jpg'), $cover['full'] ?? null);
        $this->assertSame(300, $cover['width'] ?? null);
    }

    public function test_an_album_without_pictures_has_no_cover(): void
    {
        $album = $this->album('Harbour', 'harbour');

        $this->assertNull($this->gallery()->cover($album));

        $this->item($album, ['video_file' => '/storage/gallery/film.mp4']);

        $this->assertNull($this->gallery()->cover($album->refresh()));
        $this->assertSame([], $this->gallery()->tiles($this->album('Empty', 'empty')));
    }

    public function test_the_files_of_the_package_are_found(): void
    {
        $this->assertFileExists(Gallery::resource('css/gallery.css'));
        $this->assertFileExists(Gallery::resource('js/gallery.js'));
    }
}
