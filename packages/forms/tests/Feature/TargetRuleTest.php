<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Rules\TargetRule;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\ModulesTestCase;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What a form's module and field mapping are checked for before they are
 * saved.
 */
final class TargetRuleTest extends ModulesTestCase
{
    /**
     * @param  array<int,mixed>|null  $builder  the fields as the save leaves them
     * @return array<int,string>
     */
    private function errors(mixed $target, ?array $builder = null, mixed $record = null): array
    {
        $data = ['target' => $target, ...($builder === null ? [] : ['builder' => $builder])];

        return Validator::make($data, ['target' => [new TargetRule($record)]])->errors()->all();
    }

    /**
     * @return array<string,mixed>
     */
    private static function item(string $name, string $type, array $more = []): array
    {
        return ['name' => $name, 'type' => $type, 'required' => false, 'options' => [], ...$more];
    }

    private static function message(string $key, array $replace): string
    {
        return trans("atrium-forms::forms.validation.{$key}", $replace);
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function none(): array
    {
        return ['null' => [null], 'empty' => [[]], 'no module' => [['module' => '', 'fields' => ['title' => 'x']]]];
    }

    #[DataProvider('none')]
    public function test_a_form_may_have_no_module(mixed $target): void
    {
        $this->assertSame([], $this->errors($target, []));
    }

    public function test_a_mapping_that_fits_every_kind_of_field_passes(): void
    {
        $items = [
            self::item('name', 'text', ['required' => true]),
            self::item('count', 'number'),
            self::item('level', 'select', ['options' => ['en' => "1\n2"]]),
            self::item('day', 'date'),
            self::item('rush', 'checkbox'),
            self::item('kind', 'select', ['options' => ['en' => "order\ndelivery"]]),
            self::item('free', 'radio', ['options' => ['en' => 'anything']]),
            self::item('gift', 'radio', ['source' => '@target']),
            self::item('city', 'select', ['source' => 'cities']),
            self::item('region', 'radio', ['source' => 'regions']),
        ];

        $this->assertSame([], $this->errors(['module' => 'inquiries', 'fields' => [
            'title' => 'name', 'amount' => 'level', 'due_on' => 'day', 'due_at' => 'day', 'urgent' => 'rush', 'kind' => 'kind',
            'tags' => 'gift', 'city_id' => 'city', 'branch_cities' => 'city', 'region_id' => 'region', 'details' => 'free', 'stage' => 'gift',
        ]], $items));
        $this->assertSame([], $this->errors(['module' => 'inquiries', 'fields' => ['title' => 'name', 'amount' => 'count', 'details' => 'city']], $items));
    }

    public function test_a_module_nobody_may_write_into_is_refused(): void
    {
        foreach (['ghosts', 'archives', 'forms', 'journals'] as $module) {
            $this->assertSame([self::message('module_unavailable', ['module' => $module])], $this->errors(['module' => $module], []));
        }
    }

    public function test_writing_into_a_module_takes_the_right_to_create_in_it(): void
    {
        $this->actingAs($this->editor(['forms.view', 'forms.update', 'inquiries.view', 'inquiries.update']), 'admin');

        $this->assertSame(['You may not add records to "Inquiries".'], $this->errors(['module' => 'inquiries'], []));

        $this->actingAs($this->editor(['inquiries.create']), 'admin');
        $this->assertSame([self::message('needed_missing', ['field' => 'Title'])], $this->errors(['module' => 'inquiries'], []));
    }

    /**
     * @return array<string,array{array<string,string>,array<int,array<string,mixed>>,string,array<string,string>}>
     */
    public static function mismatches(): array
    {
        $title = self::item('name', 'text', ['required' => true]);

        return [
            'a field a form never fills' => [['title' => 'name', 'active' => 'name'], [$title], 'field_not_fillable', ['field' => 'active']],
            'a field there is not' => [['title' => 'name', 'colour' => 'name'], [$title], 'field_not_fillable', ['field' => 'colour']],
            'a form field that is gone' => [['title' => 'name', 'details' => 'gone'], [$title], 'form_field_missing', ['field' => 'Details', 'code' => 'gone']],
            'a text into a number' => [['title' => 'name', 'amount' => 'name'], [$title], 'type_mismatch', ['field' => 'Amount', 'code' => 'name']],
            'a checkbox into a text' => [['title' => 'name', 'details' => 'rush'], [$title, self::item('rush', 'checkbox')], 'type_mismatch', ['field' => 'Details', 'code' => 'rush']],
            'a text into a checkbox' => [['title' => 'name', 'urgent' => 'name'], [$title], 'type_mismatch', ['field' => 'Urgent', 'code' => 'name']],
            'an item without a type' => [['title' => 'name', 'details' => 'odd'], [$title, ['name' => 'odd']], 'type_mismatch', ['field' => 'Details', 'code' => 'odd']],
            'records into a number' => [['title' => 'name', 'amount' => 'city'], [$title, self::item('city', 'select', ['source' => 'cities'])], 'type_mismatch', ['field' => 'Amount', 'code' => 'city']],
            'records into options' => [['title' => 'name', 'kind' => 'city'], [$title, self::item('city', 'select', ['source' => 'cities'])], 'needs_field_options', ['field' => 'Kind', 'code' => 'city']],
            'an option the field does not take' => [['title' => 'name', 'kind' => 'kind'], [$title, self::item('kind', 'select', ['options' => ['en' => "order\nreturn"]])], 'unknown_option', ['field' => 'Kind', 'code' => 'kind', 'option' => 'return']],
            'an option of a multiple field' => [['title' => 'name', 'tags' => 'gift'], [$title, self::item('gift', 'radio', ['options' => ['en' => 'Gift']])], 'unknown_option', ['field' => 'Tags', 'code' => 'gift', 'option' => 'Gift']],
            'a heading is not an option, what stands under it is' => [['title' => 'name', 'kind' => 'kind'], [$title, self::item('kind', 'select', ['depends_on' => 'x', 'options' => ['en' => "[order]\nreturn"]])], 'unknown_option', ['field' => 'Kind', 'code' => 'kind', 'option' => 'return']],
            'typed options for a relation' => [['title' => 'name', 'city_id' => 'city'], [$title, self::item('city', 'select', ['options' => ['en' => '1']])], 'needs_records', ['field' => 'City', 'code' => 'city', 'module' => 'Cities']],
            'records of another module' => [['title' => 'name', 'city_id' => 'city'], [$title, self::item('city', 'select', ['source' => 'regions'])], 'needs_records', ['field' => 'City', 'code' => 'city', 'module' => 'Cities']],
            'the module field s options for several relations' => [['title' => 'name', 'branch_cities' => 'city'], [$title, self::item('city', 'select', ['source' => '@target'])], 'needs_records', ['field' => 'Branches', 'code' => 'city', 'module' => 'Cities']],
            'typed options for a tree' => [['title' => 'name', 'region_id' => 'region'], [$title, self::item('region', 'radio', ['source' => ''])], 'needs_records', ['field' => 'Region', 'code' => 'region', 'module' => 'Regions']],
            'a required field left to an optional one' => [['title' => 'name'], [self::item('name', 'text')], 'needed_optional', ['field' => 'Title', 'code' => 'name']],
            'a required field left out' => [['details' => 'name'], [$title], 'needed_missing', ['field' => 'Title']],
        ];
    }

    /**
     * @param  array<string,string>  $fields
     * @param  array<int,array<string,mixed>>  $items
     * @param  array<string,string>  $replace
     */
    #[DataProvider('mismatches')]
    public function test_a_mapping_that_does_not_fit_is_refused(array $fields, array $items, string $message, array $replace): void
    {
        $this->assertSame([self::message($message, $replace)], $this->errors(['module' => 'inquiries', 'fields' => $fields], $items));
    }

    public function test_typed_options_are_checked_in_every_language_of_the_site(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'is_active' => true]);
        $this->app->forgetInstance(ContentLanguages::class);
        $items = [
            self::item('name', 'text', ['required' => true]),
            self::item('kind', 'select', ['options' => ['en' => 'order', 'de' => 'Bestellung', 'fr' => 'ignored']]),
        ];

        $this->assertSame(
            [self::message('unknown_option', ['field' => 'Kind', 'code' => 'kind', 'option' => 'Bestellung'])],
            $this->errors(['module' => 'inquiries', 'fields' => ['title' => 'name', 'kind' => 'kind']], $items),
        );
    }

    public function test_a_field_without_options_of_its_own_takes_any(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === Inquiry::class ? [...$fields, SelectField::make('open')] : $fields);
        $items = [self::item('name', 'text', ['required' => true]), self::item('open', 'select', ['options' => ['en' => 'whatever']]), self::item('empty', 'select', ['options' => ['en' => ['x']]])];

        $this->assertSame([], $this->errors(['module' => 'inquiries', 'fields' => ['title' => 'name', 'open' => 'open', 'kind' => 'empty']], $items));
    }

    public function test_a_text_takes_the_names_of_records(): void
    {
        $this->assertSame([], $this->errors(
            ['module' => 'inquiries', 'fields' => ['title' => 'city']],
            [self::item('city', 'select', ['required' => true, 'source' => 'cities'])],
        ));
    }

    public function test_options_the_module_numbers_are_typed_as_text(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === Inquiry::class
            ? [...$fields, SelectField::make('rank')->options([1 => 'One', 2 => 'Two'])]
            : $fields);

        $this->assertSame([], $this->errors(
            ['module' => 'inquiries', 'fields' => ['title' => 'name', 'rank' => 'rank']],
            [self::item('name', 'text', ['required' => true]), self::item('rank', 'select', ['options' => ['en' => "1\n2"]])],
        ));
    }

    public function test_fields_of_the_save_without_a_code_are_passed_over(): void
    {
        $this->assertSame([], $this->errors(
            ['module' => 'inquiries', 'fields' => ['title' => 'name']],
            [['type' => 'text'], ['name' => ['name'], 'type' => 'text'], self::item('name', 'text', ['required' => true])],
        ));
    }

    public function test_a_required_field_no_form_can_fill_stops_the_module(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === City::class ? [...$fields, ImageField::make('photo')->required()] : $fields);

        $this->assertSame(
            [self::message('needed_unfillable', ['field' => 'photo'])],
            $this->errors(['module' => 'cities', 'fields' => ['name' => 'name']], [self::item('name', 'text', ['required' => true])]),
        );
    }

    public function test_a_field_without_a_label_is_named_by_its_code(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === Inquiry::class
            ? [...array_map(static fn (Field $field): Field => $field->getName() === 'title' ? $field->required(false) : $field, $fields), SelectField::make('cf_a')->required()]
            : $fields);

        $this->assertSame(
            [self::message('type_mismatch', ['field' => 'cf_a', 'code' => 'name']), self::message('needed_optional', ['field' => 'cf_a', 'code' => 'name'])],
            $this->errors(['module' => 'inquiries', 'fields' => ['cf_a' => 'name']], [self::item('name', 'text')]),
        );
    }

    public function test_every_problem_is_told(): void
    {
        $this->assertSame([
            self::message('field_not_fillable', ['field' => 'sort']),
            self::message('form_field_missing', ['field' => 'Details', 'code' => 'gone']),
            self::message('needed_missing', ['field' => 'Title']),
        ], $this->errors(['module' => 'inquiries', 'fields' => ['sort' => 'gone', 'details' => 'gone']], []));
    }

    public function test_without_the_fields_in_the_save_those_of_the_form_count(): void
    {
        $form = $this->formWith([['name' => 'name', 'type' => 'text', 'required' => true]]);
        $target = ['module' => 'inquiries', 'fields' => ['title' => 'name']];

        $this->assertSame([], $this->errors($target, record: $form));
        // The save's own fields stand before the stored ones.
        $this->assertSame(
            [self::message('form_field_missing', ['field' => 'Title', 'code' => 'name']), self::message('needed_missing', ['field' => 'Title'])],
            $this->errors($target, [], $form),
        );
        // A new form, saved without fields, has none; junk items are passed over.
        $this->assertCount(2, $this->errors($target, record: new Inquiry));
        $this->assertSame([], $this->errors($target, ['text', ['name' => 5], self::item('name', 'text', ['required' => true])]));
        $this->assertCount(2, Validator::make(['target' => $target, 'builder' => 'text'], ['target' => [new TargetRule(null)]])->errors()->all());
    }
}
