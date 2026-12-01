<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Support\Sites;
use Atrium\Gallery\Builder\AlbumGalleryBlock;
use Atrium\Gallery\Site\Gallery;
use Atrium\Gallery\Tests\TestCase;
use Atrium\Theme\Builder\Blocks\GalleryBlock;
use Atrium\Theme\Builder\LayoutRenderer;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The "Gallery" block of the page builder, with an album or pictures of its
 * own.
 */
final class SiteBlockTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutDefer();
    }

    private function type(): AlbumGalleryBlock
    {
        $type = $this->app->make(BlockTypes::class)->get('gallery');
        $this->assertInstanceOf(AlbumGalleryBlock::class, $type);

        return $type;
    }

    /**
     * @param  array<int,array<string,mixed>>  $settings  a block for each
     */
    private function render(array $settings): string
    {
        $blocks = array_map(static fn (array $block, int $at): array => ['id' => "b{$at}", 'type' => 'gallery', 'settings' => $block], $settings, array_keys($settings));

        return $this->app->make(LayoutRenderer::class)->render([['id' => 's1', 'columns' => [['id' => 'c1', 'blocks' => $blocks]]]])->toHtml();
    }

    public function test_the_block_takes_the_place_of_the_themes_gallery(): void
    {
        $probe = new class extends BlockType
        {
            public function label(): string
            {
                return 'Probe';
            }

            public function view(): string
            {
                return 'probe';
            }
        };

        Hook::register(BlockTypes::REGISTRY, 'gallery', $probe, 30);
        $this->type();

        Hook::register(BlockTypes::REGISTRY, 'gallery', $probe, 31);
        $this->assertSame($probe, $this->app->make(BlockTypes::class)->get('gallery'));
    }

    public function test_the_editor_picks_an_album_or_gives_pictures(): void
    {
        $this->assertSame((new GalleryBlock)->label(), $this->type()->label());
        $this->assertSame([], $this->type()->translatable());

        $fields = array_map(static fn (Field $field): array => $field->toArray(), $this->type()->fields());

        $this->assertSame(['album', 'images'], array_column($fields, 'name'));
        $this->assertSame(['Album', __('atrium-theme::builder.fields.images')], array_column($fields, 'label'));
        $this->assertSame(['belongsTo', 'gallery'], array_column($fields, 'type'));
        $this->assertSame([false, false], array_map(static fn (array $field): bool => (bool) ($field['required'] ?? false), $fields));
        $this->assertSame(__('atrium-gallery::gallery.block.hint'), $fields[0]['hint']);
        $this->assertSame('/admin/site-builder/records?type=gallery&source=albums', $fields[0]['searchRoute']);
    }

    /**
     * @return array<string,array{array<string,mixed>}>
     */
    public static function ownPictures(): array
    {
        $images = ['/storage/pages/one.jpg', '/storage/pages/two.jpg'];

        return [
            'saved before the module' => [['images' => $images]],
            'no album chosen' => [['images' => $images, 'album' => null]],
            'the album cleared' => [['images' => $images, 'album' => '']],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('ownPictures')]
    public function test_a_block_with_pictures_of_its_own_is_drawn_as_it_always_was(array $settings): void
    {
        $this->assertSame((new GalleryBlock)->data($settings), $this->type()->data($settings));

        $html = $this->render([$settings]);

        $this->assertStringContainsString('<div class="gallery">', $html);
        $this->assertStringContainsString('<a href="'.$this->root().'/storage/pages/two.jpg">', $html);
        $this->assertStringNotContainsString('<ul class="atrium-gallery"', $html);
    }

    public function test_a_block_with_neither_is_not_drawn(): void
    {
        $this->assertNull($this->type()->data([]));
        $this->assertNull($this->type()->data(['album' => '', 'images' => []]));
        $this->assertStringNotContainsString('data-block-id', $this->render([[]]));
    }

    /**
     * @return array<string,array{bool}>
     */
    public static function writtenAs(): array
    {
        return ['a number' => [false], 'digits' => [true]];
    }

    #[DataProvider('writtenAs')]
    public function test_a_block_shows_the_album_chosen_instead_of_other_pictures(bool $asText): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 700, 350), 'caption' => ['en' => 'A boat']]);
        $settings = ['album' => $asText ? (string) $album->id : $album->id, 'images' => ['/storage/pages/one.jpg']];

        $data = $this->type()->data($settings);

        $this->assertSame(['tiles'], array_keys((array) $data));
        $this->assertSame(['A boat'], array_column($data['tiles'] ?? [], 'caption'));

        $html = $this->render([$settings]);

        $this->assertStringContainsString('<ul class="atrium-gallery" data-atrium-gallery>', $html);
        $this->assertStringContainsString('data-caption="A boat"', $html);
        $this->assertStringContainsString('<template id="atrium-gallery-viewer">', $html);
        $this->assertStringNotContainsString('pages/one.jpg', $html);
    }

    public function test_the_styles_the_script_and_the_viewer_come_once_for_all_blocks(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 700, 350)]);

        $this->assertSame([Gallery::resource('css/gallery.css')], $this->type()->styles());
        $this->assertSame([Gallery::resource('js/gallery.js')], $this->type()->scripts());

        $html = $this->render([['album' => $album->id], ['album' => $album->id]]);

        $this->assertSame(2, substr_count($html, 'data-atrium-gallery>'));
        $this->assertSame(1, substr_count($html, '<template id="atrium-gallery-viewer">'));
        $this->assertSame(1, substr_count($html, (string) file_get_contents(Gallery::resource('css/gallery.css'))));
        $this->assertSame(1, substr_count($html, (string) file_get_contents(Gallery::resource('js/gallery.js'))));
    }

    /**
     * @return array<string,array{string}>
     */
    public static function notShown(): array
    {
        return [
            'switched off' => ['off'],
            'of another site' => ['other'],
            'in the trash' => ['trashed'],
            'empty' => ['empty'],
            'gone' => ['gone'],
        ];
    }

    #[DataProvider('notShown')]
    public function test_a_block_with_an_album_there_is_nothing_to_show_of_is_not_drawn(string $case): void
    {
        [, $second] = $this->twoSites();
        $attributes = match ($case) {
            'off' => ['active' => false],
            'other' => ['site_id' => $second->id],
            default => [],
        };
        $album = $this->album('Harbour', 'harbour', $attributes);

        if ($case !== 'empty') {
            $this->item($album, ['image' => $this->picture('gallery/boat.jpg', 200, 100)]);
        }

        if ($case === 'trashed') {
            $this->actingAs($this->admin(), 'admin')->delete('/admin/gallery_albums/'.$album->id)->assertRedirect();
        }

        $id = $case === 'gone' ? $album->id + 1 : $album->id;
        // A request has said which site it is about before it draws a page.
        app(Sites::class)->setCurrent(app(Sites::class)->default());

        // Pictures of its own do not stand in for an album that was chosen.
        $this->assertNull($this->type()->data(['album' => $id, 'images' => ['/storage/pages/one.jpg']]));
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function noIds(): array
    {
        return [
            'a word' => ['harbour'],
            'digits and a word' => ['1 harbour'],
            'negative' => ['-1'],
            'a fraction' => ['1.0'],
            'a float' => [1.0],
            'true' => [true],
            'false' => [false],
            'a list' => [[1]],
        ];
    }

    #[DataProvider('noIds')]
    public function test_a_setting_that_is_no_id_shows_nothing(mixed $album): void
    {
        $first = $this->album('Harbour', 'harbour', ['id' => 1]);
        $this->item($first, ['image' => $this->picture('gallery/boat.jpg', 200, 100)]);

        $this->assertNull($this->type()->data(['album' => $album]));
    }

    public function test_the_block_accepts_an_album_that_exists_and_no_other(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $rules = $this->type()->fields()[0]->getValidationRules();
        $accepts = static fn (mixed $value): bool => Validator::make(['album' => $value], ['album' => $rules])->passes();

        $this->assertTrue($accepts($album->id));
        $this->assertTrue($accepts(null));
        $this->assertFalse($accepts($album->id + 1));
    }

    public function test_the_editor_finds_albums_of_the_site_by_name(): void
    {
        [, $second] = $this->twoSites();
        $harbour = $this->album('Harbour', 'harbour');
        $this->album('Mountains', 'mountains');
        $this->album('Harbour of another site', 'theirs', ['site_id' => $second->id]);

        $this->actingAs($this->editor(['gallery_albums.view']), 'admin')
            ->getJson('/admin/site-builder/records?type=gallery&source=albums&q=harb')
            ->assertOk()
            ->assertExactJson(['data' => [['value' => $harbour->id, 'label' => 'Harbour']], 'more' => false]);
    }

    public function test_the_editor_pages_through_the_albums(): void
    {
        for ($number = 1; $number <= 60; $number++) {
            $this->album("Album {$number}", "album-{$number}");
        }

        $first = $this->type()->searchRecords('albums', '', 1);
        $this->assertNull($first, 'Nobody is signed in.');

        $this->actingAs($this->admin(), 'admin');
        $first = $this->type()->searchRecords('albums', '', 1);
        $second = $this->type()->searchRecords('albums', '', 2);

        $this->assertTrue($first['more'] ?? null);
        $this->assertNotEmpty($second['data'] ?? []);
        $this->assertNotSame($first['data'][0]['value'] ?? null, $second['data'][0]['value'] ?? null);
    }

    /**
     * @return array<string,array{array<int,string>,string}>
     */
    public static function refusedSearches(): array
    {
        return [
            'without the permission to see albums' => [['gallery_albums.create', 'gallery_albums.update'], 'albums'],
            'another source' => [['gallery_albums.view'], 'items'],
            'no source' => [['gallery_albums.view'], ''],
        ];
    }

    /**
     * @param  array<int,string>  $permissions
     */
    #[DataProvider('refusedSearches')]
    public function test_albums_are_not_listed_to_others(array $permissions, string $source): void
    {
        $this->album('Harbour', 'harbour');

        $this->actingAs($this->editor($permissions), 'admin')
            ->getJson("/admin/site-builder/records?type=gallery&source={$source}")
            ->assertNotFound();
    }

    public function test_a_guest_cannot_search_albums(): void
    {
        $this->getJson('/admin/site-builder/records?type=gallery&source=albums')->assertUnauthorized();
    }
}
