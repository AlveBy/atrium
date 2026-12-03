<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Laravel\Dusk\Browser;

/**
 * The sidebar groups the screens of one module package: "Tracker" holds the
 * projects, the tasks and their reference lists. A group opens by itself on
 * a page inside it, keeps what the person did with it, opens beside the
 * narrow sidebar, and works from the keyboard.
 */
final class MenuGroupsTest extends AdminTestCase
{
    private const TRACKER = '[data-menu-group="tracker"]';

    private const CATALOG = '[data-menu-group="catalog"]';

    /**
     * The contrast of an element's text with the first background under it
     * that is not transparent (WCAG 2), and whether it is marked by more
     * than colour: weight and the bar on its left.
     */
    private const LOOK = <<<'JS'
        const rgb = (value) => (value.match(/[\d.]+/g) || []).map(Number);
        const luminance = ([r, g, b]) => [r, g, b]
            .map((c) => c / 255)
            .map((c) => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4))
            .reduce((sum, c, i) => sum + c * [0.2126, 0.7152, 0.0722][i], 0);
        const look = (selector) => {
            const element = document.querySelector(selector);
            let back = element;
            while (back && (rgb(getComputedStyle(back).backgroundColor)[3] === 0 || getComputedStyle(back).backgroundColor === 'transparent')) back = back.parentElement;
            const [a, b] = [luminance(rgb(getComputedStyle(element).color)), luminance(rgb(getComputedStyle(back).backgroundColor))];
            return {
                contrast: (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05),
                weight: Number(getComputedStyle(element).fontWeight),
                bar: getComputedStyle(element).boxShadow.includes('inset'),
            };
        };
    JS;

    public function test_a_group_opens_on_a_page_inside_it_and_keeps_what_the_person_did(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(1440, 1400)
                ->loginAs($admin, 'admin')
                ->visit('/admin/tracker_statuses')
                ->waitFor(self::TRACKER);
            $browser->script('localStorage.removeItem("atrium.menu.groups");');

            // The page is inside "Tracker": open, the page's entry marked by more than colour.
            $browser->assertSeeIn(self::TRACKER, 'Tracker')
                ->assertAttribute(self::TRACKER, 'aria-expanded', 'true')
                ->assertVisible('[data-menu-route="admin.tracker_statuses.index"][aria-current="page"]');
            $current = $browser->script(self::LOOK.'return look(\'[data-menu-route="admin.tracker_statuses.index"]\');')[0];
            $this->assertTrue($current['bar']);
            $this->assertSame(600, $current['weight']);
            $this->assertGreaterThanOrEqual(4.5, $current['contrast']);
            $this->assertGreaterThanOrEqual(4.5, $browser->script(self::LOOK.'return look(\'[data-menu-route="admin.tracker_priorities.index"]\').contrast;')[0]);

            // The main lists first, the reference lists after them.
            $this->assertSame(
                ['admin.tracker_projects.index', 'admin.tracker_tasks.index', 'admin.tracker_statuses.index', 'admin.tracker_issue_types.index', 'admin.tracker_priorities.index'],
                array_slice($browser->script('return [...document.querySelectorAll("#menu-group-tracker a")].map((a) => a.dataset.menuRoute);')[0], 0, 5),
            );

            // Another group stays closed, its entries out of sight.
            $browser->assertAttribute(self::CATALOG, 'aria-expanded', 'false')
                ->assertAttribute(self::CATALOG, 'aria-controls', 'menu-group-catalog')
                ->assertMissing('[data-menu-route="admin.catalog_products.index"]');

            // Opened from the keyboard, and still open after a reload.
            $browser->script('document.querySelector(\''.self::CATALOG.'\').focus();');
            $browser->keys(self::CATALOG, '{enter}')
                ->waitFor('[data-menu-route="admin.catalog_products.index"]')
                ->assertAttribute(self::CATALOG, 'aria-expanded', 'true')
                ->refresh()
                ->waitFor(self::CATALOG)
                ->assertAttribute(self::CATALOG, 'aria-expanded', 'true')
                ->assertVisible('[data-menu-route="admin.catalog_sections.index"]');

            // Closed with the space bar, and still closed after a reload.
            $browser->keys(self::CATALOG, '{space}')
                ->waitUntilMissing('[data-menu-route="admin.catalog_products.index"]')
                ->refresh()
                ->waitFor(self::CATALOG)
                ->assertAttribute(self::CATALOG, 'aria-expanded', 'false')
                ->assertMissing('[data-menu-route="admin.catalog_products.index"]');

            // Closed by hand, the group of the page shows where the person is.
            $browser->click(self::TRACKER)
                ->waitUntilMissing('[data-menu-route="admin.tracker_statuses.index"]')
                ->assertAttribute(self::TRACKER, 'aria-expanded', 'false');
            $this->assertTrue($browser->script(self::LOOK.'return look(\''.self::TRACKER.'\').bar;')[0]);
            $this->assertFalse($browser->script(self::LOOK.'return look(\''.self::CATALOG.'\').bar;')[0]);
        });
    }

    public function test_the_narrow_sidebar_opens_a_group_beside_it(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(1440, 1000)
                ->loginAs($admin, 'admin')
                ->visit('/admin/tracker_statuses')
                ->waitFor(self::TRACKER)
                ->click('[data-action="collapse-sidebar"]')
                // The sidebar slides for 300 ms; the list opens where the button ends.
                ->waitUntil('document.querySelector("aside").getBoundingClientRect().width === 80');

            // Icons only: the group is named for screen readers and marked by its bar.
            $browser->assertDontSeeIn(self::TRACKER, 'Tracker')
                ->assertAttribute(self::TRACKER, 'aria-label', 'Tracker')
                ->assertAttribute(self::TRACKER, 'aria-expanded', 'false')
                ->assertMissing('[data-menu-flyout="tracker"]');
            $this->assertTrue($browser->script(self::LOOK.'return look(\''.self::TRACKER.'\').bar;')[0]);

            $browser->click(self::TRACKER)
                ->waitFor('[data-menu-flyout="tracker"]')
                ->assertAttribute(self::TRACKER, 'aria-expanded', 'true')
                ->assertVisible('[data-menu-flyout="tracker"] [data-menu-route="admin.tracker_tasks.index"]');
            // Headed by the group's name, beside the sidebar.
            $this->assertSame(['Tracker'], $browser->script('return document.querySelector(\'[data-menu-flyout="tracker"] li[aria-hidden]\').textContent.trim();'));
            $this->assertTrue($browser->script(
                'return document.querySelector(\'[data-menu-flyout="tracker"]\').getBoundingClientRect().left >= document.querySelector("aside").getBoundingClientRect().right;'
            )[0]);
            $this->assertGreaterThanOrEqual(4.5, $browser->script(self::LOOK.'return look(\'[data-menu-flyout="tracker"] [data-menu-route="admin.tracker_tasks.index"]\').contrast;')[0]);
            $this->assertGreaterThanOrEqual(4.5, $browser->script(self::LOOK.'return look(\'[data-menu-flyout="tracker"] li[aria-hidden]\').contrast;')[0]);

            // Escape closes it and gives the focus back to the group.
            $browser->keys('[data-menu-flyout="tracker"] [data-menu-route="admin.tracker_tasks.index"]', '{escape}')
                ->waitUntilMissing('[data-menu-flyout="tracker"]')
                ->assertAttribute(self::TRACKER, 'aria-expanded', 'false');
            $this->assertSame(['tracker'], $browser->script('return document.activeElement.dataset.menuGroup;'));

            // A click elsewhere closes it too.
            $browser->click(self::TRACKER)
                ->waitFor('[data-menu-flyout="tracker"]')
                ->clickAtPoint(1300, 750)
                ->waitUntilMissing('[data-menu-flyout="tracker"]');

            // An entry is a visit; the list closes behind it.
            $browser->click(self::TRACKER)
                ->waitFor('[data-menu-flyout="tracker"]')
                ->click('[data-menu-flyout="tracker"] [data-menu-route="admin.tracker_tasks.index"]')
                ->waitForLocation('/admin/tracker_tasks')
                ->waitUntilMissing('[data-menu-flyout="tracker"]')
                ->assertPresent('[data-menu-route="admin.tracker_tasks.index"][aria-current="page"]');

            // Wide again: the group is open under its button, nothing beside it.
            $browser->click('[data-action="collapse-sidebar"]')
                ->waitUntil('document.querySelector("aside").getBoundingClientRect().width === 256')
                ->assertSeeIn(self::TRACKER, 'Tracker')
                ->assertVisible('#menu-group-tracker [data-menu-route="admin.tracker_tasks.index"]')
                ->assertMissing('[data-menu-flyout="tracker"]');
        });
    }

    public function test_a_group_says_what_its_module_is_for(): void
    {
        $admin = $this->admin();
        $line = __('atrium-tracker::help.groups.tracker');
        $about = '#menu-group-tracker-about';

        $this->browse(function (Browser $browser) use ($admin, $line, $about): void {
            $browser->resize(1440, 1000)
                ->loginAs($admin, 'admin')
                ->visit('/admin/tracker_statuses')
                ->waitFor(self::TRACKER);
            $browser->script('localStorage.removeItem("atrium.menu.groups");');

            // Under the open group, read out with its button, and readable.
            $browser->assertSeeIn($about, $line)
                ->assertAttribute(self::TRACKER, 'aria-describedby', 'menu-group-tracker-about')
                ->assertAttribute(self::TRACKER, 'title', $line);
            $this->assertGreaterThanOrEqual(4.5, $browser->script(self::LOOK.'return look(\''.$about.'\').contrast;')[0]);

            // A closed group keeps it out of sight, but still in its tooltip.
            $browser->assertMissing('#menu-group-catalog-about')
                ->assertAttribute(self::CATALOG, 'title', __('atrium-catalog::help.groups.catalog'))
                ->click(self::TRACKER)
                ->waitUntilMissing($about);

            // The narrow sidebar: under the group's name, beside the sidebar.
            $browser->click('[data-action="collapse-sidebar"]')
                ->waitUntil('document.querySelector("aside").getBoundingClientRect().width === 80')
                ->assertAttribute(self::TRACKER, 'title', 'Tracker')
                ->click(self::TRACKER)
                ->waitFor('[data-menu-flyout="tracker"]')
                ->assertSeeIn('[data-menu-flyout="tracker"] '.$about, $line)
                ->assertAttribute(self::TRACKER, 'aria-describedby', 'menu-group-tracker-about');
            $this->assertGreaterThanOrEqual(4.5, $browser->script(self::LOOK.'return look(\'[data-menu-flyout="tracker"] '.$about.'\').contrast;')[0]);

            $browser->click('[data-action="collapse-sidebar"]')
                ->waitUntil('document.querySelector("aside").getBoundingClientRect().width === 256');
        });
    }
}
