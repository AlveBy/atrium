<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Forms\Models\Form;
use Laravel\Dusk\Browser;

/**
 * An editor sets a form up to write into a module, with lists that depend on
 * one another, on the form's page in the admin.
 */
final class FormTargetTest extends AdminTestCase
{
    public function test_an_editor_sets_up_dependent_lists_and_the_module_the_form_writes_into(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/forms/create')
                ->waitFor('#name')
                ->type('#name', 'Product review')
                ->type('#code', 'review');

            // A name, two lists of records, typed buttons and a rating.
            $browser->tap(fn (Browser $page) => $this->press($page, '@builder-add-text'))
                ->waitFor('@builder-settings-0')
                ->type('@builder-label', 'Your name')
                ->type('@builder-name', 'name')
                ->click('@builder-required')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-add-select'))
                ->waitFor('@builder-settings-1')
                ->type('@builder-label', 'Brand')
                ->assertVisible('@builder-options')
                ->select('@builder-source', 'brands')
                ->waitUntilMissing('@builder-options')
                // Nothing above it to be filtered by.
                ->assertMissing('@builder-filter')
                ->assertSeeIn('@builder-preview-brand', '(options appear on the site)')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-add-select'))
                ->waitFor('@builder-settings-2')
                ->type('@builder-label', 'Product')
                ->assertSelectMissingOption('@builder-depends', 'product')
                ->select('@builder-depends', 'brand')
                // A list of a module field's options cannot depend on another.
                ->assertSelectMissingOption('@builder-source', '@target')
                ->select('@builder-source', 'catalog_products')
                ->waitFor('@builder-filter')
                ->select('@builder-filter', 'brand_id')
                ->screenshot('form-target-dependent-list')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-add-radio'))
                ->waitFor('@builder-settings-3')
                ->type('@builder-label', 'Delivery')
                ->assertMissing('@builder-headings')
                ->select('@builder-depends', 'brand')
                ->assertSeeIn('@builder-headings', 'square brackets')
                ->type('@builder-options', "[Acme]\nCourier")
                ->assertSeeIn('@builder-preview-delivery', 'Courier')
                ->assertDontSeeIn('@builder-preview-delivery', '[Acme]')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-add-radio'))
                ->waitFor('@builder-settings-4')
                ->type('@builder-label', 'Rating')
                ->select('@builder-source', '@target')
                ->waitUntilMissing('@builder-options')
                ->click('@builder-required')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-add-textarea'))
                ->waitFor('@builder-settings-5')
                ->type('@builder-label', 'Review')
                ->type('@builder-name', 'text')
                ->click('@builder-required');

            // A new code of the list above: the lists under it follow.
            $browser->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-1'))
                ->waitFor('@builder-settings-1')
                ->type('@builder-name', 'maker')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-2'))
                ->waitFor('@builder-settings-2')
                ->assertSelected('@builder-depends', 'maker')
                ->assertSelected('@builder-filter', 'brand_id');

            // The module: the required field "Text" is left out.
            $browser->assertMissing('[data-target-field]')
                ->select('[data-target-module]', 'reviews')
                ->waitFor('[data-target-field="author_name"]')
                ->assertSeeIn('[data-target-field="author_name"]', 'Author (required)')
                // Only the form fields that fit are offered.
                ->assertSelectHasOption('[data-target-field="author_name"] select', 'name')
                ->assertSelectMissingOption('[data-target-field="posted_at"] select', 'name')
                ->select('[data-target-field="author_name"] select', 'name')
                ->select('[data-target-field="rating"] select', 'rating')
                ->press('[data-action="save"]')
                ->waitForTextIn('[data-form-target] [data-error]', 'The module requires "Text": choose the form field that fills it.')
                ->assertPathIs('/admin/forms/create');
            $browser->script("document.querySelector('[data-form-target]').scrollIntoView({ block: 'center' });");
            $browser->screenshot('form-target-error');
            $this->assertSame(0, Form::query()->count());

            $browser->select('[data-target-field="text"] select', 'text')
                ->screenshot('form-target-mapped')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]')
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/forms')
                ->waitForText('Product review');

            $form = Form::query()->sole();
            $this->assertEquals(['module' => 'reviews', 'fields' => ['author_name' => 'name', 'rating' => 'rating', 'text' => 'text']], $form->target);
            $this->assertSame(
                [['name', null, null, null], ['maker', null, 'brands', null], ['product', 'maker', 'catalog_products', 'brand_id'], ['delivery', 'maker', null, null], ['rating', null, '@target', null], ['text', null, null, null]],
                $form->fields()->get()->map(fn ($field): array => [$field->name, $field->depends_on, $field->source, $field->source_filter])->all(),
            );

            // Opened again, the page shows what was saved; no module takes
            // the mapping away.
            $browser->visit("/admin/forms/{$form->id}/edit")
                ->waitFor('[data-target-field="text"]')
                ->assertSelected('[data-target-module]', 'reviews')
                ->assertSelected('[data-target-field="text"] select', 'text')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-2'))
                ->waitFor('@builder-filter')
                ->assertSelected('@builder-source', 'catalog_products')
                ->assertSelected('@builder-filter', 'brand_id')
                // Another source: its fields are other ones.
                ->select('@builder-source', 'brands')
                ->assertSelected('@builder-filter', '')
                ->select('@builder-source', '')
                ->waitFor('@builder-options')
                ->assertMissing('@builder-filter')
                ->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-4'))
                ->waitFor('@builder-settings-4')
                ->select('@builder-source', '')
                ->waitFor('@builder-options')
                ->type('@builder-options', "5\n4")
                ->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-2'))
                ->waitFor('@builder-settings-2')
                ->type('@builder-options', "[Acme]\nLamp")
                ->select('[data-target-module]', '')
                ->waitUntilMissing('[data-target-field]')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]');
        });

        $this->assertNull(Form::query()->sole()->target);
    }

    public function test_a_list_moved_above_the_one_it_depends_on_is_refused(): void
    {
        $admin = $this->admin();
        $form = Form::query()->create(['name' => 'Order', 'code' => 'order']);
        $form->afterAdminSave(['builder' => [
            ['name' => 'brand', 'type' => 'select', 'width' => 12, 'label' => ['en' => 'Brand'], 'source' => 'brands'],
            ['name' => 'product', 'type' => 'select', 'width' => 12, 'label' => ['en' => 'Product'], 'depends_on' => 'brand', 'source' => 'catalog_products', 'source_filter' => 'brand_id'],
        ]]);

        $this->browse(function (Browser $browser) use ($admin, $form): void {
            $browser->loginAs($admin, 'admin')
                ->visit("/admin/forms/{$form->id}/edit")
                ->waitFor('@builder-toggle-1')
                // The list above goes: the one under it keeps its setting in sight.
                ->tap(fn (Browser $page) => $this->press($page, '@builder-remove-0'))
                ->tap(fn (Browser $page) => $this->press($page, '@builder-toggle-0'))
                ->waitFor('@builder-settings-0')
                ->assertSelected('@builder-depends', 'brand')
                ->press('[data-action="save"]')
                ->waitForText('Field "Product": A list can only depend on a list above it.')
                ->assertPathIs("/admin/forms/{$form->id}/edit")
                ->screenshot('form-target-order-error');
        });

        $this->assertSame(['brand', 'product'], $form->fields()->pluck('name')->all());
    }

    /**
     * Clicks a button of the builder scrolled to the middle of the window:
     * at its top edge the panel's header covers it.
     */
    private function press(Browser $browser, string $selector): void
    {
        $dusk = ltrim($selector, '@');
        $browser->script("document.querySelector('[dusk=\"{$dusk}\"]').scrollIntoView({ block: 'center' });");
        $browser->click($selector);
    }
}
