<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverBy;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * The canvas of the page editor: the page as the site draws it, where the
 * part under the pointer is framed and named and a click selects it, with
 * the structure one switch away.
 */
final class PageCanvasTest extends AdminTestCase
{
    use EditsPageBlocks;

    public function test_the_page_is_edited_on_a_canvas_that_names_what_is_pointed_at_and_selected(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'Warm loaves</p><h2>Fresh bread every morning</h2><p>Baked at dawn'), $this->buttonBlock('b2', 'Order')]],
            [[['id' => 'b3', 'type' => 'text', 'settings' => ['html' => ['en' => '<h3>A heading that is longer than forty letters in all</h3>']]]]],
        ]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                // As for someone who has not chosen a view yet.
                ->script('localStorage.removeItem("atrium.builder.view");');
            // The canvas opens first: no structure and no palette beside it.
            $browser->refresh()
                ->waitFor('[dusk="builder-workspace"][data-view="canvas"]')
                ->assertAttribute('@builder-view-canvas', 'aria-pressed', 'true')
                ->assertAttribute('@builder-view-outline', 'aria-pressed', 'false')
                ->assertSeeIn('@builder-view-canvas', '✓')
                ->assertMissing('@builder-outline')
                ->assertPresent('@layout-panel')
                ->assertMissing('@canvas-empty');
            $this->drawn($browser);

            // The pointer over a block: a dashed frame named by its type.
            $this->pointInPreview($browser, '[data-block-id="b2"]');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b2"][data-builder-hover="Button"]')
                ->assertMissing('[data-builder-selected]'));
            // Over the edge of a section: its number and the start of its heading.
            $this->pointInPreview($browser, '[data-section-id="s2"]', 6);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-section-id="s2"][data-builder-hover="Section 2 · A heading that is longer than forty let…"]')
                ->assertMissing('[data-block-id="b2"][data-builder-hover]'));
            $browser->screenshot('site-builder/canvas-hover');

            // A click selects: the frame turns solid and says so in words.
            $this->clickInPreview($browser, '[data-section-id="s1"]', 6);
            $browser->waitForTextIn('@layout-panel-title', 'Section 1');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-section-id="s1"][data-builder-selected="Selected: Section 1 · Fresh bread every morning"]')
                ->assertMissing('[data-section-id="s1"][data-builder-hover]')
                ->assertMissing('[data-builder-parent]'));

            // A block of it: the section around it is marked as its parent.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 1 (Text)');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"][data-builder-selected="Selected: Text"]')
                ->assertPresent('[data-section-id="s1"][data-builder-parent="Section 1 · Fresh bread every morning"]')
                ->assertMissing('[data-section-id="s1"][data-builder-selected]')
                ->assertMissing('[data-block-id="b1"][data-builder-hover]'));
            $browser->screenshot('site-builder/canvas');

            // The pointer off the page: nothing is framed for it.
            $browser->driver->action()->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="layout-panel-title"]')))->perform();
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitUntilMissing('[data-builder-hover]')
                ->assertPresent('[data-block-id="b1"][data-builder-selected]'));

            // A section added from the canvas comes last and is selected.
            $browser->click('@canvas-add-section')
                ->waitForTextIn('@layout-panel-title', 'Section 3');
            $this->editorIs($browser, 'unsaved');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-section-id][data-builder-selected="Selected: Section 3"]'));

            // The ready sections open from the canvas too.
            $browser->click('@canvas-add-ready-section')
                ->waitFor('@builder-sections')
                ->keys('@builder-sections-search', '{escape}')
                ->waitUntilMissing('@builder-sections');

            // The structure is the editor as it was; the choice is kept for next time.
            $browser->click('@builder-view-outline')
                ->waitFor('@builder-outline')
                ->assertAttribute('@builder-view-outline', 'aria-pressed', 'true')
                ->assertAttribute('@builder-workspace', 'data-view', 'outline')
                ->assertPresent('@layout-select-section-2')
                ->assertMissing('@canvas-add-section')
                ->assertAttribute('@layout-select-section-2', 'aria-current', 'true');
            $this->toTop($browser);
            $browser->click('@builder-save-draft');
            $this->editorIs($browser, 'draft');

            $browser->refresh()
                ->waitFor('[dusk="builder-workspace"][data-view="outline"]')
                ->assertPresent('@builder-outline')
                ->click('@builder-view-canvas')
                ->waitFor('[dusk="builder-workspace"][data-view="canvas"]')
                ->assertMissing('@builder-outline');
        });

        $this->assertCount(2, $page->fresh()->layout['sections'], 'Nothing was published');
    }

    public function test_an_empty_page_says_so_on_the_canvas(): void
    {
        $admin = $this->admin();
        $page = Page::query()->create(['name' => 'Blank', 'code' => 'blank', 'layout' => ['version' => 1, 'sections' => []]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->waitFor('@builder-templates')
                ->click('@builder-view-canvas')
                ->click('@builder-template-empty')
                ->waitFor('@canvas-empty')
                ->assertSeeIn('@canvas-empty', 'No sections yet. Add one to build the page from blocks.')
                ->click('@canvas-add-section')
                ->waitUntilMissing('@canvas-empty')
                ->waitForTextIn('@layout-panel-title', 'Section 1');
        });
    }
}
