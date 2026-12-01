<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use Atrium\Brands\Models\Brand;
use Atrium\Catalog\Models\Product;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Reviews\Models\Review;
use Illuminate\Support\Facades\Blade;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\AdminTestCase;

/**
 * A visitor of a form that writes into a module: the lists under a list offer
 * what goes with its choice, and what is sent becomes a record.
 */
final class DependentFormsTest extends AdminTestCase
{
    /** A page built from the snippets on the form's page in the admin. */
    private const SNIPPET_PAGE = 'dusk-forms-dependent.html';

    private Brand $acme;

    private Brand $globex;

    /** @var array<string,Product> */
    private array $products = [];

    protected function setUp(): void
    {
        parent::setUp();

        // The served app counts the submissions per minute in this cache.
        cache()->flush();

        $this->acme = Brand::query()->create(['name' => 'Acme', 'code' => 'acme', 'active' => true]);
        $this->globex = Brand::query()->create(['name' => 'Globex', 'code' => 'globex', 'active' => true]);

        foreach (['Anvil' => $this->acme, 'Bolt' => $this->acme, 'Cube' => $this->globex] as $name => $brand) {
            $this->products[$name] = Product::query()->create(['name' => $name, 'brand_id' => $brand->id, 'active' => true]);
        }

        Product::query()->create(['name' => 'Hidden', 'brand_id' => $this->acme->id, 'active' => false]);
    }

    protected function tearDown(): void
    {
        @unlink(public_path(self::SNIPPET_PAGE));

        parent::tearDown();
    }

    public function test_the_lists_follow_the_choice_above_and_the_submission_becomes_a_record(): void
    {
        $this->reviewForm();

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/forms/review')->waitFor('form[data-atrium-form]');

                // Nothing chosen above: nothing to choose below, and it says so.
                $this->assertSame(['— First choose: Brand —'], $this->offered($browser, 'product'));
                $browser->assertSeeIn('[data-field="delivery"]', '— First choose: Brand —')
                    ->assertDontSeeIn('[data-field="delivery"]', 'Courier')
                    ->assertDontSeeIn('[data-field="delivery"]', 'Post');
                $this->assertSame([false, false], $this->asksFor($browser));
                $browser->screenshot('forms-dependent-empty');

                $browser->select('#form-review-brand', (string) $this->acme->id);
                $this->assertSame(['— Choose —', 'Anvil', 'Bolt'], $this->offered($browser, 'product'));
                $browser->assertDontSeeIn('[data-field="delivery"]', 'First choose')
                    ->assertSeeIn('[data-field="delivery"]', 'Courier')
                    ->assertSeeIn('[data-field="delivery"]', 'Pickup')
                    ->assertDontSeeIn('[data-field="delivery"]', 'Post');
                $this->assertSame([true, true], $this->asksFor($browser));

                $browser->select('#form-review-product', (string) $this->products['Bolt']->id)
                    ->radio('fields[delivery]', 'Courier');

                // Another brand: what no longer goes with it is let go.
                $browser->select('#form-review-brand', (string) $this->globex->id)
                    ->assertSelected('#form-review-product', '')
                    ->assertRadioNotSelected('fields[delivery]', 'Courier')
                    ->assertDisabled('input[value="Courier"]')
                    ->assertSeeIn('[data-field="delivery"]', 'Post')
                    ->assertDontSeeIn('[data-field="delivery"]', 'Courier');
                $this->assertSame(['— Choose —', 'Cube'], $this->offered($browser, 'product'));

                // The server's errors come to the dependent fields too.
                $browser->press('Send')
                    ->waitFor('#form-review-product-error')
                    ->assertSeeIn('#form-review-product-error', 'The product field is required.')
                    ->assertSeeIn('#form-review-delivery-error', 'The delivery field is required.');
                $this->assertSame(0, FormSubmission::query()->count());
                $this->assertSame(0, Review::query()->count());
                $browser->screenshot('forms-dependent-errors');

                $browser->select('#form-review-product', (string) $this->products['Cube']->id)
                    ->radio('fields[delivery]', 'Post')
                    ->type('#form-review-name', 'Ann')
                    ->radio('fields[rating]', '4')
                    ->type('#form-review-text', 'Square, as ordered.')
                    ->press('Send')
                    ->waitForTextIn('[data-atrium-sent]', 'Thank you! Your message has been sent.')
                    // The form starts again, its lists with it.
                    ->assertSelected('#form-review-brand', '')
                    ->assertSeeIn('[data-field="delivery"]', 'First choose');
                $this->assertSame(['— First choose: Brand —'], $this->offered($browser, 'product'));
            });
        });

        $review = Review::query()->sole();
        $this->assertSame(['Ann', 4, 'Square, as ordered.', 'new'], [$review->author_name, $review->rating, $review->text, $review->status->value]);
        $submission = FormSubmission::query()->sole();
        $this->assertEquals(['module' => 'reviews', 'id' => $review->id], $submission->record);
        $this->assertSame(['Ann', 'Globex', 'Cube', 'Post', '★★★★☆ 4', 'Square, as ordered.'], array_column($submission->data, 'value'));

        $this->browse(function (Browser $browser) use ($submission, $review): void {
            $browser->loginAs($this->admin(), 'admin')
                ->visit("/admin/form_submissions/{$submission->id}/edit")
                ->waitFor('#record_label')
                ->assertInputValue('#record_label', "Reviews #{$review->id}")
                ->logout('admin');
        });
    }

    public function test_a_choice_that_does_not_go_with_the_one_above_is_refused(): void
    {
        $this->reviewForm();

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/forms/review')->waitFor('form[data-atrium-form]')
                    ->type('#form-review-name', 'Mallory')
                    ->select('#form-review-brand', (string) $this->globex->id)
                    ->radio('fields[delivery]', 'Post')
                    ->radio('fields[rating]', '5')
                    ->type('#form-review-text', 'Not mine.');
                // A product of the other brand, put in by hand once the script
                // has seen the last change.
                $browser->script("document.activeElement.blur(); const list = document.getElementById('form-review-product'); list.add(new Option('Bolt', '{$this->products['Bolt']->id}')); list.value = '{$this->products['Bolt']->id}';");

                $browser->press('Send')
                    ->waitFor('#form-review-product-error')
                    ->assertSeeIn('#form-review-product-error', 'This choice does not go with what is chosen in "Brand".')
                    ->assertInputValue('#form-review-name', 'Mallory');
            });
        });

        $this->assertSame(0, FormSubmission::query()->count());
        $this->assertSame(0, Review::query()->count());
    }

    public function test_a_form_sent_the_usual_way_comes_back_with_the_lists_as_they_were_chosen(): void
    {
        $this->reviewForm();

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/forms/review')->waitFor('form[data-atrium-form]')
                    ->select('#form-review-brand', (string) $this->acme->id)
                    ->select('#form-review-product', (string) $this->products['Bolt']->id)
                    ->radio('fields[delivery]', 'Pickup');
                // The script no longer sends it: the browser does, and the
                // page comes back from the server.
                $browser->script("window.stillHere = true; document.getElementById('form-review').removeAttribute('data-atrium-form');");

                $browser->press('Send')
                    ->waitUntil('window.stillHere !== true && document.querySelector("#form-review-name-error") !== null')
                    ->assertSelected('#form-review-brand', (string) $this->acme->id)
                    ->assertSelected('#form-review-product', (string) $this->products['Bolt']->id)
                    ->assertRadioSelected('fields[delivery]', 'Pickup')
                    ->assertDontSeeIn('[data-field="delivery"]', 'Post');
                $this->assertSame(['— Choose —', 'Anvil', 'Bolt'], $this->offered($browser, 'product'));
            });
        });

        $this->assertSame(0, FormSubmission::query()->count());
    }

    public function test_the_markup_from_the_admin_narrows_its_lists_on_a_page_of_the_site(): void
    {
        $form = $this->reviewForm();

        $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '0'], function () use ($form): void {
            $this->browse(function (Browser $browser) use ($form): void {
                $browser->loginAs($this->admin(), 'admin')
                    ->visit("/admin/forms/{$form->id}/edit")
                    ->waitFor('[data-snippet="markup"]')
                    ->assertSeeIn('[data-snippet-depends]', 'put the script on the page')
                    ->assertSeeIn('[data-snippet="markup"]', "Choices::options('review', 'product')");

                // Copied as the developer sees them; data-atrium-form, as the
                // page says, has the script send it too.
                [$markup, $script] = $browser->script("return ['markup', 'script'].map((name) => document.querySelector('[data-snippet=\"' + name + '\"]').textContent);")[0];
                file_put_contents(public_path(self::SNIPPET_PAGE), Blade::render(
                    '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Review</title></head><body>'
                    .str_replace('<form ', '<form data-atrium-form ', $markup).$script.'</body></html>'
                ));

                $browser->logout('admin')->visit('/')->visit('/'.self::SNIPPET_PAGE)
                    ->waitUntil('window.AtriumForms !== undefined');
                $this->assertSame(['— First choose: Brand —'], $this->offered($browser, 'product'));
                $browser->assertDontSeeIn('#form-review', 'Courier');

                $browser->select('#form-review-brand', (string) $this->globex->id);
                $this->assertSame(['— Choose —', 'Cube'], $this->offered($browser, 'product'));
                $browser->assertSee('Post')
                    ->assertDontSee('Courier')
                    ->select('#form-review-product', (string) $this->products['Cube']->id)
                    ->radio('fields[delivery]', 'Post')
                    ->type('#form-review-name', 'Bob')
                    ->radio('fields[rating]', '3')
                    ->type('#form-review-text', 'Fine.')
                    ->press('Send')
                    ->waitForTextIn('[data-atrium-sent]', 'Thank you! Your message has been sent.');
                $this->assertSame(['— First choose: Brand —'], $this->offered($browser, 'product'));
            });
        });

        $this->assertSame('Bob', Review::query()->sole()->author_name);
    }

    private function reviewForm(): Form
    {
        $form = Form::query()->create([
            'name' => 'Product review',
            'code' => 'review',
            'target' => ['module' => 'reviews', 'fields' => ['author_name' => 'name', 'rating' => 'rating', 'text' => 'text']],
        ]);
        $form->afterAdminSave(['builder' => array_map(static fn (array $field): array => ['width' => 12, ...$field, 'label' => ['en' => $field['label']]], [
            ['name' => 'name', 'type' => 'text', 'label' => 'Your name', 'required' => true],
            ['name' => 'brand', 'type' => 'select', 'label' => 'Brand', 'source' => 'brands'],
            ['name' => 'product', 'type' => 'select', 'label' => 'Product', 'required' => true, 'depends_on' => 'brand', 'source' => 'catalog_products', 'source_filter' => 'brand_id'],
            ['name' => 'delivery', 'type' => 'radio', 'label' => 'Delivery', 'required' => true, 'depends_on' => 'brand', 'options' => ['en' => "[Acme]\nCourier\nPickup\n[Globex]\nPost"]],
            ['name' => 'rating', 'type' => 'radio', 'label' => 'Rating', 'required' => true, 'source' => '@target'],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Review', 'required' => true],
        ])]);

        return $form;
    }

    /**
     * What a list offers now, in order.
     *
     * @return array<int,string>
     */
    private function offered(Browser $browser, string $field): array
    {
        return $browser->script("return [...document.getElementById('form-review-{$field}').options].map((option) => option.textContent.trim());")[0];
    }

    /**
     * Whether the product list and the first shown delivery button ask to be
     * filled in.
     *
     * @return array{bool,bool}
     */
    private function asksFor(Browser $browser): array
    {
        return $browser->script("return [document.getElementById('form-review-product').required, document.querySelector('[data-field=\"delivery\"] input:required') !== null];")[0];
    }
}
