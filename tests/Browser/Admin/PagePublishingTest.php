<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Menus\Models\Menu;
use Atrium\Menus\Models\MenuItem;
use Atrium\Pages\Models\Page;
use Atrium\Seo\Models\Redirect;
use Laravel\Dusk\Browser;

/**
 * A page is put on the site from its own screen: how search results show it,
 * the old addresses that lead to it and its place in a menu.
 */
final class PagePublishingTest extends AdminTestCase
{
    private const SAVE = '[data-action="save"]';

    public function test_a_landing_page_is_made_and_put_on_the_site_from_one_screen(): void
    {
        $admin = $this->admin();
        $menu = $this->headerMenu();
        $picture = tempnam(sys_get_temp_dir(), 'share').'.png';
        imagepng(imagecreatetruecolor(120, 63), $picture);

        $this->browse(function (Browser $browser) use ($admin, $picture): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages/create')
                ->waitFor('#name')
                ->type('#name', 'Summer offer')

                // The preview follows the name and the address as they are typed.
                ->click('[data-tab="seo"]')
                ->waitFor('[data-seo-preview]')
                ->waitForTextIn('[data-seo-title]', 'Summer offer')
                ->assertSeeIn('[data-seo-url]', '/summer-offer')
                ->assertVisible('[data-seo-no-image]')
                ->assertMissing('[data-seo-warning="title_long"]')

                // A title too long for search results is said in words.
                ->type('#seo_title', 'Half price for everything in the summer shop, this week and the whole of next week')
                ->waitFor('[data-seo-warning="title_long"]')
                ->assertSeeIn('[data-seo-warning="title_long"]', '⚠')
                ->assertSeeIn('[data-seo-warning="title_long"]', __('atrium::fields.seo_preview.title_long', ['limit' => 60]))
                ->screenshot('page-publishing/title-too-long')
                ->type('#seo_title', 'Half price this summer')
                ->waitUntilMissing('[data-seo-warning="title_long"]')
                ->type('#seo_description', 'All of it, until Sunday.')
                ->waitForTextIn('[data-seo-description]', 'All of it, until Sunday.')
                ->attach('#seo_og_image', $picture)
                ->waitFor('[data-seo-image]')
                ->assertMissing('[data-seo-no-image]')
                ->screenshot('page-publishing/preview')

                ->assertVisible('[data-old-addresses-empty]')
                ->click('[data-action="address-add"]')
                ->waitFor('[data-old-address="0"]')
                ->type('[data-old-address="0"] [data-address-source]', '/sale')

                // The new place carries the page's name until typed over.
                ->tap(fn (Browser $browser) => $this->openTab($browser, 'menus'))
                ->waitFor('[data-menu-places-empty]')
                ->click('[data-action="place-add"]')
                ->waitFor('[data-menu-place="0"]')
                ->assertValue('[data-menu-place="0"] [data-place-title]', 'Summer offer')
                ->type('[data-menu-place="0"] [data-place-title]', 'Offer')
                ->select('[data-menu-place="0"] [data-place-position]', '1')
                ->screenshot('page-publishing/menus')
                ->press(self::SAVE)
                ->waitFor('[data-flash="success"]');

            $browser->visit('/sale')
                ->assertPathIs('/summer-offer')
                ->assertTitle('Half price this summer')
                ->assertSeeIn('header nav li:first-child', 'Offer')
                ->assertSeeIn('header nav li:nth-child(2)', 'Contacts')
                ->screenshot('page-publishing/site');
        });

        $page = Page::query()->sole();
        $this->assertSame(['/sale' => '/summer-offer'], Redirect::query()->pluck('target', 'source')->all());
        $this->assertSame(
            [['Offer', $page->id], ['Contacts', null]],
            MenuItem::query()->where('menu_id', $menu->id)->orderBy('sort')->get()->map(static fn (MenuItem $item): array => [$item->title, $item->linkable_id])->all(),
        );

        unlink($picture);
    }

    public function test_a_page_renamed_keeps_its_old_addresses_and_gives_up_what_is_removed(): void
    {
        $admin = $this->admin();
        $menu = $this->headerMenu();
        $page = Page::query()->create(['name' => 'Camp', 'code' => 'camp']);
        Page::query()->create(['name' => 'Contacts', 'code' => 'contacts']);
        Redirect::query()->create(['source' => '/old-camp', 'target' => '/camp']);
        MenuItem::query()->create(['menu_id' => $menu->id, 'title' => 'Our camp', 'linkable_type' => Page::class, 'linkable_id' => $page->id, 'sort' => 20, 'active' => true]);
        $edit = "/admin/pages/{$page->id}/edit";

        $this->browse(function (Browser $browser) use ($admin, $edit): void {
            $browser->loginAs($admin, 'admin')
                ->visit($edit)
                ->waitFor('[data-field="code"] input')
                ->append('[data-field="code"] input', '-spring')
                ->click('[data-tab="seo"]')
                ->waitForTextIn('[data-seo-url]', '/camp-spring')
                ->assertSeeIn('[data-seo-title]', 'Camp | Atrium')
                ->assertValue('[data-old-address="0"] [data-address-source]', '/old-camp')
                ->press(self::SAVE)
                ->waitFor('[data-flash="success"]');

            // Saved without touching the lists: the rename added its own.
            $this->assertSame(
                ['/camp' => '/camp-spring', '/old-camp' => '/camp-spring'],
                Redirect::query()->orderBy('source')->pluck('target', 'source')->all(),
            );
            // The title is the one the preview showed.
            $browser->visit('/camp')
                ->assertPathIs('/camp-spring')
                ->assertTitle('Camp | Atrium')
                ->assertSeeIn('header nav', 'Our camp');

            // An address another page answers at is refused, and the tab says so.
            $browser->visit($edit)
                ->waitFor('[data-tab="seo"]')
                ->click('[data-tab="seo"]')
                ->waitFor('[data-old-address="1"]')
                ->click('[data-action="address-add"]')
                ->waitFor('[data-old-address="2"]')
                ->type('[data-old-address="2"] [data-address-source]', '/contacts')
                ->press(self::SAVE)
                ->waitForTextIn('[data-old-addresses] [data-error]', __('atrium-pages::pages.addresses.errors.page', ['source' => '/contacts']))
                ->assertPresent('[data-tab-badge="seo"]')
                ->screenshot('page-publishing/address-taken')

                // Every old address and the place in the menu are removed.
                ->click('[data-old-address="2"] [data-action="address-remove"]')
                ->click('[data-old-address="1"] [data-action="address-remove"]')
                ->click('[data-old-address="0"] [data-action="address-remove"]')
                ->waitFor('[data-old-addresses-empty]')
                ->tap(fn (Browser $browser) => $this->openTab($browser, 'menus'))
                ->waitFor('[data-menu-place="0"]')
                ->assertValue('[data-menu-place="0"] [data-place-title]', 'Our camp')
                ->click('[data-menu-place="0"] [data-action="place-remove"]')
                ->waitFor('[data-menu-places-empty]')
                ->press(self::SAVE)
                ->waitFor('[data-flash="success"]');
        });

        $this->assertSame(0, Redirect::query()->count());
        $this->assertSame(['Contacts'], MenuItem::query()->pluck('title')->all());
    }

    public function test_an_editor_of_pages_alone_sees_no_menus_and_no_old_addresses(): void
    {
        $this->headerMenu();
        $page = Page::query()->create(['name' => 'Camp', 'code' => 'camp']);
        $editor = AdminUser::query()->create(['name' => 'Eve Editor', 'email' => 'eve@example.com', 'password' => 'correct-horse', 'is_active' => true]);
        $editor->roles()->attach(AdminRole::query()->create(['name' => 'Pages', 'permissions' => ['pages.view', 'pages.update']]));

        $this->browse(function (Browser $browser) use ($editor, $page): void {
            $browser->loginAs($editor, 'admin')
                ->visit("/admin/pages/{$page->id}/edit")
                ->waitFor('[data-tab="seo"]')
                ->assertMissing('[data-tab="menus"]')
                ->click('[data-tab="seo"]')
                ->waitFor('[data-seo-preview]')
                ->assertMissing('[data-old-addresses]');
        });
    }

    /**
     * The tabs are at the top of the form, where the panel's header covers
     * them once the form is scrolled.
     */
    private function openTab(Browser $browser, string $name): void
    {
        $browser->script('window.scrollTo(0, 0)');
        $browser->click('[data-tab="'.$name.'"]');
    }

    /**
     * The menu in the site's header, with one entry of its own.
     */
    private function headerMenu(): Menu
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        MenuItem::query()->create(['menu_id' => $menu->id, 'title' => 'Contacts', 'url' => '/contacts', 'sort' => 10, 'active' => true]);

        return $menu;
    }
}
