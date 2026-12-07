<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Models\MediaItem;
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

    public function test_a_text_is_written_on_the_canvas_where_it_stands(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'Warm loaves'), $this->buttonBlock('b2', 'Order')]],
            [[['id' => 'b3', 'type' => 'text', 'settings' => ['html' => ['en' => '<p>Ask us</p><div data-atrium-embed="form" data-id="1"></div>']]]]],
        ]);
        $stored = fn (): string => $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][0]['settings']['html']['en'];
        $text = '[data-block-id="b1"] .content';

        $this->browse(function (Browser $browser) use ($admin, $page, $stored, $text): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->script('localStorage.removeItem("atrium.builder.view");');
            $browser->refresh()->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
            $this->drawn($browser);

            // Nothing is written until a text is selected.
            $browser->assertMissing('@builder-text-bar')
                ->assertSeeIn('@builder-preview', 'Click a selected text to write in it.');
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitFor('@text-edit')
                ->assertSeeIn('@text-edit', 'Edit text')
                ->assertMissing('@builder-text-toolbar');

            // "Edit text" makes it writable where it stands, the caret at its end.
            $browser->click('@text-edit')->waitFor('@builder-text-toolbar');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-block-id="b1"][data-builder-editing="Editing: Text"]')
                ->assertAttribute($text, 'contenteditable', 'true')
                ->assertAttribute($text, 'role', 'textbox'));
            $browser->assertSeeIn('@builder-preview', 'Writing in the text')
                ->assertAttribute('@text-bold', 'aria-pressed', 'false')
                ->screenshot('site-builder/canvas-text');

            // What is typed is in the page at once, and the editor says it is unsaved.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->keys($text, ' and warm rolls'));
            $this->editorIs($browser, 'unsaved');
            $browser->waitForTextIn('@layout-setting-html .ProseMirror', 'Warm loaves and warm rolls');

            // A format is a button with a word, and says it is on with a tick.
            $browser->click('@text-heading')
                ->waitUntil('document.querySelector(\'[dusk="text-heading"]\').getAttribute("aria-pressed") === "true"')
                ->assertSeeIn('@text-heading', '✓')
                ->assertAttribute('@text-paragraph', 'aria-pressed', 'false');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"] .content h2')
                ->assertSeeIn('[data-block-id="b1"] .content h2', 'Warm loaves and warm rolls'));

            // Escape ends it: the page is drawn as the site draws it, and the keyboard is back on the button.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->keys($text, '{escape}')
                ->waitUntilMissing('[data-builder-editing]'));
            $browser->waitUntil('document.activeElement.getAttribute("dusk") === "text-edit"')
                ->assertMissing('@builder-text-toolbar');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"] h2')
                ->assertSeeIn('[data-block-id="b1"] h2', 'Warm loaves and warm rolls')
                ->assertAttributeMissing($text, 'contenteditable'));
            $this->assertSame('<p>Warm loaves</p>', $stored(), 'Nothing was published');

            // A click on the selected text writes in it; a click on another part ends that and selects it.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitFor('@builder-text-toolbar');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"][data-builder-editing]'));
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitUntilMissing('@builder-text-toolbar')->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 2 (Button)');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertMissing('[data-builder-editing]')
                ->assertPresent('[data-block-id="b2"][data-builder-selected="Selected: Button"]'));
            $browser->assertMissing('@text-edit');

            // Writing nothing is no change: "Done" ends it, and the page is as it was.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertAttributeMissing($text, 'contenteditable'));
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitFor('@text-edit')->click('@text-edit')->waitFor('@text-done')->click('@text-done')
                ->waitUntilMissing('@builder-text-toolbar');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertMissing('[data-builder-editing]'));
            $this->editorIs($browser, 'unsaved');

            // A text that holds an inserted form is not written here.
            $this->clickInPreview($browser, '[data-block-id="b3"]');
            $browser->waitFor('@text-embedded')
                ->assertSeeIn('@text-embedded', 'edit it in the settings')
                ->assertMissing('@text-edit');

            // What was typed is what is published.
            $browser->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');
            $this->assertSame('<h2>Warm loaves and warm rolls</h2>', $stored());
        });
    }

    public function test_a_picture_is_changed_on_the_canvas_where_it_stands(): void
    {
        $admin = $this->admin();

        foreach (['first', 'second'] as $name) {
            MediaItem::query()->create([
                'name' => "{$name}.png",
                'url' => "/storage/uploads/{$name}.png",
                'disk' => 'public',
                'path' => "uploads/{$name}.png",
                'extension' => 'png',
                'mime_type' => 'image/png',
                'size' => 1024,
                'is_image' => true,
            ]);
        }

        $page = $this->pageOf([
            [[
                ['id' => 'b1', 'type' => 'picture', 'settings' => ['image' => '/storage/uploads/first.png', 'alt' => ['en' => 'A loaf']]],
                $this->textBlock('b2', 'Warm loaves'),
                ['id' => 'b3', 'type' => 'picture', 'settings' => []],
            ]],
        ]);
        $settings = fn (): array => $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][0]['settings'];

        $this->browse(function (Browser $browser) use ($admin, $page, $settings): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->script('localStorage.removeItem("atrium.builder.view");');
            $browser->refresh()->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
            $this->drawn($browser);

            // A text has no bar of a picture; a picture has, with what it says.
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitFor('@text-edit')->assertMissing('@builder-image-bar');
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitFor('@builder-image-bar')
                ->assertSeeIn('@image-change', 'Change image')
                ->assertInputValue('@image-alt', 'A loaf')
                ->assertInputValue('@image-caption', '')
                ->assertMissing('@image-empty')
                ->assertMissing('@text-edit')
                ->assertSeeIn('@builder-preview', 'Click the selected picture to choose another one.')
                ->screenshot('site-builder/canvas-picture');

            // What is written in the bar is in the page and the settings at once.
            $browser->type('@image-alt', 'A warm loaf')->type('@image-caption', 'Baked at dawn');
            $this->editorIs($browser, 'unsaved');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"] figcaption')
                ->assertSeeIn('[data-block-id="b1"] figcaption', 'Baked at dawn')
                ->assertAttribute('[data-block-id="b1"] img', 'alt', 'A warm loaf'));
            $browser->assertValue('@layout-setting-caption input', 'Baked at dawn');

            // "Change image" opens the library; nothing is taken until a file is.
            $browser->click('@image-change')->waitForText('Media library')->assertButtonDisabled('Insert');
            $browser->waitFor('[title="second.png"]')->click('[title="second.png"]')->click('[data-action="library-insert"]')
                ->waitUntilMissing('[data-action="library-insert"]');
            $browser->waitUntil('document.activeElement.getAttribute("dusk") === "image-change"');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b1"] img[src$="/second.png"]')
                ->assertAttribute('[data-block-id="b1"] img', 'alt', 'A warm loaf'));

            // A click on the selected picture opens it too, and Escape leaves it as it was.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForText('Media library')->keys('', '{escape}')->waitUntilMissing('[data-action="library-insert"]');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertPresent('[data-block-id="b1"] img[src$="/second.png"]'));

            // A picture with no image is not on the page; its bar says so and offers to choose one.
            $browser->click('@builder-view-outline')->waitFor('@builder-outline')
                ->click('@layout-block-toggle-0-0-2')
                ->click('@builder-view-canvas')->waitFor('@image-empty');
            $browser->assertSeeIn('@image-change', 'Choose image')
                ->assertSeeIn('@image-empty', 'not shown on the page');

            // What was chosen and written is what is published.
            $browser->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');
            $this->assertSame('/storage/uploads/second.png', $settings()['image']);
            $this->assertSame(['en' => 'A warm loaf'], $settings()['alt']);
            $this->assertSame(['en' => 'Baked at dawn'], $settings()['caption']);
        });
    }
}
