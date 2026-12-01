<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LayoutValidator;
use Atrium\Admin\Models\AdminUser;
use Atrium\Language\Browser;
use Atrium\Language\Values\Date;
use Atrium\Theme\Builder\Calculator;
use Atrium\Theme\Builder\LayoutRenderer;
use Brick\Math\BigDecimal;
use Closure;
use Illuminate\Routing\Route;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Exceptions;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * The calculator block: what its settings describe, what is refused when the
 * page is published, what the server draws, and that the page's script writes
 * the same.
 */
final class CalculatorTest extends TestCase
{
    private const FORMAT = ['decimal' => ',', 'group' => ' ', 'date' => 'd.m.Y', 'yes' => 'Yes', 'no' => 'No'];

    private function type(): BlockType
    {
        $type = $this->app->make(BlockTypes::class)->get('calculator');
        $this->assertNotNull($type);

        return $type;
    }

    /**
     * A price, a quantity, a choice of delivery, and what they come to.
     *
     * @return array<string,mixed>
     */
    private static function order(): array
    {
        return [
            'input1_name' => 'price',
            'input1_label' => 'Price',
            'input1_default' => '1250,5',
            'input2_name' => 'qty',
            'input2_default' => '2',
            'input2_min' => '1',
            'input2_max' => '100',
            'input3_name' => 'delivery',
            'input3_label' => 'Delivery',
            'input3_type' => 'choice',
            'input3_options' => "Courier = 10\nPick up = 0",
            'result1_label' => 'Total',
            'result1_formula' => 'price * qty + delivery',
            'result1_suffix' => 'EUR',
        ];
    }

    /**
     * @param  array<array-key,mixed>  $settings  of the published page: translatable ones by language
     */
    private function draw(array $settings): string
    {
        $page = [['id' => 's1', 'columns' => [['id' => 'c1', 'blocks' => [['id' => 'b1', 'type' => 'calculator', 'settings' => $settings]]]]]];

        return $this->app->make(LayoutRenderer::class)->render($page)->toHtml();
    }

    /**
     * The settings as the tree stores them.
     *
     * @param  array<string,mixed>  $settings
     * @return array<string,mixed>
     */
    private static function stored(array $settings): array
    {
        foreach (Calculator::translatable() as $name) {
            if (isset($settings[$name]) && ! is_array($settings[$name])) {
                $settings[$name] = ['en' => $settings[$name]];
            }
        }

        return $settings;
    }

    private function preview(): void
    {
        $route = (new Route('POST', 'preview', []))->name('admin.pages.builder.preview');
        $this->app['request']->setRouteResolver(static fn (): Route => $route);
    }

    /**
     * @param  array<string,mixed>  $settings
     * @return array<int,string>
     */
    private function problems(array $settings): array
    {
        return array_map(static fn (Closure $problem): string => $problem('en'), Calculator::of($settings)->problems);
    }

    public function test_the_settings_are_six_inputs_and_four_results_each_folded_under_its_name(): void
    {
        $fields = [];

        foreach ($this->type()->fields() as $field) {
            $fields[$field->getName()] = $field->toArray();
        }

        $expected = [];

        foreach (range(1, 6) as $number) {
            foreach (['name' => 'text', 'label' => 'text', 'type' => 'select', 'default' => 'text', 'min' => 'text', 'max' => 'text', 'options' => 'textarea'] as $name => $type) {
                $expected["input{$number}_{$name}"] = [$type, "Input {$number}"];
            }
        }

        foreach (range(1, 4) as $number) {
            foreach (['label' => 'text', 'formula' => 'textarea', 'suffix' => 'text', 'decimals' => 'number'] as $name => $type) {
                $expected["result{$number}_{$name}"] = [$type, "Result {$number}"];
            }
        }

        $this->assertSame($expected, array_map(static fn (array $field): array => [$field['type'], $field['attributes']['group']], $fields));
        $this->assertSame(['number' => 'Number', 'choice' => 'Choice from a list'], array_column($fields['input1_type']['options'], 'label', 'value'));
        $this->assertSame('Name in formulas', $fields['input2_name']['label']);
        $this->assertSame('Formula', $fields['result4_formula']['label']);

        // Nothing is filled in beforehand: a group says how many of its settings the editor set.
        foreach ($fields as $name => $field) {
            $this->assertContains($field['default'], [null, ''], $name);
            $this->assertFalse($field['required'], $name);
        }

        $this->assertSame([0.0, 20.0], [$fields['result1_decimals']['min'], $fields['result1_decimals']['max']]);
        $translatable = [];

        foreach (range(1, 6) as $number) {
            array_push($translatable, "input{$number}_label", "input{$number}_options");
        }

        foreach (range(1, 4) as $number) {
            array_push($translatable, "result{$number}_label", "result{$number}_suffix");
        }

        $this->assertSame($translatable, $this->type()->translatable());
    }

    public function test_every_setting_has_a_length_and_a_text_box_its_height(): void
    {
        $sizes = [];

        foreach ($this->type()->fields() as $field) {
            $props = $field->toArray();
            $sizes[preg_replace('/^(input|result)\d_/', '$1 ', $field->getName())][] = [$props['maxLength'] ?? null, $props['rows'] ?? null];
        }

        $this->assertEquals([
            'input name' => array_fill(0, 6, [64, null]),
            'input label' => array_fill(0, 6, [255, null]),
            'input type' => array_fill(0, 6, [null, null]),
            'input default' => array_fill(0, 6, [62, null]),
            'input min' => array_fill(0, 6, [62, null]),
            'input max' => array_fill(0, 6, [62, null]),
            'input options' => array_fill(0, 6, [4000, 4]),
            'result label' => array_fill(0, 4, [255, null]),
            'result formula' => array_fill(0, 4, [2000, 2]),
            'result suffix' => array_fill(0, 4, [32, null]),
            'result decimals' => array_fill(0, 4, [null, null]),
        ], $sizes);
    }

    public function test_there_is_no_input_or_result_under_another_number(): void
    {
        $calculator = Calculator::of([
            'input0_name' => 'a', 'input0_label' => 'A', 'input7_name' => 'b',
            'result0_formula' => '1', 'result0_label' => 'A', 'result5_formula' => '2',
        ]);

        $this->assertSame([[], [], []], [$calculator->inputs, $calculator->results, $calculator->problems]);
    }

    public function test_the_inputs_after_one_with_a_taken_name_are_read(): void
    {
        $calculator = Calculator::of(['input1_name' => 'a', 'input2_name' => 'A', 'input3_name' => 'b']);

        $this->assertSame([1, 3], array_column($calculator->inputs, 'number'));
        $this->assertCount(1, $calculator->problems);
    }

    public function test_the_lines_of_a_choice_are_read_without_the_space_around_them(): void
    {
        $calculator = Calculator::of([
            'input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => "  Red \r\n \t \r\n\tGreen ",
            'input2_name' => 'b', 'input2_type' => 'choice', 'input2_options' => 'Dozen=12',
        ]);

        $this->assertSame([['label' => 'Red', 'value' => 'Red'], ['label' => 'Green', 'value' => 'Green']], $calculator->inputs[0]['options']);
        $this->assertSame([['label' => 'Dozen', 'value' => '12']], $calculator->inputs[1]['options']);
    }

    public function test_a_choice_takes_as_many_options_as_it_may(): void
    {
        $calculator = Calculator::of(['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => implode("\n", range(1, Calculator::OPTIONS))]);

        $this->assertSame([], $calculator->problems);
        $this->assertCount(50, $calculator->inputs[0]['options'] ?? []);
    }

    public function test_the_settings_describe_inputs_and_results(): void
    {
        $calculator = Calculator::of(self::order() + ['input6_name' => ' Colour ', 'input6_type' => 'choice', 'input6_options' => "Red\n\n  Deep blue = blue \r\n= 7"]);

        $this->assertSame([], $calculator->problems);
        $this->assertSame([
            ['number' => 1, 'key' => '#1', 'name' => 'price', 'label' => 'Price', 'type' => 'number', 'value' => '1250.5', 'min' => null, 'max' => null, 'options' => null],
            ['number' => 2, 'key' => '#2', 'name' => 'qty', 'label' => 'qty', 'type' => 'number', 'value' => '2', 'min' => '1', 'max' => '100', 'options' => null],
            ['number' => 3, 'key' => '#3', 'name' => 'delivery', 'label' => 'Delivery', 'type' => 'number', 'value' => '10', 'min' => null, 'max' => null, 'options' => [['label' => 'Courier', 'value' => '10'], ['label' => 'Pick up', 'value' => '0']]],
            // One value that is no number makes them all texts.
            ['number' => 6, 'key' => '#6', 'name' => 'Colour', 'label' => 'Colour', 'type' => 'text', 'value' => 'Red', 'min' => null, 'max' => null, 'options' => [['label' => 'Red', 'value' => 'Red'], ['label' => 'Deep blue', 'value' => 'blue'], ['label' => '7', 'value' => '7']]],
        ], $calculator->inputs);

        $this->assertCount(1, $calculator->results);
        $result = $calculator->results[0];
        $this->assertSame(['Total', 'EUR', 2], [$result['label'], $result['suffix'], $result['decimals']]);
        $this->assertSame('2511', (string) $calculator->answer($result, now()));
        $this->assertSame('operation', $result['program']['node']);
    }

    public function test_numbers_of_a_choice_are_written_with_a_point_and_a_limit_may_be_met_exactly(): void
    {
        $calculator = Calculator::of([
            'input1_name' => 'size', 'input1_type' => 'choice', 'input1_options' => 'Half = 0,5',
            'input2_name' => 'n', 'input2_default' => '5', 'input2_min' => '5', 'input2_max' => '5',
            'input3_name' => 'low', 'input3_min' => '-3',
            'input4_name' => 'high', 'input4_max' => '3',
        ]);

        $this->assertSame([], $calculator->problems);
        $this->assertSame(['0.5', '5', '', ''], array_column($calculator->inputs, 'value'));
        $this->assertSame([['label' => 'Half', 'value' => '0.5']], $calculator->inputs[0]['options']);
        $this->assertSame([null, '5', '-3', null], array_column($calculator->inputs, 'min'));
        $this->assertSame([null, '5', null, '3'], array_column($calculator->inputs, 'max'));
    }

    /**
     * @return iterable<string,array{array<string,mixed>,string}>
     */
    public static function wrong(): iterable
    {
        yield 'a label without a name' => [['input2_label' => 'Price'], 'Input 2: give it a name for the formulas.'];
        yield 'a starting value without a name' => [['input1_default' => '1'], 'Input 1: give it a name for the formulas.'];
        yield 'a limit without a name' => [['input1_min' => '1'], 'Input 1: give it a name for the formulas.'];
        yield 'a largest value without a name' => [['input1_max' => '1'], 'Input 1: give it a name for the formulas.'];
        yield 'options without a name' => [['input6_options' => 'a'], 'Input 6: give it a name for the formulas.'];

        $name = 'Input 1: write the name as words of letters, digits and _, not starting with a digit.';

        foreach (['a digit first' => '1st', 'a word of the language' => 'TRUE', 'a field of a record' => 'a.b', 'brackets' => '[price]', 'a sum' => 'a+b', 'a call' => 'SUM()'] as $case => $written) {
            yield "a name: {$case}" => [['input1_name' => $written], $name];
        }

        yield 'a name taken' => [['input1_name' => 'My  price', 'input2_name' => 'my price'], 'Input 2: another input already has this name.'];
        yield 'a starting value' => [['input1_name' => 'a', 'input1_default' => '1e5'], 'Input 1: the starting value is not a number.'];
        yield 'a smallest value' => [['input1_name' => 'a', 'input1_min' => 'one'], 'Input 1: the smallest value is not a number.'];
        yield 'a largest value' => [['input1_name' => 'a', 'input1_max' => '1 000'], 'Input 1: the largest value is not a number.'];
        yield 'a number too long' => [['input1_name' => 'a', 'input1_default' => str_repeat('1', 41)], 'Input 1: the starting value is not a number.'];
        yield 'too many decimals' => [['input1_name' => 'a', 'input1_default' => '0.'.str_repeat('1', 21)], 'Input 1: the starting value is not a number.'];
        yield 'limits crossed' => [['input1_name' => 'a', 'input1_min' => '2', 'input1_max' => '1.5'], 'Input 1: the smallest value is larger than the largest.'];
        yield 'under the limit' => [['input1_name' => 'a', 'input1_default' => '1', 'input1_min' => '2'], 'Input 1: the starting value is outside the limits.'];
        yield 'over the limit' => [['input1_name' => 'a', 'input1_default' => '3', 'input1_max' => '2'], 'Input 1: the starting value is outside the limits.'];
        yield 'a choice with nothing' => [['input1_name' => 'a', 'input1_type' => 'choice'], 'Input 1: write at least one option.'];
        yield 'an option with no value' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => "One = 1\nTwo ="], 'Input 1: every option needs a value after the = sign.'];
        yield 'too many options' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => implode("\n", range(1, 51))], 'Input 1: no more than 50 options.'];
        yield 'one value twice' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => "A = 1,5\nB = 1.5"], 'Input 1: two options have the same value.'];
        yield 'a result without a formula' => [['result1_label' => 'Total'], 'Result 1: write its formula.'];
        yield 'a unit without a formula' => [['result4_suffix' => 'kg'], 'Result 4: write its formula.'];
        yield 'a formula that breaks off' => [['result1_formula' => '1 +'], 'Result 1: Line 1, column 4:'];
        yield 'a name no input has' => [['result2_formula' => 'missing * 2'], 'Result 2: Line 1, column 1:'];
        yield 'a function of the application' => [['result1_formula' => 'PARAM("a")'], 'Result 1: Line 1, column 1:'];
        yield 'a name of an input that is refused' => [['input1_name' => 'a', 'input1_default' => 'x', 'result1_formula' => 'a'], 'Input 1: the starting value is not a number.'];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('wrong')]
    public function test_what_cannot_be_used_is_told_and_left_out(array $settings, string $message): void
    {
        $problems = $this->problems($settings);

        $this->assertNotSame([], $problems);
        $this->assertStringStartsWith($message, $problems[0]);
    }

    public function test_a_refused_input_takes_no_name_and_a_result_that_needs_it_is_left_out(): void
    {
        $calculator = Calculator::of(['input1_name' => 'a', 'input1_default' => 'x', 'input2_name' => 'a', 'input2_default' => '4', 'result1_formula' => 'a', 'result2_formula' => 'b']);

        $this->assertSame([2], array_column($calculator->inputs, 'number'));
        $this->assertCount(1, $calculator->results);
        $this->assertCount(2, $calculator->problems);
        $this->assertSame('4', (string) $calculator->answer($calculator->results[0], now()));
    }

    public function test_a_name_may_be_several_words(): void
    {
        $calculator = Calculator::of(['input1_name' => 'Цена  за штуку', 'input1_default' => '3', 'result1_formula' => 'цена за штуку * 2']);

        $this->assertSame([], $calculator->problems);
        $this->assertSame('6', (string) $calculator->answer($calculator->results[0], now()));
    }

    public function test_the_kind_alone_makes_no_input_and_settings_of_other_shapes_are_empty(): void
    {
        $calculator = Calculator::of(['input1_type' => 'choice', 'input2_name' => ['a'], 'result1_formula' => 5, 'result2_decimals' => 3]);

        $this->assertSame([[], [], []], [$calculator->inputs, $calculator->results, $calculator->problems]);
    }

    public function test_a_problem_is_told_in_the_language_asked_for(): void
    {
        $problems = Calculator::of(['input1_label' => 'x', 'result1_formula' => '('])->problems;

        $this->assertSame('Поле 1: дайте ему имя для формул.', $problems[0]('ru'));
        $this->assertStringStartsWith('Результат 1: Строка 1', $problems[1]('ru'));
    }

    /**
     * @return array<string,array{mixed,int}>
     */
    public static function decimals(): array
    {
        return ['none' => [null, 2], 'empty' => ['', 2], 'a word' => ['two', 2], 'none after the point' => [0, 0], 'as a text' => ['4', 4], 'under' => [-1, 0], 'over' => [25, 20], 'the most' => [20, 20]];
    }

    #[DataProvider('decimals')]
    public function test_a_result_has_the_decimal_places_it_names_or_two(mixed $written, int $decimals): void
    {
        $this->assertSame($decimals, Calculator::of(['result1_formula' => '1', 'result1_decimals' => $written])->results[0]['decimals']);
    }

    /**
     * @return iterable<string,array{mixed,array<string,mixed>,int,string,string}> the value, what the script has of it, the places, the unit and the text
     */
    public static function shown(): iterable
    {
        $number = static fn (string $value, int $decimals, string $suffix, string $text): array => [BigDecimal::of($value), ['type' => 'number', 'value' => $value], $decimals, $suffix, $text];

        yield 'grouped, rounded, with a unit' => $number('1234567.895', 2, '€', "1 234 567,9\u{A0}€");
        yield 'below zero' => $number('-1234.5', 2, '', '-1 234,5');
        yield 'three digits' => $number('-123', 0, '', '-123');
        yield 'no places' => $number('2.5', 0, '', '3');
        yield 'nothing after the point' => $number('7.000', 2, '', '7');
        yield 'too small to see' => $number('-0.004', 2, '', '0');
        yield 'places kept' => $number('0.125', 20, '', '0,125');
        yield 'a date' => [Date::parse('2026-03-07'), ['type' => 'date', 'value' => '2026-03-07'], 2, '', '07.03.2026'];
        yield 'yes' => [true, ['type' => 'boolean', 'value' => true], 2, '', 'Yes'];
        yield 'no' => [false, ['type' => 'boolean', 'value' => false], 2, '', 'No'];
        yield 'a text' => ['a $& b', ['type' => 'text', 'value' => 'a $& b'], 2, 'x', "a \$& b\u{A0}x"];
        yield 'an empty text' => ['', ['type' => 'text', 'value' => ''], 2, 'x', '—'];
        yield 'nothing' => [null, ['type' => 'empty', 'value' => null], 2, 'x', '—'];
    }

    /**
     * @param  array<string,mixed>  $found
     */
    #[DataProvider('shown')]
    public function test_a_value_is_written_for_the_visitor(mixed $value, array $found, int $decimals, string $suffix, string $text): void
    {
        $this->assertSame($text, Calculator::show($value, self::FORMAT, $decimals, $suffix));
    }

    public function test_the_script_writes_a_value_as_the_server_does(): void
    {
        $cases = array_values(iterator_to_array(self::shown()));
        $cases[] = [null, ['problem' => 'value.empty_field'], 2, 'x', '—'];

        $written = $this->node(
            'input.cases.map(([found, decimals, suffix]) => AtriumCalculator.show(found, { decimals, suffix }, input.format))',
            ['format' => self::FORMAT, 'cases' => array_map(static fn (array $case): array => [$case[1], $case[2], $case[3]], $cases)],
        );

        $this->assertSame(array_column($cases, 4), $written);
    }

    public function test_the_script_reads_a_typed_number_the_way_the_language_writes_it(): void
    {
        $comma = ['decimal' => ',', 'group' => "\u{A0}"];
        $point = ['decimal' => '.', 'group' => ','];
        $dot = ['decimal' => ',', 'group' => '.'];
        $none = ['min' => null, 'max' => null];
        $limits = ['min' => '-1', 'max' => '10'];
        $cases = [
            [' 1 234,5 ', $none, $comma, '1234.5'],
            ["1\u{A0}234", $none, $comma, '1234'],
            ['1.5', $none, $comma, '1.5'],
            [',5', $none, $comma, '0.5'],
            ['-,5', $none, $comma, '-0.5'],
            ['5,', $none, $comma, '5'],
            ['', $none, $comma, ''],
            ['   ', $limits, $comma, ''],
            ['1,000', $none, $point, '1000'],
            ['-1,234,567.8', $none, $point, '-1234567.8'],
            ['1,00', $none, $point, '?'],
            ['1000,000', $none, $point, '?'],
            ['1.000', $none, $dot, '1000'],
            ['1.5', $none, $dot, '1.5'],
            ['1.000,25', $none, $dot, '1000.25'],
            ['ten', $none, $point, '?'],
            ['1e5', $none, $point, '?'],
            ['1,5,5', $none, $comma, '?'],
            ['-1', $limits, $point, '-1'],
            ['10', $limits, $point, '10'],
            ['-1.5', $limits, $point, '?'],
            ['11', $limits, $point, '?'],
        ];

        $read = $this->node('input.map(([typed, limits, format]) => AtriumCalculator.number(typed, limits, format))', $cases);

        $this->assertSame(array_column($cases, 3), $read);
    }

    public function test_the_format_is_that_of_the_current_language(): void
    {
        $this->assertSame(['decimal' => '.', 'group' => ',', 'date' => 'm/d/Y', 'yes' => 'Yes', 'no' => 'No'], Calculator::format());

        $this->app->setLocale('de');

        $this->assertSame(['decimal' => ',', 'group' => '.', 'date' => 'd.m.Y', 'yes' => 'Ja', 'no' => 'Nein'], Calculator::format());
    }

    public function test_a_page_has_the_fields_the_starting_results_and_the_scripts(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');
        Exceptions::fake();

        $html = $this->draw(self::stored(self::order() + ['result2_formula' => 'TODAY()', 'result2_suffix' => 'дн.', 'input4_name' => 'free']));

        $this->assertStringContainsString('<label for="calculator-b1-1">Price</label>', $html);
        $this->assertMatchesRegularExpression('/<input id="calculator-b1-1" type="text" inputmode="decimal" autocomplete="off" value="1250\.5" data-calculator-input="#1" aria-describedby="calculator-b1-1-hint">/', $html);
        // The limits are said under the field that has them; a hint without any waits hidden.
        $this->assertMatchesRegularExpression('/id="calculator-b1-1-hint" class="b-calculator-hint"\s+hidden\s*>Enter a number\./', $html);
        $this->assertMatchesRegularExpression('/id="calculator-b1-2-hint" class="b-calculator-hint"\s+data-limited\s*>A number from 1 to 100\./', $html);
        $this->assertMatchesRegularExpression('/<option value="10" selected>Courier<\/option>\s*<option value="0"\s*>Pick up<\/option>/', $html);
        $this->assertStringContainsString('<dt>Total</dt>', $html);
        $this->assertStringContainsString("<output data-calculator-result=\"0\">2,511\u{A0}EUR</output>", $html);
        $this->assertStringContainsString('<dt>Result</dt>', $html);
        $this->assertStringContainsString("<output data-calculator-result=\"1\">12/01/2026\u{A0}дн.</output>", $html);
        // The letters of every language reach the script as they are.
        $this->assertStringContainsString('&quot;дн.&quot;', $html);
        $this->assertStringNotContainsString('b-calculator-problem', preg_replace('/<(style|script)>.*?<\/\1>/s', '', $html) ?? '');
        $this->assertStringContainsString((string) file_get_contents(__DIR__.'/../resources/css/builder/calculator.css'), $html);

        $language = (string) file_get_contents(Browser::script());
        $own = (string) file_get_contents(__DIR__.'/../resources/js/builder/calculator.js');
        $this->assertStringContainsString("<script>{$language}</script>", $html);
        $this->assertStringContainsString("<script>{$own}</script>", $html);
        $this->assertLessThan(strpos($html, $own), strpos($html, $language));
        // A page puts a script between its tags as it is.
        $this->assertStringNotContainsStringIgnoringCase('</script', $language.$own);

        $this->assertSame(1, preg_match('/data-atrium-calculator="([^"]*)"/', $html, $found));
        $config = json_decode(html_entity_decode($found[1], ENT_QUOTES), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame([
            '#1' => ['type' => 'number', 'min' => null, 'max' => null],
            '#2' => ['type' => 'number', 'min' => '1', 'max' => '100'],
            '#3' => ['type' => 'number', 'min' => null, 'max' => null],
            '#4' => ['type' => 'number', 'min' => null, 'max' => null],
        ], $config['inputs']);
        $this->assertSame([['decimals' => 2, 'suffix' => 'EUR'], ['decimals' => 2, 'suffix' => 'дн.']], array_map(static fn (array $result): array => ['decimals' => $result['decimals'], 'suffix' => $result['suffix']], $config['results']));
        $this->assertSame(['node' => 'call', 'function' => 'TODAY', 'arguments' => []], $config['results'][1]['program']);
        $this->assertSame(Calculator::format(), $config['format']);
        $this->assertSame('2026-12-01', $config['today']);
        Exceptions::assertNothingReported();
    }

    /** @return iterable<string,array{string,?string,?string,string}> */
    public static function limits(): iterable
    {
        yield 'from' => ['de', '1,5', null, 'Eine Zahl nicht kleiner als 1,5.'];
        yield 'to' => ['de', null, '2.5', 'Eine Zahl nicht größer als 2,5.'];
        yield 'between' => ['en', '1,5', '2', 'A number from 1.5 to 2.'];
    }

    #[DataProvider('limits')]
    public function test_limits_and_starting_values_are_written_as_the_language_writes_numbers(string $language, ?string $min, ?string $max, string $hint): void
    {
        $this->app->setLocale($language);

        $html = $this->draw(['input1_name' => 'a', 'input1_default' => '1.75', 'input1_min' => $min, 'input1_max' => $max, 'result1_formula' => 'a']);

        $this->assertStringContainsString($hint, $html);
        $this->assertStringContainsString($language === 'de' ? 'value="1,75"' : 'value="1.75"', $html);
    }

    public function test_a_calculator_without_inputs_shows_its_results(): void
    {
        $html = $this->draw(['result1_formula' => '2 + 2']);

        $this->assertStringContainsString('<output data-calculator-result="0">4</output>', $html);
        $this->assertStringNotContainsString('class="b-calculator-inputs"', $html);
        $this->assertStringContainsString('&quot;inputs&quot;:{}', $html);
    }

    public function test_what_an_editor_writes_is_text_on_the_page(): void
    {
        $bad = '"><script>alert(1)</script>';
        $html = $this->draw(self::stored([
            'input1_name' => 'a', 'input1_label' => $bad, 'input1_type' => 'choice', 'input1_options' => "{$bad} = {$bad}",
            'result1_label' => $bad, 'result1_formula' => 'a & "</script>"', 'result1_suffix' => $bad,
        ]));

        $this->assertStringNotContainsString('<script>alert', $html);
        // The two scripts of the block and no other.
        $this->assertSame(2, substr_count($html, '<script>'));
        $this->assertSame(2, substr_count($html, '</script>'));
        $this->assertStringContainsString('&lt;script&gt;alert(1)', $html);
    }

    public function test_a_visitor_is_told_nothing_about_what_is_wrong(): void
    {
        Exceptions::fake();

        $html = $this->draw(self::stored(['input1_name' => '1a', 'input2_name' => 'n', 'result1_formula' => '1 +', 'result2_formula' => '1 / n']));

        $this->assertStringContainsString('<output data-calculator-result="0">—</output>', $html);
        $this->assertStringNotContainsString('⚠', preg_replace('/<(style|script)>.*?<\/\1>/s', '', $html) ?? '');
        $this->assertStringNotContainsString('Result 1:', $html);
        $this->assertStringNotContainsString('calculator-b1-1', $html);
        Exceptions::assertNothingReported();
    }

    public function test_a_calculator_with_no_result_is_not_on_the_page(): void
    {
        $html = $this->draw(['input1_name' => 'a', 'result1_formula' => '(']);

        $this->assertStringNotContainsString('b-calculator', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    public function test_the_preview_says_what_is_wrong_in_the_language_of_the_panel(): void
    {
        $this->actingAs(AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'locale' => 'pt_BR', 'active' => true]), 'admin');
        $this->preview();

        $html = $this->draw(['input1_name' => 'a', 'input2_name' => '2b', 'result1_formula' => '1 / a']);

        $this->assertStringContainsString('<div class="b-calculator-problems" lang="pt-BR">', $html);
        $this->assertStringContainsString(__('atrium-theme::builder.calculator.broken', [], 'pt_BR'), $html);
        $this->assertStringContainsString('Campo 2: escreva o nome', $html);
        // A formula that stops says why beside its result; the page itself stays in its language.
        $this->assertStringContainsString('<output data-calculator-result="0">—</output>', $html);
        $this->assertMatchesRegularExpression('/<small class="b-calculator-problem" lang="pt-BR"><span aria-hidden="true">⚠<\/span> Linha 1/u', $html);
        $this->assertStringContainsString('Enter a number.', $html);
    }

    public function test_the_preview_shows_a_calculator_that_has_nothing_but_errors(): void
    {
        $this->preview();

        $html = $this->draw(['result1_formula' => '(']);

        $this->assertStringContainsString('b-calculator-problems', $html);
        $this->assertStringContainsString('Result 1: Line 1, column 2', $html);
        $this->assertStringNotContainsString('<dl', $html);
        $this->assertStringNotContainsString('class="b-calculator-inputs"', $html);
    }

    public function test_the_preview_of_a_sound_calculator_has_no_complaints(): void
    {
        $this->preview();

        $html = $this->draw(self::stored(self::order()));

        $this->assertStringNotContainsString('class="b-calculator-problems"', $html);
        $this->assertStringNotContainsString('class="b-calculator-problem"', $html);
        $this->assertStringContainsString("2,511\u{A0}EUR", $html);
    }

    public function test_the_words_of_the_visitor_s_language_are_used(): void
    {
        config()->set('atrium.content_locales', ['en', 'de']);
        $this->app->setLocale('de');

        $html = $this->draw(['input1_name' => 'a', 'input1_label' => ['en' => 'Price', 'de' => 'Preis'], 'result1_label' => ['en' => 'Total'], 'result1_formula' => '1 = 1']);

        $this->assertStringContainsString('>Preis</label>', $html);
        $this->assertStringContainsString('<dt>Total</dt>', $html);
        $this->assertStringContainsString('<output data-calculator-result="0">Ja</output>', $html);
    }

    /**
     * @param  array<string,mixed>  $settings  as stored
     */
    private function publishing(array $settings, bool $complete = true): ?string
    {
        $block = ['id' => 'b1', 'type' => 'calculator', 'settings' => $settings, 'screens' => []];
        $layout = ['version' => 1, 'sections' => [['id' => 's1', 'settings' => [], 'screens' => [], 'columns' => [['id' => 'c1', 'settings' => [], 'screens' => [], 'blocks' => [$block]]]]]];

        return $this->app->make(LayoutValidator::class)->problem($layout, null, $complete);
    }

    public function test_a_sound_calculator_is_published(): void
    {
        config()->set('atrium.content_locales', ['en', 'de']);
        $settings = self::stored(self::order() + [
            'input4_name' => 'colour', 'input4_type' => 'choice',
            'input5_name' => 'size', 'input5_type' => 'choice',
            'input6_name' => 'blank', 'input6_type' => 'choice',
        ]);
        // Other words, the same values; a language left empty takes the main one.
        $settings['input3_options']['de'] = "Kurier = 10\nAbholung = 0";
        $settings['input4_options'] = ['en' => 'Red = red', 'de' => ''];
        $settings['input5_options'] = ['en' => "S = 1,5\nM = 2", 'de' => "Klein = 1.5\nMittel = 2"];
        $settings['input6_options'] = ['en' => 'A = a', 'de' => " \n "];

        $this->assertNull($this->publishing($settings));
    }

    /**
     * @return array<string,array{array<string,mixed>,string}>
     */
    public static function unpublished(): array
    {
        return [
            'an input' => [['input1_name' => '2a'], 'Input 1: write the name'],
            'a formula' => [self::stored(['result1_formula' => '1 +']), 'Result 1: Line 1, column 4'],
            'no result' => [['input1_name' => 'a'], 'Add at least one result'],
            'nothing at all' => [[], 'Add at least one result'],
            'a choice written only in another language' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => ['de' => 'x'], 'result1_formula' => 'a'], 'Input 1: write at least one option.'],
            'other values in a language' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => ['en' => "A = 1\nB = 2", 'de' => "A = 2\nB = 1"], 'result1_formula' => 'a'], 'Input 1: the options in “de” must give the same values'],
            'a value missing in a language' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => ['en' => 'A = x', 'de' => 'A ='], 'result1_formula' => 'a'], 'Input 1: the options in “de” must give the same values'],
            'in a language after an empty one' => [['input1_name' => 'a', 'input1_type' => 'choice', 'input1_options' => ['de' => '', 'en' => 'A = 1', 'fr' => 'A = 2'], 'result1_formula' => 'a'], 'Input 1: the options in “fr” must give the same values'],
            'in a choice after a number' => [['input1_name' => 'n', 'input2_name' => 'a', 'input2_type' => 'choice', 'input2_options' => ['en' => 'A = 1', 'de' => 'A = 2'], 'result1_formula' => 'a'], 'Input 2: the options in “de” must give the same values'],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('unpublished')]
    public function test_a_calculator_that_is_not_in_order_is_not_published(array $settings, string $message): void
    {
        config()->set('atrium.content_locales', ['en', 'de', 'fr']);

        $problem = $this->publishing($settings);

        $this->assertNotNull($problem);
        $this->assertStringContainsString($message, $problem);
        // A draft may still be unfinished.
        $this->assertNull($this->publishing($settings, false));
    }

    public function test_the_fields_are_checked_before_what_they_say_together(): void
    {
        $this->assertStringContainsString('Decimal places', (string) $this->publishing(['result1_decimals' => 30]));
    }

    /**
     * Runs an expression in Node with both scripts loaded and `input` the data.
     */
    private function node(string $expression, mixed $input): mixed
    {
        $node = (new ExecutableFinder)->find('node');

        if ($node === null) {
            $this->markTestSkipped('Node is not installed.');
        }

        $harness = <<<JS
            const fs = require('fs'); const vm = require('vm');
            for (const file of process.argv.slice(1)) { vm.runInThisContext(fs.readFileSync(file, 'utf8')); }
            const input = JSON.parse(fs.readFileSync(0, 'utf8'));
            process.stdout.write(JSON.stringify({$expression}));
            JS;

        $process = new Process([$node, '-e', $harness, Browser::script(), __DIR__.'/../resources/js/builder/calculator.js']);
        $process->setInput(json_encode($input, JSON_THROW_ON_ERROR));
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }
}
