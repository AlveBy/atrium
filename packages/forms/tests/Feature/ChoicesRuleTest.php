<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Rules\ChoicesRule;
use Atrium\Forms\Tests\ModulesTestCase;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What the settings of a form's lists are checked for: where the choices come
 * from and which list above each one depends on.
 */
final class ChoicesRuleTest extends ModulesTestCase
{
    /**
     * @param  array<string,mixed>  $data  the rest of the save
     * @return array<int,string>
     */
    private function errors(mixed $builder, array $data = []): array
    {
        return Validator::make(['builder' => $builder, ...$data], ['builder' => [new ChoicesRule]])->errors()->all();
    }

    /**
     * @return array<string,mixed>
     */
    private static function list_(string $name, array|string $options = [], array $more = []): array
    {
        return ['name' => $name, 'type' => 'select', 'label' => ['en' => ucfirst($name)], 'options' => is_string($options) ? ['en' => $options] : $options, ...$more];
    }

    private static function message(string $item, string $key, array $replace = []): string
    {
        return trans('atrium::fields.form_builder.item_error', ['item' => $item, 'message' => trans("atrium-forms::forms.validation.{$key}", $replace)]);
    }

    /**
     * @return array<string,array{array<int,mixed>}>
     */
    public static function good(): array
    {
        $country = self::list_('country', "Germany\nFrance");

        return [
            'lists on their own' => [[$country, self::list_('kind', 'A', ['depends_on' => '', 'source' => ''])]],
            'typed under a typed list' => [[$country, self::list_('city', "[Germany]\nBerlin\n[France]\nParis", ['depends_on' => 'country'])]],
            'a third list under the second' => [[$country, self::list_('city', "[Germany]\nBerlin", ['depends_on' => 'country']), self::list_('office', "[Berlin]\nMitte", ['depends_on' => 'city'])]],
            'typed under a list of records: any heading' => [[self::list_('state', [], ['source' => 'countries']), self::list_('city', "[Anything]\nBerlin", ['depends_on' => 'state'])]],
            'records under a typed list' => [[$country, self::list_('city', [], ['depends_on' => 'country', 'source' => 'cities', 'source_filter' => 'country'])]],
            'records on their own need no field' => [[self::list_('city', [], ['source' => 'cities'])]],
            'nothing typed yet' => [[$country, self::list_('city', ['en' => "  \n"], ['depends_on' => 'country'])]],
            'a choice in brackets of a list on its own is no heading' => [[self::list_('size', '[Other]'), self::list_('city', "[[Other]]\nBerlin", ['depends_on' => 'size'])]],
            'a choice above that is a number' => [[self::list_('year', ['en' => 2024]), self::list_('city', "[2024]\nBerlin", ['depends_on' => 'year'])]],
            'text fields and junk are not looked at' => [['junk', ['type' => 'text', 'depends_on' => 'nothing'], ['type' => 'select', 'depends_on' => 'nothing'], ['name' => 'x', 'depends_on' => 'nothing']]],
        ];
    }

    /**
     * @param  array<int,mixed>  $builder
     */
    #[DataProvider('good')]
    public function test_settings_that_make_sense_pass(array $builder): void
    {
        $this->assertSame([], $this->errors($builder));
    }

    public function test_a_value_that_is_no_list_is_left_to_the_other_rules(): void
    {
        $this->assertSame([], $this->errors('text'));
    }

    /**
     * @return array<string,array{array<int,mixed>,string,string,array<string,string>}>
     */
    public static function bad(): array
    {
        $country = self::list_('country', "Germany\nFrance");

        return [
            'under a list below' => [[self::list_('city', '', ['depends_on' => 'country']), $country], 'City', 'depends_above', []],
            'under itself' => [[self::list_('city', '', ['depends_on' => 'city'])], 'City', 'depends_above', []],
            'under a field that is no list' => [[['name' => 'name', 'type' => 'text'], self::list_('city', '', ['depends_on' => 'name'])], 'City', 'depends_above', []],
            'under a broken value' => [[$country, self::list_('city', '', ['depends_on' => ['country']])], 'City', 'depends_above', []],
            'the module s options under a list' => [[$country, self::list_('city', '', ['depends_on' => 'country', 'source' => '@target'])], 'City', 'target_dependent', []],
            'records of a module that is gone' => [[self::list_('city', '', ['source' => 'ghosts'])], 'City', 'module_unavailable', ['module' => 'ghosts']],
            'records of the panel s own' => [[self::list_('city', '', ['source' => 'form_submissions'])], 'City', 'module_unavailable', ['module' => 'form_submissions']],
            'records of a broken value' => [[self::list_('city', '', ['source' => ['cities']])], 'City', 'module_unavailable', ['module' => '']],
            'records under a list without a field to compare' => [[$country, self::list_('city', '', ['depends_on' => 'country', 'source' => 'cities'])], 'City', 'filter_needed', []],
            'records compared with a field there is not' => [[$country, self::list_('city', '', ['depends_on' => 'country', 'source' => 'cities', 'source_filter' => 'colour'])], 'City', 'filter_needed', []],
            'records compared with a picture' => [[$country, self::list_('city', '', ['depends_on' => 'country', 'source' => 'cities', 'source_filter' => 'picture'])], 'City', 'filter_needed', []],
            'records compared with a broken value' => [[$country, self::list_('city', '', ['depends_on' => 'country', 'source' => 'cities', 'source_filter' => ['code']])], 'City', 'filter_needed', []],
            'an option under no heading' => [[$country, self::list_('city', "Berlin\n[Germany]", ['depends_on' => 'country'])], 'City', 'heading_missing', ['option' => 'Berlin']],
            'a heading the list above does not have' => [[$country, self::list_('city', "[Germany]\nBerlin\n[Spain]\nMadrid", ['depends_on' => 'country'])], 'City', 'heading_unknown', ['heading' => 'Spain']],
            'a heading naming a heading' => [[$country, self::list_('city', "[Germany]\nBerlin", ['depends_on' => 'country']), self::list_('office', "[Germany]\nMitte", ['depends_on' => 'city'])], 'Office', 'heading_unknown', ['heading' => 'Germany']],
            'the second problem waits for the first' => [[self::list_('a', '', ['depends_on' => 'z']), self::list_('b', '', ['source' => 'ghosts'])], 'A', 'depends_above', []],
            'a list without a label is named by its code' => [[['name' => 'city', 'type' => 'radio', 'depends_on' => 'z']], 'city', 'depends_above', []],
            'a blank label too' => [[['name' => 'city', 'type' => 'radio', 'label' => ['en' => '  '], 'depends_on' => 'z']], 'city', 'depends_above', []],
            'a label is trimmed' => [[['name' => 'city', 'type' => 'radio', 'label' => ['en' => '  Town  '], 'depends_on' => 'z']], 'Town', 'depends_above', []],
        ];
    }

    /**
     * @param  array<int,mixed>  $builder
     * @param  array<string,string>  $replace
     */
    #[DataProvider('bad')]
    public function test_settings_that_cannot_work_are_refused(array $builder, string $item, string $message, array $replace): void
    {
        $this->assertSame([self::message($item, $message, $replace)], $this->errors($builder));
    }

    /**
     * @return array<string,array{array<string,string>,array<string,string>,string|null}>
     */
    public static function languages(): array
    {
        return [
            'each language names its own choices' => [['en' => 'Germany', 'de' => 'Deutschland'], ['en' => "[Germany]\nBerlin", 'de' => "[Deutschland]\nBerlin"], null],
            'a heading of another language' => [['en' => 'Germany', 'de' => 'Deutschland'], ['en' => "[Germany]\nBerlin", 'de' => "[Germany]\nBerlin"], 'Germany'],
            'the list above in the default language stands in' => [['en' => 'Germany'], ['en' => "[Germany]\nBerlin", 'de' => "[Germany]\nBerlin"], null],
            'an empty one too' => [['en' => 'Germany', 'de' => ' '], ['en' => "[Germany]\nBerlin", 'de' => "[Deutschland]\nBerlin"], 'Deutschland'],
            'a language without options of its own' => [['en' => 'Germany', 'de' => 'Deutschland'], ['en' => "[Germany]\nBerlin", 'de' => ''], null],
            'a blank list above stands aside for the default' => [['en' => 'Germany', 'de' => " \n "], ['en' => "[Germany]\nBerlin", 'de' => "[Germany]\nBerlin"], null],
            'a language after one without options' => [['en' => 'Germany'], ['de' => "[Spain]\nMadrid"], 'Spain'],
        ];
    }

    /**
     * @param  array<string,string>  $above
     * @param  array<string,string>  $options
     */
    #[DataProvider('languages')]
    public function test_headings_are_checked_in_every_language(array $above, array $options, ?string $unknown): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'is_active' => true]);
        $this->app->forgetInstance(ContentLanguages::class);

        $this->assertSame(
            $unknown === null ? [] : [self::message('City', 'heading_unknown', ['heading' => $unknown])],
            $this->errors([self::list_('country', $above), self::list_('city', $options, ['depends_on' => 'country'])]),
        );
    }

    /**
     * @return array<string,array{array<string,mixed>,bool}>
     */
    public static function targets(): array
    {
        return [
            'it fills a list of the module' => [['module' => 'inquiries', 'fields' => ['kind' => 'kind']], true],
            'a multiple one will do' => [['module' => 'inquiries', 'fields' => ['title' => 'kind', 'tags' => 'kind']], true],
            'it fills a text only' => [['module' => 'inquiries', 'fields' => ['title' => 'kind']], false],
            'it fills nothing' => [['module' => 'inquiries', 'fields' => ['kind' => 'other']], false],
            'a field there is not' => [['module' => 'inquiries', 'fields' => ['colour' => 'kind']], false],
            'a module that is gone' => [['module' => 'ghosts', 'fields' => ['kind' => 'kind']], false],
            'no module' => [['module' => '', 'fields' => []], false],
        ];
    }

    /**
     * @param  array<string,mixed>  $target
     */
    #[DataProvider('targets')]
    public function test_the_options_of_a_module_field_need_one_the_list_fills(array $target, bool $fits): void
    {
        $this->assertSame(
            $fits ? [] : [self::message('Kind', 'no_target_options')],
            $this->errors([self::list_('kind', '', ['source' => '@target'])], ['target' => $target]),
        );
    }

    public function test_a_save_that_leaves_the_module_alone_says_nothing_about_it(): void
    {
        $this->assertSame([], $this->errors([self::list_('kind', '', ['source' => '@target'])]));
    }

    public function test_a_module_sent_as_nothing_has_no_options(): void
    {
        $this->assertSame([self::message('Kind', 'no_target_options')], $this->errors([self::list_('kind', '', ['source' => '@target'])], ['target' => null]));
    }

    public function test_records_are_shown_to_visitors_by_those_who_may_view_them(): void
    {
        $builder = [self::list_('city', '', ['source' => 'cities'])];
        $this->actingAs($this->editor(['forms.update', 'cities.create']), 'admin');

        $this->assertSame([self::message('City', 'records_forbidden', ['module' => 'Cities'])], $this->errors($builder));

        $this->actingAs($this->editor(['cities.view']), 'admin');
        $this->assertSame([], $this->errors($builder));
    }
}
