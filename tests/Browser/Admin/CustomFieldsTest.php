<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Catalog\Models\Product;
use Atrium\CustomFields\CustomFields;
use Atrium\CustomFields\Models\CustomField;
use Atrium\CustomFields\Models\CustomFieldTab;
use Illuminate\Support\Facades\Schema;
use Laravel\Dusk\Browser;

/**
 * An editor adds a field to the products from their list, fills it on a
 * product and sees it in the list, in a real browser.
 */
final class CustomFieldsTest extends AdminTestCase
{
    // After a save the message floats just above the bar with Back to the list
    // (see the `[data-save-bar]` rule of atrium.css) and goes by itself after a
    // few seconds. The tests close it before they press that button: on a slow
    // run its first moments (it slides in) and its last (it fades out) are over
    // the button for a few frames, and the click was refused as intercepted.
    public function test_add_a_field_to_the_products_and_fill_it(): void
    {
        $admin = $this->admin();
        $product = Product::query()->create(['name' => 'Aero 14', 'active' => true]);

        $this->browse(function (Browser $browser) use ($admin, $product): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/catalog_products')
                ->waitFor('[data-action="more"]')
                ->click('[data-action="more"]')
                ->waitFor('[data-link="custom-fields"]')
                ->click('[data-link="custom-fields"]')
                ->waitForLocation('/admin/custom_fields')
                ->click('[data-action="create"]')
                ->waitForLocation('/admin/custom_fields/create')
                ->waitFor('#code')
                ->type('#label', 'Colour')
                ->type('#code', 'colour')
                ->select('#type', 'select')
                ->type('#options', "red = Red\nblue = Blue")
                ->check('#filterable')
                ->check('#show_in_list')
                ->press('[data-action="save"]')
                ->waitForText('Colour');

            $field = CustomField::query()->sole();
            $this->assertSame((new Product)->getMorphClass(), $field->module);
            $this->assertTrue(Schema::hasColumn('catalog_products', 'custom'));

            $browser->visit("/admin/catalog_products/{$product->id}/edit")
                ->waitFor('#colour')
                ->select('#colour', 'blue')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]')
                ->click('[data-flash-close]')
                ->waitUntilMissing('[data-flash]')
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/catalog_products')
                ->waitForText('Blue');
        });

        // The field was made by the server process; this one had read the list before.
        app(CustomFields::class)->flush();

        $product = Product::query()->findOrFail($product->id);
        $this->assertSame('blue', app(CustomFields::class)->get($product, 'colour'));
        $this->assertSame([$product->id], Product::query()->whereCustom('colour', 'blue')->pluck('id')->all());
    }

    public function test_add_a_computed_field_to_the_products(): void
    {
        $admin = $this->admin();
        $product = Product::query()->create(['name' => 'Aero 14', 'active' => true, 'price' => 150]);

        $this->browse(function (Browser $browser) use ($admin, $product): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/custom_fields/create?module='.urlencode((new Product)->getMorphClass()))
                ->waitFor('#code')
                ->type('#label', 'Double price')
                ->type('#code', 'double_price')
                ->select('#type', 'formula')
                ->type('#formula', 'price * costs')
                ->check('#show_in_list')
                ->press('[data-action="save"]')
                // Told where it is wrong, and nothing is saved.
                ->waitForText('Line 1, column 9: There is no field “costs”.');

            $this->assertSame(0, CustomField::query()->count());

            $browser->type('#formula', 'price * 2')
                ->press('[data-action="save"]')
                ->waitForText('Double price');

            // The record that was there has its value already.
            $browser->visit("/admin/catalog_products/{$product->id}/edit")
                ->waitFor('#double_price')
                ->assertDisabled('#double_price')
                ->assertInputValue('#double_price', '300')
                ->assertSee('Worked out by a formula when the record is saved.')
                ->clear('#price')
                ->type('#price', '40')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]')
                ->click('[data-flash-close]')
                ->waitUntilMissing('[data-flash]')
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/catalog_products')
                ->waitForTextIn('table', '80');
        });

        app(CustomFields::class)->flush();

        $this->assertEquals(80, app(CustomFields::class)->get(Product::query()->findOrFail($product->id), 'double_price'));
    }

    public function test_add_a_tab_to_the_products_form_and_put_a_field_on_it(): void
    {
        $admin = $this->admin();
        $product = Product::query()->create(['name' => 'Aero 14', 'active' => true]);

        $this->browse(function (Browser $browser) use ($admin, $product): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/catalog_products')
                ->waitFor('[data-action="more"]')
                ->click('[data-action="more"]')
                ->waitFor('[data-link="custom-field-tabs"]')
                ->click('[data-link="custom-field-tabs"]')
                ->waitForLocation('/admin/custom_field_tabs')
                ->click('[data-action="create"]')
                ->waitForLocation('/admin/custom_field_tabs/create')
                ->waitFor('#code')
                ->type('#label', 'Delivery')
                ->type('#code', 'delivery')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]')
                ->click('[data-flash-close]')
                ->waitUntilMissing('[data-flash]')
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/custom_field_tabs')
                ->waitForText('Delivery');

            $this->assertSame('delivery', CustomFieldTab::query()->sole()->code);

            // No field on the tab yet: the product's form does not have it.
            $browser->visit("/admin/catalog_products/{$product->id}/edit")
                ->waitFor('[data-tab="params"]')
                ->assertMissing('[data-tab="delivery"]')
                ->visit('/admin/catalog_products')
                ->waitFor('[data-action="more"]')
                ->click('[data-action="more"]')
                ->waitFor('[data-link="custom-fields"]')
                ->click('[data-link="custom-fields"]')
                ->waitForLocation('/admin/custom_fields')
                ->click('[data-action="create"]')
                ->waitForLocation('/admin/custom_fields/create')
                ->waitFor('#code')
                ->type('#label', 'Courier')
                ->type('#code', 'courier')
                ->select('#tab', 'delivery')
                ->press('[data-action="save"]')
                ->waitForText('Courier');

            // The tab is there now, with the field on it and none of the others.
            $browser->visit("/admin/catalog_products/{$product->id}/edit")
                ->waitFor('[data-tab="delivery"]')
                ->assertSeeIn('[data-tab="delivery"]', 'Delivery')
                ->assertMissing('#courier')
                ->click('[data-tab="delivery"]')
                ->waitFor('#courier')
                ->type('#courier', 'DHL')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]');
        });

        app(CustomFields::class)->flush();

        $this->assertSame('DHL', app(CustomFields::class)->get(Product::query()->findOrFail($product->id), 'courier'));
    }
}
