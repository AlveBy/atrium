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
 * The calculator block: an editor writes its formulas and is told where they
 * are wrong, and a visitor's page works them out again with every change.
 */
final class CalculatorBlockTest extends AdminTestCase
{
    use EditsPageBlocks;

    /** @return array<string,mixed> */
    private function calculator(string $formula): array
    {
        return ['id' => 'k', 'type' => 'calculator', 'settings' => [
            'input1_name' => 'price',
            'input1_label' => ['en' => 'Price'],
            'input1_default' => '1000',
            'input2_name' => 'quantity',
            'input2_label' => ['en' => 'Quantity'],
            'input2_default' => '2',
            'input2_min' => '1',
            'input2_max' => '10',
            'input3_name' => 'delivery',
            'input3_label' => ['en' => 'Delivery'],
            'input3_type' => 'choice',
            'input3_options' => ['en' => "Pick up = 0\nCourier = 150"],
            'result1_label' => ['en' => 'Total'],
            'result1_formula' => $formula,
            'result1_suffix' => ['en' => 'EUR'],
            'result2_label' => ['en' => 'A large order'],
            'result2_formula' => 'quantity >= 5',
        ]];
    }

    public function test_a_visitor_gets_the_results_again_with_every_change(): void
    {
        $this->pageOf([[[$this->calculator('price * quantity + delivery')]]]);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/camp')
                ->waitFor('[data-atrium-calculator][data-started]')
                ->assertSeeIn('[data-calculator-result="0"]', '2,000 EUR')
                ->assertSeeIn('[data-calculator-result="1"]', 'No')
                ->assertSee('A number from 1 to 10.')
                ->type('#calculator-k-2', '5')
                ->assertSeeIn('[data-calculator-result="0"]', '5,000 EUR')
                ->assertSeeIn('[data-calculator-result="1"]', 'Yes')
                ->select('#calculator-k-3', '150')
                ->assertSeeIn('[data-calculator-result="0"]', '5,150 EUR')
                // Digits grouped as the page writes them are one number.
                ->type('#calculator-k-1', '1,200.5')
                ->assertSeeIn('[data-calculator-result="0"]', '6,152.5 EUR')
                ->screenshot('calculator/results')
                // Over the limit: the field says what it takes, the results wait.
                ->type('#calculator-k-2', '11')
                ->assertAttribute('#calculator-k-2', 'aria-invalid', 'true')
                ->assertVisible('#calculator-k-2-hint.is-wrong')
                ->assertSeeIn('[data-calculator-result="0"]', '—')
                ->assertDontSeeIn('[data-calculator-result="0"]', 'EUR')
                ->screenshot('calculator/wrong')
                ->type('#calculator-k-2', '3')
                ->assertAttribute('#calculator-k-2', 'aria-invalid', 'false')
                ->assertMissing('#calculator-k-2-hint.is-wrong')
                ->assertMissing('#calculator-k-1-hint')
                // Words where a number is asked for.
                ->type('#calculator-k-1', 'much')
                ->assertVisible('#calculator-k-1-hint.is-wrong')
                ->assertSee('Enter a number.')
                ->assertSeeIn('[data-calculator-result="0"]', '—')
                // The other result does not need that field.
                ->assertSeeIn('[data-calculator-result="1"]', 'No');
        });
    }

    public function test_a_formula_with_an_error_is_told_to_the_editor_and_not_published(): void
    {
        $admin = $this->admin();
        $page = $this->pageOf([[[$this->textBlock('a', 'Our prices'), $this->calculator('price * quantity')]]]);

        $this->browse(function (Browser $browser) use ($admin, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)
                ->click('@layout-block-toggle-0-0-1')
                ->waitFor('@layout-setting-group summary');
            // The groups of the calculator: six inputs, four results, then the visibility.
            $browser->script('[...document.querySelectorAll(\'[dusk="layout-setting-group"] summary\')].find((summary) => summary.textContent.includes("Result 1")).click();');
            $browser->waitFor('@layout-setting-result1_formula textarea')
                ->clear('@layout-setting-result1_formula textarea')
                ->type('@layout-setting-result1_formula textarea', 'price * amount');
            $this->preview($browser, '.b-calculator-problems', 'Result 1: Line 1, column 9');
            $browser->screenshot('calculator/error')
                ->tap($this->toTop(...))->click('@builder-publish')
                ->waitFor('@builder-problem')
                ->assertSeeIn('@builder-problem', 'Result 1: Line 1, column 9')
                ->clear('@layout-setting-result1_formula textarea')
                ->type('@layout-setting-result1_formula textarea', 'price * quantity * 2');
            $this->preview($browser, '[data-calculator-result="0"]', '4,000');
            $browser->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $browser->visit('/camp')
                ->assertSeeIn('[data-calculator-result="0"]', '4,000 EUR')
                ->assertMissing('.b-calculator-problems')
                ->type('#calculator-k-2', '4')
                ->assertSeeIn('[data-calculator-result="0"]', '8,000 EUR');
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
