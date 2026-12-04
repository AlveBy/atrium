<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use App\Models\Article;
use Atrium\Catalog\Models\Product;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverKeys;
use Laravel\Dusk\Browser;

/**
 * The list of a module: rare buttons under "More", one menu per row, the
 * name of a record as the way into it, a search that follows the field,
 * "Nothing found" with a way back, and a delete question that names the
 * record and says where it goes.
 */
final class ListScreenTest extends AdminTestCase
{
    public function test_rare_buttons_wait_under_more_and_the_keyboard_walks_them(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $press = fn (string ...$keys) => $browser->driver->getKeyboard()->sendKeys($keys);
            $focused = fn (): ?string => $browser->script('return document.activeElement.dataset.action || document.activeElement.dataset.link || null')[0];

            $browser->loginAs($admin, 'admin')
                ->visit('/admin/catalog_products')
                ->waitFor('[data-action="more"]')
                // The module's own words on the one primary button.
                ->assertSeeIn('[data-action="create"]', 'Add product')
                ->assertSeeIn('[data-action="more"]', 'More')
                ->assertAttribute('[data-action="more"]', 'aria-expanded', 'false')
                ->assertMissing('[data-action="export-csv"]')
                ->click('[data-action="more"]')
                ->waitFor('[data-menu]')
                ->assertAttribute('[data-action="more"]', 'aria-expanded', 'true')
                ->assertPresent('[data-menu] [data-link="custom-fields"]')
                ->assertPresent('[data-menu] [data-action="import"]')
                ->assertSeeIn('[data-menu] [data-action="export-xlsx"]', 'Excel')
                ->assertSeeIn('[data-menu] [data-action="export-csv"]', 'CSV');

            // The first item has the focus; ↑ from it wraps round to the last.
            $this->assertSame('custom-fields', $focused());
            $press(WebDriverKeys::ARROW_UP);
            $this->assertSame('export-csv', $focused());
            $press(WebDriverKeys::ARROW_DOWN);
            $this->assertSame('custom-fields', $focused());

            // Esc closes it and gives the focus back to the button.
            $press(WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('[data-menu]')
                ->assertAttribute('[data-action="more"]', 'aria-expanded', 'false');
            $this->assertSame('more', $focused());

            // ↓ on the button opens it too; a click beside it closes it.
            $press(WebDriverKeys::ARROW_DOWN);
            $browser->waitFor('[data-menu]')
                ->click('[data-menu-backdrop]')
                ->waitUntilMissing('[data-menu]')
                ->screenshot('list-more-closed');
        });
    }

    public function test_a_row_menu_names_its_record_and_the_name_opens_it(): void
    {
        $admin = $this->admin();
        $about = Page::query()->create(['name' => 'About us', 'code' => 'about', 'active' => true]);

        $this->browse(function (Browser $browser) use ($admin, $about): void {
            $press = fn (string ...$keys) => $browser->driver->getKeyboard()->sendKeys($keys);
            $focused = fn (): ?string => $browser->script('return document.activeElement.dataset.action || null')[0];
            $row = "[data-row-id=\"{$about->id}\"]";

            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages')
                ->waitFor("{$row} [data-action=\"row-menu\"]")
                // One button per row, which says whose actions it holds.
                ->assertAttribute("{$row} [data-action=\"row-menu\"]", 'aria-label', 'Actions: About us')
                ->assertMissing("{$row} [data-action=\"edit\"]")
                ->assertMissing("{$row} [data-action=\"delete\"]")
                // The number is read under the name, not in a column of its own.
                ->assertSeeIn("{$row} [data-row-number]", "No. {$about->id}")
                ->assertMissing("{$row} [data-cell=\"id\"]")
                ->click("{$row} [data-action=\"row-menu\"]")
                ->waitFor('[data-menu] [data-action="edit"]')
                ->assertPresent('[data-menu] [data-action="subpage"]')
                ->assertSeeIn('[data-menu] [data-action="delete"]', 'Delete…')
                ->screenshot('list-row-menu');

            // Edit first, Delete last and apart: ↑ from the top reaches it.
            $this->assertSame('edit', $focused());
            $press(WebDriverKeys::ARROW_UP);
            $this->assertSame('delete', $focused());
            $press(WebDriverKeys::ESCAPE);
            $browser->waitUntilMissing('[data-menu]');
            $this->assertSame('row-menu', $focused());

            // The name is the way into the record.
            $browser->assertSeeIn("{$row} [data-row-link]", 'About us')
                ->click("{$row} [data-row-link]")
                ->waitForLocation("/admin/pages/{$about->id}/edit");
        });
    }

    public function test_the_search_follows_the_field_and_nothing_found_leads_back(): void
    {
        $admin = $this->admin();
        $about = Page::query()->create(['name' => 'About us', 'code' => 'about', 'active' => true]);
        $contacts = Page::query()->create(['name' => 'Contacts', 'code' => 'contacts', 'active' => true]);

        $this->browse(function (Browser $browser) use ($admin, $about, $contacts): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/pages')
                ->waitFor("[data-row-id=\"{$about->id}\"]")
                ->assertMissing('[data-action="search-clear"]')
                // No "Find" button: the list follows what is typed.
                ->type('[data-search-input]', 'Contacts')
                ->waitUntilMissing("[data-row-id=\"{$about->id}\"]")
                ->assertPresent("[data-row-id=\"{$contacts->id}\"]")
                ->assertQueryStringHas('search', 'Contacts')
                ->click('[data-action="search-clear"]')
                ->waitFor("[data-row-id=\"{$about->id}\"]")
                ->assertInputValue('[data-search-input]', '')
                ->assertMissing('[data-action="search-clear"]')
                // A search that empties the list says so, with the words looked for.
                ->type('[data-search-input]', 'Nowhere')
                ->waitFor('[data-nothing-found]')
                ->assertSeeIn('[data-nothing-found]', 'Nothing found')
                ->assertSeeIn('[data-nothing-found]', 'Nothing matches “Nowhere”.')
                ->assertMissing('[data-empty-hint]')
                ->screenshot('list-nothing-found')
                ->click('[data-action="reset-search"]')
                ->waitFor("[data-row-id=\"{$about->id}\"]")
                ->assertInputValue('[data-search-input]', '')
                ->assertMissing('[data-nothing-found]')
                // A filter that empties it says that instead, and the same button resets it.
                ->select('[data-filter="active"]', '0')
                ->waitFor('[data-nothing-found]')
                ->assertSeeIn('[data-nothing-found]', 'No records match the chosen filters.')
                ->click('[data-action="reset-search"]')
                ->waitFor("[data-row-id=\"{$contacts->id}\"]")
                ->assertSelected('[data-filter="active"]', '')
                ->assertQueryStringMissing('active');
        });
    }

    public function test_the_delete_question_names_the_record_and_where_it_goes(): void
    {
        $admin = $this->admin();
        Article::query()->create(['name' => 'Binned news', 'active' => true]);
        $form = Form::query()->create(['name' => 'Contact us', 'code' => 'contact']);
        (new FormSubmission)->forceFill([
            'form_id' => $form->id,
            'form_name' => $form->name,
            'data' => [['name' => 'name', 'type' => 'text', 'label' => 'Your name', 'value' => 'Ann']],
        ])->save();

        $this->browse(function (Browser $browser) use ($admin): void {
            $ask = fn (string $path) => $browser->visit($path)
                ->waitFor('[data-action="row-menu"]')
                ->click('[data-action="row-menu"]')
                ->waitFor('[data-menu] [data-action="delete"]')
                ->click('[data-menu] [data-action="delete"]')
                ->waitFor('[data-delete-text]');

            $browser->loginAs($admin, 'admin');

            // A content module: the record goes to the trash for its 30 days.
            $ask('/admin/articles');
            $browser->assertSeeIn('[data-modal] [role="dialog"]', 'Delete “Binned news”?')
                ->assertSeeIn('[data-delete-text]', 'The record goes to the trash and stays there for 30 days: until then it can be restored.')
                ->screenshot('list-delete-to-trash')
                ->click('[data-action="delete-cancel"]')
                ->waitUntilMissing('[data-delete-text]');

            $this->assertSame(1, Article::query()->count());

            // A submission has no trash: the question says it is for good.
            $ask('/admin/form_submissions');
            $browser->assertSeeIn('[data-delete-text]', 'The record will be deleted for good. This cannot be undone.')
                ->assertDontSeeIn('[data-delete-text]', 'trash')
                ->click('[data-action="delete-confirm"]')
                ->waitUntilMissing('[data-delete-text]');

            $this->assertSame(0, FormSubmission::query()->count());
        });
    }

    public function test_prices_line_up_on_the_right_in_the_language_of_the_panel(): void
    {
        $admin = $this->admin();
        $coat = Product::query()->create(['name' => 'Coat', 'price' => 12990, 'active' => true]);
        $scarf = Product::query()->create(['name' => 'Scarf', 'price' => '990.50', 'active' => true]);

        $this->browse(function (Browser $browser) use ($admin, $coat, $scarf): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/catalog_products')
                ->waitFor("[data-row-id=\"{$coat->id}\"] [data-cell=\"price\"]")
                // Kopecks shown when one price on the page has them.
                ->assertSeeIn("[data-row-id=\"{$coat->id}\"] [data-cell=\"price\"]", '12,990.00')
                ->assertSeeIn("[data-row-id=\"{$scarf->id}\"] [data-cell=\"price\"]", '990.50')
                ->assertPresent("[data-row-id=\"{$coat->id}\"] [data-cell=\"price\"][data-number]")
                ->assertMissing("[data-row-id=\"{$coat->id}\"] [data-cell=\"name\"][data-number]");

            $this->assertSame('right', $browser->script("return getComputedStyle(document.querySelector('[data-row-id=\"{$coat->id}\"] [data-cell=\"price\"]')).textAlign")[0]);
        });
    }
}
