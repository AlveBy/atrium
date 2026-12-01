<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\TextField;
use Atrium\Forms\Fields\FormTargetField;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Rules\TargetRule;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\ModulesTestCase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A form's page in the admin: the module it writes into, where its lists take
 * their choices, and what of both is kept.
 */
final class FormEditorTest extends ModulesTestCase
{
    /**
     * @param  array<int,array<string,mixed>>  $builder
     * @return array<string,mixed>
     */
    private static function data(array $builder, mixed $target): array
    {
        return ['name' => 'Request', 'code' => 'request', 'active' => true, 'builder' => $builder, 'target' => $target];
    }

    /**
     * @param  array<string,mixed>  $more
     * @return array<string,mixed>
     */
    private static function item(string $name, string $type, array $more = []): array
    {
        return ['name' => $name, 'type' => $type, 'label' => ['en' => ucfirst($name)], 'width' => 12, ...$more];
    }

    public function test_an_editor_connects_a_form_to_a_module_with_lists_that_depend_on_one_another(): void
    {
        $builder = [
            self::item('name', 'text', ['required' => true]),
            self::item('state', 'select', ['source' => 'countries']),
            self::item('city', 'select', ['depends_on' => 'state', 'source' => 'cities', 'source_filter' => 'country_id']),
            self::item('kind', 'radio', ['source' => '@target']),
        ];
        $target = ['module' => 'inquiries', 'fields' => ['title' => 'name', 'city_id' => 'city', 'kind' => 'kind', 'details' => '']];

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/forms', self::data($builder, $target))
            ->assertSessionHasNoErrors();

        $form = Form::query()->sole();
        $this->assertEquals(['module' => 'inquiries', 'fields' => ['title' => 'name', 'city_id' => 'city', 'kind' => 'kind']], $form->target);
        $this->assertSame(
            [[null, null, null], [null, 'countries', null], ['state', 'cities', 'country_id'], [null, '@target', null]],
            array_map(static fn (array $item): array => [$item['depends_on'], $item['source'], $item['source_filter']], $form->builder),
        );

        $this->get("/admin/forms/{$form->id}/edit")
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('item.target.module', 'inquiries')
                ->where('item.target.fields.city_id', 'city')
                ->where('item.builder.2.source_filter', 'country_id'));

        // No module: the form only keeps its submissions again.
        $this->put("/admin/forms/{$form->id}", self::data([$form->builder[0]], ['module' => '', 'fields' => []]))
            ->assertSessionHasNoErrors();
        $this->assertNull($form->fresh()?->target);
    }

    public function test_a_save_that_does_not_send_the_module_keeps_it(): void
    {
        $form = $this->formWith([['name' => 'name', 'type' => 'text', 'required' => true]], ['title' => 'name']);

        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/forms/{$form->id}", ['name' => 'Renamed', 'code' => 'request'])
            ->assertSessionHasNoErrors();

        $this->assertEquals(['Renamed', ['module' => 'inquiries', 'fields' => ['title' => 'name']]], [$form->fresh()?->name, $form->fresh()?->target]);
        $this->assertSame(['name' => 'x'], (new Form)->transformAdminData(['name' => 'x']));
    }

    /**
     * What stays of the settings of a list.
     *
     * @return array<string,array{array<string,mixed>,array{string|null,string|null,string|null}}>
     */
    public static function settings(): array
    {
        return [
            'a text has no choices' => [['type' => 'text', 'depends_on' => 'first', 'source' => 'cities', 'source_filter' => 'code'], [null, null, null]],
            'empty settings are none' => [['type' => 'select', 'depends_on' => '', 'source' => '', 'source_filter' => '', 'options' => ['en' => 'A']], [null, null, null]],
            'typed choices are not filtered' => [['type' => 'select', 'depends_on' => 'first', 'source_filter' => 'code', 'options' => ['en' => '']], ['first', null, null]],
            'a list on its own is not filtered' => [['type' => 'radio', 'source' => 'cities', 'source_filter' => 'code'], [null, 'cities', null]],
            'records under a list are' => [['type' => 'radio', 'depends_on' => 'first', 'source' => 'cities', 'source_filter' => 'code'], ['first', 'cities', 'code']],
            'with a field left empty' => [['type' => 'select', 'depends_on' => 'first', 'source' => 'cities', 'source_filter' => ''], ['first', 'cities', null]],
        ];
    }

    /**
     * @param  array<string,mixed>  $item
     * @param  array{string|null,string|null,string|null}  $kept
     */
    #[DataProvider('settings')]
    public function test_only_the_settings_that_mean_something_are_kept(array $item, array $kept): void
    {
        $form = $this->formWith([]);

        $form->afterAdminSave(['builder' => [self::item('second', $item['type'], $item)]]);

        $field = $form->fields()->sole();
        $this->assertSame($kept, [$field->depends_on, $field->source, $field->source_filter]);
    }

    public function test_a_save_with_wrong_settings_says_what_is_wrong_and_writes_nothing(): void
    {
        $builder = [self::item('city', 'select', ['depends_on' => 'state', 'options' => ['en' => 'A']])];

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/forms', self::data($builder, ['module' => 'inquiries', 'fields' => []]))
            ->assertSessionHasErrors([
                'builder' => 'Field "City": '.__('atrium-forms::forms.validation.depends_above'),
                'target' => __('atrium-forms::forms.validation.needed_missing', ['field' => 'Title']),
            ]);

        $this->post('/admin/forms', self::data([], 'inquiries'))->assertSessionHasErrors('target');
        $this->assertSame(0, Form::query()->count());
    }

    public function test_options_are_not_asked_of_a_list_that_takes_them_elsewhere(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/forms', self::data([self::item('region', 'select', ['source' => 'regions'])], null))
            ->assertSessionHasNoErrors();

        $this->post('/admin/forms', [...self::data([self::item('region', 'select')], null), 'code' => 'second'])
            ->assertSessionHasErrors('builder');
    }

    public function test_a_target_field_keeps_the_rules_it_was_given_and_checks_the_module(): void
    {
        $rules = FormTargetField::make('target')->required()->rules(['filled'])->getValidationRules();

        $this->assertCount(4, $rules);
        $this->assertSame(['required', 'filled', 'array'], array_slice($rules, 0, 3));
        $this->assertInstanceOf(TargetRule::class, $rules[3]);
    }

    public function test_the_page_offers_the_modules_a_visitor_s_values_can_go_into(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === City::class ? [...$fields, TextField::make('cf_mayor')] : $fields);
        $props = FormTargetField::make('target')->toArray();
        $modules = (array) $props['modules'];

        $this->assertArrayHasKey('inquiries', $modules);
        $this->assertArrayNotHasKey('archives', $modules);
        $this->assertArrayNotHasKey('forms', $modules);
        $this->assertSame('Inquiries', $modules['inquiries']['label']);
        $this->assertSame(
            ['name' => 'title', 'label' => 'Title', 'needed' => true, 'types' => ['text', 'email', 'tel', 'textarea', 'number', 'date', 'select', 'radio']],
            $modules['inquiries']['fields'][0],
        );
        $this->assertSame(['name' => 'details', 'label' => 'Details', 'needed' => false, 'types' => ['text', 'email', 'tel', 'textarea', 'number', 'date', 'select', 'radio']], $modules['inquiries']['fields'][1]);
        $cities = array_column($modules['cities']['fields'], 'label', 'name');
        $this->assertSame('cf_mayor', $cities['cf_mayor']);
        $this->assertSame([
            'none' => 'No: submissions are only kept',
            'module_field' => 'Field of the module',
            'form_field' => 'Field of the form',
            'not_filled' => '— Not filled —',
            'needed' => 'required',
            'note' => 'Records from the site arrive unpublished. Only fields a visitor may fill are listed.',
        ], $props['texts']);
        $this->assertIsObject($props['modules']);
    }

    public function test_the_builder_offers_the_modules_a_list_can_take_records_from(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === City::class ? [...$fields, TextField::make('cf_mayor')] : $fields);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/forms/create')
            ->assertInertia(function (AssertableInertia $page): void {
                $builder = $this->find($page->toArray()['props'], 'formBuilder');
                $target = $this->find($page->toArray()['props'], 'formTarget');
                $sources = $builder['dynamic']['sources'];

                $this->assertSame('Cities', $sources['cities']['label']);
                $this->assertSame('Archives', $sources['archives']['label']);
                $this->assertArrayNotHasKey('forms', $sources);
                $names = array_column($sources['cities']['fields'], 'label', 'name');
                $this->assertSame('State', $names['country_id']);
                $this->assertSame('cf_mayor', $names['cf_mayor']);
                $this->assertArrayNotHasKey('picture', $names);
                $this->assertSame(
                    ['depends_on', 'independent', 'source', 'typed', 'target', 'records', 'filter', 'choose', 'headings', 'from_source'],
                    array_keys($builder['dynamic']['texts']),
                );
                $this->assertSame('Records: :module', $builder['dynamic']['texts']['records']);
                $this->assertArrayHasKey('inquiries', $target['modules']);
            });
    }

    public function test_a_submission_names_its_record(): void
    {
        $submission = new FormSubmission;
        $submission->forceFill(['form_name' => 'Request', 'data' => [], 'record' => ['module' => 'inquiries', 'id' => 12]])->save();

        $this->actingAs($this->admin(), 'admin')
            ->get("/admin/form_submissions/{$submission->id}/edit")
            ->assertInertia(fn (AssertableInertia $page) => $page->where('item.record_label', 'Inquiries #12'));

        // A module that is gone is named by its key.
        $submission->record = ['module' => 'ghosts', 'id' => 3];
        $this->assertSame('ghosts #3', $submission->record_label);
        $submission->record = ['module' => 'ghosts'];
        $this->assertSame('ghosts: not saved. ', $submission->record_label);
        $this->assertSame(0, Inquiry::query()->count());
    }

    /**
     * The field of a type, wherever the page keeps it.
     *
     * @param  array<mixed>  $props
     * @return array<string,mixed>
     */
    private function find(array $props, string $type): array
    {
        $found = null;
        $walk = static function (array $node) use (&$walk, &$found, $type): void {
            if (($node['type'] ?? null) === $type) {
                $found = $node;
            }

            foreach ($node as $child) {
                if (is_array($child)) {
                    $walk($child);
                }
            }
        };
        $walk($props);
        $this->assertNotNull($found, $type);

        return $found;
    }
}
