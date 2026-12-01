<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\Builder\Layout;
use Atrium\Pages\Models\Page;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Testing\TestResponse;

/**
 * The conditions of a page's blocks: on its address, in the editor's preview
 * and when the page is published.
 */
final class BlockConditionTest extends TestCase
{
    /**
     * Text blocks, each saying its own id, with the condition it is shown on.
     *
     * @param  array<string,string>  $conditions  by block id
     * @return array<string,mixed>
     */
    private function tree(array $conditions): array
    {
        $blocks = [];

        foreach ($conditions as $id => $condition) {
            $blocks[] = ['id' => $id, 'type' => 'text', 'settings' => ['html' => ['en' => "<p>Block {$id}.</p>"], 'visible_if' => $condition]];
        }

        return ['version' => 1, 'sections' => [['id' => 's1', 'settings' => [], 'columns' => [['id' => 'c1', 'settings' => [], 'blocks' => $blocks]]]]];
    }

    /**
     * @param  array<string,string>  $conditions
     */
    private function aPage(array $conditions): Page
    {
        return Page::query()->create(['name' => 'About us', 'code' => 'about', 'active' => true, 'layout' => $this->tree($conditions)]);
    }

    public function test_the_page_shows_the_blocks_whose_conditions_are_true(): void
    {
        $this->aPage([
            'always' => '',
            'promo' => 'PARAM("promo") = "1"',
            'own' => 'code = "about" AND name = "About us" AND language = "en"',
            'other' => 'code = "contacts"',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Block always.')
            ->assertSee('Block own.')
            ->assertDontSee('Block promo.')
            ->assertDontSee('Block other.');

        // The page cache keeps an address with its parameters apart.
        $this->get('/about?promo=1')->assertOk()->assertSee('Block promo.');
        $this->get('/about')->assertDontSee('Block promo.');
    }

    public function test_the_preview_says_what_is_wrong_and_the_page_says_nothing(): void
    {
        $page = $this->aPage(['bad' => 'price > 1']);
        Exceptions::fake();

        $this->get('/about')->assertOk()->assertDontSee('Block bad.')->assertDontSee('price')->assertDontSee('b-condition-error', false);

        $this->actingAs($this->admin(), 'admin')
            ->postJson("/admin/pages/{$page->id}/builder/layout/preview", ['tree' => $this->tree(['bad' => 'price > 1']), 'language' => 'en'])
            ->assertOk()
            ->assertSee('Visitors do not see this block: its condition has an error.')
            ->assertSee('Line 1, column 1: There is no field “price”.')
            ->assertDontSee('Block bad.');
    }

    public function test_a_page_is_published_only_with_conditions_that_can_be_worked_out(): void
    {
        $page = $this->aPage(['b1' => 'code = "about"']);
        $this->actingAs($this->admin(), 'admin');
        $publish = fn (string $condition): TestResponse => $this->postJson("/admin/pages/{$page->id}/builder/layout/publish", [
            'draft' => null,
            'force' => true,
            'tree' => $this->tree(['b1' => $condition]),
            'base' => Layout::fingerprint($page->fresh()->layout),
        ]);

        $publish('code =')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Section 1, column 1, block 1 (Text): Show only when: Line 1, column 7: The formula ends too early.')
            ->assertJsonPath('node', 'b1');
        $publish('coed = "about"')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Section 1, column 1, block 1 (Text): Show only when: Line 1, column 1: There is no field “coed”.');
        $this->assertSame('code = "about"', $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][0]['settings']['visible_if']);

        $publish('language = "en"')->assertOk();
        $this->assertSame('language = "en"', $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][0]['settings']['visible_if']);
    }
}
