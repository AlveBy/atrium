<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Menus\Models\Menu;
use Atrium\Pages\Models\Page;
use Atrium\Team\Models\Member;
use Facebook\WebDriver\Remote\RemoteTargetLocator;
use Laravel\Dusk\Browser;

/**
 * "Themes and templates": what the packages offer, installed on a site in
 * one click after a preview, and undone.
 */
final class DesignsTest extends AdminTestCase
{
    private const INSTALL = '[data-action="install"]';

    private const ENTRY = 'aside [data-menu-route="admin.designs.index"]';

    public function test_a_theme_is_previewed_put_on_the_site_and_taken_off_again(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(1440, 900)
                ->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('aside nav');
            // The entry may sit below the fold of the menu.
            $browser->script('document.querySelector(\''.self::ENTRY.'\').click();');
            $browser->waitFor('[data-page-title="admin.designs"]');
            $this->assertInPanel($browser, 'admin.designs.index');

            $browser->assertSeeIn('[data-page-title="admin.designs"]', 'Themes and templates')
                ->assertSeeIn('[data-skin="clinic"] [data-brings]', 'Light colours')
                ->assertPresent('[data-skin="neutral"] [data-in-use]')
                ->assertSeeIn('[data-template="law"]', 'Law firm')
                ->assertSeeIn('[data-section="history"]', 'Nothing has been installed from here yet.');
            // Every card has its picture, drawn.
            $browser->waitUntil('[...document.querySelectorAll("img[data-picture]")].length === document.querySelectorAll("article").length && [...document.querySelectorAll("img[data-picture]")].every((image) => image.complete && image.naturalWidth > 0)', 10, 'Not every card has a picture.')
                ->screenshot('designs/screen');

            $browser->click('[data-skin="clinic"] [data-action="see"]')
                ->waitFor('[data-page-title="admin.designs.show"]')
                ->assertAttribute('[data-look]', 'data-status', 'switch')
                ->screenshot('designs/theme-preview');
            // The preview changed nothing.
            $this->assertNull($this->skin());

            $browser->click(self::INSTALL)
                ->waitFor('[data-flash="success"]')
                ->assertSeeIn('[data-flash="success"]', 'is installed.')
                ->assertPresent('[data-skin="clinic"] [data-in-use]')
                ->assertMissing('[data-skin="clinic"] [data-action="see"]')
                ->assertMissing('[data-skin="neutral"] [data-in-use]')
                ->assertSeeIn('tr[data-install]', 'Ada Admin');
            $this->assertSame('clinic', $this->skin());

            $browser->visit('/');
            $this->assertSame('clinic', $this->worn($browser));

            $browser->visit('/admin/designs')
                ->waitFor('tr[data-install]')
                ->click('tr[data-install] [data-action="undo"]')
                ->waitFor('[data-page-title="admin.designs.removal"]')
                ->assertAttribute('[data-look]', 'data-status', 'restore')
                ->click('[data-action="confirm-undo"]')
                ->waitFor('[data-flash="success"]')
                ->assertSeeIn('[data-flash="success"]', 'is undone.')
                ->assertPresent('[data-skin="neutral"] [data-in-use]')
                ->assertMissing('tr[data-install]');
            $this->assertNull($this->skin());

            $browser->visit('/');
            $this->assertNull($this->worn($browser));
        });
    }

    public function test_a_site_template_is_previewed_installed_read_on_the_site_and_undone(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(1440, 900)
                ->loginAs($admin, 'admin')
                ->visit('/admin/designs')
                ->waitFor('[data-template="law"]')
                ->assertMissing('[data-template="law"] [data-added]')
                ->click('[data-template="law"] [data-action="see"]')
                ->waitFor('[data-plan="records"]')
                ->assertAttribute('[data-look]', 'data-status', 'missing')
                ->assertSeeIn('[data-plan="records"]', 'Practice areas')
                ->assertSeeIn('[data-plan="records"] tr[data-status="new"]', 'Will be created')
                ->assertMissing('[data-plan="records"] tr[data-status="kept"]')
                ->assertEnabled(self::INSTALL)
                ->screenshot('designs/template-preview');
            // The preview changed nothing.
            $this->assertSame(0, Page::query()->count());

            $browser->click(self::INSTALL)
                ->waitFor('[data-flash="success"]', 20)
                ->assertPresent('[data-template="law"] [data-added]')
                ->screenshot('designs/installed');
            $this->assertSame(6, Member::query()->count());
            $this->assertSame(1, Menu::query()->where('code', 'header')->count());

            $browser->visit('/practice')
                ->assertSee('Practice areas')
                ->assertSeeIn('header', 'About the firm')
                ->assertSeeIn('header', 'Team');

            // Once more: all of it is there, and nothing is offered.
            $browser->visit('/admin/designs/template/law')
                ->waitFor('[data-nothing]')
                ->assertDisabled(self::INSTALL)
                ->assertMissing('[data-plan="records"] tr[data-status="new"]');

            // Somebody rewrites a page; the undo says so beforehand.
            $about = Page::query()->where('code', 'about')->sole();
            $about->setTranslation('name', 'en', 'Our own words')->save();

            $browser->visit('/admin/designs')
                ->waitFor('tr[data-install]')
                ->click('tr[data-install] [data-action="undo"]')
                ->waitFor('[data-plan="records"]')
                ->assertSeeIn('[data-plan="records"]', 'Moves to the trash')
                ->assertCount('[data-edited]', 1)
                ->screenshot('designs/undo');
            $this->assertSame(6, Member::query()->count());

            $browser->click('[data-action="confirm-undo"]')
                ->waitFor('[data-flash="success"]', 20)
                ->assertMissing('[data-template="law"] [data-added]');
            $this->assertSame(0, Page::query()->count());
            $this->assertSame(0, Member::query()->count());
            $this->assertSame(0, Menu::query()->count());

            $browser->visit('/practice')->assertDontSee('Practice areas');

            // What the undo put in the trash comes back with a new install.
            $browser->visit('/admin/designs/template/law')
                ->waitFor('[data-plan="records"] tr[data-status="restore"]')
                ->assertSeeIn('[data-plan="records"] tr[data-status="restore"]', 'Will come back from the trash');
        });
    }

    public function test_nothing_is_installed_after_another_site_is_picked_in_another_tab(): void
    {
        $admin = $this->admin();
        $second = Site::query()->create(['name' => 'Second site', 'code' => 'second']);

        $this->browse(function (Browser $browser) use ($admin, $second): void {
            $browser->resize(1440, 900)
                ->loginAs($admin, 'admin')
                ->visit('/admin/designs/theme/clinic')
                ->waitFor(self::INSTALL);
            $first = $browser->driver->getWindowHandle();

            $browser->driver->switchTo()->newWindow(RemoteTargetLocator::WINDOW_TYPE_TAB);

            try {
                $browser->visit('/admin')
                    ->waitFor('[data-site-switcher]')
                    ->select('[data-site-switcher]', (string) $second->id)
                    ->waitForTextIn('[data-site-name]', 'Second site');
            } finally {
                $browser->driver->close();
                $browser->driver->switchTo()->window($first);
            }

            $browser->click(self::INSTALL)
                ->waitFor('[data-flash="error"]')
                ->assertSeeIn('[data-flash="error"]', 'Another site is chosen now.');
        });

        $this->assertSame([null, null], Site::query()->orderBy('id')->get()->map(static fn (Site $site): ?string => $site->getAttributes()['skin'])->all());
    }

    public function test_the_screen_fits_a_phone(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(375, 812)
                ->loginAs($admin, 'admin')
                ->visit('/admin/designs')
                ->waitFor('[data-template="law"]');
            $this->assertFits($browser);
            $browser->screenshot('designs/screen-phone')
                ->visit('/admin/designs/template/law')
                ->waitFor('[data-plan="records"]');
            $this->assertFits($browser);
            $browser->screenshot('designs/preview-phone');
        });
    }

    public function test_an_administrator_who_is_not_a_superadmin_has_no_such_screen(): void
    {
        $editor = AdminUser::query()->create(['name' => 'Eve Editor', 'email' => 'eve@example.com', 'password' => 'correct-horse', 'is_active' => true]);

        $this->browse(function (Browser $browser) use ($editor): void {
            // The window is the one the test before left.
            $browser->resize(1440, 900)
                ->loginAs($editor, 'admin')
                ->visit('/admin')
                ->waitFor('aside nav')
                ->assertMissing(self::ENTRY)
                ->visit('/admin/designs')
                ->assertSee('403')
                ->assertMissing('[data-page-title="admin.designs"]');
        });
    }

    /** The look saved for the site the panel starts with. */
    private function skin(): ?string
    {
        return Site::query()->where('is_default', true)->sole()->getAttributes()['skin'];
    }

    /** The look the public page open in the browser wears. */
    private function worn(Browser $browser): ?string
    {
        // Dusk looks for elements inside <body>; the skin is on <html>.
        return $browser->script('return document.documentElement.dataset.skin ?? null;')[0];
    }

    /** Nothing sticks out to the right: no sideways scrolling. */
    private function assertFits(Browser $browser): void
    {
        [$page, $screen] = $browser->script('return [document.documentElement.scrollWidth, document.documentElement.clientWidth];')[0];

        $this->assertLessThanOrEqual($screen, $page, "The page is {$page}px wide on a {$screen}px screen.");
    }
}
