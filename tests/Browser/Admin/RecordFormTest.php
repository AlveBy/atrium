<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use App\Models\Article;
use Atrium\Catalog\Models\Product;
use Atrium\Pages\Models\Page;
use Laravel\Dusk\Browser;

/**
 * The form of a record: a save that keeps it open, a bar at its foot that
 * says in words whether anything waits to be saved, ⌘S, a question before
 * unsaved changes are lost, and a failed save that lists the fields to fix
 * and leads to each.
 */
final class RecordFormTest extends AdminTestCase
{
    public function test_saving_keeps_the_form_open_and_the_bar_says_so(): void
    {
        $admin = $this->admin();
        $article = Article::query()->create(['name' => 'Hello', 'active' => true]);
        $edit = "/admin/articles/{$article->id}/edit";

        $this->browse(function (Browser $browser) use ($admin, $article, $edit): void {
            $browser->loginAs($admin, 'admin')
                ->visit($edit)
                ->waitFor('[data-save-bar]')
                // Nothing typed yet: everything is saved, in words and with a tick.
                ->assertPresent('[data-save-state="clean"]')
                ->assertSeeIn('[data-save-bar]', 'All changes saved')
                ->assertSeeIn('[data-save-bar] [data-action="cancel"]', 'Back to list')
                ->assertSeeIn('[data-record-card] [data-record="number"]', (string) $article->id)
                ->assertPresent('[data-record-card] [data-record="created"]')
                ->assertMissing('[data-error-summary]')
                ->append('#name', ', Atrium')
                ->waitFor('[data-save-state="dirty"]')
                ->assertSeeIn('[data-save-bar]', 'Unsaved changes')
                ->screenshot('record-form/unsaved');

            // Ctrl+S saves from the field, and the form stays where it was.
            // The key is pressed from a script: ChromeDriver sends Ctrl+S with
            // an empty key and code, which no browser does for a person.
            $browser->script(<<<'JS'
                document.activeElement.dispatchEvent(new KeyboardEvent('keydown', {
                    key: 's', code: 'KeyS', ctrlKey: true, bubbles: true, cancelable: true,
                }))
                JS);

            $browser->waitFor('[data-flash="success"]')
                ->waitFor('[data-save-state="clean"]')
                ->assertPathIs($edit)
                ->assertInputValue('#name', 'Hello, Atrium')
                ->screenshot('record-form/saved');

            $this->assertSame('Hello, Atrium', $article->fresh()->name);

            // The message floats above the bar, wide or on a phone: its
            // buttons stay where a click can reach them. Waited for, not
            // checked at once: after a resize the desktop menu takes a moment
            // to slide away and lies on the bar until it has.
            foreach ([[1280, 900], [375, 812]] as [$width, $height]) {
                $browser->resize($width, $height)
                    ->waitUsing(5, 100, fn (): bool => $this->clearOfTheBar($browser), "At {$width} px the message covers the save bar.");
            }

            $browser->resize(1920, 1080);

            // "Save" does the same, and a form saved twice stays clean.
            $browser->clear('#name')
                ->type('#name', 'Renamed')
                ->waitFor('[data-save-state="dirty"]')
                ->press('[data-action="save"]')
                ->waitFor('[data-save-state="clean"]')
                ->assertPathIs($edit);

            $this->assertSame('Renamed', $article->fresh()->name);
        });
    }

    public function test_a_changed_sort_of_a_product_is_saved(): void
    {
        $admin = $this->admin();
        // A product has no field with a page editor, and "sort" is also the
        // name of a list method, which once kept it out of the save.
        $product = Product::query()->create(['name' => 'Aero 14', 'code' => 'aero-14', 'active' => true, 'sort' => 500]);

        $this->browse(function (Browser $browser) use ($admin, $product): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/catalog_products/{$product->id}/edit")
                ->waitFor('#sort')
                ->assertInputValue('#sort', '500')
                ->clear('#sort')
                ->type('#sort', '7')
                ->waitFor('[data-save-state="dirty"]')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]');

            $this->assertSame(7, $product->fresh()?->sort);

            $browser->refresh()
                ->waitFor('#sort')
                ->assertInputValue('#sort', '7');
        });
    }

    public function test_a_new_record_opens_on_its_own_form(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/articles/create')
                ->waitFor('[data-save-bar]')
                // A new record has nothing saved to speak of.
                ->assertMissing('[data-save-state="clean"] svg')
                ->assertDontSeeIn('[data-save-bar]', 'All changes saved')
                ->assertMissing('[data-record-card]')
                ->type('#name', 'Fresh news')
                ->waitFor('[data-save-state="dirty"]')
                ->press('[data-action="save"]')
                ->waitFor('[data-record-card]');

            $article = Article::query()->sole();
            $browser->assertPathIs("/admin/articles/{$article->id}/edit")
                ->waitForTextIn('[data-flash="success"]', 'Record created')
                ->assertPresent('[data-save-state="clean"]');
        });
    }

    public function test_leaving_with_unsaved_changes_asks_first(): void
    {
        $admin = $this->admin();
        $article = Article::query()->create(['name' => 'Hello', 'active' => true]);
        $edit = "/admin/articles/{$article->id}/edit";

        $this->browse(function (Browser $browser) use ($admin, $article, $edit): void {
            $browser->loginAs($admin, 'admin')
                ->visit($edit)
                ->waitFor('[data-save-bar]')
                // Nothing changed: the list opens without a question.
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/articles')
                ->visit($edit)
                ->waitFor('[data-save-bar]')
                ->append('#name', ' again')
                ->waitFor('[data-save-state="dirty"]')
                ->click('[data-action="cancel"]')
                ->waitForDialog()
                ->assertDialogOpened('Leave this page? The changes you have not saved will be lost.')
                // "Cancel" keeps the form and what was typed.
                ->dismissDialog()
                ->assertPathIs($edit)
                ->assertInputValue('#name', 'Hello again')
                // "OK" leaves, and nothing is saved.
                ->click('[data-action="cancel"]')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForLocation('/admin/articles');

            $this->assertSame('Hello', $article->fresh()->name);
        });
    }

    public function test_a_failed_save_lists_the_fields_and_leads_to_each(): void
    {
        $admin = $this->admin();
        $page = Page::query()->create(['name' => 'About us', 'code' => 'about', 'active' => true]);
        $edit = "/admin/pages/{$page->id}/edit";

        $this->browse(function (Browser $browser) use ($admin, $edit): void {
            $focused = fn (): ?string => $browser->script('return document.activeElement.id || null')[0];

            $browser->loginAs($admin, 'admin')
                ->visit($edit)
                ->waitFor('#name')
                // Emptied by keys, so the form hears it (clear() fires no input).
                ->type('#name', 'x')
                ->keys('#name', '{backspace}')
                ->press('[data-action="save"]')
                ->waitFor('[data-error-summary]')
                ->assertSeeIn('[data-error-summary]', 'Not saved: fix 1 field.')
                ->assertSeeIn('[data-error-summary] [data-error-for="name.en"] [data-action="go-to-field"]', 'Name')
                // The bar says it in words too, and the tab counts the field with a sign.
                ->assertPresent('[data-save-state="error"]')
                ->assertSeeIn('[data-save-bar]', 'Not saved: 1 error')
                ->assertSeeIn('[data-tab-badge="params"]', '1')
                ->assertPresent('[data-tab-badge="params"] svg')
                ->assertPresent('[data-field="name"] [data-error] svg')
                ->assertPathIs($edit)
                ->screenshot('record-form/not-saved')
                // From another tab the link opens the field's tab and puts the cursor in it.
                ->click('[data-tab="seo"]')
                ->assertAttribute('[data-tab="seo"]', 'data-tab-active', 'true')
                ->click('[data-error-summary] [data-action="go-to-field"]')
                ->waitUntil('document.activeElement.id === "name"')
                ->assertAttribute('[data-tab="params"]', 'data-tab-active', 'true');

            $this->assertSame('name', $focused());

            // Fixed and saved: the summary and the sign go away.
            $browser->type('#name', 'About')
                ->press('[data-action="save"]')
                ->waitFor('[data-save-state="clean"]')
                ->assertMissing('[data-error-summary]')
                ->assertMissing('[data-tab-badge="params"]');
        });

        $this->assertSame('About', $page->fresh()->name);
    }

    /**
     * Whether the message of the last action does not lie on the save bar and
     * the bar's buttons are the ones a click at their middle lands on.
     */
    private function clearOfTheBar(Browser $browser): bool
    {
        return $browser->script(<<<'JS'
            const toast = document.querySelector('[data-flash="success"]').getBoundingClientRect();
            const bar = document.querySelector('[data-save-bar]').getBoundingClientRect();
            const reachable = [...document.querySelectorAll('[data-save-bar] [data-action]')].every((button) => {
                const box = button.getBoundingClientRect();
                return button.contains(document.elementFromPoint(box.left + box.width / 2, box.top + box.height / 2));
            });
            // Above the bar when it sticks to the foot, or anywhere off it when the form is short.
            return (toast.bottom <= bar.top || toast.top >= bar.bottom) && reachable;
            JS)[0];
    }
}
