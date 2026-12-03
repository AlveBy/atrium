<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Models\Language;
use Illuminate\Support\Facades\Blade;

/**
 * The header is one row: the menu, the search, the language and the theme
 * sit in one block that a phone folds behind a button, the language is one
 * menu and the theme is an icon with words for screen readers.
 */
final class HeaderTest extends TestCase
{
    public function test_the_menu_language_and_theme_sit_in_the_block_a_phone_folds(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);

        $html = (string) $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '~<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" hidden>.+?<span>Menu</span>\s*</button>~s',
            $html,
        );
        $this->assertMatchesRegularExpression(
            '~<div class="site-nav" id="site-nav">.+?class="menu".+?<nav class="languages".+?class="theme-toggle".+?</div>~s',
            $html,
        );
        // The toggle comes before what it opens, so the tab order is right.
        $this->assertLessThan(strpos($html, 'id="site-nav"'), strpos($html, 'class="nav-toggle"'));
    }

    public function test_the_language_is_one_menu_that_names_the_current_language(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);

        $this->get('/de')
            ->assertOk()
            ->assertSee('<details class="languages-menu" data-languages-menu>', false)
            ->assertSee('<span aria-hidden="true">DE</span>', false)
            ->assertSee('<span class="visually-hidden">Sprache: Deutsch</span>', false)
            ->assertSee('hreflang="de" lang="de"  aria-current="true" >Deutsch</a>', false)
            ->assertDontSee('hreflang="en" lang="en"  aria-current="true"', false)
            ->assertSee('<span>Menü</span>', false);
    }

    public function test_a_site_with_one_language_has_no_language_menu(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="site-nav"', false)
            ->assertDontSee('data-languages-menu', false);
    }

    public function test_a_language_the_site_does_not_have_falls_back_to_the_word(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        app()->setLocale('fr');

        $html = Blade::render('<x-atrium-theme::language-switcher :urls="$urls" />', ['urls' => ['en' => '/', 'de' => '/de']]);

        $this->assertStringContainsString('<span>Langue</span>', $html);
        $this->assertStringNotContainsString('visually-hidden', $html);
        $this->assertStringNotContainsString('aria-current', $html);
    }

    public function test_the_theme_is_an_icon_with_words_for_screen_readers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<span class="when-light visually-hidden">Dark theme</span>', false)
            ->assertSee('<span class="when-dark visually-hidden">Light theme</span>', false)
            ->assertSee('<svg class="when-light"', false)
            ->assertSee('<svg class="when-dark"', false);
    }
}
