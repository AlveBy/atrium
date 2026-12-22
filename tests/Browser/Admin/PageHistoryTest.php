<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\Exception\NoSuchAlertException;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

final class PageHistoryTest extends AdminTestCase
{
    use EditsPageBlocks;

    /** The canvas of the page, drawn. */
    private function openCanvas(Browser $browser, Page $page): void
    {
        $browser->visit("/admin/pages/{$page->id}/builder/layout")
            ->waitFor('@builder-view-canvas')
            ->click('@builder-view-canvas')
            ->waitFor('[dusk="builder-workspace"][data-view="canvas"]');
        $this->drawn($browser);
    }

    /** @return array<string,list<string>> section id => the ids of its blocks, as the draft holds them */
    private function kept(Page $page): array
    {
        $tree = app(Revisions::class)->draft($page->fresh(), 'layout')->values['layout'];
        $kept = [];

        foreach ($tree['sections'] as $section) {
            $kept[$section['id']] = array_merge(...array_map(static fn (array $column): array => array_column($column['blocks'] ?? [], 'id'), $section['columns']));
        }

        return $kept;
    }

    /**
     * A Ctrl (or Cmd) and letter press, sent as the browser would from a
     * keyboard whose `key` and `code` are those given, where the keyboard is:
     * the driver makes none of a Russian keyboard's, whatever the machine has.
     */
    private function chord(Browser $browser, string $key, string $code, bool $shift = false, bool $command = false): void
    {
        $browser->script('const [key, code, shift, command] = '.json_encode([$key, $code, $shift, $command]).'; let page = document; let target = page.activeElement; if (target && target.tagName === "IFRAME") { page = target.contentDocument; target = page.activeElement; } (target ?? page.body).dispatchEvent(new KeyboardEvent("keydown", { key, code, shiftKey: shift, ctrlKey: !command, metaKey: command, bubbles: true, cancelable: true }));');
    }

    /**
     * The presses that are the letter, as keyboards make them: the key says it
     * (US, and the driver's, which has no code), the place says it where the key
     * is a Russian one, and the key wins where the place is another's (AZERTY).
     *
     * @return array<string,array{string,string}>
     */
    private function layoutsOf(string $letter, string $russian): array
    {
        return [
            'US' => [$letter, 'Key'.strtoupper($letter)],
            'Russian' => [$russian, 'Key'.strtoupper($letter)],
            'no code' => [$letter, ''],
            'AZERTY' => [$letter, 'KeyQ'],
        ];
    }

    /**
     * The presses that are another letter, or none: the place of the letter
     * with another letter on the key, a Russian key at another place, a key
     * that says nothing.
     *
     * @return array<string,array{string,string}>
     */
    private function othersThan(string $letter, string $russian): array
    {
        return [
            'another key at its place' => ['w', 'Key'.strtoupper($letter)],
            'a Russian key at another place' => [$russian, 'KeyQ'],
            'a key with no letter' => ['', ''],
        ];
    }

    /** Presses keys where the keyboard is, in the editor or in the page of the canvas. */
    private function press(Browser $browser, string ...$keys): void
    {
        $actions = $browser->driver->action();
        $key = array_pop($keys);

        foreach ($keys as $held) {
            $actions->keyDown(null, $held);
        }

        $actions->sendKeys(null, $key);

        foreach (array_reverse($keys) as $held) {
            $actions->keyUp(null, $held);
        }

        $actions->perform();
    }

    public function test_changes_are_undone_done_again_and_kept_without_a_button(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First'), $this->textBlock('b2', 'Second')]]]);
        $published = $page->fresh()->layout;

        $this->browse(function (Browser $browser) use ($admin, $page, $published): void {
            $browser->loginAs($admin, 'admin');
            $this->openCanvas($browser, $page);
            $this->editorIs($browser, 'published')
                ->assertMissing('@builder-retry')
                ->assertDisabled('@builder-undo')
                ->assertDisabled('@builder-redo');

            // Delete takes what is selected away; the draft saves itself.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForTextIn('@layout-panel-title', 'block 1');
            $this->press($browser, WebDriverKeys::DELETE);
            $this->said($browser, 'Removed: Section 1, column 1, block 1 (Text)');
            $this->editorIs($browser, 'draft');
            $this->assertSame(['s1' => ['b2']], $this->kept($page));

            // Ctrl+Z brings it back, with Shift it goes again; the buttons do the same.
            $this->chord($browser, 'z', 'KeyZ');
            $this->said($browser, 'Undone');
            $this->editorIs($browser, 'draft');
            $this->assertSame(['s1' => ['b1', 'b2']], $this->kept($page));
            $this->chord($browser, 'z', 'KeyZ', shift: true);
            $this->said($browser, 'Redone');
            $this->editorIs($browser, 'draft');
            $this->assertSame(['s1' => ['b2']], $this->kept($page));
            $browser->tap($this->toTop(...))->click('@builder-undo');
            $this->editorIs($browser, 'draft')->assertEnabled('@builder-redo')->assertDisabled('@builder-undo');
            $this->assertSame(['s1' => ['b1', 'b2']], $this->kept($page));
            $browser->click('@builder-redo');
            $this->editorIs($browser, 'draft')->assertDisabled('@builder-redo');
            $this->assertSame(['s1' => ['b2']], $this->kept($page));

            // The site was not touched.
            $this->assertEquals($published, $page->fresh()->layout);

            // Discarding is undone like any other change.
            $browser->click('@builder-discard')->waitFor('@builder-discard-confirm')->click('@builder-discard-confirm');
            $this->editorIs($browser, 'published')->assertEnabled('@builder-undo')->click('@builder-undo');
            $this->editorIs($browser, 'draft');
            $this->assertSame(['s1' => ['b2']], $this->kept($page));
        });
    }

    public function test_the_keys_choose_copy_move_and_step_out(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([
            [[$this->textBlock('b1', 'First'), $this->textBlock('b2', 'Second')], [$this->buttonBlock('b3', 'Order')]],
            [[$this->textBlock('b4', 'Last')]],
        ]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $chosen = fn (string $title) => $browser->waitForTextIn('@layout-panel-title', $title);

            $browser->loginAs($admin, 'admin');
            $this->openCanvas($browser, $page);

            // The keys are listed, and the window that lists them keeps them.
            $browser->click('@builder-keys')
                ->waitFor('@builder-key-list')
                ->assertSeeIn('@builder-key-list', 'Delete what is selected (can be undone)')
                ->assertSeeIn('@builder-key-list', 'Alt ↑ ↓')
                ->screenshot('site-builder/keys');
            $this->press($browser, WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('@builder-key-list');

            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $chosen('Section 1, column 1, block 1 (Text)');

            // Down and up go through the blocks, sideways through the columns.
            $this->press($browser, WebDriverKeys::ARROW_DOWN);
            $chosen('Section 1, column 1, block 2 (Text)');
            $this->said($browser, 'Selected: Section 1, column 1, block 2 (Text)');
            $this->press($browser, WebDriverKeys::ARROW_UP);
            $chosen('Section 1, column 1, block 1 (Text)');
            $this->press($browser, WebDriverKeys::ARROW_RIGHT);
            $chosen('Section 1, column 2, block 1 (Button)');
            $this->press($browser, WebDriverKeys::ARROW_LEFT);
            $chosen('Section 1, column 1, block 1 (Text)');

            // Alt moves it, and stops at the edge.
            $this->press($browser, WebDriverKeys::ALT, WebDriverKeys::ARROW_DOWN);
            $this->said($browser, 'Moved, now at: Section 1, column 1, block 2 (Text)');
            $this->press($browser, WebDriverKeys::ALT, WebDriverKeys::ARROW_DOWN);
            $chosen('Section 1, column 1, block 2 (Text)');
            $this->press($browser, WebDriverKeys::ALT, WebDriverKeys::ARROW_UP);
            $this->said($browser, 'Moved, now at: Section 1, column 1, block 1 (Text)');

            // Ctrl+D puts a copy under it, and selects the copy.
            $this->chord($browser, 'd', 'KeyD');
            $this->said($browser, 'Copied: Section 1, column 1, block 2 (Text)');
            $this->press($browser, WebDriverKeys::BACKSPACE);
            $this->said($browser, 'Removed: Section 1, column 1, block 2 (Text)');

            // Escape steps out: the section, then nothing; Enter steps back in.
            $this->drawn($browser);
            $this->clickInPreview($browser, '[data-block-id="b4"]');
            $chosen('Section 2, column 1, block 1 (Text)');
            $this->press($browser, WebDriverKeys::ESCAPE);
            $chosen('Section 2');
            $browser->assertDontSeeIn('@layout-panel-title', 'column');
            $this->press($browser, WebDriverKeys::ENTER);
            $chosen('Section 2, column 1, block 1 (Text)');
            $this->press($browser, WebDriverKeys::ESCAPE);
            $this->press($browser, WebDriverKeys::ARROW_UP);
            $chosen('Section 1');
            $this->press($browser, WebDriverKeys::ESCAPE);
            $browser->waitForTextIn('@layout-panel', 'Select a section');

            // With nothing selected, the keys change nothing.
            $this->press($browser, WebDriverKeys::DELETE);
            $this->press($browser, WebDriverKeys::ARROW_DOWN);
            $browser->assertSeeIn('@layout-panel', 'Select a section');

            // Enter writes in the selected text: there the keys are the text's.
            $this->clickInPreview($browser, '[data-block-id="b4"]');
            $chosen('Section 2, column 1, block 1 (Text)');
            $this->press($browser, WebDriverKeys::ENTER);
            $browser->waitFor('@builder-text-toolbar');
            $this->press($browser, '!');
            $this->press($browser, WebDriverKeys::BACKSPACE);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitForTextIn('[data-block-id="b4"] .content', 'Last')
                ->assertDontSeeIn('[data-block-id="b4"] .content', '!'));
            $chosen('Section 2, column 1, block 1 (Text)');

            // Ctrl+K asks where the selected words lead; a script is no address.
            $browser->script('const page = document.querySelector(\'[dusk="builder-frame"]\').contentDocument; page.getSelection().selectAllChildren(page.querySelector(\'[data-block-id="b4"] .content p\'));');
            // Sent from a timer: the driver cannot finish a key press while a question stands open.
            $browser->script('const content = document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-block-id="b4"] .content\'); setTimeout(() => content.dispatchEvent(new KeyboardEvent("keydown", { code: "KeyK", key: "k", ctrlKey: true, bubbles: true, cancelable: true })));');
            $browser->waitForDialog()->typeInDialog('javascript:alert(1)')->acceptDialog();
            // A browser may tell the writing it lost the focus only after the question is closed: that is no leaving.
            $browser->script('document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-block-id="b4"] .content\').dispatchEvent(new FocusEvent("blur"));');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertMissing('[data-block-id="b4"] .content a'));
            $browser->click('@text-link');
            $browser->waitForDialog()->typeInDialog('/contacts')->acceptDialog();
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-block-id="b4"] .content a[href="/contacts"]'));
            $browser->waitUntil('document.querySelector(\'[dusk="text-link"]\').getAttribute("aria-pressed") === "true"')
                ->screenshot('site-builder/canvas-link');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->keys('[data-block-id="b4"] .content', '{escape}')
                ->waitUntilMissing('[data-builder-editing]'));

            // The first Escape ended the writing only.
            $chosen('Section 2, column 1, block 1 (Text)');
            $this->editorIs($browser, 'draft');
        });

        $this->assertSame(['s1' => ['b1', 'b2', 'b3'], 's2' => ['b4']], $this->kept($page));
        $draft = app(Revisions::class)->draft($page->fresh(), 'layout')->values['layout'];
        $this->assertStringContainsString('<a href="/contacts">', $draft['sections'][1]['columns'][0]['blocks'][0]['settings']['html']['en']);
    }

    public function test_the_shortcuts_are_the_letters_on_any_keyboard_and_never_two_at_once(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'First'), $this->textBlock('b2', 'Second')]]]);
        $blocks = fn (): int => count($this->kept($page)['s1']);

        $this->browse(function (Browser $browser) use ($admin, $page, $blocks): void {
            $browser->loginAs($admin, 'admin');
            $this->openCanvas($browser, $page);
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForTextIn('@layout-panel-title', 'block 1');
            $this->press($browser, WebDriverKeys::DELETE);
            $this->said($browser, 'Removed: Section 1, column 1, block 1 (Text)');
            $this->editorIs($browser, 'draft');

            // Undo and redo, as each keyboard writes the letter, with Ctrl and with Cmd.
            foreach ([false, true] as $command) {
                foreach ($this->layoutsOf('z', 'я') as $layout => [$key, $code]) {
                    $this->chord($browser, $key, $code, command: $command);
                    $this->said($browser, 'Undone');
                    $this->chord($browser, $key, $code, shift: true, command: $command);
                    $this->said($browser, 'Redone');
                }
            }

            // What is not the letter does nothing: the words stay as they were said, and the draft as it was kept.
            $kept = $this->kept($page);

            foreach ($this->othersThan('z', 'я') as [$key, $code]) {
                $this->chord($browser, $key, $code);
                $this->chord($browser, $key, $code, shift: true);
            }

            usleep(1500000);
            $this->said($browser, 'Redone');
            $this->assertSame($kept, $this->kept($page));

            // Ctrl+D copies once for each press of the letter, and for none of the others.
            $browser->tap($this->toTop(...))->click('@builder-undo');
            $this->editorIs($browser, 'draft');
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitForTextIn('@layout-panel-title', 'block 2');
            $before = $blocks();
            $presses = 0;

            foreach ($this->layoutsOf('d', 'в') as [$key, $code]) {
                $this->chord($browser, $key, $code);
                $presses++;
                $browser->waitUsing(10, 250, fn (): bool => $blocks() === $before + $presses);
            }

            foreach ($this->othersThan('d', 'в') as [$key, $code]) {
                $this->chord($browser, $key, $code);
            }

            usleep(1500000);
            $this->assertSame($before + $presses, $blocks());
        });
    }

    public function test_the_link_question_opens_for_the_letter_on_any_keyboard_and_for_no_other(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'Words')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openCanvas($browser, $page);
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitForTextIn('@layout-panel-title', 'block 1');
            $this->press($browser, WebDriverKeys::ENTER);
            $browser->waitFor('@builder-text-toolbar');
            $selectWords = 'document.querySelector(\'[dusk="builder-frame"]\').contentDocument.getSelection().selectAllChildren(document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-block-id="b1"] .content p\'));';
            $inFrame = 'document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-block-id="b1"] .content\')';

            foreach ($this->layoutsOf('k', 'л') as [$key, $code]) {
                $browser->script($selectWords);
                // Sent from a timer: the driver cannot finish a script while a question stands open.
                $browser->script('const content = '.$inFrame.'; setTimeout(() => content.dispatchEvent(new KeyboardEvent("keydown", { key: '.json_encode($key).', code: '.json_encode($code).', ctrlKey: true, bubbles: true, cancelable: true })), 0);');
                $browser->waitForDialog()->dismissDialog();
            }

            foreach ($this->othersThan('k', 'л') as [$key, $code]) {
                $browser->script($selectWords);
                $browser->script('const content = '.$inFrame.'; content.dispatchEvent(new KeyboardEvent("keydown", { key: '.json_encode($key).', code: '.json_encode($code).', ctrlKey: true, bubbles: true, cancelable: true }));');
                usleep(300000);

                try {
                    $browser->driver->switchTo()->alert()->getText();
                    $this->fail("The question opened for {$key} {$code}.");
                } catch (NoSuchAlertException) {
                    $this->addToAssertionCount(1);
                }
            }
        });
    }
}
