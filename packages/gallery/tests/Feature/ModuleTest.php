<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\GalleryServiceProvider;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;

/**
 * What the package says about itself: its settings, the views the theme draws
 * with and the files it lets an application publish.
 */
final class ModuleTest extends TestCase
{
    /**
     * @return array<string,array{string,string,string}>
     */
    public static function published(): array
    {
        return [
            'settings' => ['atrium-gallery-config', 'config/atrium-gallery.php', 'config'],
            'views' => ['atrium-gallery-views', 'resources/views', 'views'],
            'texts' => ['atrium-gallery-lang', 'lang', 'lang'],
        ];
    }

    #[DataProvider('published')]
    public function test_the_settings_views_and_texts_can_be_published(string $tag, string $from, string $kind): void
    {
        $paths = ServiceProvider::pathsToPublish(GalleryServiceProvider::class, $tag);
        $target = match ($kind) {
            'config' => config_path('atrium-gallery.php'),
            'views' => resource_path('views/vendor/atrium-gallery'),
            default => lang_path('vendor/atrium-gallery'),
        };

        $this->assertSame([realpath(__DIR__.'/../../'.$from)], array_map('realpath', array_keys($paths)));
        $this->assertSame([$target], array_values($paths));
    }

    public function test_a_video_may_weigh_a_hundred_megabytes_unless_set_otherwise(): void
    {
        $this->assertSame(102400, config('atrium-gallery.video_max_size'));
    }

    public function test_the_theme_draws_the_list_and_an_album_with_the_views_of_the_module(): void
    {
        $this->assertSame('atrium-gallery::index', Album::themeView('index'));
        $this->assertSame('atrium-gallery::album', Album::themeView('page'));
        $this->assertNull(Album::themeView('section'));
        $this->assertNull(Album::themeView('anything else'));
    }

    public function test_the_module_names_itself(): void
    {
        $this->assertSame('Albums', Album::getAdminLabel());
        $this->assertSame('Gallery', Album::getPublicLabel());
        $this->assertSame('Add an album', Album::getAdminCreateLabel());
        $this->assertSame('gallery_albums', Album::getAdminRoutePrefix());
        $this->assertSame(['sort', 'asc'], [Album::getDefaultSortColumn(), Album::getDefaultSortDirection()]);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function open(): array
    {
        return ['the title of the list' => ['getPublicLabel'], 'the views' => ['themeView'], 'the tabs' => ['getAdminTabs']];
    }

    // Eloquent forwards a call it cannot reach, so only reflection can tell.
    #[DataProvider('open')]
    public function test_the_panel_and_the_theme_may_call_what_they_ask_the_album(string $method): void
    {
        $this->assertTrue((new ReflectionMethod(Album::class, $method))->isPublic());
    }

    public function test_an_album_is_edited_in_three_tabs(): void
    {
        $this->assertSame(['params', 'items', 'seo'], array_column(Album::getAdminTabs(), 'name'));
    }

    public function test_the_upload_of_videos_lives_under_the_panels_address(): void
    {
        $this->assertSame($this->root().'/admin/gallery/video', route('admin.gallery.video'));
    }

    public function test_an_album_is_active_by_default_in_the_database_and_as_a_flag(): void
    {
        $album = $this->album('Harbour', 'harbour')->fresh();

        $this->assertTrue($album?->active);
        $this->assertSame(500, $album->sort);
        $this->assertFalse($this->album('Off', 'off', ['active' => false])->fresh()?->active);
    }

    public function test_an_album_knows_its_items_in_their_order(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $last = $this->item($album, ['sort' => 2, 'video_file' => '/storage/gallery/b.mp4']);
        $first = $this->item($album, ['sort' => 1, 'video_file' => '/storage/gallery/a.mp4']);
        $tied = $this->item($album, ['sort' => 2, 'video_file' => '/storage/gallery/c.mp4']);
        $this->item($this->album('Other', 'other'), ['video_file' => '/storage/gallery/d.mp4']);

        $this->assertSame([$first->id, $last->id, $tied->id], $album->items()->pluck('id')->all());
        $this->assertSame([$album->id, 2], [$tied->fresh()?->album_id, $tied->fresh()?->sort]);
    }

    public function test_an_album_shares_its_first_picture_when_it_has_no_other(): void
    {
        $album = $this->album('Harbour', 'harbour');

        $this->assertNull($album->getOgImage());

        $this->item($album, ['sort' => 1, 'video_file' => '/storage/gallery/film.mp4']);
        $this->item($album, ['sort' => 3, 'image' => '/storage/gallery/second.jpg']);
        $this->item($album, ['sort' => 2, 'image' => '/storage/gallery/first.jpg']);

        $this->assertSame($this->root().'/storage/gallery/first.jpg', $album->getOgImage());
    }
}
