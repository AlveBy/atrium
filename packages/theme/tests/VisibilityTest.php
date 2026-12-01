<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LayoutValidator;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Support\Sites;
use Atrium\Language\FormulaError;
use Atrium\Language\Functions\Functions;
use Atrium\Language\Problem;
use Atrium\Theme\Builder\ConditionField;
use Atrium\Theme\Builder\Visibility;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\Banner;
use Atrium\Theme\Tests\Fixtures\Post;
use Atrium\Theme\Tests\Fixtures\ProbeBlock;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

/**
 * A block's condition: what it may name, what it comes to and what is said
 * about one that cannot be saved.
 */
final class VisibilityTest extends TestCase
{
    private function visibility(): Visibility
    {
        return $this->app->make(Visibility::class);
    }

    private function banner(): Banner
    {
        return new Banner([
            'title' => 'Summer',
            'price' => '150.50',
            'cost_total' => 90,
            'stocked' => 1,
            'starts' => '2026-06-01 00:00:00',
            'tags' => '["new","sale"]',
            'picture' => 'banners/a.png',
            'Language' => 'own',
            'сайт' => 'own',
            'meta_title' => 'Meta',
            'rank' => null,
            'promoted' => 'Y',
        ]);
    }

    private function holds(mixed $source, ?Banner $record = null): bool
    {
        return $this->visibility()->holds($source, $this->visibility()->context($record));
    }

    /**
     * @return array<string,array{string,bool}>
     */
    public static function conditions(): array
    {
        return [
            'the language' => ['language = "en"', true],
            'the language in Russian' => ['Язык = "ru"', false],
            'a text of the record' => ['title = "Summer"', true],
            'another text' => ['title = "Winter"', false],
            'a number of the record' => ['price > 150', true],
            'a field read from its column' => ['cost = 90', true],
            'a flag kept as a number' => ['stocked', true],
            'a flag kept as a letter, on' => ['promoted', true],
            'a date kept with its time' => ['starts = DATE(2026; 6; 1)', true],
            'a list kept as JSON' => ['COUNT(tags) = 2', true],
            'a name of the page, not the record field' => ['LANGUAGE = "en" AND Сайт <> "own"', true],
            'an empty result is not true' => ['IF(price > 1000; TRUE)', false],
            'an empty field' => ['ISBLANK(rank)', true],
        ];
    }

    #[DataProvider('conditions')]
    public function test_a_condition_is_true_or_false_on_a_page(string $source, bool $holds): void
    {
        $this->assertSame($holds, $this->holds($source, $this->banner()));
    }

    public function test_a_flag_kept_as_a_letter_is_off_without_it(): void
    {
        $banner = $this->banner();
        $banner->setAttribute('promoted', null);

        $this->assertTrue($this->holds('NOT(promoted)', $banner));
        $this->assertFalse($this->holds('promoted', $banner));
    }

    public function test_the_site_is_named_by_its_code(): void
    {
        $code = $this->app->make(Sites::class)->current()->code;

        $this->assertTrue($this->holds("site = \"{$code}\""));
        $this->assertTrue($this->holds("Сайт = \"{$code}\""));
        $this->assertFalse($this->holds('site = "another"'));
    }

    public function test_the_language_is_the_one_the_page_is_drawn_in(): void
    {
        $this->app->setLocale('ru');

        $this->assertTrue($this->holds('language = "ru"'));
        $this->assertFalse($this->holds('language = "en"'));
    }

    /**
     * @return array<string,array{array<string,mixed>,string,bool}>
     */
    public static function addresses(): array
    {
        return [
            'a parameter' => [['promo' => '1'], 'PARAM("promo") = "1"', true],
            'in Russian' => [['promo' => '1'], 'ПАРАМЕТР("promo") = "1"', true],
            'another value' => [['promo' => '2'], 'PARAM("promo") = "1"', false],
            'no such parameter' => [[], 'ISBLANK(PARAM("promo"))', true],
            'several values are not one' => [['promo' => ['1']], 'ISBLANK(PARAM("promo"))', true],
            'bytes that are not text' => [['promo' => "\xff"], 'ISBLANK(PARAM("promo"))', true],
        ];
    }

    /**
     * @param  array<string,mixed>  $query
     */
    #[DataProvider('addresses')]
    public function test_a_condition_reads_the_parameters_of_the_address(array $query, string $source, bool $holds): void
    {
        $this->app['request']->query->replace($query);

        $this->assertSame($holds, $this->holds($source));
    }

    public function test_only_a_condition_reads_the_address(): void
    {
        $this->visibility()->context(null);

        $this->assertNull($this->app->make(Functions::class)->find('PARAM'));
        $this->assertNotNull($this->visibility()->context(null)->functions()->find('param'));
    }

    public function test_a_field_is_read_only_when_it_is_named_the_way_its_package_reads_it(): void
    {
        $read = 0;
        Hook::filter(Sources::FIELDS, static function (array $fields, string $model) use (&$read): array {
            return $model !== Banner::class ? $fields : [...$fields, 'rank' => ['filter' => false, 'sort' => false, 'value' => static function (Banner $banner) use (&$read): int {
                $read++;

                return (int) $banner->getAttribute('cost_total') + 1;
            }]];
        });

        $this->assertTrue($this->holds('title = "Summer"', $this->banner()));
        $this->assertSame(0, $read);
        $this->assertTrue($this->holds('rank = 91', $this->banner()));
        $this->assertSame(1, $read);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function unknown(): array
    {
        return [
            'a field a formula cannot read' => ['picture'],
            'a field of SEO' => ['meta_title'],
            'a label' => ['Price_'],
            'no such field' => ['secret'],
        ];
    }

    #[DataProvider('unknown')]
    public function test_a_condition_names_only_what_the_page_offers(string $name): void
    {
        $this->expectException(FormulaError::class);
        $this->expectExceptionMessage("There is no field “{$name}”.");

        $this->holds("ISBLANK({$name})", $this->banner());
    }

    public function test_a_model_that_is_not_a_module_gives_no_fields(): void
    {
        $context = $this->visibility()->context(new Post(['name' => 'News']));

        $this->assertSame(['site', 'language'], array_keys($context->schema()->fields()));
    }

    /**
     * @return array<string,array{mixed,string}>
     */
    public static function broken(): array
    {
        return [
            'not a text' => [['x'], 'The stored formula is damaged at “visible_if”.'],
            'cannot be read' => ['price >', 'Line 1, column 8: The formula ends too early.'],
            'a number' => ['1 + 1', 'Line 1, column 3: A condition must be yes or no, found: number.'],
            'a text' => ['"yes"', 'Line 1, column 1: A condition must be yes or no, found: text.'],
            'fails while running' => ['1 / 0 = 1', 'Line 1, column 3: Division by zero.'],
        ];
    }

    #[DataProvider('broken')]
    public function test_a_condition_that_comes_to_nothing_clear_says_why(mixed $source, string $message): void
    {
        $this->expectException(FormulaError::class);
        $this->expectExceptionMessage($message);

        $this->holds($source);
    }

    /**
     * @return array<string,array{mixed,bool}>
     */
    public static function settings(): array
    {
        return [
            'no setting' => [null, false],
            'empty' => ['', false],
            'only spaces' => [" \n ", false],
            'a formula' => ['TRUE', true],
            'not a text' => [5, true],
            'an empty list' => [[], true],
        ];
    }

    #[DataProvider('settings')]
    public function test_a_block_has_a_condition_when_something_is_written(mixed $source, bool $set): void
    {
        $this->assertSame($set, Visibility::isSet($source));
    }

    /**
     * @param  array<int,Problem>  $problems
     * @return array<array-key,string>
     */
    private static function codes(array $problems): array
    {
        return array_map(static fn (Problem $problem): string => $problem->code, $problems);
    }

    /**
     * @return array<string,array{string,bool,array<int,string>}>
     */
    public static function checked(): array
    {
        return [
            'a good one' => ['price > 1 AND language = "en"', true, []],
            'the address' => ['PARAM("a") = "1"', true, []],
            'cannot be read' => ['(', true, ['syntax.unexpected_end']],
            'an unknown field' => ['secret = 1', true, ['check.unknown_field']],
            'everything that is wrong' => ['secret = 1 AND hidden = 2', true, ['check.unknown_field', 'check.unknown_field']],
            'not yes or no' => ['price + 1', true, ['check.condition']],
            'the problems of a check, and no more' => ['secret & title', true, ['check.unknown_field']],
            'a new record: its fields are not known yet' => ['secret = 1', false, []],
            'a new record: the result is still looked at' => ['secret & "x"', false, ['check.condition']],
            'a new record: other problems stay' => ['secret = 1 AND NOPE()', false, ['check.unknown_function']],
        ];
    }

    /**
     * @param  array<int,string>  $codes
     */
    #[DataProvider('checked')]
    public function test_a_condition_is_checked_before_it_is_saved(string $source, bool $saved, array $codes): void
    {
        $this->assertSame($codes, self::codes($this->visibility()->problems($source, $saved ? $this->banner() : null)));
    }

    public function test_a_wrong_result_is_told_with_its_place_and_type(): void
    {
        [$problem] = $this->visibility()->problems("\n  price + 1", $this->banner());

        $this->assertSame('Line 2, column 9: A condition must be yes or no, found: number.', $problem->message('en'));
    }

    public function test_every_block_has_the_field_of_its_condition_folded_away(): void
    {
        $fields = array_values(array_filter(
            $this->app->make(BlockTypes::class)->fields(),
            static fn (Field $field): bool => $field->getName() === Visibility::SETTING,
        ));

        $this->assertCount(1, $fields);
        $this->assertInstanceOf(ConditionField::class, $fields[0]);
        $props = $fields[0]->toArray();
        $this->assertSame('Show only when', $props['label']);
        $this->assertStringStartsWith('A formula that comes to yes or no', $props['hint']);
        $this->assertSame(2, $props['rows']);
        $this->assertSame('Visibility', $props['attributes']['group']);
    }

    /**
     * @param  array<array-key,mixed>  $settings
     */
    private function problem(array $settings, ?Banner $record): ?string
    {
        Hook::register(BlockTypes::REGISTRY, 'probe', new ProbeBlock);

        return $this->app->make(LayoutValidator::class)->problem(['version' => 1, 'sections' => [['id' => 's1', 'columns' => [['id' => 'c1', 'blocks' => [
            ['id' => 'b1', 'type' => 'probe', 'settings' => $settings],
        ]]]]]], record: $record);
    }

    public function test_a_tree_is_saved_only_with_conditions_that_can_be_worked_out(): void
    {
        $banner = $this->banner();

        $this->assertNull($this->problem([], $banner));
        $this->assertNull($this->problem(['visible_if' => ''], $banner));
        $this->assertNull($this->problem(['visible_if' => 'price > 1'], $banner));
        $this->assertSame(
            'Section 1, column 1, block 1 (Probe): Show only when: Line 1, column 8: The formula ends too early.',
            $this->problem(['visible_if' => 'price >'], $banner),
        );
        $this->assertSame(
            'Section 1, column 1, block 1 (Probe): Show only when: Line 1, column 1: There is no field “secret”.',
            $this->problem(['visible_if' => 'secret'], $banner),
        );
        $this->assertNull($this->problem(['visible_if' => 'secret'], null));
        $this->assertStringContainsString('must be a string', (string) $this->problem(['visible_if' => ['x']], $banner));
    }

    public function test_the_field_checks_a_value_given_with_no_context(): void
    {
        $check = static fn (string $value): array => Validator::make(
            ['visible_if' => $value],
            ['visible_if' => ConditionField::make('visible_if')->label('When')->getValidationRules()],
        )->errors()->all();

        $this->assertSame([], $check('price > 1'));
        $this->assertSame(['When: Line 1, column 1: A condition must be yes or no, found: text.'], $check('"x"'));
    }

    public function test_an_error_while_reading_a_field_is_not_hidden_as_a_formula_error(): void
    {
        Hook::filter(Sources::FIELDS, static fn (array $fields): array => [...$fields, 'rank' => ['value' => static fn (): never => throw new RuntimeException('no rank')]]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('no rank');

        $this->holds('rank = 1', $this->banner());
    }
}
