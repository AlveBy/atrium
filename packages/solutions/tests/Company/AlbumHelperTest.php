<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Solutions\Solution;
use Atrium\Solutions\Tests\CompanyTestCase;
use Atrium\Solutions\Tests\Support\ProbeSeeder;
use Illuminate\Support\Facades\Storage;

/**
 * An album of the gallery as a solution seeder writes it: its texts, its
 * cover and its photos in order, with their captions.
 */
final class AlbumHelperTest extends CompanyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function probe(): ProbeSeeder
    {
        return (new ProbeSeeder)->forSolution(new Solution(name: 'probe', path: sys_get_temp_dir(), label: ['en' => 'Probe']), 'en')->setContainer($this->app);
    }

    public function test_an_album_has_its_texts_its_cover_and_its_photos_with_captions_in_order(): void
    {
        $album = $this->probe()->invoke(
            'album',
            'library',
            ['en' => ['Library', 'A reading room.'], 'de' => ['Bibliothek', 'Ein Lesesaal.']],
            ['library-1.svg', 'library-2.svg'],
            ['en' => ['Outside', 'Inside'], 'de' => ['Außen']],
            30,
        );

        $this->assertInstanceOf(Album::class, $album);
        $album = Album::query()->findOrFail($album->getKey());
        $this->assertTrue($album->active);
        $this->assertSame(30, $album->sort);
        $this->assertSame('demo/library-1.svg', $album->picture);
        $this->assertEquals(['en' => 'Library', 'de' => 'Bibliothek'], $album->getTranslations('name'));
        $this->assertEquals(['en' => 'library', 'de' => 'library'], $album->getTranslations('code'));
        $this->assertEquals(['en' => '<p>A reading room.</p>', 'de' => '<p>Ein Lesesaal.</p>'], $album->getTranslations('description'));

        $items = Item::query()->where('album_id', $album->getKey())->orderBy('sort')->get();
        $this->assertSame(['demo/library-1.svg', 'demo/library-2.svg'], $items->pluck('image')->all());
        $this->assertSame([10, 20], $items->pluck('sort')->all());
        $this->assertEquals(['en' => 'Outside', 'de' => 'Außen'], $items[0]->getTranslations('caption'));
        $this->assertEquals(['en' => 'Inside'], $items[1]->getTranslations('caption'));
    }

    public function test_an_album_without_photos_or_a_sort_has_no_cover_and_goes_to_the_middle(): void
    {
        $album = $this->probe()->invoke('album', 'empty', ['en' => ['Empty', 'Nothing yet.']], []);

        $this->assertNull($album->picture);
        $this->assertSame(500, $album->sort);
        $this->assertSame(0, Item::query()->count());
    }

    public function test_one_photo_is_the_cover(): void
    {
        $album = $this->probe()->invoke('album', 'single', ['en' => ['Single', 'One photo.']], ['single-1.svg']);

        $this->assertSame('demo/single-1.svg', $album->picture);
    }

    public function test_without_the_gallery_no_album_is_written(): void
    {
        config(['atrium.modules' => self::MODULES]);

        $this->assertNull($this->probe()->invoke('album', 'library', ['en' => ['Library', 'A room.']], ['library-1.svg']));
        $this->assertSame(0, Album::query()->withoutGlobalScopes()->count());
    }
}
