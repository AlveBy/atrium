<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Models\Site;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;

/**
 * The site being edited, at the top of the sidebar: the card says which one
 * it is, and with more than one site it is the switch.
 */
final class SiteSwitcherTest extends AdminTestCase
{
    /**
     * The list of sites is cached across requests, and a fresh database does
     * not empty the cache: a site of the previous test would still be listed.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_with_two_sites_the_card_above_the_menu_switches_the_site(): void
    {
        $admin = $this->admin();
        $main = Site::query()->where('code', 'main')->sole();
        $second = Site::query()->create(['name' => 'Spring landing', 'code' => 'spring', 'domains' => ['spring.example.com']]);
        $address = (string) preg_replace('#^https?://#', '', rtrim((string) config('app.url'), '/'));

        $this->browse(function (Browser $browser) use ($admin, $main, $second, $address): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('aside [data-site-card] [data-site-switcher]')
                ->assertMissing('header [data-site-switcher]')
                ->assertSeeIn('aside [data-site-card]', __('atrium::layout.site', [], 'en'))
                ->assertSeeIn('[data-site-name]', $main->name)
                ->assertSeeIn('[data-site-address]', $address)
                ->assertAttribute('[data-site-switcher]', 'aria-label', __('atrium::layout.site', [], 'en'))
                ->assertAttribute('[data-site-switcher]', 'title', __('atrium::layout.site_hint', [], 'en'));

            $place = $browser->script(<<<'JS'
                const card = document.querySelector('[data-site-card]').getBoundingClientRect();
                const nav = document.querySelector('aside nav').getBoundingClientRect();
                // A click anywhere on the card lands on the select.
                const at = (x, y) => document.elementFromPoint(x, y)?.matches('[data-site-switcher]');
                return {
                    aboveMenu: card.bottom <= nav.top,
                    covered: at(card.left + 4, card.top + 4) && at(card.right - 4, card.bottom - 4) && at(card.left + card.width / 2, card.top + card.height / 2),
                    // The select speaks for the card; its words are not read twice.
                    hidden: document.querySelector('[data-site-name]').parentElement.getAttribute('aria-hidden'),
                };
            JS)[0];

            $this->assertTrue($place['aboveMenu']);
            $this->assertTrue($place['covered']);
            $this->assertSame('true', $place['hidden']);

            $browser->select('[data-site-switcher]', (string) $second->id)
                ->waitForTextIn('[data-site-name]', 'Spring landing')
                ->assertSeeIn('[data-site-address]', 'spring.example.com')
                ->assertValue('[data-site-switcher]', (string) $second->id);
        });
    }

    public function test_with_one_site_the_card_only_says_which_site_it_is(): void
    {
        $admin = $this->admin();
        $main = Site::query()->where('code', 'main')->sole();

        $this->browse(function (Browser $browser) use ($admin, $main): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('aside [data-site-card]')
                ->assertSeeIn('[data-site-name]', $main->name)
                ->assertMissing('[data-site-switcher]');

            // Nothing on top of it, so screen readers read the card itself.
            $this->assertNull($browser->script(
                "return document.querySelector('[data-site-name]').parentElement.getAttribute('aria-hidden');"
            )[0]);
        });
    }

    public function test_a_narrowed_sidebar_keeps_the_letter_of_the_site_and_the_switch(): void
    {
        $admin = $this->admin();
        $letter = mb_strtoupper(mb_substr(trim(Site::query()->where('code', 'main')->sole()->name), 0, 1));
        $second = Site::query()->create(['name' => 'Spring landing', 'code' => 'spring', 'domains' => ['spring.example.com']]);

        $this->browse(function (Browser $browser) use ($admin, $letter, $second): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-site-switcher]')
                ->assertVisible('[data-site-name]')
                ->click('[data-action="collapse-sidebar"]')
                ->waitUntilMissing('[data-site-name]')
                ->assertSeeIn('[data-site-card]', $letter)
                ->select('[data-site-switcher]', (string) $second->id)
                ->waitUsing(5, 100, fn () => $browser->value('[data-site-switcher]') === (string) $second->id)
                ->assertSeeIn('[data-site-card]', 'S');
        });
    }

    public function test_on_a_phone_the_card_waits_in_the_menu_and_a_long_name_stays_inside_it(): void
    {
        $admin = $this->admin();
        Site::query()->create(['name' => 'Second site with a long name that does not fit', 'code' => 'second']);

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST',
                ['cmd' => 'Emulation.setDeviceMetricsOverride', 'params' => ['width' => 375, 'height' => 812, 'deviceScaleFactor' => 2, 'mobile' => true]]);

            try {
                $browser->loginAs($admin, 'admin')
                    ->visit('/admin')
                    ->waitFor('[data-action="open-sidebar"]');

                // Closed, the menu and its card are off the screen.
                $this->assertLessThanOrEqual(0, $browser->script(
                    "return document.querySelector('[data-site-card]').getBoundingClientRect().right;"
                )[0]);

                $browser->click('[data-action="open-sidebar"]')
                    ->waitUsing(5, 100, fn () => $browser->script(
                        "return document.querySelector('[data-site-card]').getBoundingClientRect().left;"
                    )[0] >= 0)
                    ->select('[data-site-switcher]', (string) Site::query()->where('code', 'second')->sole()->id)
                    ->waitForTextIn('[data-site-name]', 'Second site with a long name');

                // The same page with another site: the menu stays open on it.
                $this->assertGreaterThanOrEqual(0, $browser->script(
                    "return document.querySelector('[data-site-card]').getBoundingClientRect().left;"
                )[0]);

                $fit = $browser->script(<<<'JS'
                    const card = document.querySelector('[data-site-card]');
                    const name = document.querySelector('[data-site-name]');
                    const aside = document.querySelector('aside').getBoundingClientRect();
                    const box = card.getBoundingClientRect();
                    return { inside: box.left >= aside.left && box.right <= aside.right, cut: name.scrollWidth > name.clientWidth };
                JS)[0];

                $this->assertTrue($fit['inside']);
                // Cut with an ellipsis, not pushing the card wider.
                $this->assertTrue($fit['cut']);
            } finally {
                $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST',
                    ['cmd' => 'Emulation.clearDeviceMetricsOverride', 'params' => (object) []]);
            }
        });
    }
}
