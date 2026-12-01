<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature\Targets;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\TextField;
use Atrium\Forms\Targets\Modules;
use Atrium\Forms\Targets\Target;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\ModulesTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Which modules a form can write into, and which of their fields a visitor
 * of the site may fill.
 */
final class ModulesTest extends ModulesTestCase
{
    private function modules(): Modules
    {
        return $this->app->make(Modules::class);
    }

    public function test_the_content_modules_are_listed_without_the_sites_and_the_forms(): void
    {
        $all = array_keys($this->modules()->all());

        foreach (['inquiries', 'cities', 'countries', 'regions', 'archives'] as $module) {
            $this->assertContains($module, $all);
        }

        foreach (['sites', 'forms', 'form_submissions', 'journals', 'languages', 'admin_users'] as $module) {
            $this->assertNotContains($module, $all);
        }
    }

    public function test_a_module_nobody_creates_records_of_takes_no_form(): void
    {
        $targets = $this->modules()->targets();

        $this->assertSame(Inquiry::class, $targets['inquiries']);
        $this->assertSame(City::class, $targets['cities']);
        $this->assertArrayNotHasKey('archives', $targets);
        $this->assertArrayNotHasKey('forms', $targets);
    }

    public function test_the_fields_are_those_of_the_form_that_creates_a_record(): void
    {
        $fields = $this->modules()->fields(Inquiry::class);

        $this->assertSame('title', $fields['title']->getName());
        $this->assertArrayHasKey('total', $fields);
        // Not on the create form, and not a value at all.
        $this->assertArrayNotHasKey('internal', $fields);
        $this->assertArrayNotHasKey('summary', $fields);
    }

    public function test_fields_other_packages_add_count_too(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === Inquiry::class
            ? [...$fields, TextField::make('cf_source')->label('Source')->required()]
            : $fields);

        $this->assertArrayHasKey('cf_source', $this->modules()->fields(Inquiry::class));
        $this->assertArrayHasKey('cf_source', $this->modules()->fillable(Inquiry::class));
        $this->assertSame(['title', 'cf_source'], array_keys($this->modules()->needed(Inquiry::class)));
        $this->assertArrayNotHasKey('cf_source', $this->modules()->fields(City::class));
    }

    public function test_the_fields_a_visitor_may_fill(): void
    {
        $this->assertSame(
            ['title', 'details', 'amount', 'due_on', 'due_at', 'urgent', 'subscribed', 'kind', 'stage', 'tags', 'city_id', 'branch_cities', 'region_id'],
            array_keys($this->modules()->fillable(Inquiry::class)),
        );
    }

    /**
     * @return array<string,array{string}>
     */
    public static function closedFields(): array
    {
        return [
            'publication' => ['active'],
            'start of publication' => ['active_from'],
            'end of publication' => ['active_to'],
            'planned publication' => ['publish_at'],
            'planned removal' => ['unpublish_at'],
            'order' => ['sort'],
            'site' => ['site_id'],
            'meta text' => ['meta_title'],
            'a field of the SEO tab' => ['canonical'],
            'readonly' => ['total'],
            'disabled' => ['number'],
            'password' => ['pin'],
            'a secret by its name' => ['access_token'],
            'a hidden attribute' => ['passport'],
            'a picture' => ['picture'],
            'a tree with several choices' => ['region_ids'],
            'an address' => ['slug'],
            'records of a service module' => ['language_id'],
            'records chosen by another column' => ['country_code'],
            'a tree chosen by another column' => ['region_name'],
        ];
    }

    #[DataProvider('closedFields')]
    public function test_a_visitor_never_fills(string $name): void
    {
        $this->assertArrayHasKey($name, $this->modules()->fields(Inquiry::class));
        $this->assertArrayNotHasKey($name, $this->modules()->fillable(Inquiry::class));
    }

    public function test_only_required_fields_nothing_else_fills_are_needed(): void
    {
        Hook::filter('atrium.module.fields', static function (array $fields, string $model): array {
            if ($model !== Inquiry::class) {
                return $fields;
            }

            return array_map(static fn (Field $field): Field => in_array($field->getName(), ['urgent', 'slug', 'stage', 'total'], true) ? $field->required() : $field, $fields);
        });

        // A checkbox is off, an address is made from the name, a default
        // fills itself; a readonly one stays needed: no record without it.
        $this->assertSame(['title', 'total'], array_keys($this->modules()->needed(Inquiry::class)));
    }

    public function test_a_relation_field_names_the_module_it_chooses_from(): void
    {
        $fields = $this->modules()->fields(Inquiry::class);

        $this->assertSame('cities', $this->modules()->related($fields['city_id']));
        $this->assertSame('cities', $this->modules()->related($fields['branch_cities']));
        $this->assertSame('regions', $this->modules()->related($fields['region_id']));
        $this->assertNull($this->modules()->related($fields['title']));
        $this->assertNull($this->modules()->related(TextField::make('city_id')));
    }

    /**
     * @return array<string,array{mixed,array{module:string,fields:array<string,string>}|null}>
     */
    public static function stored(): array
    {
        return [
            'nothing' => [null, null],
            'text' => ['inquiries', null],
            'no module' => [['fields' => ['title' => 'name']], null],
            'an empty module' => [['module' => '', 'fields' => []], null],
            'a module that is not text' => [['module' => 7], null],
            'a module alone' => [['module' => 'inquiries'], ['module' => 'inquiries', 'fields' => []]],
            'fields that are not a map' => [['module' => 'inquiries', 'fields' => 'title'], ['module' => 'inquiries', 'fields' => []]],
            'fields left empty are left out' => [
                ['module' => 'inquiries', 'fields' => ['title' => 'name', 'details' => '', 'amount' => null, 'kind' => ['a'], 'stage' => 'topic']],
                ['module' => 'inquiries', 'fields' => ['title' => 'name', 'stage' => 'topic']],
            ],
            'a field without a name' => [
                ['module' => 'inquiries', 'fields' => ['name', 'title' => 'name']],
                ['module' => 'inquiries', 'fields' => ['title' => 'name']],
            ],
        ];
    }

    /**
     * @param  array{module:string,fields:array<string,string>}|null  $expected
     */
    #[DataProvider('stored')]
    public function test_a_target_is_read_from_what_the_form_stores(mixed $value, ?array $expected): void
    {
        $this->assertSame($expected, Target::from($value)?->toArray());
    }

    public function test_a_target_says_what_one_form_field_fills(): void
    {
        $target = new Target('inquiries', ['title' => 'name', 'details' => 'message', 'kind' => 'name', '7' => 'name']);

        $this->assertSame(['title', 'kind', '7'], $target->filledBy('name'));
        $this->assertSame(['details'], $target->filledBy('message'));
        $this->assertSame([], $target->filledBy('email'));
    }
}
