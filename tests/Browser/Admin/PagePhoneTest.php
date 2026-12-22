<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\Chrome\ChromeDevToolsDriver;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/** The page editor on a phone: a bar at the bottom opens the panels over the page. */
final class PagePhoneTest extends AdminTestCase
{
    use EditsPageBlocks;

    /** The canvas of the page, drawn, in a window of the size given. */
    private function openCanvas(Browser $browser, Page $page, int $width, int $height): void
    {
        $browser->resize($width, $height)
            ->visit("/admin/pages/{$page->id}/builder/layout")
            ->waitFor('@builder-view-canvas')
            ->click('@builder-view-canvas')
            ->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
        $this->drawn($browser);
    }

    /** Whether an element of the editor starts inside the window, not only in the page. */
    private function shown(Browser $browser, string $dusk): bool
    {
        return (bool) $browser->script('const el = document.querySelector(\'[dusk="'.$dusk.'"]\'); const box = el?.getBoundingClientRect(); return Boolean(box && box.width > 0 && box.height > 0 && box.top >= 0 && box.top < innerHeight && getComputedStyle(el).visibility !== "hidden");')[0];
    }

    /** @return list<string> the ids of the blocks of the page, as the draft holds them */
    private function blocksKept(Page $page): array
    {
        $tree = app(Revisions::class)->draft($page->fresh(), 'layout')->values['layout'];

        return array_merge(...array_map(static fn (array $section): array => array_merge(...array_map(static fn (array $column): array => array_column($column['blocks'] ?? [], 'id'), $section['columns'])), $tree['sections']));
    }

    /**
     * Presses a part of the page and waits until the page shows it as selected.
     * The window is a phone's: the frame is below the fold, so it is pressed
     * where it is, not by moving the pointer over the window.
     */
    private function select(Browser $browser, string $selector): void
    {
        $browser->script('document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector('.json_encode($selector).').click();');
        $browser->waitUntil('Boolean(document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-builder-selected]\'))');
    }

    public function test_the_bar_opens_one_panel_at_a_time_over_the_page(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            try {
                $browser->loginAs($admin, 'admin');
                $this->openCanvas($browser, $page, 390, 844);

                // A phone starts on the phone width, with nothing but the bar around the page.
                $browser->assertAttribute('@builder-frame', 'data-screen', 'phone')
                    ->assertVisible('@builder-bar')
                    ->assertMissing('@builder-sheet-settings')
                    ->assertMissing('@builder-screen-phone');
                $this->assertFalse($this->shown($browser, 'layout-panel'));

                // Settings: the panel of what is selected opens over the page, and its tab says it is open.
                $browser->assertAttribute('@bar-settings', 'aria-expanded', 'false');
                $this->select($browser, '[data-block-id="b1"]');
                $browser->click('@bar-settings')
                    ->waitFor('@builder-sheet-settings')
                    ->assertAttribute('@bar-settings', 'aria-expanded', 'true')
                    ->assertSeeIn('@bar-settings', '✓')
                    ->assertSeeIn('@layout-panel-title', 'block 1');
                $this->assertTrue($this->shown($browser, 'layout-panel'));

                // Another tab replaces it; the same tab, the close button and Esc put it away.
                $browser->click('@bar-structure')
                    ->waitFor('@builder-sheet-structure')
                    ->waitFor('@builder-outline')
                    ->assertAttribute('@bar-settings', 'aria-expanded', 'false')
                    ->assertAttribute('@bar-structure', 'aria-expanded', 'true');
                $this->assertFalse($this->shown($browser, 'layout-panel'));
                $browser->click('@bar-structure')->waitUntilMissing('@builder-sheet-structure');

                $browser->click('@bar-settings')->waitFor('@builder-sheet-settings')->click('@sheet-close-settings')->waitUntilMissing('@builder-sheet-settings');

                // Opening a panel puts the keyboard on its close button, so Esc is pressed there.
                $browser->click('@bar-screen')->waitFor('@builder-sheet-screen')
                    ->waitUntil('document.activeElement?.dataset.control === "close:screen"');
                $browser->driver->action()->sendKeys(null, WebDriverKeys::ESCAPE)->perform();
                $browser->waitUntilMissing('@builder-sheet-screen')
                    ->waitUntil('document.activeElement?.dataset.control === "panel:screen"');
            } finally {
                $browser->resize(1920, 1080);
            }
        });
    }

    public function test_blocks_are_added_and_the_screen_is_chosen_from_the_bar(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            try {
                $browser->loginAs($admin, 'admin');
                $this->openCanvas($browser, $page, 390, 844);

                // A block pressed in the Add panel goes after what is selected, and the panel makes room for the page.
                $this->select($browser, '[data-block-id="b1"]');
                $browser->click('@bar-add')
                    ->waitFor('@sheet-add')
                    ->click('@builder-add-text')
                    ->waitUntilMissing('@builder-sheet-add');
                $this->said($browser, 'Added: Section 1, column 1, block 2 (Text)');
                $this->editorIs($browser, 'draft');
                $this->assertCount(2, $this->blocksKept($page));

                // A section is added from the same panel.
                $browser->click('@bar-add')->waitFor('@sheet-add')->click('@sheet-add-section')->waitUntilMissing('@builder-sheet-add');
                $this->said($browser, 'Added: Section 2');

                // The screen width is chosen in its own panel, and the page is drawn at it.
                $browser->click('@bar-screen')->waitFor('@sheet-screens')
                    ->assertAttribute('@builder-screen-phone', 'aria-pressed', 'true')
                    ->click('@builder-screen-tablet')
                    ->assertAttribute('@builder-screen-tablet', 'aria-pressed', 'true')
                    ->assertAttribute('@builder-frame', 'data-screen', 'tablet');
            } finally {
                $browser->resize(1920, 1080);
            }
        });
    }

    /** The window is not narrower than 500 pixels: the width of a phone is emulated, as the browser's own tools do. */
    private function emulatePhone(Browser $browser, bool $on): void
    {
        $tools = new ChromeDevToolsDriver($browser->driver);

        if ($on) {
            $tools->execute('Emulation.setDeviceMetricsOverride', ['width' => 390, 'height' => 844, 'deviceScaleFactor' => 3, 'mobile' => true]);
        } else {
            $tools->execute('Emulation.clearDeviceMetricsOverride');
        }
    }

    /** Whether the page is wider than the window, so that it scrolls sideways. */
    private function scrollsSideways(Browser $browser): bool
    {
        return (bool) $browser->script('return document.documentElement.scrollWidth > innerWidth;')[0];
    }

    /** @return array{left:float,right:float,height:float} where an element is in the window */
    private function boxOf(Browser $browser, string $dusk): array
    {
        return $browser->script('const box = document.querySelector(\'[dusk="'.$dusk.'"]\').getBoundingClientRect(); return {left: box.left, right: box.right, height: box.height};')[0];
    }

    public function test_at_390_pixels_nothing_scrolls_sideways_and_the_tabs_are_finger_sized(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            try {
                $browser->loginAs($admin, 'admin');
                $this->emulatePhone($browser, true);
                $this->openCanvas($browser, $page, 500, 900);

                $this->assertSame(390, $browser->script('return innerWidth;')[0]);
                $this->assertFalse($this->scrollsSideways($browser));
                $browser->assertAttribute('@builder-frame', 'data-screen', 'phone');

                // The four tabs are in the window side by side, each at least a finger high.
                foreach (['add', 'structure', 'settings', 'screen'] as $tab) {
                    $box = $this->boxOf($browser, "bar-{$tab}");
                    $this->assertGreaterThanOrEqual(44, $box['height'], "Tab {$tab} is too low");
                    $this->assertGreaterThanOrEqual(0, $box['left'], "Tab {$tab} starts outside the window");
                    $this->assertLessThanOrEqual(390, $box['right'], "Tab {$tab} ends outside the window");
                }

                // Each panel opens inside the window width and is closed again by its button.
                $this->select($browser, '[data-block-id="b1"]');

                foreach (['add', 'structure', 'settings', 'screen'] as $tab) {
                    $browser->click("@bar-{$tab}")->waitFor("@builder-sheet-{$tab}");
                    $box = $this->boxOf($browser, "builder-sheet-{$tab}");
                    $this->assertGreaterThanOrEqual(0, $box['left'], "The {$tab} panel starts outside the window");
                    $this->assertLessThanOrEqual(390, $box['right'], "The {$tab} panel ends outside the window");
                    $this->assertFalse($this->scrollsSideways($browser), "The {$tab} panel makes the page scroll sideways");
                    $this->assertGreaterThanOrEqual(44, $this->boxOf($browser, "sheet-close-{$tab}")['height']);

                    $browser->click("@sheet-close-{$tab}")->waitUntilMissing("@builder-sheet-{$tab}");
                }
            } finally {
                $this->emulatePhone($browser, false);
                $browser->resize(1920, 1080);
            }
        });
    }

    public function test_a_wide_window_has_no_bar_and_keeps_the_settings_beside_the_page(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openCanvas($browser, $page, 1920, 1080);

            $browser->assertMissing('@builder-bar')
                ->assertMissing('@builder-sheet-settings')
                ->assertAttribute('@builder-frame', 'data-screen', 'desktop')
                ->assertVisible('@builder-screen-phone')
                ->assertVisible('@layout-panel');
        });
    }
}
