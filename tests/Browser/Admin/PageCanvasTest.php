<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Admin\Models\MediaItem;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverKeys;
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
            $this->editorIs($browser, 'draft');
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

    public function test_the_name_of_a_framed_part_hides_no_text_of_the_page(): void
    {
        $admin = $this->admin();
        // Lines of text packed close, so that a name drawn above a block would lie on the line above it.
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'Line above the button'), $this->buttonBlock('b2', 'Order'), $this->textBlock('b3', 'Line under the button')]],
            [[$this->textBlock('b4', 'First line of the second section')]],
        ]);

        $covered = fn (Browser $browser): array => $browser->script(
            'const doc = document.querySelector(\'[dusk="builder-frame"]\').contentDocument, win = doc.defaultView, px = (v) => parseFloat(v) || 0, texts = [];'
            .'const walker = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT), range = doc.createRange();'
            .'while (walker.nextNode()) { const node = walker.currentNode;'
            .'  if (!node.nodeValue.trim() || ["SCRIPT", "STYLE", "NOSCRIPT"].includes(node.parentElement.tagName) || node.parentElement.closest("[data-builder-handle]")) continue;'
            .'  range.selectNodeContents(node);'
            .'  for (const r of range.getClientRects()) if (r.width && r.height) texts.push([r, node.nodeValue.trim().slice(0, 24)]); }'
            .'return [...doc.querySelectorAll("[data-builder-selected], [data-builder-hover], [data-builder-parent]")].map((node) => {'
            .'  const cs = win.getComputedStyle(node, "::before"), r = node.getBoundingClientRect(), chip = node.querySelector(":scope > [data-builder-handle]");'
            .'  const w = chip ? chip.getBoundingClientRect().width : px(cs.width) + px(cs.paddingLeft) + px(cs.paddingRight) + px(cs.borderLeftWidth) + px(cs.borderRightWidth);'
            .'  const h = chip ? chip.getBoundingClientRect().height : px(cs.height) + px(cs.paddingTop) + px(cs.paddingBottom) + px(cs.borderTopWidth) + px(cs.borderBottomWidth);'
            .'  const left = chip ? chip.getBoundingClientRect().left : r.left + px(cs.left), top = chip ? chip.getBoundingClientRect().top : r.top + px(cs.top);'
            .'  const hits = texts.filter(([t]) => t.left < left + w && t.right > left && t.top < top + h && t.bottom > top).map(([, words]) => words);'
            .'  return { name: node.getAttribute("data-builder-selected") || node.getAttribute("data-builder-hover") || node.getAttribute("data-builder-parent"), hits, seen: top + win.scrollY >= 0 && left >= 0 && left + w <= doc.documentElement.clientWidth, h }; });'
        )[0];

        $this->browse(function (Browser $browser) use ($admin, $page, $covered): void {
            $browser->loginAs($admin, 'admin')->visit("/admin/pages/{$page->id}/builder/layout")->waitFor('@builder-view-canvas')->click('@builder-view-canvas');
            $this->drawn($browser);

            foreach (['b1', 'b2', 'b3', 'b4', 's1', 's2'] as $id) {
                $selector = str_starts_with($id, 's') ? "[data-section-id=\"{$id}\"]" : "[data-block-id=\"{$id}\"]";
                $this->clickInPreview($browser, $selector, str_starts_with($id, 's') ? 6 : null);
                $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor("{$selector}[data-builder-selected]"));

                foreach ($covered($browser) as $badge) {
                    $this->assertGreaterThan(10, $badge['h'], "The name of {$id} is not drawn");
                    $this->assertSame([], $badge['hits'], "{$badge['name']} (selected {$id}) hides text");
                    $this->assertTrue($badge['seen'], "{$badge['name']} (selected {$id}) is out of the page");
                }

                // The same for the frame the pointer is over.
                $this->pointInPreview($browser, '[data-block-id="b3"]');
                $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-block-id="b3"][data-builder-hover], [data-block-id="b3"][data-builder-selected]'));

                foreach ($covered($browser) as $badge) {
                    $this->assertSame([], $badge['hits'], "{$badge['name']} (hovered, selected {$id}) hides text");
                }
            }
        });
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

            // What is typed is in the page at once, and the draft saves itself.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->keys($text, ' and warm rolls'));
            $this->editorIs($browser, 'draft');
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
            $this->editorIs($browser, 'draft');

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
            $this->editorIs($browser, 'draft');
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

    public function test_blocks_are_added_and_moved_on_the_canvas_by_dragging_and_by_buttons(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'Warm loaves'), $this->buttonBlock('b2', 'Order')]],
            [[$this->textBlock('b3', 'Ask us')]],
        ]);
        $column = fn (int $section): array => $page->fresh()->layout['sections'][$section]['columns'][0]['blocks'];
        $kept = fn (int $section): array => app(Revisions::class)->draft($page->fresh(), 'layout')->values['layout']['sections'][$section]['columns'][0]['blocks'];
        $press = fn (Browser $browser) => $browser->driver->action()->clickAndHold()->moveByOffset(6, 6)->moveByOffset(6, 6)->perform();
        $frame = fn (Browser $browser, callable $check) => $browser->withinFrame('@builder-frame', $check);

        $this->browse(function (Browser $browser) use ($admin, $page, $column, $press, $frame): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->script('localStorage.removeItem("atrium.builder.view");');
            $browser->refresh()->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
            $this->drawn($browser);

            // The library is one button away, and tells how it is used.
            $browser->assertAttribute('@canvas-library-toggle', 'aria-expanded', 'false')
                ->assertMissing('@canvas-library')
                ->click('@canvas-library-toggle')
                ->waitFor('@canvas-library')
                ->assertAttribute('@canvas-library-toggle', 'aria-expanded', 'true')
                ->assertSeeIn('@canvas-library', 'Drag a block onto the page')
                ->assertPresent('@canvas-add-picture')
                ->assertPresent('@canvas-add-button')
                ->assertPresent('@canvas-add-gallery');

            // Pressed, a type goes after what is selected.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 1 (Text)');
            $browser->click('@canvas-add-picture')
                ->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 2 (Picture)');
            $this->editorIs($browser, 'draft');
            $this->said($browser, 'Added: Section 1, column 1, block 2 (Picture)');
            $this->drawn($browser);
            $this->assertSame(['text', 'button'], array_column($column(0), 'type'), 'Nothing was published');

            // Dragged onto the page, it shows where it will land, and lands there when let go.
            $this->toTop($browser);
            $browser->driver->action()->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="canvas-add-button"]')))->perform();
            $press($browser);
            $this->pointInPreview($browser, '[data-block-id="b3"]', 2);
            $browser->driver->action()->moveByOffset(1, 1)->perform();
            $frame($browser, fn (Browser $inside) => $inside->waitFor('[data-builder-drop="Drop here"]')
                ->assertPresent('[data-column-id="c2"][data-builder-target]')
                ->waitUntil('document.documentElement.hasAttribute("data-builder-dragging")'));
            $browser->assertSeeIn('@builder-preview', 'Dragging: Button. Esc cancels.')
                ->screenshot('site-builder/canvas-drag');
            $browser->driver->action()->release()->perform();
            $browser->waitForTextIn('@layout-panel-title', 'Section 2, column 1, block 1 (Button)');
            $frame($browser, fn (Browser $inside) => $inside->assertMissing('[data-builder-drop]')->waitUntil('!document.documentElement.hasAttribute("data-builder-dragging")'));
            $this->said($browser, 'Added: Section 2, column 1, block 1 (Button)');
            $this->drawn($browser);

            // Escape lets go of the drag: nothing is added, and the press that follows adds nothing either.
            $this->toTop($browser);
            $browser->driver->action()->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="canvas-add-gallery"]')))->perform();
            $press($browser);
            $this->pointInPreview($browser, '[data-block-id="b3"]', 2);
            $browser->driver->action()->moveByOffset(1, 1)->perform();
            $frame($browser, fn (Browser $inside) => $inside->waitFor('[data-builder-drop]'));
            $browser->driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
            $frame($browser, fn (Browser $inside) => $inside->waitUntilMissing('[data-builder-drop]')->waitUntil('!document.documentElement.hasAttribute("data-builder-dragging")'));
            $browser->driver->action()->release()->perform();
            $browser->assertMissing('[data-builder-drop]')->assertDontSeeIn('@builder-preview', 'Dragging');
            $browser->waitForTextIn('@layout-panel-title', 'Section 2, column 1, block 1 (Button)');

            // A block is dragged by its handle, which is there for the selected one only.
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 3 (Button)');
            $frame($browser, fn (Browser $inside) => $inside->assertPresent('[data-block-id="b2"] [data-builder-handle]')
                ->assertSeeIn('[data-block-id="b2"] [data-builder-handle]', 'Selected: Button')
                ->assertAttribute('[data-block-id="b2"] [data-builder-handle]', 'title', 'Drag to move')
                ->assertAttribute('[data-block-id="b2"] [data-builder-handle]', 'aria-label', 'Drag to move: Selected: Button')
                ->assertMissing('[data-block-id="b1"] [data-builder-handle]'));
            $this->pointInPreview($browser, '[data-block-id="b2"] [data-builder-handle]');
            $press($browser);
            $this->pointInPreview($browser, '[data-block-id="b1"]', 2);
            $browser->driver->action()->moveByOffset(1, 1)->perform();
            $frame($browser, fn (Browser $inside) => $inside->waitFor('[data-builder-drop="Drop here"]')
                ->assertPresent('[data-block-id="b2"][data-builder-lifted]'));
            $browser->driver->action()->release()->perform();
            $browser->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 1 (Button)');
            $this->said($browser, 'Moved, now at: Section 1, column 1, block 1 (Button)');
            $this->drawn($browser);

            // The buttons do the same for the keyboard: the first cannot go up, and the focus stays on the pair.
            $browser->assertAttribute('@block-up', 'disabled', 'true')
                ->assertMissing('@block-down[disabled]')
                ->click('@block-down')
                ->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 2 (Button)');
            $this->said($browser, 'Moved, now at: Section 1, column 1, block 2 (Button)');
            $browser->waitUntil('document.activeElement.getAttribute("dusk") === "block-down"')
                ->assertMissing('@block-up[disabled]');
            $browser->click('@block-down')->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 3 (Button)');
            $browser->assertAttribute('@block-down', 'disabled', 'true');
            $browser->waitUntil('document.activeElement.getAttribute("dusk") === "block-up"');
            $this->assertSame(['text', 'button'], array_column($column(0), 'type'), 'Nothing was published');

            // What was added and moved is what is kept: the picture is not finished, so it waits in a draft.
            $browser->click('@block-up')->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 2 (Button)');
            $this->editorIs($browser, 'draft');
        });

        $this->assertSame(['text', 'button'], array_column($column(0), 'type'), 'The page is as it was');
        $this->assertSame(['b1', 'b2'], array_slice(array_column($kept(0), 'id'), 0, 2));
        $this->assertSame(['text', 'button', 'picture'], array_column($kept(0), 'type'));
        $this->assertSame(['button', 'text'], array_column($kept(1), 'type'));
        $this->assertSame('b3', $kept(1)[1]['id']);
    }

    public function test_the_panel_beside_the_canvas_arranges_copies_and_deletes(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'Warm loaves')], [$this->textBlock('b2', 'Cold milk')]],
            [[$this->buttonBlock('b3', 'Order')]],
        ]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $tree = 'document.querySelector(\'[dusk="builder-frame"]\').contentDocument';
            $columns = fn (): array => $browser->script('return [...'.$tree.'.querySelector("[data-section-id]").querySelectorAll("[data-column-id]")].map((column) => [...column.querySelectorAll("[data-block-id]")].map((block) => block.dataset.blockId));')[0];

            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->waitFor('@builder-view-canvas')
                ->click('@builder-view-canvas');
            $this->drawn($browser);

            // A block: the path says what is around it, and selects that.
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitForTextIn('@layout-path', 'Column 2')
                ->assertSeeIn('@layout-path', 'Section 1')
                ->assertMissing('@layout-columns')
                ->assertMissing('@panel-up')
                ->click('[dusk="layout-path"] button:first-of-type')
                ->waitFor('@layout-columns')
                ->assertMissing('@layout-path')
                ->assertSeeIn('@layout-panel-title', 'Section 1');

            // The row as it is: ticked, not only coloured.
            $browser->assertPresent('input[name="layout-s1-columns"][value="two"]:checked')
                ->assertSeeIn('[dusk="layout-columns"] [data-choice="two"]', '✓')
                ->assertDontSeeIn('[dusk="layout-columns"] [data-choice="one"]', '✓')
                ->screenshot('site-builder/canvas-panel-section');

            // One column: the blocks of the column taken away are kept.
            $browser->click('[dusk="layout-columns"] [data-choice="one"]');
            $this->said($browser, 'Columns changed: Section 1');
            $this->drawn($browser);
            $this->assertSame([['b1', 'b2']], $columns());

            $browser->click('[dusk="layout-columns"] [data-choice="wide"]');
            $this->drawn($browser);
            $this->assertSame([['b1', 'b2'], []], $columns());

            // A setting of the section is a switch too.
            $browser->click('[dusk="layout-setting-tone"] [data-choice="tinted"]')
                ->assertPresent('input[name="layout-s1-tone"][value="tinted"]:checked')
                ->click('[dusk="layout-screen-visibility"] [data-choice="hidden"]')
                ->assertPresent('input[name="layout-s1-desktop-visibility"][value="hidden"]:checked')
                ->click('[dusk="layout-screen-visibility"] [data-choice=""]')
                ->assertPresent('input[name="layout-s1-desktop-visibility"][value=""]:checked');

            // Sections step up and down; the end has nowhere further to go.
            $browser->assertDisabled('@panel-up')
                ->assertEnabled('@panel-down')
                ->click('@panel-down');
            $this->said($browser, 'Moved, now at: Section 2');
            $browser->assertDisabled('@panel-down')
                ->assertEnabled('@panel-up');

            // A copy stands after the original, under an id of its own, and is selected.
            $browser->click('@panel-copy');
            $this->said($browser, 'Copied: Section 3');
            $this->drawn($browser);
            $browser->assertSeeIn('@layout-panel-title', 'Section 3')
                ->screenshot('site-builder/canvas-panel-copy');
            $ids = $browser->script('return [...'.$tree.'.querySelectorAll("[data-block-id]")].map((block) => block.dataset.blockId);')[0];
            $this->assertCount(5, $ids);
            $this->assertCount(5, array_unique($ids));

            // Deleting it leaves nothing selected.
            $browser->click('@panel-delete');
            $this->said($browser, 'Removed: Section 3');
            $this->drawn($browser);
            $browser->assertSeeIn('@layout-panel', 'Select a section')
                ->assertMissing('@layout-actions');

            // What the panel did is what is saved.
            $this->editorIs($browser, 'draft');
            $saved = app(Revisions::class)->draft($page->fresh(), 'layout')->values['layout'];
            $this->assertSame(['s2', 's1'], array_column($saved['sections'], 'id'));
            $this->assertSame([8, 4], array_column(array_column($saved['sections'][1]['columns'], 'settings'), 'span'));
            $this->assertSame('tinted', $saved['sections'][1]['settings']['tone']);
            $this->assertArrayNotHasKey('screens', $saved['sections'][1]);

            // The structure keeps its lists.
            $this->toTop($browser);
            $browser->click('@builder-view-outline')
                ->waitFor('@builder-outline')
                ->click('@layout-select-section-0')
                ->assertPresent('[dusk="layout-setting-tone"] select')
                ->assertMissing('@layout-columns')
                ->assertMissing('@layout-actions');
        });
    }

    public function test_a_full_column_takes_no_copy_and_no_merge(): void
    {
        $admin = $this->admin();
        $blocks = fn (string $from, int $count): array => array_map(fn (int $number): array => $this->textBlock($from.$number, 'Loaf'), range(1, $count));
        $page = $this->pageOf([[$blocks('a', 100), $blocks('b', 1)]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->waitFor('@builder-view-canvas')
                ->click('@builder-view-canvas');
            $this->drawn($browser);

            $this->clickInPreview($browser, '[data-block-id="a1"]');
            $browser->waitFor('@panel-copy')
                ->assertDisabled('@panel-copy')
                ->assertEnabled('@panel-delete')
                ->click('[dusk="layout-path"] button:first-of-type')
                ->waitFor('@layout-columns')
                ->assertDisabled('[dusk="layout-columns"] [data-choice="one"] input')
                ->assertEnabled('[dusk="layout-columns"] [data-choice="narrow"] input')
                ->assertEnabled('@panel-copy');
        });
    }

    public function test_a_column_that_is_full_takes_no_block_from_the_library(): void
    {
        $admin = $this->admin();
        $blocks = array_map(fn (int $number): array => $this->textBlock("t{$number}", "Loaf {$number}"), range(1, 100));
        $page = $this->pageOf([[$blocks], [[$this->textBlock('b1', 'Ask us')]]]);
        $count = fn (): int => count($page->fresh()->layout['sections'][0]['columns'][0]['blocks']);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->script('localStorage.removeItem("atrium.builder.view");');
            $browser->refresh()->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
            $this->drawn($browser);

            // With a block of the full column selected, the library says so, and a press adds nothing.
            $this->clickInPreview($browser, '[data-block-id="t1"]');
            $browser->waitForTextIn('@layout-panel-title', 'Section 1, column 1, block 1 (Text)')
                ->click('@canvas-library-toggle')
                ->waitFor('@canvas-library-full')
                ->assertSeeIn('@canvas-library-full', 'No room for one more block here.')
                ->assertAttribute('@canvas-add-button', 'aria-disabled', 'true')
                ->click('@canvas-add-button');
            $this->editorIs($browser, 'published');

            // Dragged over it, the type is told there is no room, and letting go adds nothing.
            $this->toTop($browser);
            $browser->driver->action()->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="canvas-add-button"]')))
                ->clickAndHold()->moveByOffset(6, 6)->moveByOffset(6, 6)->perform();
            $this->pointInPreview($browser, '[data-block-id="t1"]', 2);
            $browser->driver->action()->moveByOffset(1, 1)->perform();
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-builder-drop="No room for one more block here."]')
                ->assertPresent('[data-builder-drop][data-builder-full]'));
            $browser->driver->action()->release()->perform();
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitUntilMissing('[data-builder-drop]'));
            $this->editorIs($browser, 'published');
            $browser->assertMissing('@builder-problem');
        });

        $this->assertSame(100, $count());
    }
}
