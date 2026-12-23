<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\Chrome\ChromeDevToolsDriver;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * The editor of a form's fields: the form as visitors see it, its words
 * written where they stand, the list of the fields as the second view.
 */
final class FormEditorTest extends AdminTestCase
{
    use EditsPageBlocks;

    private function form(): Form
    {
        $form = Form::query()->create(['name' => 'Call me back', 'code' => 'callback', 'button_label' => ['en' => 'Send'], 'success_message' => ['en' => 'Thank you']]);

        foreach ([['name', 'text', 'Your name', 12], ['topic', 'radio', 'Topic', 12]] as $sort => [$name, $type, $label, $width]) {
            FormField::query()->create([
                'form_id' => $form->id,
                'name' => $name,
                'type' => $type,
                'sort' => $sort,
                'width' => $width,
                'label' => ['en' => $label],
                ...($type === 'radio' ? ['options' => ['en' => "Sales\nSupport"]] : []),
            ]);
        }

        return $form;
    }

    /** A form of two fields side by side and one under them. */
    private function laidOut(): Form
    {
        $form = Form::query()->create(['name' => 'Call me back', 'code' => 'callback', 'button_label' => ['en' => 'Send'], 'success_message' => ['en' => 'Thank you']]);

        foreach ([['name', 'text', 'Your name', 6], ['phone', 'tel', 'Phone', 6], ['note', 'textarea', 'Anything to add?', 12]] as $sort => [$name, $type, $label, $width]) {
            FormField::query()->create(['form_id' => $form->id, 'name' => $name, 'type' => $type, 'sort' => $sort, 'width' => $width, 'label' => ['en' => $label]]);
        }

        return $form;
    }

    /** @return list<string> the codes of the fields in the frame, in the order they are drawn */
    private function drawnOrder(Browser $browser): array
    {
        $order = [];

        $browser->withinFrame('@builder-frame', function (Browser $frame) use (&$order): void {
            $order = $frame->script('return [...document.querySelectorAll(\'[data-field]\')].map((node) => node.dataset.field);')[0];
        });

        return $order;
    }

    /** @return array{float,float} the middle of a part of the form in the frame, in the page's own pixels */
    private function middleOf(Browser $browser, string $selector, float $across = 0.5): array
    {
        $at = [];

        $browser->withinFrame('@builder-frame', function (Browser $frame) use (&$at, $selector, $across): void {
            $at = $frame->script('const box = document.querySelector('.json_encode($selector).').getBoundingClientRect(); return [box.x + box.width * '.$across.', box.y + box.height / 2];')[0];
        });

        return $at;
    }

    /** Puts the pointer on a part of the form where the window is scrolled to, from the middle of what is in sight of the frame. */
    private function pointInFrame(Browser $browser, string $selector): void
    {
        [$right, $down] = $browser->script(
            'const frame = document.querySelector(\'[dusk="builder-frame"]\'), outer = frame.getBoundingClientRect();'
            .'const node = frame.contentDocument.querySelector('.json_encode($selector).').getBoundingClientRect();'
            .'return [Math.round(node.x + node.width / 2 - outer.width / 2),'
            .'Math.round(outer.top + node.y + node.height / 2 - (Math.max(outer.top, 0) + Math.min(outer.bottom, innerHeight)) / 2)];'
        )[0];

        $browser->driver->action()->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="builder-frame"]')), $right, $down)->perform();
    }

    /** Presses on a part of the form and moves the pointer, still pressed, to a place of the form given in the frame's pixels. */
    private function holdAndMove(Browser $browser, string $from, float $x, float $y, bool $inPlace = false): void
    {
        [$fromX, $fromY] = $this->middleOf($browser, $from);

        $inPlace ? $this->pointInFrame($browser, $from) : $this->pointInPreview($browser, $from);
        $browser->driver->action()->clickAndHold()->moveByOffset(6, 6)->perform();
        $browser->driver->action()->moveByOffset((int) round($x - $fromX - 6), (int) round($y - $fromY - 6))->perform();
    }

    private function open(Browser $browser, Form $form, string $view = 'canvas'): void
    {
        $browser->visit("/admin/forms/{$form->id}/builder/builder")
            ->waitFor("@builder-view-{$view}")
            ->script('localStorage.setItem("atrium.builder.form.view", '.json_encode($view).'); localStorage.removeItem("atrium.builder.form.device");');
        $browser->refresh()->waitFor("@builder-view-{$view}");

        if ($view === 'canvas') {
            $this->drawn($browser);
        }
    }

    /** @return array<string,mixed> what the draft holds, nothing yet while there is none */
    private function kept(Form $form): array
    {
        return app(Revisions::class)->draft($form->fresh(), 'builder')?->values['builder'] ?? ['builder' => []];
    }

    public function test_the_form_opens_from_its_page_as_visitors_see_it_with_its_fields_marked(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/forms/{$form->id}/edit")
                ->waitFor('@form-open-editor')
                ->assertSeeIn('@form-open-editor-bar', 'Open the form editor')
                ->click('@form-open-editor')
                ->waitFor('@builder-frame');
            $this->drawn($browser);
            $browser->assertSeeIn('@builder-status', 'Published')
                ->assertSeeIn('@builder-preview', 'Click a field, the button or the message after sending to select it.')
                ->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                    ->assertSeeIn('[data-edit-form="button_label"]', 'Send')
                    ->assertSeeIn('[data-edit-form="success_message"]', 'Thank you')
                    ->assertSeeIn('[data-field="name"] label', 'Your name')
                    ->assertSeeIn('[data-field="topic"] legend', 'Topic')
                    ->assertSeeIn('[data-field="topic"]', 'Support'))
                ->screenshot('forms/editor-canvas');

            // A form is not sent from the editor.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->script('document.querySelector("form").requestSubmit();'));
            $browser->assertSeeIn('@builder-status', 'Published');
            $this->assertSame(0, $form->submissions()->count());
        });
    }

    public function test_a_word_is_written_where_it_stands_and_kept_as_a_draft_until_published(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            // A click picks the field, and says so in words.
            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-field="name"][data-builder-selected="Selected: Field 1: Your name"]'))
                // Its card opens beside the form, with the placeholder among its settings.
                ->waitFor('@builder-settings-0')
                ->assertVisible('@builder-placeholder');

            // A second click on its label writes in it.
            $this->clickInPreview($browser, '[data-field="name"] label');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-field="name"][data-builder-editing="Editing: Label"]')
                ->assertAttribute('[data-field="name"] label', 'contenteditable', 'true')
                ->keys('[data-field="name"] label', ' and surname'));
            $this->editorIs($browser, 'draft');
            $browser->assertInputValue('@builder-label', 'Your name and surname')
                ->screenshot('forms/editor-writing');
            $this->assertSame('Your name and surname', $this->kept($form)['builder'][0]['label']['en']);

            // Enter ends it, and the form is drawn as the site draws it.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->keys('[data-field="name"] label', '{enter}')
                ->waitUntilMissing('[data-builder-editing]'));
            $this->drawn($browser);

            // The button and the message after sending are picked, then written, the same way, the choices of a radio list too.
            $this->clickInPreview($browser, '[data-edit-form="button_label"]');
            $browser->waitFor('@form-part-button');
            $this->clickInPreview($browser, '[data-edit-form="button_label"]');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-edit-form="button_label"][contenteditable="true"]')
                ->keys('[data-edit-form="button_label"]', '{end}', ' now', '{enter}')
                ->waitUntilMissing('[data-builder-editing]'));
            $this->drawn($browser);
            $browser->assertValue('@form-button', 'Send now');

            $this->clickInPreview($browser, '[data-field="topic"]');
            $this->clickInPreview($browser, '[data-field="topic"] [data-edit="option"][data-index="1"]');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                ->waitFor('[data-edit="option"][contenteditable="true"]')
                ->keys('[data-edit="option"][data-index="1"]', '{end}', ' team', '{enter}')
                ->waitUntilMissing('[data-builder-editing]'));
            $this->editorIs($browser, 'draft');
            $this->assertSame("Sales\nSupport team", $this->kept($form)['builder'][1]['options']['en']);

            // Nothing is on the site until it is published.
            $this->assertSame('Your name', $form->fresh()->fields->first()->getTranslation('label', 'en'));
            $this->assertSame('Send', $form->fresh()->getTranslation('button_label', 'en'));

            // Undo takes the last writing back, one step for each word written.
            $browser->click('@builder-undo');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertSeeIn('[data-field="topic"]', 'Support')
                ->assertDontSeeIn('[data-field="topic"]', 'Support team'));

            $browser->click('@builder-publish')->waitFor('@builder-notice')
                ->assertSeeIn('@builder-notice', 'Published.');
            $this->editorIs($browser, 'published');

            $saved = $form->fresh();
            $this->assertSame('Your name and surname', $saved->fields->first()->getTranslation('label', 'en'));
            $this->assertSame('Send now', $saved->getTranslation('button_label', 'en'));
            $this->assertNull(app(Revisions::class)->draft($saved, 'builder'));
        });
    }

    public function test_the_panel_shows_what_is_selected_and_nothing_else(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            // Nothing is selected: one line says what to press, and the menu to add a field is there; no row of the list is.
            $browser->assertSeeIn('@form-nothing', 'Click a field, the button or the message after sending in the form')
                ->assertVisible('@builder-add-menu')
                ->assertMissing('@builder-toggle-0')
                ->assertMissing('@builder-settings-0');
            $top = $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect().top;')[0];
            $left = null;
            $browser->withinFrame('@builder-frame', function (Browser $frame) use (&$left): void {
                $left = $frame->script('return document.querySelector(\'[data-field="name"] label\').getBoundingClientRect().left;')[0];
            });

            // A field: its settings with the buttons to move and delete it, and neither the other fields nor the texts of the form.
            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitFor('@builder-settings-0')
                ->assertMissing('@form-nothing')
                ->assertMissing('@builder-toggle-1')
                ->assertVisible('@builder-down-0')
                ->assertVisible('@builder-remove-0')
                ->assertMissing('@form-button')
                ->assertMissing('@form-message');

            // Selecting does not move the form: nothing is put above it.
            $this->assertSame($top, $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect().top;')[0]);

            // The name of what is selected stands inside its frame, in a band of its own, where it covers no word.
            $browser->withinFrame('@builder-frame', function (Browser $frame) use ($left): void {
                $frame->waitFor('[data-field="name"][data-builder-selected]');
                $room = $frame->script('return document.querySelector(\'[data-field="name"] label\').getBoundingClientRect().top - document.querySelector(\'[data-field="name"]\').getBoundingClientRect().top;')[0];
                $this->assertGreaterThanOrEqual(24, $room);

                // The frame keeps off the words: a few pixels between it and the label; and the words stay where they were, so the form does not move.
                $air = $frame->script('return document.querySelector(\'[data-field="name"] label\').getBoundingClientRect().left - document.querySelector(\'[data-field="name"]\').getBoundingClientRect().left;')[0];
                $this->assertGreaterThanOrEqual(6, $air);
                $this->assertEqualsWithDelta($left, $frame->script('return document.querySelector(\'[data-field="name"] label\').getBoundingClientRect().left;')[0], 0.5);
            });

            // The width chosen carries a check mark besides its color, and says it is pressed; the others carry neither.
            $browser->assertAttribute('@builder-width-12', 'aria-pressed', 'true')
                ->assertPresent('[dusk="builder-width-12"] svg')
                ->assertAttribute('@builder-width-6', 'aria-pressed', 'false')
                ->assertMissing('[dusk="builder-width-6"] svg');

            // The button: its text; the message after sending: its text.
            $this->clickInPreview($browser, '[data-edit-form="button_label"]');
            $browser->waitFor('@form-part-button')
                ->assertValue('@form-button', 'Send')
                ->assertMissing('@builder-settings-0')
                ->assertMissing('@form-nothing');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('button[data-builder-selected="Selected: Button text"]'));
            $this->clickInPreview($browser, '[data-edit-form="success_message"]');
            $browser->waitFor('@form-part-message')
                ->assertValue('@form-message', 'Thank you')
                ->assertMissing('@form-part-button');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-edit-form="success_message"][data-builder-selected="Selected: Message after sending"]'))
                ->screenshot('forms/editor-message');

            // The arrows walk the form: the fields, then the button, then the message.
            $press = fn (string ...$keys) => $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->driver->getKeyboard()->sendKeys($keys));
            $press(WebDriverKeys::ESCAPE);
            $browser->waitFor('@form-nothing');
            $press(WebDriverKeys::ARROW_DOWN);
            $browser->waitFor('@builder-settings-0');
            $press(WebDriverKeys::ARROW_DOWN, WebDriverKeys::ARROW_DOWN);
            $browser->waitFor('@form-part-button');
            $press(WebDriverKeys::ARROW_DOWN);
            $browser->waitFor('@form-part-message');
            $press(WebDriverKeys::ESCAPE);
            $browser->waitFor('@form-nothing');
        });
    }

    public function test_a_field_is_added_moved_and_deleted_from_its_panel(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            // The menu adds a field, which is selected at once, in the form and in the panel.
            $browser->select('@builder-add-menu', 'email')
                ->waitFor('@builder-settings-2');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-field-id][data-builder-selected^="Selected: Field 3"]'));
            $browser->waitUsing(10, 100, fn () => count($this->kept($form)['builder'] ?? []) === 3);

            // It moves up and is the second now; it stays selected.
            $browser->click('@builder-up-2')->waitFor('@builder-settings-1');
            $this->drawn($browser);
            $browser->waitUsing(10, 100, fn () => ($this->kept($form)['builder'][1]['type'] ?? null) === 'email');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-field-id][data-builder-selected^="Selected: Field 2"]'));

            // And is deleted; nothing is selected then.
            $browser->click('@builder-remove-1')->waitFor('@form-nothing');
            $this->drawn($browser);
            $browser->waitUsing(10, 100, fn () => count($this->kept($form)['builder']) === 2);
        });
    }

    public function test_the_form_is_drawn_without_the_header_and_the_footer_of_the_site_at_the_size_it_is_read_at(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertMissing('.site-header')->assertMissing('.site-footer')->assertVisible('.atrium-form'));

            // As wide as the form is on the site, and not scaled down.
            $width = $browser->script('const frame = document.querySelector(\'[dusk="builder-frame"]\'); return [frame.offsetWidth, frame.getBoundingClientRect().width];')[0];
            $this->assertLessThanOrEqual(720, $width[0]);
            $this->assertEqualsWithDelta($width[0], $width[1], 0.5);
        });
    }

    public function test_the_list_of_fields_is_the_second_view_of_the_same_form(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form, 'list');

            $browser->assertMissing('@builder-frame')
                ->assertAttribute('@builder-view-list', 'aria-pressed', 'true')
                ->assertSeeIn('@builder-view-list', '✓')
                ->click('@builder-toggle-1')
                ->waitFor('@builder-settings-1')
                ->append('@builder-label', ' of the call')
                ->waitFor('[dusk="builder-status"][data-status="draft"]', 10);
            $this->assertSame('Topic of the call', $this->kept($form)['builder'][1]['label']['en']);

            // The same form in the canvas, with what was written there.
            $browser->click('@builder-view-canvas');
            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertSeeIn('[data-field="topic"] legend', 'Topic of the call'));
        });
    }

    public function test_at_390_pixels_the_form_is_drawn_at_the_width_of_a_phone_and_the_screen_does_not_scroll_sideways(): void
    {
        $admin = $this->admin();
        $form = $this->form();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $tools = new ChromeDevToolsDriver($browser->driver);
            $browser->loginAs($admin, 'admin');
            $tools->execute('Emulation.setDeviceMetricsOverride', ['width' => 390, 'height' => 844, 'deviceScaleFactor' => 2, 'mobile' => true]);
            $tools->execute('Emulation.setTouchEmulationEnabled', ['enabled' => true, 'maxTouchPoints' => 5]);

            try {
                $this->open($browser, $form);
                $browser->assertAttribute('@builder-frame', 'data-screen', 'phone')
                    ->assertVisible('@form-panel')
                    ->screenshot('forms/editor-phone');
                $this->assertFalse((bool) $browser->script('return document.documentElement.scrollWidth > innerWidth;')[0], 'The screen scrolls sideways');

                // The frame's page is as wide as a phone's, so what is written in it is readable.
                $this->assertLessThanOrEqual(400, $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').offsetWidth;')[0]);

                // The site's header is not drawn, and a touch has no hovering: what the pointer passed over is not framed.
                $this->assertTrue($browser->script('return matchMedia("(hover: none)").matches;')[0], 'The phone has a pointer to hover with');
                $browser->withinFrame('@builder-frame', function (Browser $frame): void {
                    $frame->assertMissing('.site-header');
                    $frame->script('document.querySelector(\'[data-field="name"] label\').dispatchEvent(new MouseEvent("mouseover", { bubbles: true }));');
                    $frame->pause(200)->assertMissing('[data-builder-hover]');
                });
            } finally {
                $tools->execute('Emulation.setTouchEmulationEnabled', ['enabled' => false]);
                $tools->execute('Emulation.clearDeviceMetricsOverride');
            }
        });
    }

    public function test_a_plus_between_fields_says_where_the_next_field_goes(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            // A "+" before every field and one at the end.
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertPresent('[data-builder-plus][data-at="0"]')->assertPresent('[data-builder-plus][data-at="3"]')->assertMissing('[data-builder-plus][data-at="4"]'));

            // Pressed before the second field: the menu of types opens at the "+", with the focus in it.
            $this->clickInPreview($browser, '[data-builder-plus][data-at="1"]');
            $browser->waitFor('@form-add-menu')
                ->assertSeeIn('@form-add-menu', 'The new field goes before Field 2: Phone')
                ->assertMissing('@form-insert')
                ->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertPresent('[data-builder-plus][data-at="1"][data-builder-plus-on="Adding here"][aria-expanded="true"]'));
            $this->assertSame('menuitem', $browser->script('return document.activeElement.getAttribute("role");')[0], 'The focus is not in the menu');

            // It stands under the button, ending at its right edge.
            [$menu, $plus] = $browser->script(
                'const frame = document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect();'
                .'const spot = document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-builder-plus][data-at="1"]\').getBoundingClientRect();'
                .'const menu = document.querySelector(\'[dusk="form-add-menu"]\').getBoundingClientRect();'
                .'return [[menu.top, menu.right], [frame.top + spot.bottom, frame.left + spot.right]];'
            )[0];
            $this->assertEqualsWithDelta($plus[0] + 4, $menu[0], 2);
            $this->assertEqualsWithDelta($plus[1], $menu[1], 2);

            // The arrows walk the items, and a type picked puts the field there.
            $browser->keys('@form-add-email', [WebDriverKeys::ARROW_UP])->pause(100);
            $this->assertSame('menuitem', $browser->script('return document.activeElement.getAttribute("role");')[0]);
            $browser->click('@form-add-email')
                ->waitUsing(10, 100, fn () => count($this->kept($form)['builder']) === 4);
            $this->assertSame(['text', 'email', 'tel', 'textarea'], array_column($this->kept($form)['builder'], 'type'));
            $browser->waitUntilMissing('@form-add-menu');

            // The key does the same: after the selected field, and at the end when none is selected.
            $press = fn (string ...$keys) => $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->driver->getKeyboard()->sendKeys($keys));
            $focused = fn (): ?string => $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').contentDocument.activeElement.dataset.at ?? null;')[0];
            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitFor('@builder-settings-0');
            $press(WebDriverKeys::ESCAPE);
            $browser->waitFor('@form-nothing');
            $press('+');
            $browser->waitFor('@form-add-menu')->assertSeeIn('@form-add-menu', 'at the end of the form');

            // Esc closes it, and the "+" has the focus again.
            $browser->driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('@form-add-menu');
            $browser->waitUsing(5, 100, fn () => $focused() === '4');

            $this->clickInPreview($browser, '[data-field="phone"]');
            $browser->waitFor('@builder-settings-2');
            $press('+');
            $browser->waitFor('@form-add-menu')->assertSeeIn('@form-add-menu', 'before Field 4: Anything to add?');

            // A click outside, in the editor, closes it and the focus goes back to the "+".
            $browser->click('@form-nothing');
            $browser->waitUntilMissing('@form-add-menu');

            // A click outside in the form closes it too, and picks what it is on.
            $browser->waitUsing(5, 100, fn () => $focused() === '3');
            $press(WebDriverKeys::ENTER);
            $browser->waitFor('@form-add-menu');
            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitUntilMissing('@form-add-menu')->waitFor('@builder-settings-0');

            // The same "+" pressed twice is put back.
            $this->clickInPreview($browser, '[data-builder-plus][data-at="0"]');
            $browser->waitFor('@form-add-menu');
            $this->clickInPreview($browser, '[data-builder-plus][data-at="0"]');
            $browser->waitUntilMissing('@form-add-menu');
        });
    }

    public function test_a_field_is_dragged_by_its_handle_to_another_place_of_the_form(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);
            $this->clickInPreview($browser, '[data-field="note"]');
            $browser->waitFor('@builder-settings-2')
                ->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertSeeIn('[data-field="note"] [data-builder-handle]', 'Drag to move'));

            // Esc in the middle of a drag leaves the form as it was.
            [$x, $y] = $this->middleOf($browser, '[data-field="name"]', 0.2);
            $this->holdAndMove($browser, '[data-field="note"] [data-builder-handle]', $x, $y);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-builder-drop="Drop here"]')->waitFor('[data-builder-lifted]'));
            $browser->assertSeeIn('@builder-preview', 'Dragging: Field 3: Anything to add?');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE));
            $browser->driver->action()->release()->perform();
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitUntilMissing('[data-builder-drop]'));
            $this->assertSame(['name', 'phone', 'note'], $this->drawnOrder($browser));
            // The pointer let go over a field picks it, as a click does: the one to drag is picked again.
            $this->clickInPreview($browser, '[data-field="note"]');
            $browser->waitFor('@builder-settings-2');

            // Let go over the left half of the first field (narrow, so the bar stands beside it): the field goes before it.
            $this->holdAndMove($browser, '[data-field="note"] [data-builder-handle]', $x, $y);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-builder-drop="Drop here"]'))
                ->screenshot('forms/editor-drag');
            $browser->driver->action()->release()->perform();
            $browser->waitUsing(10, 100, fn () => ($this->kept($form)['builder'][0]['name'] ?? null) === 'note');
            $this->assertSame(['note', 'name', 'phone'], $this->drawnOrder($browser));
            $browser->waitFor('@builder-settings-0');

            // Let go where it already is: nothing changes, and no step is added to the history.
            [$x, $y] = $this->middleOf($browser, '[data-field="note"]');
            $this->holdAndMove($browser, '[data-field="note"] [data-builder-handle]', $x, $y - 4);
            $browser->driver->action()->release()->perform();
            $this->assertSame(['note', 'name', 'phone'], $this->drawnOrder($browser));

            // One step of the history takes it back.
            $browser->click('@builder-undo')->waitUsing(10, 100, fn () => ($this->kept($form)['builder'][0]['name'] ?? null) === 'name');
        });
    }

    public function test_the_width_follows_the_edge_dragged_to_a_column_and_the_keys_do_it_too(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);
            $width = fn (int $at): int => (int) ($this->kept($form)['builder'][$at]['width'] ?? 0);

            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitFor('@builder-settings-0')
                ->assertAttribute('@builder-width-6', 'aria-pressed', 'true')
                ->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertAttribute('[data-field="name"] [data-builder-edge]', 'data-label', '6 of 12 columns'));

            // To the edge of the form: the whole row.
            [$right] = $this->middleOf($browser, '[data-field="note"]', 1.0);
            [, $y] = $this->middleOf($browser, '[data-field="name"]');
            $this->holdAndMove($browser, '[data-field="name"] [data-builder-edge]', $right, $y);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-builder-drop="12 of 12 columns"]'))
                ->assertSeeIn('@builder-preview', 'Width (Field 1: Your name): 12 of 12 columns. Esc cancels.')
                ->assertDontSeeIn('@builder-preview', 'Dragging:')
                ->screenshot('forms/editor-width');
            // One count only in the frame: the grip's own is hidden, and the field under the pointer is not framed.
            $browser->withinFrame('@builder-frame', function (Browser $frame): void {
                $this->assertSame('none', $frame->script('return getComputedStyle(document.querySelector("[data-builder-edge]"), "::after").display;')[0]);
                $frame->assertMissing('[data-builder-hover]');
            });
            $browser->driver->action()->release()->perform();
            $browser->waitUsing(10, 100, fn () => $width(0) === 12);
            $browser->waitFor('[dusk="builder-width-12"][aria-pressed="true"]')->assertSeeIn('@builder-width-12', 'Whole row')->assertPresent('[dusk="builder-width-12"] svg');

            // A quarter of the row.
            [$left] = $this->middleOf($browser, '[data-field="note"]', 0.0);
            $this->holdAndMove($browser, '[data-field="name"] [data-builder-edge]', $left + 150, $y);
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->waitFor('[data-builder-drop$="of 12 columns"]'));
            $browser->driver->action()->release()->perform();
            $browser->waitUsing(10, 100, fn () => $width(0) < 6 && $width(0) > 1);
            // The form is drawn again with the new width, and the frame is not the one pressed before.
            $this->drawn($browser);

            // The keys: one column wider, then narrower; never past the row, never under a column.
            // A new width draws the form again, in a new document: the next key waits for it.
            $press = fn (array ...$chords) => $this->drawn($browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->driver->getKeyboard()->sendKeys($chords)));
            $now = $width(0);
            $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_RIGHT]);
            $browser->waitUsing(10, 100, fn () => $width(0) === $now + 1);
            $browser->waitUsing(5, 100, fn () => str_contains((string) $browser->text('@builder-announcement'), 'Width: '.($now + 1).' of 12 columns'));
            for ($i = 0; $i < 14; $i++) {
                $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_LEFT]);
            }
            $browser->waitUsing(10, 100, fn () => $width(0) === 1);
            for ($i = 0; $i < 14; $i++) {
                $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_RIGHT]);
            }
            $browser->waitUsing(10, 100, fn () => $width(0) === 12);

            // The field itself moves with Alt and the up and down arrows, and stays at the ends.
            $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_UP]);
            $browser->pause(500);
            $this->assertSame(['name', 'phone', 'note'], $this->drawnOrder($browser));
            $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_DOWN]);
            $browser->waitUsing(10, 100, fn () => ($this->kept($form)['builder'][1]['name'] ?? null) === 'name');
            $browser->waitUsing(5, 100, fn () => str_contains((string) $browser->text('@builder-announcement'), 'Moved, now at: Field 2: Your name'));
            $press([WebDriverKeys::ALT, WebDriverKeys::ARROW_UP]);
            $browser->waitUsing(10, 100, fn () => ($this->kept($form)['builder'][0]['name'] ?? null) === 'name');
        });
    }

    public function test_keys_pressed_while_the_form_is_drawn_again_are_not_lost(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);
            $width = fn (): int => (int) ($this->kept($form)['builder'][0]['width'] ?? 6);
            $tools = new ChromeDevToolsDriver($browser->driver);
            // A key as the keyboard sends it: to whatever has the focus at that moment, with no wait for anything.
            $press = function (string $key, int $code, int $modifiers) use ($tools): void {
                foreach (['rawKeyDown', 'keyUp'] as $type) {
                    $tools->execute('Input.dispatchKeyEvent', ['type' => $type, 'key' => $key, 'code' => $key === 'z' ? 'KeyZ' : $key, 'windowsVirtualKeyCode' => $code, 'modifiers' => $modifiers]);
                }
            };
            $wider = fn () => $press('ArrowRight', 39, 1);
            $inFrame = 'document.activeElement === document.querySelector(\'[dusk="builder-frame"]\')';

            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitFor('@builder-settings-0');
            $this->drawn($browser);

            // A site's page loads pictures, and the frame hears no keys until they are in. The page of the
            // tests has none, so one is put at its end.
            $browser->script('const real = window.fetch; window.fetch = async (url, options) => { const answer = await real(url, options);'
                .' if (!String(url).includes("/preview")) return answer;'
                .' return new Response((await answer.text()).replace("</body>", `<img src="favicon.ico?${Math.random()}" alt=""></body>`), answer); };');
            // A slow site: every answer, that picture among them, is two seconds late.
            $tools->execute('Network.enable');
            $tools->execute('Network.setCacheDisabled', ['cacheDisabled' => true]);
            $tools->execute('Network.emulateNetworkConditions', ['offline' => false, 'latency' => 2000, 'downloadThroughput' => -1, 'uploadThroughput' => -1]);

            try {
                $wider();
                // The new page is on its way into the frame and hears nothing yet.
                $browser->waitUntil('document.querySelector(\'[dusk="builder-frame"]\').contentDocument.readyState !== "complete"', 10);
                $wider();
                $wider();
                $wider();
                $browser->waitUsing(15, 100, fn () => $width() === 10, 'A key pressed while the form was drawn again was lost.');

                // The frame has the keys again once it is drawn, with the field still selected.
                $browser->waitUntil($inFrame.' && document.querySelector(\'[dusk="builder-frame"]\').contentDocument'
                    .'.querySelector(\'[data-field="name"] [data-builder-edge]\')?.dataset.label === "10 of 12 columns"', 20)
                    ->assertPresent('@builder-settings-0');
                $press('ArrowLeft', 37, 1);
                $browser->waitUsing(15, 100, fn () => $width() === 9);
                $press('z', 90, 2);
                $browser->waitUsing(15, 100, fn () => $width() === 10);
            } finally {
                $tools->execute('Network.emulateNetworkConditions', ['offline' => false, 'latency' => 0, 'downloadThroughput' => -1, 'uploadThroughput' => -1]);
                $tools->execute('Network.setCacheDisabled', ['cacheDisabled' => false]);
            }
        });
    }

    public function test_on_a_phone_the_fields_can_be_moved_and_added_but_have_no_width_to_drag(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $tools = new ChromeDevToolsDriver($browser->driver);
            $browser->loginAs($admin, 'admin');
            $tools->execute('Emulation.setDeviceMetricsOverride', ['width' => 390, 'height' => 844, 'deviceScaleFactor' => 2, 'mobile' => true]);
            $tools->execute('Emulation.setTouchEmulationEnabled', ['enabled' => true, 'maxTouchPoints' => 5]);

            try {
                $this->open($browser, $form);
                $this->clickInPreview($browser, '[data-field="phone"]');
                $browser->waitFor('@builder-settings-1')
                    ->withinFrame('@builder-frame', fn (Browser $frame) => $frame
                        ->assertPresent('[data-field="phone"] [data-builder-handle]')
                        ->assertPresent('[data-builder-plus][data-at="1"]')
                        ->assertMissing('[data-builder-edge]'));
                $this->assertFalse((bool) $browser->script('return document.documentElement.scrollWidth > innerWidth;')[0], 'The screen scrolls sideways');

                // Why there is no width to drag is said, and there is no screen to switch to: the form is a phone's width already.
                $browser->assertSeeIn('@builder-preview', 'On a phone every field takes the whole row')->assertMissing('@form-screens');

                // The touch targets are big enough to be pressed.
                $browser->withinFrame('@builder-frame', function (Browser $frame): void {
                    $size = $frame->script('const box = document.querySelector(\'[data-builder-plus]\').getBoundingClientRect(); return Math.min(box.width, box.height);')[0];
                    $this->assertGreaterThanOrEqual(32, $size);
                });

                // The "+" opens the choice of types in a sheet from the bottom, with the "+" still in sight above it.
                $this->clickInPreview($browser, '[data-builder-plus][data-at="1"]');
                $browser->waitFor('@builder-sheet-form-add')->screenshot('forms/editor-plus-phone');
                $this->assertSame('menuitem', $browser->script('return document.activeElement.getAttribute("role");')[0], 'The focus is not in the sheet');
                [$sheetTop, $sheetBottom, $plusBottom, $plusTop] = $browser->script(
                    'const sheet = document.querySelector(\'[dusk="builder-sheet-form-add"]\').getBoundingClientRect();'
                    .'const frame = document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect();'
                    .'const spot = document.querySelector(\'[dusk="builder-frame"]\').contentDocument.querySelector(\'[data-builder-plus][data-at="1"]\').getBoundingClientRect();'
                    .'return [sheet.top, sheet.bottom, frame.top + spot.bottom, frame.top + spot.top];'
                )[0];
                $this->assertEqualsWithDelta(844, $sheetBottom, 1);
                $this->assertLessThanOrEqual($sheetTop, $plusBottom, 'The sheet covers the "+"');
                $this->assertGreaterThanOrEqual(0, $plusTop);

                // Esc closes it and the "+" has the focus.
                $browser->driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
                $browser->waitUntilMissing('@builder-sheet-form-add');
                $browser->waitUsing(5, 100, fn () => $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').contentDocument.activeElement.dataset.at ?? null;')[0] === '1');

                // A type picked in the sheet puts the field at the "+".
                $this->clickInPreview($browser, '[data-builder-plus][data-at="1"]');
                $browser->waitFor('@builder-sheet-form-add')->click('@form-add-email')->waitUntilMissing('@builder-sheet-form-add')
                    ->waitUsing(10, 100, fn () => array_column($this->kept($form)['builder'], 'type') === ['text', 'email', 'tel', 'textarea']);

                // The name that follows a field dragged stays inside the frame, cut short where it does not fit.
                $browser->script('const frame = document.querySelector(\'[dusk="builder-frame"]\'); frame.scrollIntoView({block: "center"}); frame.contentWindow.scrollTo(0, 100000);');
                $this->pointInFrame($browser, '[data-field="note"] label');
                $browser->driver->action()->click()->perform();
                $browser->waitFor('@builder-settings-3');
                [, $y] = $this->middleOf($browser, '[data-field="note"] [data-builder-handle]');
                // Selecting brings the panel into sight, below the form: the form is brought back.
                $browser->script('document.querySelector(\'[dusk="builder-frame"]\').scrollIntoView({block: "center"});');
                $edge = $browser->script('return innerWidth - 2 - document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect().left;')[0];
                $this->holdAndMove($browser, '[data-field="note"] [data-builder-handle]', $edge, $y, true);
                $browser->waitUsing(5, 100, fn () => $browser->script('return document.querySelector(\'body > div.pointer-events-none.fixed\') !== null;')[0]);
                [$ghostRight, $frameRight, $cut] = $browser->script(
                    'const ghost = document.querySelector(\'body > div.pointer-events-none.fixed\'), frame = document.querySelector(\'[dusk="builder-frame"]\');'
                    .'return [ghost.getBoundingClientRect().right, frame.getBoundingClientRect().right, getComputedStyle(ghost).textOverflow];'
                )[0];
                $this->assertLessThanOrEqual($frameRight, $ghostRight);
                $this->assertSame('ellipsis', $cut);
                $browser->driver->action()->release()->perform();
            } finally {
                $tools->execute('Emulation.setTouchEmulationEnabled', ['enabled' => false]);
                $tools->execute('Emulation.clearDeviceMetricsOverride');
            }
        });
    }

    public function test_the_form_is_shown_at_a_phones_width_on_a_desktop_where_the_fields_take_the_whole_row(): void
    {
        $admin = $this->admin();
        $form = $this->laidOut();

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);
            $frameWidth = fn (): float => (float) $browser->script('return document.querySelector(\'[dusk="builder-frame"]\').getBoundingClientRect().width;')[0];
            $sideBySide = fn (): bool => (bool) $browser->script(
                'const page = document.querySelector(\'[dusk="builder-frame"]\').contentDocument;'
                .'return page.querySelector(\'[data-field="name"]\').getBoundingClientRect().top === page.querySelector(\'[data-field="phone"]\').getBoundingClientRect().top;'
            )[0];

            // The desktop is chosen, with a tick and a name; the fields stand side by side and have a width to drag.
            $browser->assertAttribute('@form-screen-desktop', 'aria-pressed', 'true')
                ->assertAttribute('@form-screen-phone', 'aria-pressed', 'false')
                ->assertSeeIn('@form-screen-desktop', 'Desktop')->assertSeeIn('@form-screen-desktop', '✓')
                ->assertDontSeeIn('@form-screen-phone', '✓');
            $this->assertGreaterThan(600, $frameWidth());
            $this->assertTrue($sideBySide(), 'The fields are not side by side on the desktop');
            $this->clickInPreview($browser, '[data-field="name"]');
            $browser->waitFor('@builder-settings-0')->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertPresent('[data-field="name"] [data-builder-edge]'));
            $browser->assertDontSeeIn('@builder-preview', 'On a phone every field takes the whole row');

            // The phone: 375 pixels wide, one field to a row, no width to drag, and the words say why.
            $browser->click('@form-screen-phone')
                ->waitUsing(5, 100, fn () => abs($frameWidth() - 375) < 1)
                ->assertAttribute('@form-screen-phone', 'aria-pressed', 'true')
                ->assertSeeIn('@form-screen-phone', 'Phone')->assertSeeIn('@form-screen-phone', '✓')
                ->assertAttribute('@form-screen-desktop', 'aria-pressed', 'false')
                ->assertAttribute('@builder-frame', 'data-screen', 'phone')
                ->assertSeeIn('@builder-preview', 'On a phone every field takes the whole row');
            $this->drawn($browser);
            $this->assertFalse($sideBySide(), 'The fields are side by side on the phone screen');
            $browser->withinFrame('@builder-frame', fn (Browser $frame) => $frame->assertMissing('[data-builder-edge]')->assertPresent('[data-field="name"] [data-builder-handle]')->assertPresent('[data-builder-plus][data-at="1"]'));

            // What is moved and added is the same form: the "+" opens its menu here too.
            $this->clickInPreview($browser, '[data-builder-plus][data-at="1"]');
            $browser->waitFor('@form-add-menu');
            $browser->driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('@form-add-menu');

            // The screen chosen is the one the editor opens on next time.
            $browser->refresh()->waitFor('@form-screen-phone');
            $this->drawn($browser);
            $browser->assertAttribute('@form-screen-phone', 'aria-pressed', 'true');
            $this->assertEqualsWithDelta(375, $frameWidth(), 1);

            // And back: the fields side by side, and their widths to drag again.
            $browser->click('@form-screen-desktop')->waitUsing(5, 100, fn () => $frameWidth() > 600);
            $this->drawn($browser);
            $this->assertTrue($sideBySide(), 'The fields are not side by side after coming back to the desktop');
        });
    }

    public function test_the_form_block_of_a_page_opens_the_editor_of_its_form(): void
    {
        $admin = $this->admin();
        $form = $this->form();
        $page = $this->pageOf([[[['id' => 'b1', 'type' => 'form', 'settings' => ['form' => $form->id]], $this->textBlock('b2', 'Call us')]]]);

        $this->browse(function (Browser $browser) use ($admin, $form, $page): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/pages/{$page->id}/builder/layout")
                ->waitFor('@builder-view-canvas')
                ->click('@builder-view-canvas');
            $this->drawn($browser);

            // A block that is not a form has no such button.
            $this->clickInPreview($browser, '[data-block-id="b2"]');
            $browser->waitFor('@builder-block-bar')->assertMissing('@block-opens');

            // The form block has one, named by the form, and no notice while the page shows the form.
            $this->clickInPreview($browser, '[data-block-id="b1"]');
            $browser->waitFor('@block-opens')
                ->assertSeeIn('@block-opens', 'Edit the form: Call me back')
                ->assertMissing('@block-opens-notice');
            $browser->click('@block-opens')
                ->waitForLocation("/admin/forms/{$form->id}/builder/builder")
                ->waitFor('@builder-frame');
            $this->drawn($browser);
            $browser->assertSeeIn('@builder-status', 'Published')->waitFor('@form-places')->assertSeeIn('@form-places', 'Camp');
        });
    }

    public function test_a_form_that_is_switched_off_says_the_page_does_not_show_it_where_its_editor_is_offered(): void
    {
        $admin = $this->admin();
        $form = $this->form();
        $form->update(['active' => false]);
        $page = $this->pageOf([[[['id' => 'b1', 'type' => 'form', 'settings' => ['form' => $form->id]]]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page);

            // The form is not on the page, so the block is picked in the structure; its bar is the canvas's.
            $browser->click('@layout-block-toggle-0-0-0')->click('@builder-view-canvas')->waitFor('@block-opens');
            $browser->assertSeeIn('@block-opens', 'Edit the form: Call me back')
                ->assertSeeIn('@block-opens-notice', 'The form is switched off, so the page does not show it.');
        });
    }

    public function test_a_form_on_pages_says_so_before_anything_is_changed(): void
    {
        $admin = $this->admin();
        $form = $this->form();
        Page::query()->create(['name' => 'Contacts', 'code' => 'contacts', 'layout' => $this->layoutOf([[[['id' => 'b1', 'type' => 'form', 'settings' => ['form' => $form->id]]]]])]);

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin');
            $this->open($browser, $form);

            $browser->waitFor('@form-places')
                ->assertSeeIn('@form-places', 'This form is shown on these pages')
                ->assertSeeIn('@form-places', 'Contacts')
                ->assertSeeIn('@builder-status', 'Published');
        });
    }
}
