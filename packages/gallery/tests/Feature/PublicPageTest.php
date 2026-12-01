<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Models\Language;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Site\Gallery;
use Atrium\Gallery\Tests\TestCase;
use Atrium\Gallery\View\AlbumComposer;
use Atrium\Gallery\View\IndexComposer;
use Atrium\Theme\Pages;
use Atrium\Theme\RecordView;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The list of albums at /gallery and an album's own page.
 */
final class PublicPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Copies are made at once, as they are after a request.
        $this->withoutDefer();
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function jsonLd(string $content): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $content, $found);

        return array_map(static fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $found[1]);
    }

    /**
     * @return array<string,mixed>|null
     */
    private function schema(string $content, string $type): ?array
    {
        return array_values(array_filter($this->jsonLd($content), static fn (array $data): bool => ($data['@type'] ?? null) === $type))[0] ?? null;
    }

    private function url(string $path): string
    {
        return $this->root().$path;
    }

    public function test_the_gallery_lists_the_active_albums_in_order(): void
    {
        $second = $this->album('Seaside', 'seaside', ['sort' => 200]);
        $first = $this->album('Mountains', 'mountains', ['sort' => 100, 'picture' => $this->picture('gallery/cover.jpg', 900, 600)]);
        $this->item($first, ['image' => $this->picture('gallery/peak.jpg', 400, 200)]);
        $this->item($second, ['sort' => 1, 'video_file' => '/storage/gallery/film.mp4']);
        $this->item($second, ['sort' => 2, 'image' => $this->picture('gallery/wave.jpg', 700, 350)]);
        $this->album('Hidden', 'hidden', ['active' => false]);

        $response = $this->get('/gallery')
            ->assertOk()
            ->assertSee('<h1>Gallery</h1>', false)
            ->assertSee('<meta property="og:title" content="Gallery">', false)
            ->assertSeeInOrder([
                'href="'.$this->url('/gallery/mountains').'" dusk="gallery-album-1"', 'Mountains', 'Photos and videos: 1',
                'href="'.$this->url('/gallery/seaside').'" dusk="gallery-album-2"', 'Seaside', 'Photos and videos: 2',
            ], false)
            ->assertDontSee('Hidden')
            ->assertDontSee('peak.jpg')
            ->assertDontSee('class="atrium-gallery-blank"', false)
            ->assertDontSee('class="pagination"', false)
            ->assertDontSee(__('atrium-theme::theme.empty'))
            ->assertSee(file_get_contents(Gallery::resource('css/gallery.css')), false);

        $content = (string) $response->getContent();
        $this->assertStringContainsString('<img src="'.$this->url('/storage/gallery/copies/640/gallery/cover.jpg.webp').'"', $content);
        $this->assertStringContainsString(
            'srcset="'.$this->url('/storage/gallery/copies/320/gallery/cover.jpg.webp').' 320w, '.$this->url('/storage/gallery/copies/640/gallery/cover.jpg.webp').' 640w, '.$this->url('/storage/gallery/cover.jpg').' 900w" sizes="(min-width: 72rem) 23rem, (min-width: 40rem) 33vw, 100vw"',
            $content,
        );
        $this->assertStringContainsString('width="900" height="600"', $content);
        // The album without a cover shows its first picture.
        $this->assertStringContainsString('<img src="'.$this->url('/storage/gallery/copies/640/gallery/wave.jpg.webp').'"', $content);
        $this->assertSame(2, substr_count($content, 'alt="" loading="lazy" decoding="async">'));

        $this->assertSame([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Mountains', 'url' => $this->url('/gallery/mountains')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Seaside', 'url' => $this->url('/gallery/seaside')],
            ],
        ], $this->schema($content, 'ItemList'));
    }

    public function test_an_album_without_pictures_has_an_empty_cover(): void
    {
        $this->album('Empty', 'empty');

        $content = (string) $this->get('/gallery')->assertOk()->assertSee('Photos and videos: 0')->getContent();

        $this->assertStringContainsString('<span class="atrium-gallery-blank" aria-hidden="true"></span>', $content);
        $this->assertStringNotContainsString('<img', $content);
    }

    public function test_a_cover_nothing_is_known_of_has_neither_widths_nor_size(): void
    {
        $this->album('Old', 'old', ['picture' => '/upload/old.jpg']);

        $content = (string) $this->get('/gallery')->assertOk()->getContent();

        preg_match('#<img[^>]+old\.jpg[^>]+>#', $content, $found);
        $this->assertNotEmpty($found);
        $this->assertStringNotContainsString('srcset', $found[0]);
        $this->assertStringNotContainsString('width=', $found[0]);
        $this->assertStringContainsString('loading="lazy"', $found[0]);
    }

    public function test_a_long_gallery_is_split_into_pages(): void
    {
        config()->set('atrium-theme.per_page', 2);

        foreach (['one' => 1, 'two' => 2, 'three' => 3] as $code => $sort) {
            $this->album(ucfirst($code), $code, ['sort' => $sort]);
        }

        $first = (string) $this->get('/gallery')->assertOk()->assertSee('class="pagination"', false)->assertDontSee('Three')->getContent();
        $this->assertSame(['One', 'Two'], array_column($this->schema($first, 'ItemList')['itemListElement'] ?? [], 'name'));

        $second = (string) $this->get('/gallery?page=2')->assertOk()->assertSee('Three')->assertDontSee('/gallery/one"', false)->getContent();
        $this->assertSame([['@type' => 'ListItem', 'position' => 1, 'name' => 'Three', 'url' => $this->url('/gallery/three')]], $this->schema($second, 'ItemList')['itemListElement'] ?? null);
    }

    public function test_an_empty_gallery_says_so(): void
    {
        $response = $this->get('/gallery')
            ->assertOk()
            ->assertSee(__('atrium-theme::theme.empty'))
            ->assertDontSee('class="atrium-albums"', false);

        $this->assertNull($this->schema((string) $response->getContent(), 'ItemList'));
    }

    public function test_an_album_page_shows_its_photos_and_videos(): void
    {
        Carbon::setTestNow('2026-03-05 12:00:00');
        $album = $this->album('Harbour', 'harbour', ['description' => ['en' => '<p>Boats at the quay.</p>']]);
        $this->item($album, ['sort' => 1, 'image' => $this->picture('gallery/boat.jpg', 2000, 1000), 'caption' => ['en' => 'A red boat']]);
        $this->item($album, ['sort' => 2, 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'image' => $this->picture('gallery/poster.jpg', 400, 200)]);
        $this->item($album, ['sort' => 3, 'video_file' => '/storage/gallery/film.mp4']);

        $response = $this->get('/gallery/harbour')
            ->assertOk()
            ->assertSee('<h1>Harbour</h1>', false)
            ->assertSee('<p>Boats at the quay.</p>', false)
            ->assertSee('<meta name="description" content="Boats at the quay.">', false)
            ->assertSee('<meta property="og:image" content="'.$this->url('/storage/gallery/boat.jpg').'">', false)
            ->assertSeeInOrder(['dusk="gallery-tile-1"', 'dusk="gallery-tile-2"', 'dusk="gallery-tile-3"', '<template id="atrium-gallery-viewer">'], false)
            ->assertDontSee(__('atrium-theme::theme.empty'))
            ->assertSee(file_get_contents(Gallery::resource('css/gallery.css')), false)
            ->assertSee(file_get_contents(Gallery::resource('js/gallery.js')), false);

        $content = (string) $response->getContent();
        $this->assertSame(1, substr_count($content, '<template id="atrium-gallery-viewer">'));
        preg_match_all('#<a href="[^"]*" data-kind[^>]*>.*?</a>#s', $content, $found);
        [$photo, $linked, $file] = $found[0];
        $copy = fn (int $width, string $name): string => $this->url("/storage/gallery/copies/{$width}/gallery/{$name}.webp");

        $this->assertStringContainsString('href="'.$copy(1920, 'boat.jpg').'"', $photo);
        $this->assertStringContainsString('data-kind="photo" data-alt="A red boat"', $photo);
        $this->assertStringContainsString('data-caption="A red boat"', $photo);
        $this->assertStringContainsString('data-srcset="'.$copy(320, 'boat.jpg').' 320w, '.$copy(640, 'boat.jpg').' 640w, '.$copy(1280, 'boat.jpg').' 1280w, '.$copy(1920, 'boat.jpg').' 1920w"', $photo);
        $this->assertStringContainsString('<img src="'.$copy(640, 'boat.jpg').'"', $photo);
        $this->assertStringContainsString('srcset="'.$copy(320, 'boat.jpg').' 320w, '.$copy(640, 'boat.jpg').' 640w, '.$copy(1280, 'boat.jpg').' 1280w" sizes="(min-width: 72rem) 17rem, (min-width: 40rem) 25vw, 100vw"', $photo);
        $this->assertStringContainsString('width="2000" height="1000"', $photo);
        $this->assertStringContainsString('alt="A red boat" loading="lazy" decoding="async">', $photo);
        $this->assertStringNotContainsString('data-embed', $photo);
        $this->assertStringNotContainsString('data-video', $photo);
        $this->assertStringNotContainsString('atrium-gallery-badge', $photo);

        $this->assertStringContainsString('href="https://www.youtube.com/watch?v=aqz-KE-bpKQ"', $linked);
        $this->assertStringContainsString('data-kind="embed" data-alt="Harbour — video 2"', $linked);
        $this->assertStringContainsString('data-embed="https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ?autoplay=1&amp;rel=0&amp;playsinline=1"', $linked);
        $this->assertStringContainsString('alt="Harbour — video 2"', $linked);
        $this->assertStringContainsString('<span class="atrium-gallery-badge"><span aria-hidden="true">▶</span> Video</span>', $linked);
        $this->assertStringNotContainsString('data-caption', $linked);
        // Its picture is a preview, not what the viewer opens.
        $this->assertStringNotContainsString('data-srcset', $linked);
        $this->assertStringNotContainsString('data-video', $linked);

        $this->assertStringContainsString('href="'.$this->url('/storage/gallery/film.mp4').'"', $file);
        $this->assertStringContainsString('data-video="'.$this->url('/storage/gallery/film.mp4').'"', $file);
        $this->assertStringContainsString('<span class="atrium-gallery-blank">Harbour — video 3</span>', $file);
        $this->assertStringContainsString('atrium-gallery-badge', $file);
        $this->assertStringNotContainsString('data-poster', $file);
        $this->assertStringNotContainsString('<img', $file);

        $this->assertSame([
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => 'Harbour',
            'description' => 'Boats at the quay.',
            'url' => $this->url('/gallery/harbour'),
            'associatedMedia' => [
                ['@type' => 'ImageObject', 'name' => 'A red boat', 'contentUrl' => $copy(1920, 'boat.jpg'), 'thumbnailUrl' => $copy(640, 'boat.jpg'), 'caption' => 'A red boat'],
                ['@type' => 'VideoObject', 'name' => 'Harbour — video 2', 'thumbnailUrl' => $this->url('/storage/gallery/poster.jpg'), 'uploadDate' => '2026-03-05T12:00:00+00:00', 'embedUrl' => 'https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ?autoplay=1&rel=0&playsinline=1'],
                ['@type' => 'VideoObject', 'name' => 'Harbour — video 3', 'uploadDate' => '2026-03-05T12:00:00+00:00', 'contentUrl' => $this->url('/storage/gallery/film.mp4')],
            ],
        ], $this->schema($content, 'ImageGallery'));
    }

    public function test_a_video_file_with_a_preview_shows_it_before_playing(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['video_file' => '/storage/gallery/film.mp4', 'image' => $this->picture('gallery/poster.jpg', 900, 450)]);

        $this->get('/gallery/harbour')
            ->assertOk()
            ->assertSee('data-poster="'.$this->url('/storage/gallery/poster.jpg').'"', false);
    }

    public function test_a_small_photo_is_opened_as_it_is(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => '/upload/old.jpg']);

        $content = (string) $this->get('/gallery/harbour')->assertOk()->getContent();

        preg_match('#<a href="[^"]*" data-kind[^>]*>.*?</a>#s', $content, $found);
        $this->assertStringContainsString('<img src="'.$this->url('/upload/old.jpg').'"', $found[0] ?? '');
        $this->assertStringNotContainsString('srcset', $found[0]);
        $this->assertStringNotContainsString('width=', $found[0]);
    }

    public function test_a_photo_without_a_caption_is_described_without_one(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => '/upload/old.jpg']);

        $schema = $this->schema((string) $this->get('/gallery/harbour')->getContent(), 'ImageGallery');

        $this->assertSame([[
            '@type' => 'ImageObject',
            'name' => 'Harbour — photo 1',
            'contentUrl' => $this->url('/upload/old.jpg'),
            'thumbnailUrl' => $this->url('/upload/old.jpg'),
        ]], $schema['associatedMedia'] ?? null);
    }

    public function test_the_list_makes_cards_of_albums_only_and_loads_one_picture_of_each(): void
    {
        $pages = app(Pages::class);
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['sort' => 1, 'image' => '/upload/first.jpg']);
        $this->item($album, ['sort' => 2, 'image' => '/upload/second.jpg']);
        $item = $this->item($album, ['sort' => 3, 'video_file' => '/storage/gallery/film.mp4']);
        $view = view('atrium-gallery::index', ['records' => new Paginator([
            new RecordView($item, $pages),
            (object) ['record' => $album],
            new RecordView($album, $pages),
        ], 10)]);

        app(IndexComposer::class)->compose($view);

        $this->assertSame([['Harbour', 3]], array_map(
            static fn (array $card): array => [$card['title'], $card['count']],
            $view->getData()['albums'],
        ));
        $this->assertSame(['/upload/first.jpg'], $album->items->pluck('image')->all());
    }

    public function test_an_empty_album_has_a_page_that_says_so(): void
    {
        $this->album('Harbour', 'harbour');

        $response = $this->get('/gallery/harbour')
            ->assertOk()
            ->assertSee(__('atrium-theme::theme.empty'))
            ->assertDontSee('atrium-gallery-viewer', false)
            ->assertDontSee('data-atrium-gallery', false)
            ->assertDontSee('<meta property="og:image"', false)
            ->assertDontSee('<div class="content">', false);

        // Neither a description nor media: the empty entries are left out.
        $this->assertSame(
            ['@context' => 'https://schema.org', '@type' => 'ImageGallery', 'name' => 'Harbour', 'url' => $this->url('/gallery/harbour')],
            $this->schema((string) $response->getContent(), 'ImageGallery'),
        );
    }

    public function test_the_shared_picture_is_the_one_of_the_seo_tab_else_the_cover(): void
    {
        $album = $this->album('Harbour', 'harbour', ['picture' => $this->picture('gallery/cover.jpg', 200, 100)]);
        $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 200, 100)]);

        $this->get('/gallery/harbour')->assertSee('<meta property="og:image" content="'.$this->url('/storage/gallery/cover.jpg').'">', false);

        $album->seoMeta()->create(['og_image' => '/storage/gallery/share.jpg', 'title' => 'Harbour in pictures']);

        $this->get('/gallery/harbour')
            ->assertSee('<meta property="og:image" content="'.$this->url('/storage/gallery/share.jpg').'">', false)
            ->assertSee('<meta property="og:title" content="Harbour in pictures">', false);
    }

    public function test_what_the_editor_writes_cannot_run_on_the_page(): void
    {
        $attack = '"><script>alert(1)</script>';
        $album = $this->album('</script><script>alert(2)</script>', 'harbour');
        $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 200, 100), 'caption' => ['en' => $attack]]);

        foreach (['/gallery/harbour', '/gallery'] as $path) {
            $content = (string) $this->get($path)->assertOk()->getContent();

            $this->assertStringNotContainsString('<script>alert', $content, $path);
        }

        $schema = $this->schema((string) $this->get('/gallery/harbour')->getContent(), 'ImageGallery');
        $this->assertSame($attack, $schema['associatedMedia'][0]['name'] ?? null);
        $this->assertSame('</script><script>alert(2)</script>', $schema['name'] ?? null);
    }

    public function test_an_album_that_is_not_shown_has_no_page(): void
    {
        [, $second] = $this->twoSites();
        $this->album('Off', 'off', ['active' => false]);
        $this->album('Hafen', 'hafen', ['site_id' => $second->id]);
        $trashed = $this->album('Gone', 'gone');
        $this->actingAs($this->admin(), 'admin')->delete('/admin/gallery_albums/'.$trashed->id)->assertRedirect();

        foreach (['off', 'hafen', 'gone', 'never'] as $code) {
            $this->get('/gallery/'.$code)->assertNotFound();
        }

        $this->get('/gallery')->assertOk()->assertDontSee('Hafen')->assertDontSee('Gone')->assertSee(__('atrium-theme::theme.empty'));
    }

    public function test_each_site_has_its_own_gallery(): void
    {
        [, $second] = $this->twoSites();
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        $this->album('Harbour', 'harbour');
        Album::query()->create(['site_id' => $second->id, 'name' => ['en' => 'Port', 'de' => 'Hafen'], 'code' => ['en' => 'port', 'de' => 'hafen']]);

        $this->get('http://example.de/gallery')->assertOk()->assertSee('Hafen')->assertDontSee('Harbour');
        $this->get('http://example.de/gallery/hafen')->assertOk()->assertSee('<h1>Hafen</h1>', false);
        $this->get('http://example.de/gallery/harbour')->assertNotFound();
    }

    public function test_an_album_is_read_in_every_language_of_the_site(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        $album = Album::query()->create(['name' => ['en' => 'Harbour', 'de' => 'Hafen'], 'code' => ['en' => 'harbour', 'de' => 'hafen']]);
        $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 200, 100), 'caption' => ['en' => 'A boat', 'de' => 'Ein Boot']]);

        $this->get('/de/gallery')->assertOk()->assertSee('Hafen')->assertSee(__('atrium-gallery::gallery.site.title', [], 'de'));
        $this->get('/de/gallery/hafen')->assertOk()->assertSee('<h1>Hafen</h1>', false)->assertSee('data-caption="Ein Boot"', false)->assertDontSee('A boat');
    }

    public function test_other_packages_add_their_part_under_an_album(): void
    {
        View::addNamespace('gallery-test', __DIR__.'/../Fixtures');
        config()->set('atrium-theme.record_views', ['gallery-test::under']);
        $album = $this->album('Harbour', 'harbour');

        $this->get('/gallery/harbour')->assertOk()->assertSee('<p id="under">'.$album->id.' Harbour</p>', false);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function noAlbumPages(): array
    {
        return ['no page' => ['nothing'], 'the record itself' => ['record'], 'a page of another record' => ['other']];
    }

    #[DataProvider('noAlbumPages')]
    public function test_a_page_that_is_not_an_albums_gets_nothing_added(string $case): void
    {
        $album = $this->album('Harbour', 'harbour');
        $item = $this->item($album, ['video_file' => '/storage/gallery/film.mp4']);
        $data = match ($case) {
            'record' => ['page' => $album],
            'other' => ['page' => new RecordView($item, app(Pages::class))],
            default => [],
        };
        $view = view('atrium-gallery::album', $data);

        app(AlbumComposer::class)->compose($view);

        $this->assertSame($data, $view->getData());
    }

    public function test_the_list_is_drawn_without_a_list_of_records(): void
    {
        $html = view('atrium-gallery::index', ['title' => 'Gallery', 'text' => '<p>Our work.</p>', 'records' => null, 'canonical' => null, 'breadcrumbs' => [], 'alternates' => [], 'switch' => []])->render();

        $this->assertStringContainsString('<p>Our work.</p>', $html);
        $this->assertStringContainsString(__('atrium-theme::theme.empty'), $html);
    }
}
