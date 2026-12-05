<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Http\Middleware\ResolveSite;
use Atrium\Admin\Models\AdminUser;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Editors keep the albums, with their photos and videos, in the admin.
 */
final class AdminTest extends TestCase
{
    /**
     * The values of the album form.
     *
     * @param  array<string,mixed>  $changes
     * @return array<string,mixed>
     */
    private function form(array $changes = []): array
    {
        return ['name' => ['en' => 'Harbour'], 'code' => ['en' => 'harbour'], 'active' => true, 'sort' => 10, ...$changes];
    }

    public function test_the_installed_module_brings_the_list_of_albums(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);
        $this->item($album, ['image' => 'demo/b.jpg']);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/gallery_albums')
            ->assertOk()
            ->assertInertia(function (AssertableInertia $page): void {
                $props = $page->toArray()['props'];

                $this->assertSame('Albums', $props['title']);
                $this->assertSame('Add an album', $props['createLabel']);
                $this->assertSame(['id', 'picture', 'name', 'items_count', 'sort', 'active'], array_column($props['columns'], 'name'));
                $this->assertSame(['ID', 'Cover', 'Name', 'Items', 'Sort', 'Active'], array_column($props['columns'], 'label'));
                $this->assertSame([true, false, true, false, true, false], array_map(static fn (array $column): bool => (bool) ($column['sortable'] ?? false), $props['columns']));
                $this->assertSame(2, $props['items']['data'][0]['items_count']);
            });
    }

    public function test_the_list_is_in_the_order_of_the_albums_and_searched_by_name(): void
    {
        $this->album('Second', 'second', ['sort' => 20]);
        $this->album('First', 'first', ['sort' => 10]);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/gallery_albums')
            ->assertInertia(fn (AssertableInertia $page) => $page->where('items.data.0.name', 'First')->where('items.data.1.name', 'Second'));

        $this->get('/admin/gallery_albums?search=Seco')
            ->assertInertia(fn (AssertableInertia $page) => $page->where('items.total', 1)->where('items.data.0.name', 'Second'));
    }

    public function test_the_form_of_a_new_album(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/gallery_albums/create')
            ->assertOk()
            ->assertInertia(function (AssertableInertia $page): void {
                $props = $page->toArray()['props'];
                $fields = collect($props['fields'])->keyBy('name');

                $this->assertSame(['params', 'items', 'seo'], array_column($props['tabs'], 'name'));
                $this->assertSame('Photos and videos', $props['tabs'][1]['label']);
                $this->assertTrue($fields['active']['default']);
                $this->assertSame(500, $fields['sort']['default']);
                $this->assertTrue($fields['name']['required']);
                $this->assertSame('name', $fields['code']['fromField']);
                $this->assertSame('Without a cover the first picture of the album is shown.', $fields['picture']['hint']);

                $items = $fields['album_items'];
                $this->assertSame(['albumItems', 'items', true], [$items['type'], $items['tab'], $items['sendOnlyChanges']]);
                $this->assertSame('/admin/upload', $items['uploadUrl']);
                $this->assertSame('/admin/gallery/video', $items['videoUploadUrl']);
                $this->assertSame([1000, 5120, 102400], [$items['maxItems'], $items['imageMaxSize'], $items['videoMaxSize']]);
                $this->assertSame(__('atrium-gallery::gallery.items'), $items['texts']);
                $this->assertSame('Add photos', $items['texts']['add_photos']);
            });
    }

    public function test_the_size_limits_of_the_form_follow_the_settings(): void
    {
        config()->set('atrium.uploads.max_size', '2048');
        config()->set('atrium-gallery.video_max_size', 4096);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/gallery_albums/create')
            ->assertInertia(function (AssertableInertia $page): void {
                $items = collect($page->toArray()['props']['fields'])->keyBy('name')['album_items'];

                $this->assertSame([2048, 4096], [$items['imageMaxSize'], $items['videoMaxSize']]);
            });
    }

    public function test_an_album_is_created_with_its_photos_and_videos_and_edited(): void
    {
        $this->withoutDefer();
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/gallery_albums', $this->form([
                'description' => ['en' => '<p>Boats.</p>'],
                'album_items' => [
                    ['id' => null, 'image' => $this->picture('gallery/a.jpg', 400, 200), 'video_url' => null, 'video_file' => null, 'caption' => ['en' => 'A boat', 'de' => 'Ein Boot']],
                    ['id' => null, 'image' => '/storage/demo/p.svg', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'video_file' => null, 'caption' => []],
                    ['id' => null, 'image' => null, 'video_url' => null, 'video_file' => '/storage/gallery/videos/film.mp4', 'caption' => []],
                ],
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.gallery_albums.edit', Album::query()->sole()));

        $album = Album::query()->sole();
        $this->assertSame('Harbour', $album->name);
        $this->assertNotNull($album->site_id);
        [$photo, $link, $file] = $album->items->all();
        $this->assertSame([1, 2, 3], [$photo->sort, $link->sort, $file->sort]);
        $this->assertSame(['de' => 'Ein Boot', 'en' => 'A boat'], $this->captions($photo));
        $this->assertSame([320], $photo->image_meta['widths'] ?? null);
        $this->assertSame('https://youtu.be/aqz-KE-bpKQ', $link->video_url);
        $this->assertSame('/storage/gallery/videos/film.mp4', $file->video_file);

        $this->get("/admin/gallery_albums/{$album->id}/edit")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('item.album_items.0.id', $photo->id)
                ->where('item.album_items.0.caption.de', 'Ein Boot')
                ->where('item.album_items.1.video_url', 'https://youtu.be/aqz-KE-bpKQ')
                ->where('item.album_items.2.video_file', '/storage/gallery/videos/film.mp4')
                ->has('item.album_items', 3));

        // The video first, the photo second with a new caption, the file gone.
        $this->put("/admin/gallery_albums/{$album->id}", $this->form(['album_items' => [
            ['id' => $link->id, 'image' => $link->image, 'video_url' => $link->video_url, 'video_file' => null, 'caption' => []],
            ['id' => $photo->id, 'image' => $photo->image, 'video_url' => null, 'video_file' => null, 'caption' => ['en' => 'The boat']],
        ]]))->assertSessionHasNoErrors();

        $this->assertSame([$link->id, $photo->id], $album->items()->pluck('id')->all());
        $this->assertSame(['en' => 'The boat'], $this->captions($photo->refresh()));
        $this->assertNull(Item::query()->find($file->id));
    }

    public function test_an_album_saved_without_its_photos_keeps_them_and_an_emptied_list_removes_them(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);
        $this->actingAs($this->admin(), 'admin');

        $this->put("/admin/gallery_albums/{$album->id}", $this->form(['sort' => 20]))->assertSessionHasNoErrors();
        $this->assertSame(1, $album->items()->count());
        $this->assertSame(20, $album->refresh()->sort);

        // As the form sends a list it emptied.
        $this->put("/admin/gallery_albums/{$album->id}", $this->form(['album_items' => '']))->assertSessionHasNoErrors();
        $this->assertSame(0, Item::query()->count());
    }

    public function test_a_refused_item_saves_nothing(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);

        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/gallery_albums/{$album->id}", $this->form(['name' => ['en' => 'Changed'], 'album_items' => [
                ['id' => null, 'image' => 'demo/b.jpg'],
                ['id' => null, 'video_url' => 'javascript:alert(1)'],
            ]]))
            ->assertSessionHasErrors(['album_items' => 'Item 2: a link to a YouTube, VK Video or Rutube video is expected.']);

        $this->assertSame('Harbour', $album->refresh()->name);
        $this->assertSame(['demo/a.jpg'], $album->items()->pluck('image')->all());
    }

    /**
     * @return array<string,array{array<string,mixed>,string}>
     */
    public static function refused(): array
    {
        return [
            'no name' => [['name' => ['en' => '']], 'name'],
            'a name too long' => [['name' => ['en' => str_repeat('a', 256)]], 'name'],
            'a sort that is no number' => [['sort' => 'first'], 'sort'],
            'items that are no list' => [['album_items' => 'a.jpg'], 'album_items'],
        ];
    }

    /**
     * @param  array<string,mixed>  $changes
     */
    #[DataProvider('refused')]
    public function test_a_wrong_form_is_refused(array $changes, string $field): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/gallery_albums', $this->form($changes))
            ->assertSessionHasErrors();

        $errors = array_keys(session('errors')->getMessages());
        $this->assertStringStartsWith($field, $errors[0]);
        $this->assertSame(0, Album::query()->count());
    }

    public function test_a_name_of_255_characters_is_kept(): void
    {
        $name = str_repeat('a', 255);

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/gallery_albums', $this->form(['name' => ['en' => $name]]))
            ->assertSessionHasNoErrors();

        $this->assertSame($name, Album::query()->sole()->name);
    }

    public function test_two_albums_of_a_site_cannot_share_an_address(): void
    {
        $this->album('Harbour', 'harbour');

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/gallery_albums', $this->form())
            ->assertSessionHasErrors();

        $this->assertSame(1, Album::query()->count());
    }

    public function test_a_deleted_album_keeps_its_items_in_the_trash_until_it_is_gone_for_good(): void
    {
        $album = $this->album('Harbour', 'harbour');
        $this->item($album, ['image' => 'demo/a.jpg']);
        $this->actingAs($this->admin(), 'admin');

        $this->delete("/admin/gallery_albums/{$album->id}")->assertRedirect();
        $this->assertSame([0, 1], [Album::query()->count(), Item::query()->count()]);

        $this->delete('/admin/trash/'.DB::table('admin_trash')->value('id'))->assertSessionHasNoErrors();
        $this->assertSame(0, Item::query()->count());
        $this->assertSame(0, DB::table('gallery_albums')->count());
    }

    public function test_the_form_cannot_choose_the_site_the_id_or_the_facts_of_a_picture(): void
    {
        [$main, $second] = $this->twoSites();

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/gallery_albums', $this->form(['id' => 999, 'site_id' => $second->id, 'picture_meta' => ['path' => 'x'], 'album_items' => [
                ['image' => '/storage/demo/a.svg', 'album_id' => 999, 'image_meta' => ['path' => 'x'], 'sort' => 77, 'created_at' => '2000-01-01'],
            ]]))
            ->assertSessionHasNoErrors();

        $album = Album::query()->withoutGlobalScopes()->sole();
        $this->assertNotSame(999, $album->id);
        $this->assertSame($main->id, $album->site_id);
        $this->assertNull($album->picture_meta);
        $item = Item::query()->sole();
        $this->assertSame([$album->id, 1], [$item->album_id, $item->sort]);
        $this->assertNotSame('2000-01-01', $item->created_at?->toDateString());
    }

    public function test_an_item_of_another_album_cannot_be_taken_over(): void
    {
        $other = $this->album('Other', 'other');
        $theirs = $this->item($other, ['image' => 'demo/theirs.jpg']);
        $album = $this->album('Harbour', 'harbour');

        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/gallery_albums/{$album->id}", $this->form(['album_items' => [['id' => $theirs->id, 'image' => 'demo/mine.jpg']]]))
            ->assertSessionHasNoErrors();

        $this->assertSame([$other->id, 'demo/theirs.jpg'], [$theirs->refresh()->album_id, $theirs->image]);
        $this->assertSame(['demo/mine.jpg'], $album->items()->pluck('image')->all());
        $this->assertNotSame($theirs->id, $album->items()->sole()->id);
    }

    /**
     * @return array<string,array{string,string,string}>
     */
    public static function actions(): array
    {
        return [
            'list' => ['get', '/admin/gallery_albums', 'gallery_albums.view'],
            'open an album' => ['get', '/admin/gallery_albums/{id}/edit', 'gallery_albums.view'],
            'create form' => ['get', '/admin/gallery_albums/create', 'gallery_albums.create'],
            'store' => ['post', '/admin/gallery_albums', 'gallery_albums.create'],
            'update' => ['put', '/admin/gallery_albums/{id}', 'gallery_albums.update'],
            'destroy' => ['delete', '/admin/gallery_albums/{id}', 'gallery_albums.delete'],
        ];
    }

    #[DataProvider('actions')]
    public function test_an_action_is_allowed_with_its_permission(string $method, string $url, string $permission): void
    {
        $response = $this->act($this->editor([$permission]), $method, $url);

        $this->assertLessThan(400, $response->getStatusCode());
    }

    #[DataProvider('actions')]
    public function test_an_action_is_refused_without_its_permission(string $method, string $url, string $permission): void
    {
        $everythingElse = array_values(array_diff(app(Permissions::class)->all(), [$permission]));

        $this->act($this->editor($everythingElse), $method, $url)->assertForbidden();

        $this->assertSame(['Old'], Album::query()->get()->map(static fn (Album $album): string => $album->name)->all());
        $this->assertSame(['demo/old.jpg'], Item::query()->pluck('image')->all());
    }

    public function test_a_guest_is_sent_to_the_login(): void
    {
        $album = $this->album('Harbour', 'harbour');

        $this->get('/admin/gallery_albums')->assertRedirect();
        $this->put("/admin/gallery_albums/{$album->id}", $this->form(['name' => ['en' => 'Hacked']]))->assertRedirect();
        $this->delete("/admin/gallery_albums/{$album->id}")->assertRedirect();

        $this->assertSame('Harbour', Album::query()->sole()->name);
    }

    public function test_an_album_of_another_site_is_out_of_reach(): void
    {
        [, $second] = $this->twoSites();
        $theirs = $this->album('Hafen', 'hafen', ['site_id' => $second->id]);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/gallery_albums')
            ->assertInertia(fn (AssertableInertia $page) => $page->where('items.total', 0));

        $this->get("/admin/gallery_albums/{$theirs->id}/edit")->assertNotFound();
        $this->put("/admin/gallery_albums/{$theirs->id}", $this->form())->assertNotFound();
        $this->delete("/admin/gallery_albums/{$theirs->id}")->assertNotFound();

        $this->withSession([ResolveSite::SESSION_KEY => $second->id])->get("/admin/gallery_albums/{$theirs->id}/edit")->assertOk();
        $this->assertSame('Hafen', Album::query()->withoutGlobalScopes()->sole()->name);
    }

    /**
     * @return array<string,string>
     */
    private function captions(Item $item): array
    {
        $captions = $item->getTranslations('caption');
        ksort($captions);

        return $captions;
    }

    private function act(AdminUser $user, string $method, string $url): TestResponse
    {
        $album = $this->album('Old', 'old');
        $this->item($album, ['image' => 'demo/old.jpg']);
        $url = str_replace('{id}', (string) $album->id, $url);
        $data = in_array($method, ['post', 'put'], true) ? $this->form(['album_items' => [['image' => 'demo/new.jpg']]]) : [];

        return $this->actingAs($user, 'admin')->{$method}($url, $data);
    }
}
