<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\History\Revisions;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * Ready sections of the library: found by category or by a word, put where
 * they were asked to as ordinary sections and blocks, and published.
 */
final class SectionLibraryTest extends AdminTestCase
{
    use EditsPageBlocks;

    /** Every picture matched has been fetched and drawn. */
    private function pictured(Browser $browser, string $selector, int $count): Browser
    {
        $images = 'Array.from(document.querySelectorAll('.json_encode($selector).'))';
        $browser->script($images.'.forEach((image) => { image.loading = "eager"; });');

        return $browser->waitUntil("{$images}.length === {$count} && {$images}.every((image) => image.complete && image.naturalWidth > 0)", 10, "Not {$count} pictures: {$selector}");
    }

    /** @return list<string> the ids of the sections of the editor, in their order */
    private function sections(Browser $browser): array
    {
        return $browser->script('return [...document.querySelectorAll(\'[dusk^="layout-section-"][data-node]\')].map((section) => section.dataset.node);')[0];
    }

    private function openLibrary(Browser $browser): Browser
    {
        return $browser->click('@layout-add-ready-section')
            ->waitFor('@builder-sections')
            ->waitUntil('document.activeElement.getAttribute("dusk") === "builder-sections-search"')
            // The window has stopped moving in: a card is clicked where it stands.
            ->waitUntil('document.getAnimations().every((animation) => animation.playState !== "running")');
    }

    public function test_ready_sections_are_found_put_where_asked_and_published(): void
    {
        $admin = $this->admin();
        // A landing page: its title is not drawn above the blocks.
        $page = Page::query()->create(['name' => 'Camp', 'code' => 'camp', 'template' => 'landing', 'layout' => $this->layoutOf([[[$this->textBlock('b1', 'Our own words')]]])]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page);
            $this->openLibrary($browser)
                ->assertSee('Ready sections')
                ->assertSeeIn('@builder-sections', 'It takes the colours and fonts of the site.')
                ->assertSeeIn('@builder-sections-category-hero', 'Cover')
                ->assertSeeIn('@builder-sections-category-footer', 'Footer')
                ->assertAttribute('@builder-sections-category-all', 'aria-pressed', 'true')
                ->assertSeeIn('@builder-section-hero-split', 'Heading beside a picture')
                // The forms module is installed here.
                ->assertPresent('@builder-section-cta-form');
            $this->pictured($browser, '[dusk="builder-sections"] img', 66)->screenshot('site-builder/sections');

            // One category.
            $browser->click('@builder-sections-category-prices')
                ->assertAttribute('@builder-sections-category-prices', 'aria-pressed', 'true')
                ->assertAttribute('@builder-sections-category-all', 'aria-pressed', 'false')
                ->assertVisible('@builder-section-prices-three')
                ->assertVisible('@builder-section-prices-list')
                ->assertMissing('@builder-section-hero-split');

            // A word, in every category.
            $browser->click('@builder-sections-category-all')
                ->type('@builder-sections-search', 'questions')
                ->assertVisible('@builder-section-faq-single')
                ->assertMissing('@builder-section-prices-three')
                ->type('@builder-sections-search', 'nothing like this')
                ->assertVisible('@builder-sections-nothing')
                ->clear('@builder-sections-search')
                ->type('@builder-sections-search', 'plans');

            // Nothing is selected: it goes to the end.
            $browser->assertSelected('@builder-sections-where', '0')
                ->click('@builder-section-prices-three')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Three plans');
            $sections = $this->sections($browser);
            $this->assertCount(2, $sections);
            $this->assertSame('s1', $sections[0]);
            $browser->waitUntil("document.activeElement.getAttribute('data-control') === 'select:{$sections[1]}'");
            // An ordinary change: the draft saves itself, the page is not touched until published.
            $this->editorIs($browser, 'draft');
            $this->assertCount(1, $page->fresh()->layout['sections']);

            // The first section of the page is selected: offered after it, moved to the top.
            $browser->click('[data-control="select:s1"]');
            $this->openLibrary($browser)
                ->assertSelected('@builder-sections-where', '0')
                // The search is kept from the last time.
                ->assertValue('@builder-sections-search', 'plans')
                ->keys('@builder-sections-search', ...array_fill(0, 5, '{backspace}'))
                ->assertValue('@builder-sections-search', '')
                ->select('@builder-sections-where', '-1')
                ->click('@builder-sections-category-hero')
                ->click('@builder-section-hero-split')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Heading beside a picture');
            $this->assertSame(['s1', $sections[1]], array_slice($this->sections($browser), 1));

            // Closed from the keyboard, nothing added.
            $this->openLibrary($browser);
            $browser->driver->getKeyboard()->sendKeys([WebDriverKeys::ESCAPE]);
            $browser->waitUntilMissing('@builder-sections');
            $this->assertCount(3, $this->sections($browser));

            $this->drawn($browser);
            $browser->withinFrame('@builder-frame', function (Browser $frame): void {
                $frame->waitForText('Say what you offer in one clear sentence')->assertSee('Plans and prices');
            });
            $this->drawn($browser)->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $browser->visit('/camp')
                ->assertSeeIn('main h1', 'Say what you offer in one clear sentence')
                ->assertSee('Our own words')
                ->assertCount('.b-plan', 3)
                ->assertSeeIn('.b-plan-marked .b-plan-badge', 'Chosen most often')
                ->assertCount('main h1', 1);
            $this->pictured($browser, '.atrium-layout img', 1)->screenshot('site-builder/sections-site');
            $browser->resize(375, 812);
            $this->pictured($browser, '.atrium-layout img', 1)->screenshot('site-builder/sections-site-phone');
            // The browser is kept for the next test.
            $browser->resize(1920, 1080);
        });

        $sections = $page->fresh()->layout['sections'];
        $this->assertCount(3, $sections);
        $this->assertSame('pricing', $sections[2]['columns'][0]['blocks'][1]['type']);
        $this->assertStringStartsWith('/storage/landing/', $sections[0]['columns'][1]['blocks'][0]['settings']['image']);
    }

    /**
     * A small business page made of ready sections only: the date and place
     * of an event and a menu with prices, published and read on a phone,
     * where the two groups of the menu stand one under the other.
     */
    public function test_a_page_of_ready_sections_is_read_on_a_phone(): void
    {
        $admin = $this->admin();
        $page = Page::query()->create(['name' => 'Bakery', 'code' => 'bakery', 'template' => 'landing', 'layout' => $this->layoutOf([[[$this->textBlock('b1', 'Our own words')]]])]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page);
            $this->openLibrary($browser)
                ->clear('@builder-sections-search')
                ->click('@builder-sections-category-hero')
                ->assertVisible('@builder-section-hero-event')
                ->assertVisible('@builder-section-hero-trio')
                ->select('@builder-sections-where', '-1')
                ->click('@builder-section-hero-event')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Event: date and place');

            $this->openLibrary($browser)
                ->click('@builder-sections-category-all')
                ->type('@builder-sections-search', 'menu')
                ->assertVisible('@builder-section-prices-menu')
                ->assertMissing('@builder-section-prices-four')
                ->select('@builder-sections-where', '1')
                ->click('@builder-section-prices-menu')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Menu with prices');
            $this->assertCount(3, $this->sections($browser));

            $this->drawn($browser)->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $browser->visit('/bakery')
                ->assertSeeIn('main h1', 'The name of your event')
                ->assertSee('12 March, 18:00')
                ->assertSee('Our own words')
                ->assertSee('Item name · $18');
            $browser->resize(375, 812);
            $columns = '[...document.querySelectorAll(".b-section:last-child .b-column")].map((column) => column.getBoundingClientRect())';
            $browser->waitUntil("{$columns}.length === 3 && {$columns}[2].top >= {$columns}[1].bottom")
                ->screenshot('site-builder/sections-small-business-phone');
            $browser->resize(1920, 1080);
        });

        $sections = $page->fresh()->layout['sections'];
        $this->assertCount(3, $sections);
        $this->assertSame('button', $sections[0]['columns'][0]['blocks'][1]['type']);
        $this->assertSame('text', $sections[2]['columns'][2]['blocks'][0]['type']);
    }

    /**
     * Questions in two columns and a footer with social networks: on a phone
     * the two columns of questions stand one under the other, and a question
     * opens its answer when it is clicked.
     */
    public function test_questions_in_two_columns_stand_one_under_the_other_on_a_phone(): void
    {
        $admin = $this->admin();
        $page = Page::query()->create(['name' => 'Salon', 'code' => 'salon', 'template' => 'landing', 'layout' => $this->layoutOf([[[$this->textBlock('b1', 'Our own words')]]])]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page);
            $this->openLibrary($browser)
                ->clear('@builder-sections-search')
                ->click('@builder-sections-category-faq')
                ->select('@builder-sections-where', '0')
                ->click('@builder-section-faq-columns')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Questions in two columns');

            $this->openLibrary($browser)
                ->clear('@builder-sections-search')
                ->click('@builder-sections-category-footer')
                ->assertVisible('@builder-section-footer-map')
                ->select('@builder-sections-where', '1')
                ->click('@builder-section-footer-social')
                ->waitUntilMissing('@builder-sections');
            $this->said($browser, 'Added the section: Footer with social networks');
            $this->assertCount(3, $this->sections($browser));

            $this->drawn($browser)->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $browser->visit('/salon')
                ->assertSee('Our own words')
                ->assertSeeIn('main h2', 'Questions and answers')
                ->assertSeeLink('Telegram')
                ->assertCount('.b-faq-item', 5)
                ->assertCount('.b-faq-item[open]', 0)
                ->resize(375, 812);
            $columns = '[...document.querySelectorAll(".b-section:nth-of-type(2) .b-column")].map((column) => column.getBoundingClientRect())';
            $browser->waitUntil("{$columns}.length === 3 && {$columns}[2].top >= {$columns}[1].bottom")
                ->click('.b-faq-item:first-child .b-faq-question')
                ->waitUntil('document.querySelector(".b-faq-item").open')
                ->assertVisible('.b-faq-item:first-child .b-faq-answer')
                ->screenshot('site-builder/sections-questions-phone');
            $browser->resize(1920, 1080);
        });

        $sections = $page->fresh()->layout['sections'];
        $this->assertCount(3, $sections);
        $this->assertSame('faq', $sections[1]['columns'][1]['blocks'][0]['type']);
        $this->assertSame('text', $sections[2]['columns'][0]['blocks'][0]['type']);
    }

    public function test_a_section_that_cannot_be_had_is_said_and_nothing_changes(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('b1', 'Our own words')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page);
            $this->openLibrary($browser);
            $browser->script('window.fetch = () => Promise.resolve(new Response(JSON.stringify({ message: "This section is not available any more. Reload the page." }), { status: 404, headers: { "Content-Type": "application/json" } }));');
            $browser->click('@builder-section-team-four')
                ->waitFor('@builder-sections-problem')
                ->assertSeeIn('@builder-sections-problem', 'This section is not available any more.')
                ->assertEnabled('@builder-section-team-four')
                ->assertVisible('@builder-sections');
            $this->assertSame(['s1'], $this->sections($browser));
            $this->editorIs($browser, 'published');
        });

        $this->assertNull(app(Revisions::class)->draft($page->fresh(), 'layout'));
    }
}
