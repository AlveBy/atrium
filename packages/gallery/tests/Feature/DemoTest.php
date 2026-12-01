<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Support\Sites;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * The demo albums of `atrium:install --demo`.
 */
final class DemoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutDefer();
        Http::fake();
    }

    private function seedDemo(): bool
    {
        $modules = app(Modules::class);
        $module = $modules->find('alveby/atrium-gallery');
        $this->assertNotNull($module);

        return $modules->seedDemo($module);
    }

    public function test_the_demo_fills_the_gallery_once(): void
    {
        $this->assertTrue($this->seedDemo());
        $this->assertSame(3, Album::query()->count());
        $this->assertSame(8, Item::query()->count());

        $this->assertFalse($this->seedDemo());
        $this->assertSame(3, Album::query()->count());
        $this->assertSame(8, Item::query()->count());
    }

    public function test_the_demo_keeps_the_order_the_site_and_the_languages(): void
    {
        $this->seedDemo();

        $albums = Album::query()->orderBy('sort')->get();
        $this->assertSame([100, 200, 300], $albums->pluck('sort')->all());
        $this->assertSame(['Mountains', 'By the sea', 'Open films'], $albums->map(fn (Album $album): string => $album->getTranslation('name', 'en'))->all());
        $this->assertSame([4, 3, 1], $albums->map(fn (Album $album): int => $album->items()->count())->all());
        $this->assertSame([1, 2, 3, 4], $albums[0]->items()->pluck('sort')->all());
        $this->assertSame(
            ['demo/gallery-dawn.svg', 'demo/gallery-noon.svg', 'demo/gallery-forest.svg', 'demo/gallery-dusk.svg'],
            $albums[0]->items()->pluck('image')->all(),
        );

        $default = app(Sites::class)->default()->id;

        foreach ($albums as $album) {
            $this->assertSame($default, $album->site_id);
            $this->assertTrue($album->active);

            foreach (['en', 'de', 'ru'] as $language) {
                $this->assertNotSame('', trim((string) $album->getTranslation('name', $language, false)), $language);
                $this->assertMatchesRegularExpression('#^<p>[^<]+</p>$#u', (string) $album->getTranslation('description', $language, false), $language);
                $this->assertSame($album->getTranslation('code', 'en'), $album->getTranslation('code', $language, false), $language);
            }
        }

        foreach (Item::query()->get() as $item) {
            Storage::disk('public')->assertExists((string) $item->image);

            foreach (['en', 'de', 'ru'] as $language) {
                $this->assertNotSame('', trim((string) $item->getTranslation('caption', $language, false)), $language);
            }
        }

        $this->assertNotSame($albums[0]->getTranslation('name', 'en'), $albums[0]->getTranslation('name', 'ru'));
        Http::assertNothingSent();
    }

    public function test_the_film_is_a_link_whose_author_is_named(): void
    {
        $this->seedDemo();

        $films = Item::query()->whereNotNull('video_url')->get();

        $this->assertCount(1, $films);
        $this->assertSame('https://www.youtube.com/watch?v=aqz-KE-bpKQ', $films[0]->video_url);
        $this->assertSame('demo/gallery-poster.svg', $films[0]->image);

        foreach (['en', 'de', 'ru'] as $language) {
            $this->assertSame('Big Buck Bunny, © 2008 Blender Foundation, CC BY 3.0', $films[0]->getTranslation('caption', $language, false));
        }
    }

    public function test_the_demo_goes_to_the_main_site_whichever_site_is_open(): void
    {
        [$main, $second] = $this->twoSites();
        app(Sites::class)->setCurrent($second);

        $this->seedDemo();

        $this->assertSame([$main->id], Album::query()->withoutGlobalScopes()->distinct()->pluck('site_id')->all());
    }

    public function test_the_installers_language_is_written_too(): void
    {
        app()->setLocale('fr');
        $this->seedDemo();

        $album = Album::query()->orderBy('sort')->firstOrFail();
        $french = require dirname(__DIR__, 2).'/resources/demo/fr/gallery.php';

        $this->assertSame($french['albums']['mountains']['name'], $album->getTranslation('name', 'fr', false));
        $this->assertSame('Mountains', $album->getTranslation('name', 'en', false));
        $this->assertSame($french['captions']['dawn'], $album->items()->first()?->getTranslation('caption', 'fr', false));
    }

    public function test_a_language_without_demo_texts_gets_the_english_ones(): void
    {
        app()->setLocale('sv');
        $this->seedDemo();

        $this->assertSame('Mountains', Album::query()->orderBy('sort')->firstOrFail()->getTranslation('name', 'sv', false));
    }

    public function test_the_demo_does_not_touch_a_gallery_that_has_content(): void
    {
        $this->album('Mine', 'mine');

        $this->assertFalse($this->seedDemo());
        $this->assertSame(1, Album::query()->count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_album_of_another_site_counts_as_content(): void
    {
        [, $second] = $this->twoSites();
        $this->album('Theirs', 'theirs', ['site_id' => $second->id]);
        app(Sites::class)->setCurrent(app(Sites::class)->default());

        $this->assertFalse($this->seedDemo());
        $this->assertSame(1, Album::query()->withoutGlobalScopes()->count());
    }

    public function test_the_demo_albums_are_on_the_site(): void
    {
        $this->seedDemo();

        $this->get('/gallery')
            ->assertOk()
            ->assertSeeInOrder(['Mountains', 'Photos and videos: 4', 'By the sea', 'Photos and videos: 3', 'Open films', 'Photos and videos: 1']);

        $this->get('/gallery/mountains')
            ->assertOk()
            ->assertSee('src="'.$this->root().'/storage/demo/gallery-dawn.svg"', false)
            ->assertSee('First light on the ridge');

        $this->get('/gallery/films')
            ->assertOk()
            ->assertSee('data-embed="https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ', false)
            ->assertSee('Blender Foundation');

        Language::query()->create(['code' => 'ru', 'name' => 'Русский']);
        $russian = require dirname(__DIR__, 2).'/resources/demo/ru/gallery.php';

        $this->get('/ru/gallery/mountains')->assertOk()->assertSee($russian['albums']['mountains']['name'])->assertSee($russian['captions']['dawn']);

        $this->actingAs($this->admin(), 'admin')->get('/admin/gallery_albums')->assertOk();
        Http::assertNothingSent();
    }
}
