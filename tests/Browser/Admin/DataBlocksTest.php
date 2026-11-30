<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Catalog\Models\CatalogSection;
use Atrium\Catalog\Models\Product;
use Atrium\Pages\Models\Page;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * The data blocks of the site builder with the products of the catalog: an
 * editor adds and sets up a filter, a list and a card and sees real records
 * in the preview; a visitor filters the list, goes through its pages and
 * opens a product.
 */
final class DataBlocksTest extends AdminTestCase
{
    use EditsPageBlocks;

    private const SOURCE = 'catalog_products';

    public function test_the_editor_adds_and_sets_up_a_filter_a_list_and_a_card(): void
    {
        $admin = $this->admin();
        $products = $this->products();
        $page = Page::query()->create(['name' => 'Camp', 'code' => 'camp']);

        $this->browse(function (Browser $browser) use ($admin, $page, $products): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)
                ->click('@layout-add-section')
                ->waitFor('@layout-column-0-0')
                ->click('@layout-select-column-0-0')

                // The filter: of the products, by colour.
                ->click('@builder-add-filter')
                ->waitFor('@layout-setting-source select')
                ->assertMissing('@layout-setting-facets')
                ->select('@layout-setting-source select', self::SOURCE)
                ->waitFor('@layout-setting-facets');
            $this->pick($browser, 'facets', 'colors');

            // The list: two to a page, the dearest first, only the new ones.
            $browser->tap($this->toTop(...))->click('@builder-add-list')
                ->waitUntilMissing('@layout-setting-facets')
                ->select('@layout-setting-source select', self::SOURCE)
                ->waitFor('@layout-setting-sort select')
                ->type('@layout-setting-per_page input', '2')
                ->select('@layout-setting-sort select', 'price')
                ->select('@layout-setting-direction select', 'desc');
            $this->pick($browser, 'show', 'price');
            $browser->click('@layout-setting-group summary')
                ->waitFor('@layout-setting-only__label select')
                ->select('@layout-setting-only__label select', 'new')
                ->assertSeeIn('@layout-setting-group summary', '(1)');
            // The preview has the records themselves.
            $this->previews($browser, 'list', ['Bolt', 'Cube']);

            // The card: one product, found by its name.
            $browser->tap($this->toTop(...))->click('@builder-add-card')
                ->waitUntilMissing('@layout-setting-sort')
                ->select('@layout-setting-source select', self::SOURCE)
                ->waitFor('@layout-setting-record [data-relation-input]')
                ->type('@layout-setting-record [data-relation-input]', 'Dun')
                ->waitFor('@layout-setting-record [data-option-value="'.$products['Dune']->id.'"]')
                ->click('@layout-setting-record [data-option-value="'.$products['Dune']->id.'"]')
                ->waitFor('@layout-setting-record [data-chip-value="'.$products['Dune']->id.'"]');
            $this->previews($browser, 'card', ['Dune']);
            $browser->screenshot('data-blocks/editor')
                ->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            [$filter, $list, $card] = $page->fresh()->layout['sections'][0]['columns'][0]['blocks'];
            $this->assertSame(['filter', 'list', 'card'], [$filter['type'], $list['type'], $card['type']]);
            $this->assertSame(['colors'], $filter['settings']['facets']);
            $this->assertSame([self::SOURCE, 2, 'price', 'desc', 'new'], [
                $list['settings']['source'], (int) $list['settings']['per_page'], $list['settings']['sort'],
                $list['settings']['direction'], $list['settings']['only__label'],
            ]);
            $this->assertContains('price', $list['settings']['show']);
            $this->assertSame($products['Dune']->id, (int) $card['settings']['record']);

            // Opened again, the card still names its record.
            $this->openEditor($browser, $page)
                ->click('@layout-block-toggle-0-0-2')
                ->waitForTextIn('@layout-setting-record [data-relation-chosen]', 'Dune');

            $browser->visit('/camp')
                ->assertSeeIn('.b-type-card .card h3', 'Dune')
                ->assertPresent('.b-type-filter input[value="black"]');
            $this->assertSame(['Bolt', 'Cube'], $this->listed($browser));
        });
    }

    public function test_a_visitor_filters_the_list_and_goes_through_its_pages(): void
    {
        $this->products();
        $this->pageOf([[[
            ['id' => 'f1', 'type' => 'filter', 'settings' => ['source' => self::SOURCE, 'facets' => ['colors', 'price']]],
            ['id' => 'l1', 'type' => 'list', 'settings' => ['source' => self::SOURCE, 'per_page' => 2, 'sort' => 'price', 'direction' => 'desc', 'show' => ['price']]],
        ]]]);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/camp')->waitFor('.b-type-list .card');
            $this->assertSame(['Bolt', 'Cube'], $this->listed($browser));
            $browser->assertMissing('.b-filter a')
                ->click('.b-type-list a[rel="next"]')
                ->waitFor('.b-type-list a[rel="prev"]')
                ->assertQueryStringHas('page_l1', '2');
            $this->assertSame(['Aero', 'Dune'], $this->listed($browser));

            // A choice made on the second page starts from the first one.
            $browser->check('.b-filter input[value="black"]')
                ->type('.b-filter input[name$="[price][min]"]', '60')
                ->click('.b-filter button[type="submit"]')
                ->waitFor('.b-filter a')
                ->assertQueryStringMissing('page_l1')
                ->assertChecked('.b-filter input[value="black"]')
                ->assertValue('.b-filter input[name$="[price][min]"]', '60')
                ->screenshot('data-blocks/site');
            $this->assertSame(['Cube', 'Aero'], $this->listed($browser));

            // The address alone says the same: it can be sent to somebody.
            $shared = $browser->driver->getCurrentURL();
            $browser->visit('/contacts-nowhere')->visit($shared)->waitFor('.b-type-list .card');
            $this->assertSame(['Cube', 'Aero'], $this->listed($browser));

            $browser->type('.b-filter input[name$="[price][min]"]', '1000')
                ->click('.b-filter button[type="submit"]')
                ->waitFor('.b-type-list .data-empty')
                ->assertSeeIn('.b-type-list .data-empty', 'Nothing matches the filter.')
                ->click('.b-filter a')
                ->waitFor('.b-type-list a[rel="next"]')
                ->assertQueryStringMissing('f');
            $this->assertSame(['Bolt', 'Cube'], $this->listed($browser));

            $browser->click('.b-type-list .card h3 a')
                ->waitForTextIn('h1', 'Bolt')
                ->assertPathContains('bolt');
        });
    }

    /**
     * Four products on sale to anybody, the cheapest not a new one, and one
     * that is switched off.
     *
     * @return array<string,Product>
     */
    private function products(): array
    {
        $section = CatalogSection::query()->create(['name' => 'Laptops', 'code' => 'laptops', 'active' => true]);
        $products = [];

        foreach ([
            'Aero' => [100, ['black'], 'new', true],
            'Bolt' => [300, ['silver'], 'new', true],
            'Cube' => [200, ['black'], 'new', true],
            'Dune' => [50, ['black'], 'sale', true],
            'Echo' => [900, ['black'], 'new', false],
        ] as $name => [$price, $colors, $label, $active]) {
            $products[$name] = Product::query()->create([
                'name' => $name, 'code' => strtolower($name), 'section_id' => $section->id,
                'price' => $price, 'colors' => $colors, 'label' => $label, 'active' => $active,
            ]);
        }

        return $products;
    }

    /** Chooses one option of a setting that takes several. */
    private function pick(Browser $browser, string $setting, string $value): void
    {
        $box = "@layout-setting-{$setting}";

        $browser->click("{$box} .multiselect")
            ->waitFor("{$box} [data-option-value=\"{$value}\"]")
            ->click("{$box} [data-option-value=\"{$value}\"]")
            ->waitFor("{$box} [data-selected-value=\"{$value}\"]")
            // Elsewhere: the list of options closes.
            ->click('@layout-panel-title');
    }

    /**
     * Waits until the preview draws exactly these records in a block.
     *
     * @param  list<string>  $titles
     */
    private function previews(Browser $browser, string $block, array $titles): void
    {
        $browser->waitUntil(
            'JSON.stringify([...(document.querySelector(\'[dusk="builder-frame"]\').contentDocument?.querySelectorAll(\'.b-type-'.$block.' .card h3\') ?? [])]'
            .'.map((title) => title.textContent.trim())) === '.json_encode(json_encode($titles)),
            10,
            "The preview of the {$block} does not show ".implode(', ', $titles),
        );
    }

    /** @return list<string> the titles of the list on the site */
    private function listed(Browser $browser): array
    {
        return $browser->script('return [...document.querySelectorAll(".b-type-list .card h3")].map((title) => title.textContent.trim());')[0];
    }
}
