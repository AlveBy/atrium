<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Forms\Models\Form;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * An empty page starts empty or from a landing template: the template is
 * copied into the page, which is then edited and published like any other.
 */
final class LandingTemplatesTest extends AdminTestCase
{
    use EditsPageBlocks;

    private const SAVE = '[data-action="save"]';

    private function emptyPage(): Page
    {
        return Page::query()->create(['name' => 'Camp', 'code' => 'camp', 'template' => 'landing']);
    }

    /** Every picture matched has been fetched and drawn. */
    private function pictured(Browser $browser, string $selector, int $count): Browser
    {
        $images = 'Array.from(document.querySelectorAll('.json_encode($selector).'))';
        $browser->script($images.'.forEach((image) => { image.loading = "eager"; });');

        return $browser->waitUntil("{$images}.length === {$count} && {$images}.every((image) => image.complete && image.naturalWidth > 0)", 10, "Not {$count} pictures: {$selector}");
    }

    public function test_a_template_is_chosen_changed_published_and_read_on_the_site(): void
    {
        $admin = $this->admin();
        $page = $this->emptyPage();

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)
                ->assertSeeIn('@builder-templates', 'Start the page')
                ->assertSeeIn('@builder-template-empty', 'Empty')
                ->assertSeeIn('@builder-template-product', 'Product or service')
                ->assertSeeIn('@builder-template-event', 'Event')
                ->assertSeeIn('@builder-template-business', 'Business card')
                // The forms module is installed here.
                ->assertSeeIn('@builder-template-lead', 'Request form');
            $this->pictured($browser, '[dusk="builder-templates"] img', 4)
                ->screenshot('site-builder/templates');

            // From the keyboard.
            $browser->script('document.querySelector(\'[dusk="builder-template-product"]\').focus();');
            $browser->driver->getKeyboard()->sendKeys([WebDriverKeys::ENTER]);
            $this->said($browser, 'Added the template: Product or service');
            $browser->assertMissing('@builder-templates');
            // The keyboard goes on to the first section of the copy.
            $first = $browser->attribute('@layout-section-0', 'data-node');
            $browser->waitUntil("document.activeElement.getAttribute('data-control') === 'select:{$first}'");

            // Kept as a draft; the site has nothing of it yet.
            $this->editorIs($browser, 'draft');
            $this->assertNull($page->fresh()->layout);
            $this->assertNotNull(app(Revisions::class)->draft($page->fresh(), 'layout'));

            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', function (Browser $frame): void {
                $frame->waitForText('Your product in one clear sentence');
            });

            // Ordinary editing: another text on the button.
            $browser->click('@layout-block-toggle-0-0-1')
                ->waitFor('@layout-setting-label input')
                ->assertValue('@layout-setting-label input', 'Get in touch')
                ->clear('@layout-setting-label input')
                ->type('@layout-setting-label input', 'Order now');
            $this->editorIs($browser, 'unsaved');
            $this->drawn($browser)->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $browser->visit('/camp')
                ->assertSeeIn('.b-column.b-span-7 h1', 'Your product in one clear sentence')
                ->assertSeeIn('a.b-button-primary', 'Order now')
                ->assertAttribute('a.b-button-primary', 'href', 'mailto:hello@example.com')
                ->assertCount('main h1', 1);
            $this->pictured($browser, '.atrium-layout img', 2)->screenshot('site-builder/template-site');

            // A page with blocks is not offered a template again.
            $this->openEditor($browser, $page)->assertMissing('@builder-templates');
        });

        $sections = $page->fresh()->layout['sections'];
        $this->assertCount(4, $sections);
        $this->assertSame(['tablet' => ['span' => 12]], $sections[0]['columns'][0]['screens']);
        $this->assertStringStartsWith('/storage/landing/', $sections[0]['columns'][1]['blocks'][0]['settings']['image']);
    }

    public function test_an_empty_page_stays_empty_when_empty_is_chosen_or_a_template_cannot_be_had(): void
    {
        $admin = $this->admin();
        $page = $this->emptyPage();

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)->waitFor('@builder-templates');

            // The server has no such template any more: said, and nothing changes.
            $browser->script('window.keptFetch = window.fetch; window.fetch = () => Promise.resolve(new Response(JSON.stringify({ message: "This template is not available any more. Reload the page." }), { status: 404, headers: { "Content-Type": "application/json" } }));');
            $browser->click('@builder-template-event')
                ->waitFor('@builder-template-problem')
                ->assertSeeIn('@builder-template-problem', 'This template is not available any more.')
                ->assertEnabled('@builder-template-event')
                ->assertVisible('@layout-empty');
            $browser->script('window.fetch = window.keptFetch;');
            $this->editorIs($browser, 'published');

            $browser->click('@builder-template-empty')
                ->waitUntilMissing('@builder-templates')
                ->assertVisible('@layout-empty')
                ->waitUntil('document.activeElement.getAttribute("data-control") === "add-section"');
            $this->editorIs($browser, 'published');
            // Built by hand from here, and the choice does not come back.
            $browser->click('@layout-add-section')
                ->waitFor('@layout-column-0-0')
                ->click('@layout-section-remove-0')
                ->waitFor('@layout-empty')
                ->assertMissing('@builder-templates');
        });

        $this->assertNull($page->fresh()->layout);
        $this->assertNull(app(Revisions::class)->draft($page->fresh(), 'layout'));
    }

    public function test_a_new_page_is_made_from_a_template_on_the_form(): void
    {
        $admin = $this->admin();
        $form = Form::query()->create(['name' => 'Contact us', 'code' => 'contact']);

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages/create')
                ->waitFor('@builder-templates')
                ->type('#name', 'Consultation')
                ->select('#template', 'landing')
                ->click('@builder-template-lead')
                ->waitUntilMissing('@builder-templates')
                ->waitFor('@layout-column-0-1')
                // Choosing does not send the form.
                ->assertPathIs('/admin/pages/create')
                // The form is the one thing the template cannot know.
                ->press(self::SAVE)
                ->waitFor('@layout-error')
                ->assertSeeIn('@layout-error', 'Section 1, column 2, block 2 (Form)')
                ->click('@layout-block-toggle-0-1-1')
                ->waitFor('@layout-setting-form select')
                ->select('@layout-setting-form select', (string) $form->id)
                ->press(self::SAVE)
                ->waitFor('[data-flash="success"]');
        });

        $page = Page::query()->where('name->en', 'Consultation')->firstOrFail();
        $this->assertCount(2, $page->layout['sections']);
        $this->assertSame(7, (int) $page->layout['sections'][0]['columns'][0]['settings']['span']);

        $this->browse(function (Browser $browser) use ($page): void {
            $browser->visit('/'.$page->code)
                ->assertSeeIn('.b-column.b-span-7 h1', 'Get a free consultation')
                ->assertPresent('.b-column.b-span-5 form');
            $this->pictured($browser, '.atrium-layout img', 1);
        });
    }
}
