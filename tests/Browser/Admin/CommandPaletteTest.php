<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use App\Models\Article;
use Laravel\Dusk\Browser;

/**
 * ⌘K (Ctrl+K): one field to get to any section or record by typing a few
 * letters of it.
 */
final class CommandPaletteTest extends AdminTestCase
{
    /** Modifier keys as the browser's input counts them. */
    private const ALT = 1;

    private const CONTROL = 2;

    private const META = 4;

    private const SHIFT = 8;

    public function test_the_keys_open_it_and_a_section_opens_with_enter(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->assertMissing('[data-palette]');

            $this->pressPaletteKeys($browser);

            $browser->waitFor('[data-palette-input]')
                ->assertFocused('[data-palette-input]')
                ->assertAttribute('[data-palette] [role="dialog"]', 'aria-label', 'Go to…')
                ->assertAttribute('[data-palette-input]', 'placeholder', 'A section or a record')
                // Empty, it lists every section of the menu.
                ->assertPresent('[data-palette-heading="go"]')
                ->type('[data-palette-input]', 'Pages')
                ->waitForTextIn('[data-palette-option="go"]', 'Pages')
                ->assertSeeIn('[data-palette-heading="go"]', 'SECTIONS')
                ->assertAttribute('#palette-option-0', 'aria-selected', 'true')
                ->keys('[data-palette-input]', '{enter}')
                ->waitForLocation('/admin/pages')
                ->assertMissing('[data-palette]');
        });
    }

    public function test_the_arrows_choose_a_line_and_say_so_with_an_arrow_too(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]');

            $count = (int) $browser->script("return document.querySelectorAll('[data-palette-option]').length;")[0];
            $this->assertGreaterThan(2, $count);

            $browser->keys('[data-palette-input]', '{arrow_down}')
                ->assertAttribute('#palette-option-1', 'aria-selected', 'true')
                ->assertAttribute('#palette-option-0', 'aria-selected', 'false')
                ->assertAttribute('[data-palette-input]', 'aria-activedescendant', 'palette-option-1');

            // Not by colour alone: only the chosen line carries the arrow.
            $this->assertSame([0, 1, 0], $browser->script(<<<'JS'
                return [0, 1, 2].map((i) => document.querySelectorAll(`#palette-option-${i} svg`).length);
            JS)[0]);

            // Up from the first line goes round to the last.
            $last = $count - 1;
            $browser->keys('[data-palette-input]', '{arrow_up}', '{arrow_up}')
                ->assertAttribute("#palette-option-{$last}", 'aria-selected', 'true')
                ->keys('[data-palette-input]', '{arrow_down}')
                ->assertAttribute('#palette-option-0', 'aria-selected', 'true');
        });
    }

    public function test_escape_the_keys_again_and_a_click_beside_it_close_it(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]')
                ->keys('[data-palette-input]', '{escape}')
                ->waitUntilMissing('[data-palette]')
                // Back to the button it was opened from.
                ->assertFocused('[data-action="open-palette"]');

            $this->pressPaletteKeys($browser);
            $browser->waitFor('[data-palette-input]');
            $this->pressPaletteKeys($browser);
            $browser->waitUntilMissing('[data-palette]');

            $this->pressPaletteKeys($browser);
            $browser->waitFor('[data-palette-input]')
                ->clickAtPoint(10, 10)
                ->waitUntilMissing('[data-palette]')
                ->assertPathIs('/admin');
        });
    }

    public function test_it_finds_records_of_the_modules_and_opens_one(): void
    {
        $admin = $this->admin();
        $article = Article::query()->create(['name' => 'Draft about tulips', 'code' => 'tulips', 'active' => false]);

        $this->browse(function (Browser $browser) use ($admin, $article): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]')
                ->type('[data-palette-input]', 'tulips')
                ->waitFor('[data-palette-option="record"]')
                ->assertSeeIn('[data-palette-heading="record"]', 'RECORDS')
                ->assertSeeIn('[data-palette-option="record"]', 'Draft about tulips')
                ->assertMissing('[data-palette-option="go"]')
                ->keys('[data-palette-input]', '{enter}')
                ->waitForLocation("/admin/articles/{$article->id}/edit")
                ->assertMissing('[data-palette]');
        });
    }

    public function test_it_says_when_nothing_is_found_and_when_the_search_fails(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]')
                ->type('[data-palette-input]', 'qqzzxx')
                ->waitFor('[data-palette-empty]')
                ->assertSeeIn('[data-palette-empty]', 'Nothing found.')
                // Enter on nothing goes nowhere.
                ->keys('[data-palette-input]', '{enter}')
                ->assertPathIs('/admin')
                ->assertPresent('[data-palette]');

            // The server does not answer.
            $browser->script("window.fetch = () => Promise.reject(new Error('offline'));");

            $browser->type('[data-palette-input]', 'tulips')
                ->waitFor('[data-palette-failed]')
                ->assertSeeIn('[data-palette-failed]', 'Search failed. Try again.')
                ->assertMissing('[data-palette-empty]');
        });
    }

    public function test_a_narrowed_sidebar_keeps_the_button_with_its_name_for_screen_readers(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')->visit('/admin');

            // The keys as this computer writes them: ⌘K on a Mac, Ctrl K elsewhere.
            $mac = (bool) $browser->script('return /Mac|iPhone|iPad/.test(navigator.platform);')[0];
            [$keys, $shortcut] = $mac ? ['⌘K', 'Meta+K'] : ['Ctrl K', 'Control+K'];

            $browser->waitFor('[data-action="open-palette"]')
                ->assertSeeIn('[data-action="open-palette"]', 'Go to…')
                ->assertAttribute('[data-action="open-palette"]', 'title', "Go to… {$keys}")
                ->assertAttribute('[data-action="open-palette"]', 'aria-keyshortcuts', $shortcut)
                ->assertSeeIn('[data-action="open-palette"] kbd', $keys)
                ->click('[data-action="collapse-sidebar"]')
                ->waitUsing(5, 100, fn () => $browser->script(
                    "return document.querySelector('[data-action=\"open-palette\"] kbd').offsetParent === null;"
                )[0] === true);

            $name = $browser->script(<<<'JS'
                const label = document.querySelector('[data-action="open-palette"] span');
                return { text: label.textContent.trim(), width: label.getBoundingClientRect().width };
            JS)[0];

            $this->assertSame('Go to…', $name['text']);
            $this->assertLessThanOrEqual(1, $name['width']);

            $browser->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]');
        });
    }

    public function test_going_back_in_history_closes_it(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]')
                ->type('[data-palette-input]', 'Pages')
                ->waitForTextIn('[data-palette-option="go"]', 'Pages')
                ->keys('[data-palette-input]', '{enter}')
                ->waitForLocation('/admin/pages')
                ->click('[data-action="open-palette"]')
                ->waitFor('[data-palette-input]');

            // A mouse's side button: a visit the palette did not make.
            $browser->script('window.history.back();');

            $browser->waitForLocation('/admin')
                ->waitUntilMissing('[data-palette]')
                ->assertMissing('[data-palette]');
        });
    }

    public function test_the_keys_work_on_a_russian_layout_and_not_with_shift(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-action="open-palette"]');

            // Ctrl+Shift+K is somebody else's.
            $this->pressPaletteKeys($browser, 'k', self::CONTROL | self::SHIFT);
            $this->pressPaletteKeys($browser, 'k', self::ALT | self::CONTROL);
            // K alone is a letter typed.
            $this->pressPaletteKeys($browser, 'k', 0);
            $browser->assertMissing('[data-palette]');

            // The same key with the Russian letter on it.
            $this->pressPaletteKeys($browser, 'л');
            $browser->waitFor('[data-palette-input]')
                ->keys('[data-palette-input]', '{escape}')
                ->waitUntilMissing('[data-palette]');

            // ⌘K, as on a Mac.
            $this->pressPaletteKeys($browser, 'k', self::META);
            $browser->waitFor('[data-palette-input]');
        });
    }

    /**
     * Ctrl+K on the K key, as on Windows and Linux; a Mac's ⌘K is the same
     * to the palette. Sent through the browser's own input: ChromeDriver on
     * a Mac drops the letter of a key pressed with Ctrl.
     */
    private function pressPaletteKeys(Browser $browser, string $letter = 'k', int $modifiers = self::CONTROL): void
    {
        foreach (['rawKeyDown', 'keyUp'] as $type) {
            $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST', ['cmd' => 'Input.dispatchKeyEvent', 'params' => [
                'type' => $type, 'modifiers' => $modifiers, 'key' => $letter, 'code' => 'KeyK', 'windowsVirtualKeyCode' => 75,
            ]]);
        }
    }
}
