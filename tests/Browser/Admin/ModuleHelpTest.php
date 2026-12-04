<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Brands\Models\Brand;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;

/**
 * A section of the panel says what it is for: a line under its title, a
 * "Help" panel at the side with the sections it works with and the first
 * steps, and on an empty list what will be there and how to start.
 */
final class ModuleHelpTest extends AdminTestCase
{
    public function test_a_section_says_what_it_is_for_under_its_title(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/sites')
                ->waitFor('[data-help-summary]')
                ->assertSeeIn('[data-help-summary]', __('atrium::help.pages.sites.summary', [], 'en'))
                ->assertMissing('[data-help-panel]');

            // The line is the panel's language, like the rest of the page.
            $browser->select('[data-locale-switcher]', 'ru')
                ->waitForTextIn('[data-help-summary]', __('atrium::help.pages.sites.summary', [], 'ru'));
        });
    }

    public function test_the_help_panel_keeps_the_keyboard_and_gives_it_back(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $focused = fn (): bool => (bool) $browser->script('return !!document.activeElement.closest("[data-help-panel]");')[0];
            $press = fn (string ...$keys) => $browser->driver->getKeyboard()->sendKeys($keys);

            $browser->loginAs($admin, 'admin')
                ->visit('/admin/sites')
                ->waitFor('[data-action="help"]')
                ->assertAttribute('[data-action="help"]', 'aria-expanded', 'false')
                ->click('[data-action="help"]')
                ->waitFor('[data-help-panel]')
                ->assertAttribute('[data-help-panel]', 'role', 'dialog')
                ->assertAttribute('[data-help-panel]', 'aria-modal', 'true')
                ->assertAttribute('[data-action="help"]', 'aria-expanded', 'true')
                ->assertSeeIn('[data-help-lead]', __('atrium::help.pages.sites.summary', [], 'en'))
                ->assertSeeIn('[data-help-about]', __('atrium::help.pages.sites.about', [], 'en'))
                ->assertSeeIn('[data-help-steps]', __('atrium::help.pages.sites.steps.0', [], 'en'))
                ->assertPresent('[data-help-related="admin.languages.index"]')
                ->assertPresent('[data-help-related="admin.users.index"]')
                ->assertAttribute('[data-help-guide]', 'target', '_blank')
                ->assertAttribute('[data-help-guide]', 'href', __('atrium::help.guide', [], 'en'));

            // The panel's title is the section's name, and names the dialog.
            $labelled = $browser->script('const p = document.querySelector("[data-help-panel]"); return document.getElementById(p.getAttribute("aria-labelledby")).textContent.trim();')[0];
            $this->assertNotSame('', $labelled);
            $this->assertTrue($focused(), 'The keyboard is not in the panel once it opens');

            // Tab goes round the panel and never back to the page under it.
            for ($step = 0; $step < 12; $step++) {
                $press(WebDriverKeys::TAB);
                $this->assertTrue($focused(), "Tab {$step} left the panel");
            }

            for ($step = 0; $step < 12; $step++) {
                $press(WebDriverKeys::SHIFT, WebDriverKeys::TAB);
                $this->assertTrue($focused(), "Shift+Tab {$step} left the panel");
            }

            // Escape closes it and puts the keyboard back on the button.
            $press(WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('[data-help-panel]')
                ->assertAttribute('[data-action="help"]', 'aria-expanded', 'false');
            $this->assertSame('help', $browser->script('return document.activeElement.getAttribute("data-action");')[0]);

            // The close button and the shade around the panel close it too.
            $browser->click('[data-action="help"]')
                ->waitFor('[data-help-panel]')
                ->click('[data-action="help-close"]')
                ->waitUntilMissing('[data-help-panel]')
                ->click('[data-action="help"]')
                ->waitFor('[data-help-panel]');
            $browser->script('document.querySelector("[data-help-backdrop]").dispatchEvent(new MouseEvent("click", {bubbles: true}));');
            $browser->waitUntilMissing('[data-help-panel]');
        });
    }

    public function test_a_linked_section_opens_with_its_own_help(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/sites')
                ->waitFor('[data-action="help"]')
                ->click('[data-action="help"]')
                ->waitFor('[data-help-related="admin.languages.index"]')
                ->click('[data-help-related="admin.languages.index"]')
                ->waitForLocation('/admin/languages')
                ->waitForTextIn('[data-help-summary]', __('atrium::help.pages.languages.summary', [], 'en'))
                ->assertMissing('[data-help-panel]');
        });
    }

    public function test_an_empty_list_says_what_will_be_there_and_how_to_start(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/brands')
                ->waitFor('[data-empty-hint]')
                ->assertSeeIn('[data-empty-hint]', __('atrium-brands::help.pages.brands.empty', [], 'en'))
                ->assertSeeIn('[data-action="create-first"]', __('atrium::resource.index.create_first', [], 'en'))
                ->click('[data-action="create-first"]')
                ->waitForLocation('/admin/brands/create');
        });
    }

    public function test_a_list_emptied_by_a_search_is_not_taken_for_a_new_one(): void
    {
        $admin = $this->admin();
        Brand::query()->create(['name' => 'Acme', 'code' => 'acme']);

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/brands')
                ->waitForText('Acme')
                ->assertMissing('[data-empty-hint]')
                ->visit('/admin/brands?search=nothing-like-it')
                // It says nothing was found, not what will be here one day.
                ->waitFor('[data-nothing-found]')
                ->assertMissing('[data-empty-hint]')
                ->assertMissing('[data-action="create-first"]');
        });
    }
}
