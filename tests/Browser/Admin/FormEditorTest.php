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

    private function open(Browser $browser, Form $form, string $view = 'canvas'): void
    {
        $browser->visit("/admin/forms/{$form->id}/builder/builder")
            ->waitFor("@builder-view-{$view}")
            ->script('localStorage.setItem("atrium.builder.form.view", '.json_encode($view).');');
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
