<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use App\Models\Article;
use Atrium\Admin\Models\Language;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Stage 6 acceptance: the public site drawn by the theme, with no template
 * written for the module, in light and dark.
 */
final class ThemeTest extends DuskTestCase
{
    use DatabaseMigrations;

    private const BACKGROUND = ['light' => 'rgb(255, 255, 255)', 'dark' => 'rgb(18, 20, 24)'];

    public function test_from_the_home_page_to_an_article_and_into_the_dark(): void
    {
        Article::query()->create([
            'name' => 'Hello world',
            'code' => 'hello-world',
            'active' => true,
            'preview_text' => '<p>The first article.</p>',
            'detail_text' => '<p>All of it.</p>',
        ]);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->script('localStorage.clear()');

            $browser->visit('/')
                ->assertSeeIn('h2', 'Articles')
                ->assertSee('The first article.')
                ->assertSeeIn('.site-footer .credit', 'Made with Atrium')
                ->clickLink('Hello world')
                ->assertPathIs('/articles/hello-world')
                ->assertSeeIn('h1', 'Hello world')
                ->assertSee('All of it.')
                ->assertSeeLink('Articles');

            // Until the visitor chooses, the system decides.
            $system = $browser->script("return matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';")[0];
            $this->assertSame($system, $this->theme($browser));
            $this->assertSame(self::BACKGROUND[$system], $this->background($browser));

            $other = $system === 'dark' ? 'light' : 'dark';
            // An icon: its words are the tooltip and what a screen reader says.
            $browser->click('[data-theme-toggle]')
                ->assertAttribute('[data-theme-toggle]', 'title', $other === 'dark' ? 'Light theme' : 'Dark theme')
                ->assertAttribute('[data-theme-toggle]', 'aria-pressed', $other === 'dark' ? 'true' : 'false');
            $this->assertSame($other, $this->theme($browser));
            $this->assertSame(self::BACKGROUND[$other], $this->background($browser));

            // The choice outlives the page.
            $browser->clickLink('Articles')->assertPathIs('/articles');
            $this->assertSame($other, $this->theme($browser));
            $this->assertSame(self::BACKGROUND[$other], $this->background($browser));

            $browser->click('[data-theme-toggle]');
            $this->assertSame(self::BACKGROUND[$system], $this->background($browser));
        });
    }

    public function test_on_a_phone_the_menu_folds_behind_one_button(): void
    {
        Article::query()->create(['name' => 'Hello world', 'code' => 'hello-world', 'active' => true]);

        $this->browse(function (Browser $browser): void {
            $browser->resize(390, 844)->visit('/')
                ->assertVisible('.nav-toggle')
                ->assertMissing('#site-nav [data-theme-toggle]')
                ->assertAttribute('.nav-toggle', 'aria-expanded', 'false')
                ->click('.nav-toggle')
                ->assertAttribute('.nav-toggle', 'aria-expanded', 'true')
                ->assertVisible('#site-nav [data-theme-toggle]')
                ->assertSeeIn('#site-nav .menu', 'Articles');

            // Escape folds it again and gives the focus back to the button.
            $browser->keys('#site-nav [data-theme-toggle]', '{escape}')
                ->assertMissing('#site-nav [data-theme-toggle]')
                ->assertAttribute('.nav-toggle', 'aria-expanded', 'false');
            $this->assertTrue($browser->script("return document.activeElement.classList.contains('nav-toggle');")[0]);

            // On a wide screen there is nothing to fold.
            $browser->resize(1440, 900)
                ->assertMissing('.nav-toggle')
                ->assertVisible('#site-nav [data-theme-toggle]');
        });
    }

    public function test_the_language_is_one_menu_that_closes_on_a_click_outside_and_on_escape(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);

        $this->browse(function (Browser $browser): void {
            $browser->resize(1440, 900)->visit('/')
                ->assertSeeIn('.languages-menu summary', 'EN')
                ->assertMissing('.languages-menu ul')
                ->click('.languages-menu summary')
                ->assertVisible('.languages-menu ul')
                ->click('main h1')
                ->assertMissing('.languages-menu ul')
                ->click('.languages-menu summary')
                ->keys('.languages-menu summary', '{escape}')
                ->assertMissing('.languages-menu ul');

            // A click inside the menu does not close it before the link works.
            $browser->click('.languages-menu summary')
                ->clickLink('Deutsch')
                ->assertPathIs('/de')
                ->assertSeeIn('.languages-menu summary', 'DE');
        });
    }

    private function theme(Browser $browser): string
    {
        return (string) $browser->script('return document.documentElement.dataset.theme;')[0];
    }

    private function background(Browser $browser): string
    {
        return (string) $browser->script('return getComputedStyle(document.body).backgroundColor;')[0];
    }
}
