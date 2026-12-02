<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Admin\Support\PublicUrl;
use Atrium\Gallery\Models\Album;
use Atrium\Pages\Models\Page;
use Atrium\Solutions\Seeders\CompanySeeder;
use Atrium\Solutions\Solutions;
use Atrium\Solutions\Tests\CompanyTestCase;
use Illuminate\Support\Facades\Storage;

/**
 * The company website as a visitor sees it once `atrium:solution:install
 * company` ran: the skin's home page from blocks, the solution's names and
 * addresses for the modules, its menu, in every language.
 */
final class CompanySiteTest extends CompanyTestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium-solutions.installed', 'company');
        $app['config']->set('atrium-theme.skin', 'company');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->assertTrue((new CompanySeeder)->forSolution($this->app->make(Solutions::class)->find('company'))->setContainer($this->app)->__invoke());
        PublicUrl::forgetPaths();
    }

    public function test_every_page_the_solution_lists_opens(): void
    {
        foreach ($this->app->make(Solutions::class)->find('company')->pages as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_the_home_page_is_the_skin_s_drawn_from_the_blocks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-skin="company"', false)
            ->assertSee('<main id="content" class="main-builder">', false)
            ->assertSee('<h1>We design and build in Portland</h1>', false)
            ->assertSee('href="http://localhost/contacts"', false)
            ->assertSee('<option value="2400" >New building</option>', false)
            ->assertSee("25,000\u{A0}USD")
            ->assertSee('href="http://localhost/projects/library"', false)
            ->assertSee('Emily Whitaker')
            ->assertSee('The library extension is open')
            ->assertSee('Corbel and Joist Builders, Central Eastside')
            ->assertSee('id="form-estimate"', false)
            ->assertSee('<a class="sk-phone" href="tel:+15035550140">+1 503 555 0140</a>', false)
            ->assertSee('Monday to Friday, 8 am to 5 pm')
            ->assertSee('Prices on this site are estimates; the contract price follows a visit to the site.');
    }

    public function test_a_home_page_without_blocks_shows_its_text(): void
    {
        Page::query()->where('code', 'home')->update(['layout' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<main id="content" class="sk-home">', false)
            ->assertSee('<h1 id="sk-hero-title">Home</h1>', false)
            ->assertSee('We design and build in Portland');
    }

    public function test_without_a_home_page_the_site_s_name_is_the_heading(): void
    {
        Page::query()->where('code', 'home')->delete();

        $this->get('/')->assertOk()->assertSee('<h1 id="sk-hero-title">Corbel and Joist Builders</h1>', false);
    }

    public function test_the_modules_live_under_the_solution_s_addresses_and_names(): void
    {
        $this->get('/projects')->assertOk()->assertSee('Projects')->assertSee('Library extension');
        $this->get('/projects/library')->assertOk()->assertSee('Inside the reading room');
        $this->get('/offices')->assertOk()->assertSee('Corbel and Joist Builders, Pearl District');
        $this->get('/offices/yard')->assertOk()->assertSee('Portland, OR 97214');
        $this->get('/contacts')->assertOk()->assertSee('<h1>Contacts</h1>', false)->assertSee('id="form-estimate"', false);
        $this->get('/gallery')->assertNotFound();
        $this->get('/stores')->assertNotFound();
    }

    public function test_the_menu_is_the_solution_s_and_marks_only_the_page_shown(): void
    {
        $this->assertSame(['Services', 'Projects', 'Team', 'News', 'About us', 'Contacts'], array_keys($this->menu('/')));
        $this->assertSame([], array_filter($this->menu('/')), 'The home page is none of them.');
        $this->assertSame(['Projects' => true], array_filter($this->menu('/projects')));
    }

    public function test_the_site_speaks_every_language(): void
    {
        $this->get('/de')->assertOk()->assertSee('lang="de"', false);
        $this->get('/ru/projects')->assertOk();
        $this->get('/ru/services')->assertOk();
        $this->assertCount(15, Album::query()->firstOrFail()->getTranslations('name'));
    }

    public function test_the_content_is_put_in_once(): void
    {
        $pages = Page::query()->count();

        $this->assertFalse((new CompanySeeder)->forSolution($this->app->make(Solutions::class)->find('company'))->setContainer($this->app)->__invoke());

        $this->assertSame($pages, Page::query()->count());
        $this->assertSame(4, Album::query()->count());
    }

    /**
     * The labels of the main menu, each with whether it is marked current.
     *
     * @return array<string,bool>
     */
    private function menu(string $path): array
    {
        preg_match('~<nav class="menu".*?</nav>~s', (string) $this->get($path)->assertOk()->getContent(), $nav);
        preg_match_all('~<a\b([^>]*)>(.*?)</a>~s', $nav[0] ?? '', $links, PREG_SET_ORDER);

        $items = [];

        foreach ($links as [, $attributes, $label]) {
            $items[trim(html_entity_decode(strip_tags($label)))] = str_contains($attributes, 'aria-current');
        }

        return $items;
    }
}
