<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\History\Revisions;
use Atrium\Admin\Models\Activity;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Revision;
use Atrium\Admin\Models\SeoMeta;
use Atrium\Menus\Models\Menu;
use Atrium\Menus\Models\MenuItem;
use Atrium\Pages\Models\Page;
use Inertia\Testing\AssertableInertia;

/**
 * A person makes a landing page and puts it on the site from the page's own
 * form: what search results show, the old addresses and the place in a menu.
 */
final class PublishingFromThePageTest extends PublishingTestCase
{
    private function menu(): Menu
    {
        return Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
    }

    /**
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    private function form(array $data = []): array
    {
        return ['name' => ['en' => 'Offer'], 'code' => 'offer', 'template' => 'default', 'active' => true, 'sort' => 500, ...$data];
    }

    /**
     * @return array<string,mixed>
     */
    private function publishing(Menu $menu): array
    {
        return $this->form([
            'content' => ['en' => '<p>Everything half price.</p>'],
            'seo_title' => 'Half price this week',
            'seo_description' => 'All of it, until Sunday.',
            'seo_canonical_url' => '/offer',
            'old_addresses' => [['source' => '/sale', 'status' => 301, 'language' => 'en', 'active' => true]],
            'menu_places' => [['id' => null, 'menu' => $menu->id, 'parent' => null, 'title' => 'Offer', 'position' => null]],
        ]);
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function fields(string $url): array
    {
        $fields = [];
        $this->get($url)->assertOk()->assertInertia(function (AssertableInertia $inertia) use (&$fields): void {
            $fields = $inertia->toArray()['props']['fields'];
        });

        return $fields;
    }

    public function test_the_form_of_a_page_has_the_preview_the_old_addresses_and_the_menus(): void
    {
        $about = $this->page('about');
        $this->menu();
        $this->actingAs($this->admin(), 'admin');

        $fields = collect($this->fields('/admin/pages/create'))->keyBy('name');

        $this->assertSame(['seoPreview', 'oldAddresses', 'menuPlaces'], [$fields['seo_preview']['type'], $fields['old_addresses']['type'], $fields['menu_places']['type']]);
        $this->assertSame(['seo', 'seo', 'menus'], [$fields['seo_preview']['tab'], $fields['old_addresses']['tab'], $fields['menu_places']['tab']]);
        $this->assertSame([-1, 1], [$fields['seo_preview']['tabOrder'], $fields['old_addresses']['tabOrder']]);
        $this->assertSame(['In search results and when shared', 'Old addresses', 'Place in the menus'], [$fields['seo_preview']['label'], $fields['old_addresses']['label'], $fields['menu_places']['label']]);
        $this->assertSame(__('atrium-pages::pages.hints.old_addresses'), $fields['old_addresses']['hint']);
        $this->assertSame(__('atrium-pages::pages.hints.menu_places'), $fields['menu_places']['hint']);
        $preview = $fields['seo_preview']['preview'];
        $this->assertSame(['content', 'code', 'parent_id'], [$preview['descriptionField'], $preview['codeField'], $preview['parentField']]);
        $this->assertSame([$about->id => 'about'], $preview['parentPaths']);
        $this->assertTrue($preview['ownTextsInDefaultLanguageOnly']);
        // The module words the title itself: no suffix of the core's.
        $this->assertSame('', $preview['titleSuffix']);
        $this->assertContains('seo_canonical_url', $fields->keys()->all());
    }

    public function test_a_page_goes_on_the_site_with_everything_in_one_save(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/pages', $this->publishing($menu))->assertSessionHasNoErrors();

        $page = Page::query()->sole();
        $this->assertSame('/offer', SeoMeta::query()->sole()->canonical_url);
        $this->assertSame(['/sale' => ['/offer', 301, true]], $this->redirects());
        $item = MenuItem::query()->sole();
        $this->assertSame([$menu->id, 'Offer', Page::class, $page->id], [$item->menu_id, $item->title, $item->linkable_type, $item->linkable_id]);
        $this->get('/sale')->assertRedirect('/offer');
        $this->get('/offer')->assertOk()
            ->assertSee('<title>Half price this week</title>', false)
            ->assertSee('All of it, until Sunday.', false)
            ->assertSee('<link rel="canonical" href="'.$this->root().'/offer">', false);

        $this->get("/admin/pages/{$page->id}/edit")->assertInertia(fn (AssertableInertia $inertia) => $inertia
            ->where('item.old_addresses', [['source' => '/sale', 'status' => 301, 'language' => 'en', 'active' => true]])
            ->where('item.menu_places', [['id' => $item->id, 'menu' => $menu->id, 'parent' => null, 'title' => 'Offer', 'position' => 1]])
            ->where('item.seo_canonical_url', '/offer'));
    }

    public function test_a_refused_old_address_leaves_nothing_of_the_save_behind(): void
    {
        $menu = $this->menu();
        $this->page('contacts');
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/pages', [...$this->publishing($menu), 'old_addresses' => [['source' => '/free'], ['source' => '/contacts']]])
            ->assertSessionHasErrors(['old_addresses' => __('atrium-pages::pages.addresses.errors.page', ['source' => '/contacts'])]);

        $this->assertSame(['contacts'], Page::query()->pluck('code')->all());
        $this->assertSame([0, 0, 0], [MenuItem::query()->count(), SeoMeta::query()->count(), count($this->redirects())]);
    }

    public function test_a_save_that_renames_keeps_the_old_address_and_the_menu_entry(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->admin(), 'admin');
        $this->post('/admin/pages', $this->publishing($menu))->assertSessionHasNoErrors();
        $page = Page::query()->sole();
        $item = MenuItem::query()->sole();

        // The form sends the lists only when they were changed.
        $this->put("/admin/pages/{$page->id}", $this->form(['code' => 'summer']))->assertSessionHasNoErrors();

        $this->assertSame(['/offer' => ['/summer', 301, true], '/sale' => ['/summer', 301, true]], $this->redirects());
        $this->assertSame($item->id, MenuItem::query()->sole()->id);
        $this->get('/offer')->assertRedirect('/summer');
    }

    public function test_the_log_and_the_older_versions_keep_the_addresses_and_the_places(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->admin(), 'admin');
        $this->post('/admin/pages', $this->publishing($menu))->assertSessionHasNoErrors();
        $page = Page::query()->sole();
        $first = app(Revisions::class)->of($page)->get()->last();
        $this->assertInstanceOf(Revision::class, $first);

        $this->put("/admin/pages/{$page->id}", $this->form(['old_addresses' => [['source' => '/spring']], 'menu_places' => []]))
            ->assertSessionHasNoErrors();

        $this->assertSame(['/spring'], array_keys($this->redirects()));
        $this->assertSame(0, MenuItem::query()->count());
        $changes = Activity::query()->latest('id')->first()?->changes ?? [];
        $this->assertSame(['/sale'], array_column($changes['old_addresses']['old'], 'source'));
        $this->assertSame(['/spring'], array_column($changes['old_addresses']['new'], 'source'));
        $this->assertSame(['Offer'], array_column($changes['menu_places']['old'], 'title'));
        $this->assertEmpty($changes['menu_places']['new']);

        $this->post("/admin/pages/{$page->id}/history/{$first->id}")->assertSessionHasNoErrors();

        $this->assertSame(['/sale' => ['/offer', 301, true]], $this->redirects());
        $this->assertSame([[$menu->id, 'Offer']], MenuItem::query()->get()->map(static fn (MenuItem $item): array => [$item->menu_id, $item->title])->all());
    }

    public function test_restoring_a_version_from_before_a_rename_brings_the_address_back(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->post('/admin/pages', $this->form())->assertSessionHasNoErrors();
        $page = Page::query()->sole();
        $first = app(Revisions::class)->of($page)->get()->last();
        $this->assertInstanceOf(Revision::class, $first);
        $this->put("/admin/pages/{$page->id}", $this->form(['code' => 'summer']))->assertSessionHasNoErrors();

        $this->post("/admin/pages/{$page->id}/history/{$first->id}")->assertSessionHasNoErrors();

        $this->assertSame('offer', $page->fresh()?->code);
        $this->assertSame(['/summer' => ['/offer', 301, true]], $this->redirects());
        $this->get('/offer')->assertOk();
    }

    public function test_an_editor_of_pages_only_neither_sees_nor_changes_menus_and_redirects(): void
    {
        $menu = $this->menu();
        $page = $this->page('offer');
        $this->redirect('/sale', '/offer');
        $editor = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'is_active' => true]);
        $editor->roles()->attach(AdminRole::query()->create(['name' => 'Editors', 'permissions' => ['pages.view', 'pages.update']]));
        $this->actingAs($editor->fresh(), 'admin');

        $this->put("/admin/pages/{$page->id}", $this->form(['code' => 'summer', 'old_addresses' => [['source' => '/mine']], 'menu_places' => [['menu' => $menu->id, 'title' => 'Mine']]]))
            ->assertSessionHasNoErrors();

        // The rename keeps its addresses working whoever does it.
        $this->assertSame(['/offer' => ['/summer', 301, true], '/sale' => ['/summer', 301, true]], $this->redirects());
        $this->assertSame(0, MenuItem::query()->count());
        $names = array_column($this->fields("/admin/pages/{$page->id}/edit"), 'name');
        $this->assertContains('seo_preview', $names);
        $this->assertNotContains('old_addresses', $names);
        $this->assertNotContains('menu_places', $names);
    }
}
