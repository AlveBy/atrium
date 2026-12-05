<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Menus\Models\Menu;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;

/**
 * The parts every screen is made of: the message of the last action, the
 * buttons and the cards.
 */
final class BaseComponentsTest extends AdminTestCase
{
    /**
     * A little longer than a success stays on the screen. The tests that
     * check a message is still there pause for it: the time is what they
     * test, there is nothing else to wait for.
     */
    private const AFTER_SUCCESS_SECONDS = 7;

    public function test_the_message_floats_at_the_bottom_and_does_not_push_the_page_down(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->addToHeaderMenu($browser);

            $place = $browser->script(<<<'JS'
                const toast = document.querySelector('[data-flash="success"]');
                const box = toast.getBoundingClientRect();
                return {
                    fixed: getComputedStyle(document.querySelector('[data-toasts]')).position,
                    inMain: toast.closest('main') !== null,
                    gap: window.innerHeight - box.bottom,
                    radius: getComputedStyle(toast).borderTopLeftRadius,
                };
            JS)[0];

            $this->assertSame('fixed', $place['fixed']);
            $this->assertFalse($place['inMain']);
            $this->assertGreaterThan(0, $place['gap']);
            $this->assertLessThanOrEqual(100, $place['gap']);
            $this->assertSame('12px', $place['radius']);
        });
    }

    public function test_a_success_goes_away_by_itself(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->addToHeaderMenu($browser);

            $browser->waitUntilMissing('[data-flash="success"]', self::AFTER_SUCCESS_SECONDS)
                ->assertMissing('[data-flash="success"]');
        });
    }

    public function test_a_success_stays_while_the_pointer_is_on_it_and_goes_after(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->addToHeaderMenu($browser);

            $browser->mouseover('[data-flash="success"]')
                ->pause(self::AFTER_SUCCESS_SECONDS * 1000)
                ->assertVisible('[data-flash="success"]')
                ->mouseover('[data-search-input]')
                ->waitUntilMissing('[data-flash="success"]', self::AFTER_SUCCESS_SECONDS)
                ->assertMissing('[data-flash="success"]');
        });
    }

    public function test_a_success_closes_with_its_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->addToHeaderMenu($browser);

            $browser->click('[data-flash="success"] [data-flash-close]')
                ->waitUntilMissing('[data-flash="success"]')
                ->assertMissing('[data-flash="success"]');
        });
    }

    public function test_an_error_stays_until_it_is_closed(): void
    {
        $this->browse(function (Browser $browser): void {
            $about = $this->addToHeaderMenu($browser);

            $browser->visit("/admin/pages/{$about->id}/edit")
                ->waitFor('[data-action="add-to-header-menu"]')
                ->click('[data-action="add-to-header-menu"]')
                ->waitFor('[data-flash="error"]')
                ->assertSeeIn('[data-flash="error"]', '“About us” is already in the header menu.')
                ->assertAttribute('[data-flash="error"]', 'role', 'alert')
                ->assertAttribute('[data-flash="error"] [data-flash-close]', 'aria-label', 'Close')
                ->pause(self::AFTER_SUCCESS_SECONDS * 1000)
                ->assertVisible('[data-flash="error"]')
                ->click('[data-flash="error"] [data-flash-close]')
                ->waitUntilMissing('[data-flash="error"]')
                ->assertMissing('[data-flash="error"]');
        });
    }

    public function test_a_closed_message_does_not_come_back_with_the_next_answer(): void
    {
        $this->browse(function (Browser $browser): void {
            $about = $this->addToHeaderMenu($browser);

            $browser->click('[data-flash="success"] [data-flash-close]')
                ->waitUntilMissing('[data-flash="success"]');

            // The second time the menus module answers with an error, and
            // the closed success does not come back with it.
            $browser->click("[data-row-id=\"{$about->id}\"] [data-action=\"row-menu\"]")
                ->waitFor('[data-menu] [data-action="add-to-header-menu"]')
                ->click('[data-menu] [data-action="add-to-header-menu"]')
                ->waitFor('[data-flash="error"]')
                ->assertMissing('[data-flash="success"]');
        });
    }

    public function test_a_button_is_at_least_36_px_high_and_shows_its_ring_to_the_keyboard_only(): void
    {
        $admin = $this->admin();
        Page::query()->create(['name' => 'About us', 'code' => 'about']);

        $this->browse(function (Browser $browser) use ($admin): void {
            // A search that finds nothing offers a button to start again:
            // the list itself has none, it follows what is typed.
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages')
                ->waitFor('[data-search-input]')
                ->type('[data-search-input]', 'Nowhere')
                ->waitFor('[data-action="reset-search"]');

            // From the search field by Tab, as a keyboard user gets there.
            for ($tabs = 0; $tabs < 10 && ! $this->buttonState($browser)['focused']; $tabs++) {
                $browser->driver->getKeyboard()->sendKeys(WebDriverKeys::TAB);
            }

            $tabbed = $this->buttonState($browser);
            $this->assertTrue($tabbed['focused']);
            $this->assertNotSame('none', $tabbed['shadow']);

            // Pressed with the mouse it takes the focus, with no ring. The
            // mouse is let go only after the look is read: a click starts
            // the search again and the button goes.
            $browser->click('[data-search-input]')
                ->clickAndHold('[data-action="reset-search"]');

            $pressed = $this->buttonState($browser);
            $this->assertSame('36px', $pressed['minHeight']);
            $this->assertSame('8px', $pressed['radius']);
            $this->assertTrue($pressed['focused']);
            $this->assertSame('none', $pressed['shadow']);

            $browser->releaseMouse()
                ->waitUntilMissing('[data-action="reset-search"]');
        });
    }

    public function test_a_card_is_outlined_in_the_line_colour_of_the_theme(): void
    {
        $admin = $this->admin();
        // One page, so the list is a table and not the card of an empty list.
        Page::query()->create(['name' => 'About us', 'code' => 'about']);

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages')
                // The table itself, not only the search above it: the script reads its style.
                ->waitFor('[dusk="data-table"]');

            $card = $browser->script(<<<'JS'
                const table = document.querySelector('[dusk="data-table"]');
                const probe = document.createElement('div');
                probe.style.color = getComputedStyle(document.documentElement).getPropertyValue('--atrium-line');
                document.body.append(probe);
                const line = getComputedStyle(probe).color;
                probe.remove();
                return { shadow: getComputedStyle(table).boxShadow, radius: getComputedStyle(table).borderTopLeftRadius, line };
            JS)[0];

            $this->assertStringContainsString($card['line'].' 0px 0px 0px 1px', $card['shadow']);
            $this->assertSame('12px', $card['radius']);
        });
    }

    /**
     * Logs in, opens the pages and adds "About us" to the header menu: the
     * menus module answers with a success.
     */
    private function addToHeaderMenu(Browser $browser): Page
    {
        $admin = $this->admin();
        $about = Page::query()->create(['name' => 'About us', 'code' => 'about']);
        Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);

        $browser->loginAs($admin, 'admin')
            ->visit('/admin/pages')
            // The actions of a row are in its menu.
            ->waitFor("[data-row-id=\"{$about->id}\"] [data-action=\"row-menu\"]")
            ->click("[data-row-id=\"{$about->id}\"] [data-action=\"row-menu\"]")
            ->waitFor('[data-menu] [data-action="add-to-header-menu"]')
            ->click('[data-menu] [data-action="add-to-header-menu"]')
            ->waitFor('[data-flash="success"]')
            ->assertSeeIn('[data-flash="success"]', '“About us” is added to the end of the header menu.')
            ->assertAttribute('[data-flash="success"]', 'role', 'status');

        return $about;
    }

    /**
     * @return array<string, mixed>
     */
    private function buttonState(Browser $browser): array
    {
        return $browser->script(<<<'JS'
            const button = document.querySelector('[data-action="reset-search"]');
            return {
                minHeight: getComputedStyle(button).minHeight,
                radius: getComputedStyle(button).borderTopLeftRadius,
                focused: document.activeElement === button,
                shadow: getComputedStyle(button).boxShadow,
            };
        JS)[0];
    }
}
