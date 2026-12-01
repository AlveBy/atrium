<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * The condition of a block: an editor writes it, is told where it is wrong,
 * publishes it, and a visitor gets the block only when it is true.
 */
final class BlockConditionTest extends AdminTestCase
{
    use EditsPageBlocks;

    public function test_a_block_is_published_with_a_condition_a_visitor_has_to_meet(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('a', 'For everybody'), $this->textBlock('b', 'For the promotion')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)
                ->click('@layout-block-toggle-0-0-1')
                ->waitFor('@layout-setting-group summary')
                ->click('@layout-setting-group summary')
                ->waitFor('@layout-setting-visible_if textarea')
                // Not finished: the preview says where it breaks off.
                ->type('@layout-setting-visible_if textarea', 'PARAM(');
            $this->preview($browser, '.b-condition-error', '⚠');
            $this->preview($browser, '.b-condition-error', 'Line 1, column 7');
            $browser->screenshot('block-condition/error')
                ->tap($this->toTop(...))->click('@builder-publish')
                ->waitFor('@builder-problem')
                ->assertSeeIn('@builder-problem', 'Show only when: Line 1, column 7')
                ->assertSeeIn('@layout-setting-group summary', '(1)')
                ->type('@layout-setting-visible_if textarea', 'PARAM("promo") = "1"');
            // The preview's address has no parameters: the block is not there.
            $browser->waitUntil(
                '(() => { const page = document.querySelector(\'[dusk="builder-frame"]\').contentDocument;'
                .'return page !== null && page.querySelector(\'[data-block-id="a"]\') !== null'
                .' && page.querySelector(\'[data-block-id="b"]\') === null; })()',
                10,
            );
            $browser->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');
            $this->assertSame('PARAM("promo") = "1"', $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][1]['settings']['visible_if']);

            $browser->visit('/camp')
                ->assertSee('For everybody')
                ->assertDontSee('For the promotion')
                ->assertMissing('.b-condition-error')
                ->visit('/camp?promo=1')
                ->assertSee('For the promotion');
        });
    }

    /** Waits until a part of the preview says this. */
    private function preview(Browser $browser, string $selector, string $words): void
    {
        $browser->waitUntil(
            '(document.querySelector(\'[dusk="builder-frame"]\').contentDocument?.querySelector('.json_encode($selector).')?.textContent ?? "").includes('.json_encode($words).')',
            10,
            "The preview does not say: {$words}",
        );
    }
}
