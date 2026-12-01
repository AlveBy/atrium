<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Designs;

use Atrium\Admin\Support\PublicUrl;
use Atrium\Brands\Models\Brand;
use Atrium\Menus\MenusServiceProvider;
use Atrium\Menus\Models\Menu;
use Atrium\Menus\Models\MenuItem;
use Atrium\News\Models\News;
use Atrium\Pages\Models\Page;
use Atrium\Solutions\SolutionTemplate;
use Atrium\Solutions\Tests\Support\Nameless;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Department;
use Atrium\Team\Models\Member;
use Atrium\Theme\Designs\Installer;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use RuntimeException;

/**
 * The menu of a solution put on a site from the panel, with the menus
 * module installed.
 */
final class TemplateMenuTest extends DesignsTestCase
{
    /**
     * On MySQL and PostgreSQL the whole suite shares one database: this
     * class has the tables of one more module.
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        RefreshDatabaseState::$migrated = false;
    }

    public static function tearDownAfterClass(): void
    {
        RefreshDatabaseState::$migrated = false;
        parent::tearDownAfterClass();
    }

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), MenusServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', [...self::MODULES, 'alveby/atrium-menus']);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        $this->loadMigrationsFrom(dirname(__DIR__, 3).'/menus/database/migrations');
    }

    public function test_the_law_firm_gets_a_header_menu_of_its_pages_and_lists(): void
    {
        $this->install();

        $menu = Menu::query()->sole();
        $this->assertSame('header', $menu->code);
        $this->assertNull($menu->language);
        $this->assertSame('Law firm', $menu->name);
        $this->assertTrue($menu->active);

        $items = $menu->items;
        $this->assertSame(['Practice areas', Member::getAdminLabel(), News::getAdminLabel(), 'About the firm', Store::getAdminLabel()], $items->pluck('title')->all());
        $this->assertSame([null, '/team', '/news', null, '/stores'], $items->pluck('url')->all());
        $this->assertSame([10, 20, 30, 40, 50], $items->pluck('sort')->all());
        $this->assertSame([true, true, true, true, true], $items->pluck('active')->all());
        $this->assertSame([Page::class, null, null, Page::class, null], $items->pluck('linkable_type')->all());
        $this->assertSame(Page::query()->where('code', 'practice')->value('id'), $items[0]->linkable_id);
    }

    public function test_undoing_takes_the_menu_away(): void
    {
        $install = $this->install();

        $this->assertSame(0, app(Installer::class)->undo($install));
        $this->assertSame(0, Menu::query()->count());
    }

    public function test_a_site_with_several_languages_gets_a_menu_for_each(): void
    {
        $this->languages('en', 'de', 'pt-br');

        $this->assertSame(
            ['header (en): new', 'header (de): new', 'header (pt-br): new'],
            array_slice($this->outcomes($this->plan()['records']), -3),
        );

        $this->install();

        $this->assertSame(['en', 'de', 'pt-br'], Menu::query()->orderBy('id')->pluck('language')->all());
        $german = Menu::query()->where('language', 'de')->sole();
        $this->assertSame($this->law()->label['de'], $german->name);
        $this->assertSame((require $this->law()->file('content/de.php'))['practice'][0], $german->items[0]->title);
        $this->assertSame([null, '/de/team', '/de/news', null, '/de/stores'], $german->items->pluck('url')->all());
        $this->assertSame(trans('atrium-news::news.module', [], 'de'), $german->items[2]->title);
        $this->assertNotSame(trans('atrium-news::news.module', [], 'en'), $german->items[2]->title);
        $this->assertSame(trans('atrium-news::news.module', [], 'pt_BR'), Menu::query()->where('language', 'pt-br')->sole()->items[2]->title);
        // The panel keeps its own language.
        $this->assertSame('en', app()->getLocale());
    }

    public function test_a_menu_the_site_has_for_a_language_is_kept(): void
    {
        $this->languages('en', 'de');
        $mine = Menu::query()->create(['code' => 'header', 'language' => 'de', 'name' => 'Mine', 'active' => true]);
        Menu::query()->create(['code' => 'footer', 'language' => 'en', 'name' => 'Below', 'active' => true]);

        $this->install();

        $this->assertSame(0, $mine->items()->count());
        $this->assertSame('Mine', $mine->refresh()->name);
        $this->assertSame(2, Menu::query()->where('code', 'header')->count());
        $this->assertSame(5, Menu::query()->where('code', 'header')->where('language', 'en')->sole()->items()->count());
    }

    public function test_a_menu_for_every_language_leaves_nothing_to_add(): void
    {
        $this->languages('en', 'de');
        Menu::query()->create(['code' => 'header', 'language' => null, 'name' => 'Mine', 'active' => true]);

        $this->assertSame(
            ['header (en): kept', 'header (de): kept'],
            array_slice($this->outcomes($this->plan()['records']), -2),
        );

        $this->install();

        $this->assertSame(1, Menu::query()->count());
        $this->assertSame(0, MenuItem::query()->count());
    }

    public function test_the_addresses_of_a_site_in_a_folder_start_with_it(): void
    {
        $this->secondSite();

        $this->install();

        // The offices would be shared by all sites, the list of them is not.
        $this->assertSame([null, '/second/team', '/second/news', null, '/second/stores'], Menu::query()->sole()->items->pluck('url')->all());
    }

    public function test_the_addresses_of_a_project_under_a_path_start_with_it(): void
    {
        URL::forceRootUrl('http://localhost/shop');

        $this->write([['module' => Member::class]]);

        $this->assertSame(['/shop/team'], MenuItem::query()->pluck('url')->all());
    }

    public function test_an_entry_that_leads_nowhere_is_left_out(): void
    {
        $parent = new Page(['code' => 'practice', 'sort' => 1, 'template' => 'default']);
        $parent->setTranslation('name', 'en', 'Practice')->save();
        $child = new Page(['code' => 'disputes', 'sort' => 1, 'template' => 'default', 'parent_id' => $parent->getKey()]);
        $child->setTranslation('name', 'en', 'Disputes')->save();
        // A module that is not installed, whatever the config says of its address.
        config(['atrium.public_urls.'.Brand::class => ['prefix' => 'brands']]);
        config(['atrium.public_urls.'.News::class => ['prefix' => '']]);
        PublicUrl::forgetPaths();

        $this->write([
            [],
            ['page' => 'no-such-page'],
            ['page' => 'disputes'],
            ['module' => Brand::class],
            ['module' => News::class],
            // Installed, with no pages on the site.
            ['module' => Department::class],
            ['module' => Member::class],
            ['page' => 'practice'],
        ]);

        $this->assertSame(['/team', null], MenuItem::query()->orderBy('sort')->pluck('url')->all());
        $this->assertSame([10, 20], MenuItem::query()->orderBy('sort')->pluck('sort')->all());
    }

    public function test_a_page_without_a_name_in_a_language_is_called_as_in_another(): void
    {
        $this->languages('en', 'de');
        $page = new Page(['code' => 'about', 'sort' => 1, 'template' => 'default']);
        $page->setTranslation('name', 'en', 'Only English')->save();

        $this->write([['page' => 'about']]);

        $this->assertSame(['Only English', 'Only English'], MenuItem::query()->pluck('title')->all());
    }

    public function test_pages_are_left_out_without_their_module(): void
    {
        $page = new Page(['code' => 'about', 'sort' => 1, 'template' => 'default']);
        $page->setTranslation('name', 'en', 'About')->save();
        config(['atrium.modules' => ['alveby/atrium-menus', 'alveby/atrium-team']]);

        $this->write([['page' => 'about'], ['module' => Member::class]]);

        $this->assertSame(['/team'], MenuItem::query()->pluck('url')->all());
    }

    public function test_lists_are_left_out_where_the_theme_draws_no_pages(): void
    {
        Route::setRoutes(new RouteCollection);

        $this->write([['module' => Member::class]]);

        $this->assertSame(1, Menu::query()->count());
        $this->assertSame(0, MenuItem::query()->count());
    }

    public function test_the_panel_keeps_its_language_when_a_list_cannot_be_named(): void
    {
        $this->languages('de');
        config(['atrium.public_urls.'.Nameless::class => ['prefix' => 'nameless']]);
        PublicUrl::forgetPaths();

        try {
            $this->write([['module' => Nameless::class]]);
            $this->fail('A list without a name got into the menu.');
        } catch (RuntimeException $e) {
            $this->assertSame('No name.', $e->getMessage());
        }

        $this->assertSame('en', app()->getLocale());
    }

    /**
     * Put a solution with this menu and nothing else on the site.
     *
     * @param  array<int,array<string,string>>  $menu
     */
    private function write(array $menu): void
    {
        (new SolutionTemplate($this->solution(['menu' => $menu])))->write($this->writer());
    }
}
