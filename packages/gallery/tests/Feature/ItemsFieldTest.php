<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Api\ApiDocumentation;
use Atrium\Gallery\Fields\AlbumItemsField;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;

/**
 * The list of an album's photos and videos: what it accepts, and how it is
 * read and written.
 */
final class ItemsFieldTest extends TestCase
{
    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        $this->loadMigrationsFrom(dirname((string) (new ReflectionClass(Sanctum::class))->getFileName(), 2).'/database/migrations');
    }

    private function field(): AlbumItemsField
    {
        return AlbumItemsField::make('album_items');
    }

    private function refusal(mixed $value): ?string
    {
        return Validator::make(['album_items' => $value], ['album_items' => $this->field()->getValidationRules()])
            ->errors()
            ->first('album_items') ?: null;
    }

    /**
     * @return array<string,array{array<array-key,mixed>}>
     */
    public static function accepted(): array
    {
        $long = 'https://youtu.be/aqz-KE-bpKQ?x='.str_repeat('a', 2048 - 31);

        return [
            'a photo' => [['image' => '/storage/a.jpg']],
            'a photo with everything empty' => [['id' => null, 'image' => 'a.jpg', 'video_url' => null, 'video_file' => null, 'caption' => []]],
            'empty strings for no video' => [['image' => 'a.jpg', 'video_url' => '', 'video_file' => '  ']],
            'a saved item' => [['id' => 1, 'image' => 'a.jpg']],
            'an id as text' => [['id' => '7', 'image' => 'a.jpg']],
            'an address of 2048 characters' => [['image' => str_repeat('a', 2048)]],
            'a Cyrillic address of 2048 characters' => [['image' => str_repeat('я', 2048)]],
            'a link of 2048 characters' => [['video_url' => $long]],
            'a youtube video' => [['video_url' => 'https://youtu.be/aqz-KE-bpKQ']],
            'a link with spaces around' => [['video_url' => ' https://youtu.be/aqz-KE-bpKQ ']],
            'a vk video with a preview' => [['video_url' => 'https://vk.com/video-1_2', 'image' => 'p.jpg']],
            'an mp4 file' => [['video_file' => '/storage/gallery/film.mp4']],
            'a webm file in capitals' => [['video_file' => 'film.WEBM']],
            'a file with a version' => [['video_file' => 'https://files.example.com/film.mp4?v=2']],
            'a file with spaces around' => [['video_file' => ' film.mp4 ']],
            'captions' => [['image' => 'a.jpg', 'caption' => ['en' => 'A boat', 'ru' => 'Лодка', 'de' => null]]],
            'a caption of 1000 characters' => [['image' => 'a.jpg', 'caption' => ['ru' => str_repeat('я', 1000)]]],
        ];
    }

    /**
     * @param  array<array-key,mixed>  $item
     */
    #[DataProvider('accepted')]
    public function test_a_right_item_is_accepted(array $item): void
    {
        $this->assertNull($this->refusal([$item]));
    }

    /**
     * @return array<string,array{mixed,string}>
     */
    public static function refused(): array
    {
        return [
            'not an item' => ['a.jpg', 'item'],
            'an id of nothing' => [['id' => 0, 'image' => 'a.jpg'], 'item'],
            'a negative id' => [['id' => -3, 'image' => 'a.jpg'], 'item'],
            'an id that is no number' => [['id' => 'first', 'image' => 'a.jpg'], 'item'],
            'an id that is a list' => [['id' => [1], 'image' => 'a.jpg'], 'item'],
            'a picture that is no text' => [['image' => ['a.jpg']], 'image'],
            'a picture address too long' => [['image' => str_repeat('a', 2049)], 'image'],
            'a link that is no text' => [['image' => 'a.jpg', 'video_url' => 5], 'video_url'],
            'a link too long' => [['video_url' => 'https://youtu.be/aqz-KE-bpKQ?x='.str_repeat('a', 2048)], 'video_url'],
            'a file that is no text' => [['image' => 'a.jpg', 'video_file' => true], 'video_file'],
            'a file address too long' => [['video_file' => str_repeat('a', 2045).'.mp4'], 'video_file'],
            'a link to something else' => [['video_url' => 'https://example.com/film'], 'video_url'],
            'a script for a link' => [['video_url' => 'javascript:alert(1)'], 'video_url'],
            'a file of another kind' => [['video_file' => 'film.mov'], 'video_file'],
            'a file that only mentions the kind' => [['video_file' => 'film.mp4.exe'], 'video_file'],
            'a script for a file' => [['video_file' => 'javascript:alert(1)//.png'], 'video_file'],
            'a file without a dot' => [['video_file' => 'filmmp4'], 'video_file'],
            'text after the version' => [['video_file' => 'film.mp4?a b'], 'video_file'],
            'a link and a file' => [['video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'video_file' => 'film.mp4'], 'two_videos'],
            'nothing at all' => [[], 'empty'],
            'only a caption' => [['caption' => ['en' => 'A boat']], 'empty'],
            'only spaces' => [['image' => '  ', 'video_url' => ' ', 'video_file' => ''], 'empty'],
            'a caption that is a text' => [['image' => 'a.jpg', 'caption' => 'A boat'], 'caption'],
            'a caption without languages' => [['image' => 'a.jpg', 'caption' => ['A boat']], 'caption'],
            'a caption that is a list in a language' => [['image' => 'a.jpg', 'caption' => ['en' => ['A boat']]], 'caption'],
            'a caption that is a number' => [['image' => 'a.jpg', 'caption' => ['en' => 'ok', 'de' => 5]], 'caption'],
            'a caption too long' => [['image' => 'a.jpg', 'caption' => ['ru' => str_repeat('я', 1001)]], 'caption'],
        ];
    }

    #[DataProvider('refused')]
    public function test_a_wrong_item_is_refused_with_its_number(mixed $item, string $error): void
    {
        $expected = __("atrium-gallery::gallery.errors.{$error}", ['number' => 2]);

        $this->assertSame($expected, $this->refusal([['image' => 'first.jpg'], $item]));
        $this->assertStringContainsString('2', $expected);
    }

    public function test_only_the_first_wrong_item_is_named(): void
    {
        $errors = Validator::make(
            ['album_items' => [[], ['video_url' => 'nowhere']]],
            ['album_items' => $this->field()->getValidationRules()],
        )->errors()->get('album_items');

        $this->assertSame([__('atrium-gallery::gallery.errors.empty', ['number' => 1])], $errors);
    }

    public function test_the_items_of_a_map_are_numbered_by_their_place(): void
    {
        $errors = Validator::make(
            ['album_items' => ['first' => ['image' => 'a.jpg'], 'second' => []]],
            ['album_items' => $this->field()->getValidationRules()],
        )->errors()->get('album_items');

        $this->assertContains(__('atrium-gallery::gallery.errors.empty', ['number' => 2]), $errors);
    }

    /**
     * @return array<string,array{mixed,bool}>
     */
    public static function lists(): array
    {
        return [
            'an empty list' => [[], true],
            'nothing' => [null, true],
            'the most there can be' => [array_fill(0, 1000, ['image' => 'a.jpg']), true],
            'one too many' => [array_fill(0, 1001, ['image' => 'a.jpg']), false],
            'a text' => ['a.jpg', false],
            'a map' => [['first' => ['image' => 'a.jpg']], false],
        ];
    }

    #[DataProvider('lists')]
    public function test_the_value_is_a_list_of_up_to_a_thousand(mixed $value, bool $accepted): void
    {
        $this->assertSame($accepted, $this->refusal($value) === null);
    }

    public function test_a_required_list_cannot_be_left_empty(): void
    {
        $rules = $this->field()->required()->getValidationRules();

        $this->assertTrue(Validator::make(['album_items' => []], ['album_items' => $rules])->fails());
    }

    public function test_rules_added_to_the_field_apply_with_its_own(): void
    {
        $rules = $this->field()->rules(['min:2'])->getValidationRules();
        $fails = static fn (int $items): bool => Validator::make(['album_items' => array_fill(0, $items, ['image' => 'a.jpg'])], ['album_items' => $rules])->fails();

        $this->assertTrue($fails(1));
        $this->assertFalse($fails(2));
    }

    public function test_pictures_may_weigh_ten_megabytes_when_the_settings_say_nothing(): void
    {
        config()->set('atrium.uploads', ['disk' => 'public']);

        $this->assertSame(10240, $this->field()->toArray()['imageMaxSize']);
    }

    public function test_an_album_not_saved_yet_has_no_items(): void
    {
        $this->item($this->album('Harbour', 'harbour'), ['image' => 'a.jpg']);

        $this->assertSame([], $this->field()->readValue(new Album));
    }

    public function test_the_items_are_read_in_their_order_with_every_language(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $last = $this->item($album, ['image' => 'last.jpg', 'sort' => 2]);
        $first = $this->item($album, ['video_url' => 'https://vk.com/video-1_2', 'sort' => 1, 'caption' => ['ru' => 'Лодка', 'de' => 'Boot']]);
        $second = $this->item($album, ['video_file' => 'film.mp4', 'sort' => 1]);
        $this->item($this->album('Other', 'other'), ['image' => 'theirs.jpg']);

        $this->assertSame([
            ['id' => $first->id, 'image' => null, 'video_url' => 'https://vk.com/video-1_2', 'video_file' => null, 'caption' => ['de' => 'Boot', 'ru' => 'Лодка']],
            ['id' => $second->id, 'image' => null, 'video_url' => null, 'video_file' => 'film.mp4', 'caption' => []],
            ['id' => $last->id, 'image' => 'last.jpg', 'video_url' => null, 'video_file' => null, 'caption' => []],
        ], $this->field()->readValue($album));
    }

    public function test_the_list_is_written_in_the_order_sent_trimmed_and_without_empty_captions(): void
    {
        $album = $this->album('Harbour', 'harbour');

        $this->field()->writeValue($album, [
            ['image' => ' a.jpg ', 'video_url' => '', 'video_file' => '  ', 'caption' => ['en' => '  A boat  ', 'de' => ' ', 'ru' => null], 'sort' => 50],
            'not an item',
            ['video_url' => ' https://vk.com/video-1_2 ', 'caption' => 'not a map'],
        ]);

        [$first, $second] = $album->items()->get()->all();
        $this->assertSame(['a.jpg', null, null, 1], [$first->image, $first->video_url, $first->video_file, $first->sort]);
        // No empty caption is stored, not even as an empty value.
        $this->assertSame(['en' => 'A boat'], json_decode((string) $first->getRawOriginal('caption'), true));
        $this->assertSame([null, 'https://vk.com/video-1_2', 2], [$second->image, $second->video_url, $second->sort]);
        $this->assertSame([], $second->getTranslations('caption'));
        $this->assertSame(2, Item::query()->count());
    }

    public function test_a_sent_item_replaces_every_caption_of_the_saved_one(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $item = $this->item($album, ['image' => 'a.jpg', 'caption' => ['en' => 'A boat', 'de' => 'Ein Boot']]);

        $this->field()->writeValue($album, [['id' => $item->id, 'image' => 'a.jpg', 'caption' => ['de' => 'Das Boot']]]);
        $this->assertSame(['de' => 'Das Boot'], $item->refresh()->getTranslations('caption'));

        $this->field()->writeValue($album, [['id' => $item->id, 'image' => 'a.jpg']]);
        $this->assertSame([], $item->refresh()->getTranslations('caption'));
    }

    public function test_an_id_given_twice_makes_a_new_item_the_second_time(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $item = $this->item($album, ['image' => 'a.jpg']);

        $this->field()->writeValue($album, [['id' => (string) $item->id, 'image' => 'b.jpg'], ['id' => $item->id, 'image' => 'c.jpg']]);

        $this->assertSame(['b.jpg', 'c.jpg'], $album->items()->pluck('image')->all());
        $this->assertSame($item->id, $album->items()->first()?->id);
    }

    public function test_anything_but_a_list_changes_nothing(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'a.jpg']);

        $this->field()->writeValue($album, 'a.jpg');
        $this->field()->writeValue($album, null);

        $this->assertSame(['a.jpg'], $album->items()->pluck('image')->all());
    }

    /**
     * @return array<string,array{string,string,?string,?string}>
     */
    public static function previews(): array
    {
        $fetched = '/storage/gallery/previews/youtube-aqz-KE-bpKQ.jpg';
        $old = 'https://youtu.be/aqz-KE-bpKQ';
        $new = 'https://youtu.be/eRsGyueVLvQ';

        // the preview before, the link sent, the preview sent, the preview kept
        return [
            'a fetched preview goes with its link' => [$fetched, $new, $fetched, null],
            'and with a link taken away' => [$fetched, '', $fetched, null],
            'it stays with the same link' => [$fetched, $old, $fetched, $fetched],
            'a picture of the editor stays' => ['/storage/gallery/mine.jpg', $new, '/storage/gallery/mine.jpg', '/storage/gallery/mine.jpg'],
            'from a folder whose name ends alike' => ['/storage/my-gallery/previews/own.jpg', $new, '/storage/my-gallery/previews/own.jpg', '/storage/my-gallery/previews/own.jpg'],
            'from a folder whose name begins alike' => ['/storage/gallery/previews-own/a.jpg', $new, '/storage/gallery/previews-own/a.jpg', '/storage/gallery/previews-own/a.jpg'],
            'a picture chosen with the new link stays' => [$fetched, $new, '/storage/gallery/mine.jpg', '/storage/gallery/mine.jpg'],
            'a preview chosen with the new link stays' => [$fetched, $new, '/storage/gallery/previews/youtube-eRsGyueVLvQ.jpg', '/storage/gallery/previews/youtube-eRsGyueVLvQ.jpg'],
        ];
    }

    #[DataProvider('previews')]
    public function test_a_fetched_preview_belongs_to_its_link(string $before, string $link, ?string $sent, ?string $kept): void
    {
        // A new link without a preview is asked about after the response.
        Http::fake(['*' => Http::response('', 404)]);
        $album = $this->album('Harbour', 'harbour');
        $item = $this->item($album, ['video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'image' => $before]);

        $this->field()->writeValue($album, [['id' => $item->id, 'video_url' => $link, 'image' => $sent, 'video_file' => $link === '' ? 'film.mp4' : null]]);

        $this->assertSame($kept, $item->refresh()->image);
    }

    public function test_the_field_tells_the_api_what_to_send(): void
    {
        $schema = $this->field()->valueSchema();

        $this->assertSame('array', $schema['schema']['type']);
        $this->assertSame(1000, $schema['schema']['maxItems']);
        $item = $schema['schema']['items'];
        $this->assertSame(['id', 'image', 'video_url', 'video_file', 'caption'], array_keys($item['properties']));
        $this->assertSame(['type' => ['integer', 'null'], 'minimum' => 1], $item['properties']['id']);
        $this->assertSame(['type' => ['string', 'null'], 'maxLength' => 2048], $item['properties']['video_file']);
        $this->assertSame(['type' => 'object', 'additionalProperties' => ['type' => ['string', 'null'], 'maxLength' => 1000]], $item['properties']['caption']);
        $this->assertSame('object', $item['type']);
        $this->assertStringContainsString('send the whole list', $schema['note']);

        $documentation = json_encode(app(ApiDocumentation::class)->module('gallery_albums'), JSON_THROW_ON_ERROR);
        $this->assertStringContainsString('send the whole list', $documentation);
    }

    public function test_the_api_reads_and_writes_the_items_of_an_album(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);
        $token = $this->admin()->createToken('agent', ['gallery_albums:read', 'gallery_albums:write'])->plainTextToken;
        $this->withToken($token);

        $this->getJson("/api/v1/gallery_albums/{$album->id}")->assertOk()->assertJsonPath('data.album_items.0.image', 'demo/a.jpg');

        $this->putJson("/api/v1/gallery_albums/{$album->id}", ['album_items' => [['video_url' => 'https://vk.com/video-1_2', 'caption' => ['en' => 'Film']]]])
            ->assertOk()
            ->assertJsonPath('data.album_items.0.video_url', 'https://vk.com/video-1_2');
        $this->assertSame(1, Item::query()->count());

        $this->putJson("/api/v1/gallery_albums/{$album->id}", ['album_items' => [['video_url' => 'https://example.com/']]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('album_items');
        $this->assertSame('https://vk.com/video-1_2', Item::query()->sole()->video_url);
    }

    public function test_a_token_that_only_reads_cannot_write_the_items(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);

        $this->withToken($this->admin()->createToken('agent', ['gallery_albums:read'])->plainTextToken)
            ->putJson("/api/v1/gallery_albums/{$album->id}", ['album_items' => []])
            ->assertForbidden();

        $this->assertSame(1, Item::query()->count());
    }
}
