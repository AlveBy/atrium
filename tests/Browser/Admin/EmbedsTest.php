<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Blocks\Models\Block;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Models\FormSubmission;
use Atrium\News\Models\News;
use Atrium\Pages\Models\Page;
use Illuminate\Support\Facades\File;
use Laravel\Dusk\Browser;

/**
 * The "Insert a form or a snippet" button in the visual editor: pick a type, pick an
 * item (searching by name), and the editor holds a chip that is saved as
 * <div data-atrium-embed="form" data-id="…"></div>, at the caret and not at the
 * start of the field.
 */
final class EmbedsTest extends AdminTestCase
{
    private const EDITOR = '[data-content-field="detail_text"] .ProseMirror';

    // The news form has two visual editors, each with its own button and menu.
    private const BUTTON = '[data-content-field="detail_text"] [data-editor-button="embed"]';

    private const MENU = '[data-content-field="detail_text"] [data-embed-menu]';

    public function test_a_form_is_inserted_at_the_caret_and_saved_as_a_placeholder(): void
    {
        $admin = $this->admin();
        $form = Form::query()->create(['name' => 'Contact us', 'code' => 'contact']);
        Form::query()->create(['name' => 'Quiet form', 'code' => 'quiet']);
        $news = News::query()->create(['name' => 'Spring', 'code' => 'spring', 'active' => true, 'sort' => 500, 'detail_text' => '<p>First</p><p>Second</p>']);

        $this->browse(function (Browser $browser) use ($admin, $news, $form): void {
            $browser->loginAs($admin, 'admin')->visit('/admin');
            $browser->script("localStorage.removeItem('content-field-mode-detail_text');");

            $browser->visit("/admin/news/{$news->id}/edit")
                ->waitFor(self::EDITOR)
                // The caret goes to the end of the first paragraph.
                ->click(self::EDITOR.' p:first-child')
                ->keys(self::EDITOR, ['{end}'])
                ->click(self::BUTTON)
                ->waitFor(self::MENU)
                ->assertPresent('[data-embed-type="form"]')
                ->click('[data-embed-type="form"]')
                ->waitFor('[data-embed-item="'.$form->id.'"]')
                ->assertSeeIn(self::MENU, 'Quiet form')
                // Searching narrows the list.
                ->type('[data-embed-search]', 'Contact')
                ->waitUntilMissing('[data-embed-item="'.($form->id + 1).'"]')
                ->assertSeeIn(self::MENU, 'Contact us')
                ->click('[data-embed-item="'.$form->id.'"]')
                ->waitUntilMissing(self::MENU)
                ->waitForTextIn(self::EDITOR.' .atrium-embed', 'Contact us');

            // Between the paragraphs, not before them.
            $order = $browser->script("return Array.from(document.querySelector('".self::EDITOR."').children).map(e => e.classList.contains('atrium-embed') ? 'embed' : e.tagName.toLowerCase()).join(',')");
            $this->assertSame('p,embed,p', $order[0]);

            $browser->screenshot('embeds/inserted')
                ->press('Save')
                ->waitFor('[data-flash="success"]');
        });

        $this->assertSame(
            '<p>First</p><div data-atrium-embed="form" data-id="'.$form->id.'"></div><p>Second</p>',
            $news->fresh()->detail_text,
        );

        // Opened again, the placeholder is still a chip and survives another save.
        $this->browse(function (Browser $browser) use ($news, $form): void {
            // A fresh page asks for the name of the chip: wait for the answer.
            $browser->visit("/admin/news/{$news->id}/edit")
                ->waitForTextIn(self::EDITOR.' .atrium-embed', 'Contact us')
                ->press('Save')
                ->waitFor('[data-flash="success"]');

            $this->assertStringContainsString('data-id="'.$form->id.'"', $news->fresh()->detail_text);
        });
    }

    public function test_the_menu_closes_on_escape_and_inserts_nothing(): void
    {
        $admin = $this->admin();
        Form::query()->create(['name' => 'Contact us', 'code' => 'contact']);
        $news = News::query()->create(['name' => 'Spring', 'code' => 'spring', 'active' => true, 'sort' => 500, 'detail_text' => '<p>First</p>']);

        $this->browse(function (Browser $browser) use ($admin, $news): void {
            $browser->loginAs($admin, 'admin')->visit('/admin');
            $browser->script("localStorage.removeItem('content-field-mode-detail_text');");

            $browser->visit("/admin/news/{$news->id}/edit")
                ->waitFor(self::EDITOR)
                ->click(self::BUTTON)
                ->waitFor(self::MENU)
                ->keys(self::BUTTON, ['{escape}'])
                ->waitUntilMissing(self::MENU)
                ->assertMissing(self::EDITOR.' .atrium-embed');
        });
    }

    public function test_a_block_is_picked_by_name_and_the_site_shows_its_text(): void
    {
        $admin = $this->admin();
        $block = Block::query()->create(['name' => 'Phone number', 'code' => 'phone', 'content' => ['en' => 'Call +1 555 0100']]);
        $news = News::query()->create(['name' => 'Spring', 'code' => 'spring', 'active' => true, 'sort' => 500, 'detail_text' => '<p>First</p>']);

        $this->browse(function (Browser $browser) use ($admin, $news, $block): void {
            $browser->loginAs($admin, 'admin')->visit('/admin');
            $browser->script("localStorage.removeItem('content-field-mode-detail_text');");

            $browser->visit("/admin/news/{$news->id}/edit")
                ->waitFor(self::EDITOR)
                ->click(self::EDITOR)
                ->click(self::BUTTON)
                ->waitFor(self::MENU)
                ->assertSeeIn(self::MENU, 'Form')
                ->click('[data-embed-type="block"]')
                ->waitFor('[data-embed-item="'.$block->id.'"]')
                ->assertSeeIn(self::MENU, 'Phone number')
                ->click('[data-embed-item="'.$block->id.'"]')
                ->waitForTextIn(self::EDITOR.' .atrium-embed', 'Phone number')
                ->press('Save')
                ->waitFor('[data-flash="success"]');

            // The visitor sees the block's text, not a placeholder or a chip.
            $browser->visit('/news/spring')
                ->assertSee('Call +1 555 0100')
                ->assertSourceMissing('data-atrium-embed');
        });
    }

    public function test_a_form_whose_view_fails_leaves_the_visitor_the_rest_of_the_page(): void
    {
        $block = Block::query()->create(['name' => 'Phone number', 'code' => 'phone', 'content' => ['en' => 'Call +1 555 0100']]);
        $form = Form::query()->create(['name' => 'Contact us', 'code' => 'contact']);
        News::query()->create(['name' => 'Spring', 'code' => 'spring', 'active' => true, 'sort' => 500, 'detail_text' => '<p>Before</p>'
            .'<div data-atrium-embed="form" data-id="'.$form->id.'"></div>'
            .'<div data-atrium-embed="block" data-id="'.$block->id.'"></div>'
            .'<p>After</p>']);

        // The site's own view of the forms, with a mistake in it.
        $views = resource_path('views/vendor/atrium-forms');
        $this->assertDirectoryDoesNotExist($views, 'The test would delete the views published here.');
        File::ensureDirectoryExists($views.'/components');
        File::put($views.'/components/form.blade.php', "{{ throw new \\RuntimeException('A mistake in the view of the forms') }}");

        try {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/news/spring')
                    ->assertTitleContains('Spring')
                    ->assertSeeIn('h1', 'Spring')
                    ->assertSee('Before')
                    ->assertSee('Call +1 555 0100')
                    ->assertSee('After')
                    ->assertMissing('#form-contact')
                    ->assertSourceMissing('data-atrium-embed')
                    ->assertPresent('footer')
                    ->screenshot('embeds/failing-view');
            });
        } finally {
            File::deleteDirectory($views);
        }
    }

    public function test_the_site_draws_what_is_put_into_the_text_of_a_page(): void
    {
        // The served app counts the submissions per minute in this cache.
        cache()->flush();

        $block = Block::query()->create(['name' => 'Phone number', 'code' => 'phone', 'content' => ['en' => 'Call +1 555 0100']]);
        $off = Block::query()->create(['name' => 'Old offer', 'code' => 'offer', 'active' => false, 'content' => ['en' => 'Half price']]);
        $embeds = [];

        foreach (['contact' => 'Your name', 'callback' => 'Your phone'] as $code => $label) {
            $form = Form::query()->create(['name' => ucfirst($code), 'code' => $code]);
            FormField::query()->create(['form_id' => $form->id, 'name' => 'who', 'type' => 'text', 'label' => $label, 'required' => true, 'sort' => 10]);
            $embeds[] = '<div data-atrium-embed="form" data-id="'.$form->id.'"></div>';
        }

        Page::query()->create(['name' => 'Contacts', 'code' => 'contacts', 'content' => '<p>Before</p>'
            .'<div data-atrium-embed="block" data-id="'.$block->id.'"></div>'
            .'<div data-atrium-embed="block" data-id="'.$off->id.'"></div>'
            .implode('', $embeds).'<p>After</p>']);

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/contacts')
                    ->assertSeeIn('h1', 'Contacts')
                    ->assertSee('Call +1 555 0100')
                    ->assertDontSee('Half price')
                    ->assertSee('After')
                    ->assertSourceMissing('data-atrium-embed')
                    ->assertPresent('#form-contact')
                    ->assertPresent('#form-callback');
                // The script of the forms comes once for both of them.
                $this->assertSame(1, $browser->script('return document.querySelectorAll(\'script[src*="/forms/script.js"]\').length;')[0]);
                // Gone if the page reloads.
                $browser->script('window.stillHere = true;');

                $browser->type('#form-callback-who', '+1 555 0199')
                    ->within('#form-callback', fn (Browser $form) => $form->press('Send')
                        ->waitForText('Thank you! Your message has been sent.'))
                    ->assertSeeNothingIn('#form-contact [data-atrium-sent]');
                $this->assertTrue($browser->script('return window.stillHere === true;')[0]);
                $browser->screenshot('embeds/page-text');
            });
        });

        $this->assertSame('+1 555 0199', FormSubmission::query()->sole()->data[0]['value']);
    }

    public function test_the_site_draws_what_is_put_into_an_answer_of_the_faq(): void
    {
        // The served app counts the submissions per minute in this cache.
        cache()->flush();

        $block = Block::query()->create(['name' => 'Phone number', 'code' => 'phone', 'content' => ['en' => 'Call +1 555 0100']]);
        $form = Form::query()->create(['name' => 'Callback', 'code' => 'callback']);
        FormField::query()->create(['form_id' => $form->id, 'name' => 'who', 'type' => 'text', 'label' => 'Your phone', 'required' => true, 'sort' => 10]);
        $category = Category::query()->create(['name' => 'Help', 'code' => 'help']);
        Question::query()->create(['category_id' => $category->id, 'question' => 'How do I reach you?', 'sort' => 10, 'answer' => '<p>By phone or here.</p>'
            .'<div data-atrium-embed="block" data-id="'.$block->id.'"></div>'
            .'<div data-atrium-embed="form" data-id="'.$form->id.'"></div><p></p>']);

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/faq/help')
                    ->assertSeeIn('h1', 'Help')
                    // The answer opens under the question.
                    ->assertDontSee('Call +1 555 0100')
                    ->click('.faq-question summary')
                    ->waitForText('Call +1 555 0100')
                    ->assertSee('By phone or here.')
                    ->assertSourceMissing('data-atrium-embed');
                // Gone if the page reloads.
                $browser->script('window.stillHere = true;');

                $browser->type('#form-callback-who', '+1 555 0199')
                    ->within('#form-callback', fn (Browser $form) => $form->press('Send')
                        ->waitForText('Thank you! Your message has been sent.'));
                $this->assertTrue($browser->script('return window.stillHere === true;')[0]);
                $browser->screenshot('embeds/faq-answer');

                // The list of every category draws it too.
                $browser->visit('/faq')
                    ->click('.faq-question summary')
                    ->waitForText('Call +1 555 0100')
                    ->assertPresent('#form-callback')
                    ->assertSourceMissing('data-atrium-embed');
            });
        });

        $this->assertSame('+1 555 0199', FormSubmission::query()->sole()->data[0]['value']);
    }
}
