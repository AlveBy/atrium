<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language\Tests\Unit;

use Atrium\Language\Browser;
use Atrium\Language\Context;
use Atrium\Language\Formula;
use Atrium\Language\FormulaError;
use Atrium\Language\Functions\FormulaFunction;
use Atrium\Language\Functions\Functions;
use Atrium\Language\Ir\Each;
use Atrium\Language\Ir\Literal;
use Atrium\Language\Schema;
use Atrium\Language\Tests\TestCase;
use Atrium\Language\Types\Type;
use Atrium\Language\Values\Date;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * The server and the browser give one answer: the same formulas are worked out
 * by the interpreter and, in Node, by resources/js/formula.js.
 */
final class BrowserTest extends TestCase
{
    private const TODAY = '2026-12-01';

    /** The fields every case may name; a case gives the values of those it needs. */
    private const FIELDS = ['a' => 'number', 'b' => 'number', 't' => 'text', 'u' => 'text', 'd' => 'date', 'f' => 'boolean'];

    public function test_a_program_names_fields_by_key_and_functions_by_their_first_names(): void
    {
        $schema = Schema::make()->number('price', 'Моя цена')->boolean('vip');

        $program = Browser::program(Formula::parse('ЕСЛИ(vip; округл([моя  цена] * 2; 0); -1)'), $schema);

        $this->assertSame([
            'node' => 'condition',
            'when' => ['node' => 'field', 'name' => 'vip'],
            'then' => ['node' => 'call', 'function' => 'ROUND', 'arguments' => [
                ['node' => 'operation', 'operator' => 'multiply', 'operands' => [
                    ['node' => 'field', 'name' => 'price'],
                    ['node' => 'literal', 'type' => 'number', 'value' => '2'],
                ]],
                ['node' => 'literal', 'type' => 'number', 'value' => '0'],
            ]],
            'otherwise' => ['node' => 'operation', 'operator' => 'negate', 'operands' => [
                ['node' => 'literal', 'type' => 'number', 'value' => '1'],
            ]],
        ], $program);

        $this->assertSame(
            ['node', 'when', 'then'],
            array_keys(Browser::program(Formula::parse('IF(TRUE; 1)'), $schema)),
        );
    }

    /**
     * @return iterable<string,array{Formula,string,string}> the formula, the code and where it is
     */
    public static function refused(): iterable
    {
        yield 'a field that is not there' => [Formula::parse('1 + nothing'), 'check.unknown_field', '1:5'];
        yield 'a function of the application' => [Formula::parse('PARAM("a")'), 'check.unknown_function', '1:1'];
        yield 'types that do not fit' => [Formula::parse('"a" * 2'), 'check.operand', '1:1'];
        yield 'a field of a related record' => [Formula::parse('1 & owner.name'), 'check.browser', '1:11'];
        yield 'a loop' => [Formula::fromNode(new Each(new Literal(null), 'one', new Literal(true))), 'check.browser', ''];
        yield 'a field that holds a list' => [Formula::parse('COUNT(many)'), 'check.browser', '1:7'];
    }

    #[DataProvider('refused')]
    public function test_it_refuses_what_the_browser_cannot_work_out(Formula $formula, string $code, string $at): void
    {
        $schema = Schema::make()->text('t')
            ->field('many', Type::listOf(Type::text()))
            ->field('owner', Type::record(Schema::make()->text('name')));

        try {
            Browser::program($formula, $schema);
            $this->fail('The formula was taken.');
        } catch (FormulaError $error) {
            $problem = $error->problems[0];
            $this->assertSame($code, $problem->code);
            $this->assertSame($at, $problem->at === null ? '' : "{$problem->at->line}:{$problem->at->column}");
        }
    }

    /** A function added to the language needs its twin in the script. */
    public function test_the_script_has_every_function_of_the_language_and_no_other(): void
    {
        $own = (new \ReflectionProperty(Functions::class, 'own'))->getValue(Functions::standard());
        $names = array_values(array_unique(array_map(static fn (FormulaFunction $function): string => $function->name(), array_values($own))));
        preg_match('/const FUNCTIONS = \{(.*?)\n    \}\n/s', (string) file_get_contents(Browser::script()), $table);
        preg_match_all('/^        ([A-Z]+): \[/m', $table[1], $written);

        sort($names);
        sort($written[1]);

        $this->assertSame($names, $written[1]);
    }

    /**
     * The shared cases: a formula, the values of its fields as the page gives
     * them, and the answer of both — `type:value`, or the code of a problem.
     *
     * @return iterable<string,array{string,array<string,string|bool|null>,string}>
     */
    public static function cases(): iterable
    {
        $of = [
            // Exact decimals, bounded.
            ['0.1 + 0.2', 'number:0.3'],
            ['1 / 3', 'number:0.33333333333333333333'],
            ['-1 / 3', 'number:-0.33333333333333333333'],
            ['2 / 3', 'number:0.66666666666666666667'],
            ['-2 / 3', 'number:-0.66666666666666666667'],
            ['10 / 4', 'number:2.5'],
            ['1 / -8', 'number:-0.125'],
            ['0.00000000000000000001 / 2', 'number:0.00000000000000000001'],
            ['-(0.00000000000000000001 / 2)', 'number:-0.00000000000000000001'],
            ['0.00000000000000000001 / 3', 'number:0'],
            ['0.0000000001 * 0.00000000001 * 100000000000', 'number:0'],
            ['100000000000000000000 * 100000000000000000000', 'value.too_large'],
            ['9999999999999999999999999999999999999999 + 1', 'value.too_large'],
            // A result on the way is bounded too.
            ['9999999999999999999999999999999999999999 + 1 - 1', 'value.too_large'],
            ['-9999999999999999999999999999999999999999 - 1', 'value.too_large'],
            ['1 / 0', 'value.division_by_zero'],
            ['-2 ^ 2', 'number:4'],
            ['2 ^ 10', 'number:1024'],
            ['2 ^ 0', 'number:1'],
            ['2 ^ -2', 'number:0.25'],
            ['3 ^ -1', 'number:0.33333333333333333333'],
            ['0.5 ^ 70', 'number:0'],
            ['1.0000000001 ^ 1000', 'number:1.000000100000004995'],
            ['10 ^ 40', 'value.too_large'],
            ['0 ^ -1', 'value.division_by_zero'],
            ['2 ^ 0.5', 'value.exponent'],
            ['2 ^ 1001', 'value.exponent'],
            ['50%', 'number:0.5'],
            ['7% * 3', 'number:0.21'],
            ['-(5 - 5)', 'number:0'],
            // Rounding and the rest of the arithmetic.
            ['ROUND(2.5; 0)', 'number:3'],
            ['ROUND(-2.5; 0)', 'number:-3'],
            ['ROUND(2.345; 2)', 'number:2.35'],
            ['ROUND(1234.5678; -2)', 'number:1200'],
            ['ROUNDUP(2.001; 2)', 'number:2.01'],
            ['ROUNDUP(-2.001; 2)', 'number:-2.01'],
            ['ROUNDDOWN(-2.999; 2)', 'number:-2.99'],
            ['ROUNDDOWN(1299; -2)', 'number:1200'],
            ['ROUND(1; 20)', 'number:1'],
            ['ROUND(1; 21)', 'value.out_of_range'],
            ['ROUND(1; -41)', 'value.out_of_range'],
            ['ROUND(1; 0.5)', 'value.out_of_range'],
            ['ROUNDUP(9999999999999999999999999999999999999999; -40)', 'value.too_large'],
            ['INT(-1.5)', 'number:-2'],
            ['INT(1.5)', 'number:1'],
            ['INT(-3)', 'number:-3'],
            ['ABS(-3.5)', 'number:3.5'],
            ['MOD(10; 3)', 'number:1'],
            ['MOD(-10; 3)', 'number:2'],
            ['MOD(10; -3)', 'number:-2'],
            ['MOD(-10; -3)', 'number:-1'],
            ['MOD(5.5; 2)', 'number:1.5'],
            ['MOD(6; 3)', 'number:0'],
            ['MOD(1; 0)', 'value.division_by_zero'],
            ['SQRT(2)', 'number:1.4142135623730950488'],
            ['SQRT(3)', 'number:1.73205080756887729353'],
            ['SQRT(16)', 'number:4'],
            ['SQRT(0)', 'number:0'],
            ['SQRT(0.00000000000000000001)', 'number:0.0000000001'],
            ['SQRT(99999999999999999999)', 'number:9999999999.99999999995'],
            ['SQRT(-1)', 'value.negative_root'],
            // Totals pass over empty values.
            ['SUM(1; 2; 3.5)', 'number:6.5'],
            ['SUM(a; 2)', 'number:2'],
            ['SUM(a; b)', 'number:0'],
            ['AVERAGE(1; 2; 2)', 'number:1.66666666666666666667'],
            ['AVERAGE(a; 4)', 'number:4'],
            ['AVERAGE(a)', 'value.no_values'],
            ['MIN(3; 1.5; 2)', 'number:1.5'],
            ['MAX(-3; -1; -2)', 'number:-1'],
            ['MIN(a)', 'value.no_values'],
            ['MAX(a; b)', 'value.no_values'],
            ['COUNT(a; ""; 1; TRUE; TODAY())', 'number:4'],
            // Fields as the page gives them.
            ['a + b', 'number:3.5', ['a' => '1.25', 'b' => '2.25']],
            ['a', 'number:1.5', ['a' => '0001.500']],
            ['a', 'number:0', ['a' => '-0']],
            ['a', 'number:0.12345678901234567891', ['a' => '0.123456789012345678905']],
            ['a', 'empty:', ['a' => '']],
            ['a', 'empty:', []],
            ['a', 'value.bad_field', ['a' => '1e5']],
            ['a', 'value.bad_field', ['a' => ' 1']],
            ['a', 'value.bad_field', ['a' => '1.']],
            ['a', 'value.bad_field', ['a' => '1,5']],
            ['a', 'value.bad_field', ['a' => true]],
            ['a', 'value.bad_field', ['a' => str_repeat('1', 101)]],
            ['a', 'value.too_large', ['a' => str_repeat('1', 41)]],
            ['a + 1', 'value.empty_field', ['a' => '']],
            ['t', 'text:', ['t' => '']],
            ['t & "!"', 'text:!', []],
            ['t', 'value.bad_field', ['t' => true]],
            ['d', 'date:2026-02-28', ['d' => '2026-02-28']],
            ['d', 'empty:', ['d' => '']],
            ['d', 'value.bad_field', ['d' => '2026-02-30']],
            ['d', 'value.bad_field', ['d' => '0000-01-01']],
            ['d', 'value.bad_field', ['d' => '2026-2-1']],
            ['f', 'boolean:true', ['f' => true]],
            ['NOT(f)', 'boolean:true', ['f' => false]],
            ['f', 'empty:', ['f' => '']],
            ['f', 'value.bad_field', ['f' => 'yes']],
            // Empty values.
            ['IF(FALSE; 1) + 1', 'value.empty'],
            ['IF(FALSE; 1)', 'empty:'],
            ['IF(a > 0; 1; 2)', 'value.empty_field'],
            ['IF(f; 1; 2)', 'value.empty_field'],
            ['IF(TRUE; 1; 1 / 0)', 'number:1'],
            ['ISBLANK(a)', 'boolean:true'],
            ['ISBLANK("")', 'boolean:true'],
            ['ISBLANK(0)', 'boolean:false'],
            ['IFBLANK(a; 5) + 1', 'number:6'],
            ['IFBLANK(a; 5) + 1', 'number:3', ['a' => '2']],
            ['IFBLANK(a; "")', 'text:'],
            ['IFBLANK(""; a)', 'empty:'],
            ['IFBLANK(a; b)', 'empty:'],
            ['IFBLANK(t; 1) + 1', 'value.wrong_type', ['t' => 'x']],
            ['ROUND(a; 0)', 'value.empty_field'],
            ['ROUND(1; a)', 'value.empty_field'],
            ['ABS(IF(FALSE; 1))', 'value.empty'],
            // Comparisons.
            ['1 < 2', 'boolean:true'],
            ['2 <= 2', 'boolean:true'],
            ['2 > 2', 'boolean:false'],
            ['2.50 >= 2.5', 'boolean:true'],
            ['"abc" = "ABC"', 'boolean:true'],
            ['"abc" <> "abd"', 'boolean:true'],
            ['"a" < "B"', 'boolean:true'],
            ['"ab" < "a"', 'boolean:false'],
            ['"é" > "z"', 'boolean:true'],
            ['"Я" = "я"', 'boolean:true'],
            ['"😀" > "ﬀ"', 'boolean:true'],
            ['TRUE = FALSE', 'boolean:false'],
            ['TRUE <> FALSE', 'boolean:true'],
            ['DATE(2026; 1; 1) < DATE(2026; 1; 2)', 'boolean:true'],
            ['TODAY() = d', 'boolean:true', ['d' => self::TODAY]],
            ['IFBLANK(a; "") = ""', 'boolean:true'],
            ['a = b', 'boolean:true'],
            ['a = 0', 'boolean:false'],
            ['t <> ""', 'boolean:false', ['t' => '']],
            ['a < 1', 'value.empty_field'],
            ['IFBLANK(t; 1) = "1"', 'value.compare'],
            ['IFBLANK(t; 1) < 2', 'value.compare', ['t' => 'abc']],
            ['IFBLANK(t; 1) < 2', 'boolean:true'],
            ['IFBLANK(t; TRUE) < 2', 'value.wrong_type'],
            // Yes or no.
            ['AND(TRUE; 1 < 2)', 'boolean:true'],
            ['AND(TRUE; FALSE)', 'boolean:false'],
            ['AND(FALSE; 1 / 0 > 0)', 'boolean:false'],
            ['OR(TRUE; 1 / 0 > 0)', 'boolean:true'],
            ['OR(FALSE; FALSE)', 'boolean:false'],
            ['OR(FALSE; f)', 'value.empty_field'],
            ['NOT(TRUE)', 'boolean:false'],
            ['IFBLANK(t; TRUE) AND TRUE', 'value.wrong_type', ['t' => 'x']],
            // Texts, counted in characters.
            ['"a" & 1.50 & -0.5 & TRUE & FALSE & DATE(2026; 1; 2) & a', 'text:a1.5-0.5TRUEFALSE2026-01-02'],
            ['CONCAT("a"; a; 2; TRUE; "")', 'text:a2TRUE'],
            ['LEN("héllo😀")', 'number:6'],
            ['LEN(t)', 'number:0'],
            ['LEFT("héllo"; 2)', 'text:hé'],
            ['LEFT("abc")', 'text:a'],
            ['LEFT("abc"; 0)', 'text:'],
            ['LEFT("abc"; 9)', 'text:abc'],
            ['LEFT("abc"; 9223372036854775807)', 'text:abc'],
            ['LEFT("abc"; 9223372036854775808)', 'value.out_of_range'],
            ['LEFT("abc"; -1)', 'value.out_of_range'],
            ['RIGHT("héllo"; 2)', 'text:lo'],
            ['RIGHT("abc")', 'text:c'],
            ['RIGHT("abc"; 0)', 'text:'],
            ['RIGHT("abc"; 9)', 'text:abc'],
            ['MID("abcdef"; 2; 3)', 'text:bcd'],
            ['MID("abc"; 9; 1)', 'text:'],
            ['MID("abc"; 2; 9223372036854775807)', 'text:bc'],
            ['MID("abc"; 0; 1)', 'value.out_of_range'],
            ['MID("abc"; 1; -1)', 'value.out_of_range'],
            ['UPPER("straße привет")', 'text:STRASSE ПРИВЕТ'],
            ['LOWER("ΟΔΟΣ İ")', "text:οδος i\u{307}"],
            ["TRIM(\"  a \t\n b\u{A0}\u{2003}c\u{85}d  \")", 'text:a b c d'],
            ["TRIM(\"\u{FEFF}a\u{180E}\")", "text:\u{FEFF}a"],
            ['SUBSTITUTE("aaa"; "a"; "bb")', 'text:bbbbbb'],
            ['SUBSTITUTE("aaa"; "aa"; "b")', 'text:ba'],
            ['SUBSTITUTE("aAa"; "A"; "")', 'text:aa'],
            ['SUBSTITUTE("abc"; ""; "x")', 'text:abc'],
            ['SUBSTITUTE("a"; REPT("b"; 256); "c")', 'value.search_too_long'],
            ['SUBSTITUTE("a"; REPT("b"; 255); "c")', 'text:a'],
            ['CONTAINS("Hello"; "ELL")', 'boolean:true'],
            ['CONTAINS("Hello"; "x")', 'boolean:false'],
            ['CONTAINS("abc"; "")', 'boolean:true'],
            ['CONTAINS("a"; REPT("b"; 256))', 'value.search_too_long'],
            ['REPT("ab"; 3)', 'text:ababab'],
            ['REPT("x"; 0)', 'text:'],
            ['REPT("x"; -1)', 'value.out_of_range'],
            ['LEN(REPT(""; 1000000000))', 'number:0'],
            // The memory a run may take, counted in bytes.
            ['LEN(REPT("a"; 700000))', 'number:700000'],
            ['LEN(REPT("a"; 3000000))', 'limit.memory'],
            ['LEN(REPT("я"; 1100000))', 'limit.memory'],
            ['LEN(REPT("€"; 600000))', 'number:600000'],
            ['LEN(REPT("😀"; 500000))', 'number:500000'],
            ['LEN(REPT("a"; 1000000) & REPT("a"; 1000000))', 'limit.memory'],
            ['LEN(CONCAT(REPT("a"; 700000); "b"))', 'number:700001'],
            ['LEN(CONCAT(REPT("a"; 1000000); REPT("a"; 90000)))', 'limit.memory'],
            ['LEN(SUBSTITUTE(REPT("a"; 100000); "a"; REPT("b"; 100)))', 'limit.memory'],
            ['LEN(REPT("a"; 1048000)) + LEN(REPT("a"; 1048000))', 'number:2096000'],
            ['LEN(REPT("a"; 1048560)) + LEN(REPT("a"; 1048560))', 'limit.memory'],
            // Days.
            ['TODAY()', 'date:2026-12-01'],
            ['TODAY() + 31', 'date:2027-01-01'],
            ['31 + TODAY()', 'date:2027-01-01'],
            ['TODAY() - 1', 'date:2026-11-30'],
            ['TODAY() - DATE(2026; 1; 1)', 'number:334'],
            ['DATE(2026; 1; 1) - TODAY()', 'number:-334'],
            ['TODAY() + 1.5', 'value.whole_days'],
            ['TODAY() - 1.5', 'value.whole_days'],
            ['TODAY() + 5000000', 'value.date_out_of_range'],
            ['TODAY() + 4000000', 'value.date_out_of_range'],
            ['DATE(1; 1; 1) - 1', 'value.date_out_of_range'],
            ['IFBLANK(d; 1) + IFBLANK(d; 1)', 'value.wrong_type', ['d' => '2026-01-01']],
            ['IFBLANK(a; TODAY()) - IFBLANK(d; 1)', 'value.wrong_type', ['a' => '5', 'd' => '2026-01-01']],
            ['TODAY() + a', 'value.empty_field'],
            ['DATE(2026; 13; 1)', 'date:2027-01-01'],
            ['DATE(2026; 0; 1)', 'date:2025-12-01'],
            ['DATE(2026; 1; 0)', 'date:2025-12-31'],
            ['DATE(2026; -11; -30)', 'date:2024-12-01'],
            ['DATE(2024; 2; 29)', 'date:2024-02-29'],
            ['DATE(1900; 2; 29)', 'date:1900-03-01'],
            ['DATE(2000; 2; 29)', 'date:2000-02-29'],
            ['DATE(1; 1; 1)', 'date:0001-01-01'],
            ['DATE(99; 1; 1)', 'date:0099-01-01'],
            ['DATE(9999; 12; 31)', 'date:9999-12-31'],
            ['DATE(9999; 12; 32)', 'value.date_out_of_range'],
            ['DATE(1; 0; 1)', 'value.date_out_of_range'],
            ['DATE(2026; 4000000; 1)', 'value.date_out_of_range'],
            ['DATE(2026; 1; 4000000)', 'value.date_out_of_range'],
            ['DATE(0; 1; 1)', 'value.out_of_range'],
            ['DATE(10000; 1; 1)', 'value.out_of_range'],
            ['DATE(2026; 4000001; 1)', 'value.out_of_range'],
            ['DATE(2026; 1; -4000001)', 'value.out_of_range'],
            ['YEAR(TODAY()) & "-" & MONTH(TODAY()) & "-" & DAY(TODAY())', 'text:2026-12-1'],
            ['EDATE(DATE(2026; 1; 31); 1)', 'date:2026-02-28'],
            ['EDATE(DATE(2024; 2; 29); 12)', 'date:2025-02-28'],
            ['EDATE(DATE(2026; 1; 31); -2)', 'date:2025-11-30'],
            ['EDATE(DATE(2026; 3; 15); 0)', 'date:2026-03-15'],
            ['EDATE(TODAY(); 4000000)', 'value.date_out_of_range'],
            ['EDATE(TODAY(); -4000000)', 'value.date_out_of_range'],
            ['EDATE(TODAY(); 4000001)', 'value.out_of_range'],
            ['EOMONTH(DATE(2026; 1; 15); 1)', 'date:2026-02-28'],
            ['EOMONTH(DATE(2026; 1; 15); -25)', 'date:2023-12-31'],
            ['EOMONTH(DATE(9999; 12; 1); 0)', 'date:9999-12-31'],
            ['EOMONTH(DATE(9999; 12; 1); 1)', 'value.date_out_of_range'],
            ['EOMONTH(DATE(1; 1; 1); -1)', 'value.date_out_of_range'],
            ['EOMONTH(TODAY(); -4000001)', 'value.out_of_range'],
            ['DAYS(DATE(2026; 3; 1); DATE(2026; 1; 1))', 'number:59'],
            ['WEEKDAY(TODAY())', 'number:3'],
            ['WEEKDAY(TODAY(); 2)', 'number:2'],
            ['WEEKDAY(DATE(2026; 11; 29))', 'number:1'],
            ['WEEKDAY(DATE(2026; 11; 29); 2)', 'number:7'],
            ['WEEKDAY(DATE(1; 1; 1); 2)', 'number:1'],
            ['WEEKDAY(TODAY(); 3)', 'value.out_of_range'],
        ];

        foreach ($of as $number => $case) {
            yield "{$number}: {$case[0]}" => [$case[0], $case[2] ?? [], $case[1]];
        }
    }

    /**
     * @param  array<string,string|bool|null>  $values
     */
    #[DataProvider('cases')]
    public function test_the_server_and_the_browser_give_the_same_answer(string $source, array $values, string $expected): void
    {
        $this->assertSame($expected, $this->server(Formula::parse($source), $values), 'The server');

        // One run of Node answers every case.
        static $browser = null;
        $browser ??= $this->browser(array_map(
            static fn (array $case): array => [Formula::parse($case[0]), $case[1]],
            iterator_to_array(self::cases()),
        ));

        $this->assertSame($expected, $browser[(string) $this->dataName()], 'The browser');
    }

    /** Formulas made at random, the same ones every time: whatever the server says, the browser says too. */
    public function test_formulas_made_at_random_come_to_the_same_in_both(): void
    {
        mt_srand(20261201);
        $cases = [];

        while (count($cases) < 3000) {
            $source = $this->random(['number', 'text', 'boolean', 'date'][mt_rand(0, 3)], 4);
            $values = [
                'a' => $this->one(['', '0', '1', '2', '-3.5', '1000000', '0.00001']),
                'b' => $this->one(['', '0', '7', '0.5', '-1']),
                't' => $this->one(['', 'a', 'Straße', ' x  y ', '12', '😀']),
                'u' => $this->one(['', 'A', 'b']),
                'd' => $this->one(['', '2026-01-31', '2024-02-29', '0001-01-01', '9999-12-31']),
                'f' => $this->one([true, false, '']),
            ];

            $formula = Formula::parse($source);

            // Only what passes the check reaches the script.
            if ($formula->check(Context::make($this->fields())->withFunctions(Functions::standard()))->passes()) {
                $cases[] = [$formula, $values, $source];
            }
        }

        $browser = $this->browser(array_map(static fn (array $case): array => [$case[0], $case[1]], $cases));
        $problems = 0;

        foreach ($cases as $index => [$formula, $values, $source]) {
            $server = $this->server($formula, $values);
            $problems += str_contains($server, ':') ? 0 : 1;
            $this->assertSame($server, $browser[$index], $source.' '.json_encode($values));
        }

        // Both answers and problems are among them: the formulas reach far enough.
        $this->assertGreaterThan(300, $problems);
        $this->assertLessThan(2700, $problems);
    }

    /**
     * The browser's own rounding, by which a result is shown.
     */
    public function test_a_number_is_rounded_for_the_page_as_on_the_server(): void
    {
        $numbers = ['0', '2.5', '-2.5', '2.345', '-0.004', '1234567.8951', '0.99999999999999999999'];
        $expected = [];

        foreach ($numbers as $number) {
            foreach ([0, 2, 20] as $places) {
                $expected[] = (string) BigDecimal::of($number)->toScale($places, RoundingMode::HalfUp)->strippedOfTrailingZeros();
            }
        }

        $this->assertSame($expected, $this->node(
            'JSON.parse(input).flatMap((number) => [0, 2, 20].map((places) => AtriumFormula.round(number, places)))',
            $numbers,
        ));
    }

    /** A formula of about this type over the fields, as text. */
    private function random(string $type, int $depth): string
    {
        $leaf = $depth === 0 || mt_rand(0, 4) === 0;
        $next = fn (string $of): string => $this->random($of, max(0, $depth - 1));
        $any = fn (): string => $next($this->one(['number', 'text', 'boolean', 'date']));
        $small = fn (): string => (string) $this->one([-2, -1, 0, 1, 2, 3, 5, 12, 20]);

        if ($leaf) {
            return match ($type) {
                'number' => $this->one(['a', 'b', '0', '1', '2.5', '0.1', '100', '99999999999999999999']),
                'text' => $this->one(['t', 'u', '""', '"a"', '"Straße"', '" b "']),
                'boolean' => $this->one(['f', 'TRUE', 'FALSE']),
                default => $this->one(['d', 'TODAY()', 'DATE(2026; 3; 31)']),
            };
        }

        $choices = match ($type) {
            'number' => [
                fn (): string => "({$next('number')} {$this->one(['+', '-', '*', '/'])} {$next('number')})",
                fn (): string => "{$next('number')} ^ {$small()}",
                fn (): string => "-{$next('number')}",
                fn (): string => "({$next('number')})%",
                fn (): string => "{$this->one(['SUM', 'MIN', 'MAX', 'AVERAGE'])}({$next('number')}; {$next('number')})",
                fn (): string => "COUNT({$any()}; {$any()})",
                fn (): string => "{$this->one(['ROUND', 'ROUNDUP', 'ROUNDDOWN'])}({$next('number')}; {$small()})",
                fn (): string => "{$this->one(['INT', 'ABS', 'SQRT'])}({$next('number')})",
                fn (): string => "MOD({$next('number')}; {$next('number')})",
                fn (): string => "LEN({$next('text')})",
                fn (): string => "{$this->one(['YEAR', 'MONTH', 'DAY', 'WEEKDAY'])}({$next('date')})",
                fn (): string => "DAYS({$next('date')}; {$next('date')})",
                fn (): string => "({$next('date')} - {$next('date')})",
            ],
            'text' => [
                fn (): string => "({$any()} & {$any()})",
                fn (): string => "{$this->one(['LEFT', 'RIGHT'])}({$next('text')}; {$small()})",
                fn (): string => "MID({$next('text')}; {$small()}; {$small()})",
                fn (): string => "{$this->one(['UPPER', 'LOWER', 'TRIM'])}({$next('text')})",
                fn (): string => "SUBSTITUTE({$next('text')}; {$next('text')}; {$next('text')})",
                fn (): string => "REPT({$next('text')}; {$small()})",
                fn (): string => "CONCAT({$any()}; {$any()})",
            ],
            'boolean' => [
                fn (): string => "({$next('number')} {$this->one(['=', '<>', '<', '<=', '>', '>='])} {$next('number')})",
                fn (): string => "({$next('text')} {$this->one(['=', '<>', '<', '>'])} {$next('text')})",
                fn (): string => "({$next('date')} {$this->one(['=', '<', '>='])} {$next('date')})",
                fn (): string => "{$this->one(['AND', 'OR'])}({$next('boolean')}; {$next('boolean')})",
                fn (): string => "NOT({$next('boolean')})",
                fn (): string => "ISBLANK({$any()})",
                fn (): string => "CONTAINS({$next('text')}; {$next('text')})",
            ],
            default => [
                fn (): string => "({$next('date')} {$this->one(['+', '-'])} {$next('number')})",
                fn (): string => "DATE(2000 + {$small()}; {$next('number')}; {$small()})",
                fn (): string => "{$this->one(['EDATE', 'EOMONTH'])}({$next('date')}; {$small()})",
            ],
        };

        $choices[] = fn (): string => "IF({$next('boolean')}; {$next($type)}; {$next($type)})";
        $choices[] = fn (): string => "IF({$next('boolean')}; {$next($type)})";
        $choices[] = fn (): string => "IFBLANK({$next($type)}; {$next($type)})";
        // Two types in one value: only the run can tell what it holds.
        $choices[] = fn (): string => "IFBLANK({$next($type)}; {$any()})";

        return $this->one($choices)();
    }

    /**
     * @template T
     *
     * @param  list<T>  $of
     * @return T
     */
    private function one(array $of): mixed
    {
        return $of[mt_rand(0, count($of) - 1)];
    }

    private function fields(): Schema
    {
        $schema = Schema::make();

        foreach (self::FIELDS as $key => $type) {
            $schema->{$type}($key);
        }

        return $schema;
    }

    /**
     * @param  array<string,string|bool|null>  $values
     */
    private function server(Formula $formula, array $values): string
    {
        $context = Context::make($this->fields(), $values)
            ->withFunctions(Functions::standard())
            ->withToday(new DateTimeImmutable(self::TODAY))
            ->withClock(static fn (): int => 0);

        try {
            $value = $formula->evaluate($context)->value;
        } catch (FormulaError $error) {
            return $error->problems[0]->code;
        }

        return match (true) {
            $value === null => 'empty:',
            is_bool($value) => 'boolean:'.($value ? 'true' : 'false'),
            $value instanceof BigDecimal => "number:{$value}",
            $value instanceof Date => "date:{$value}",
            default => "text:{$value}",
        };
    }

    /**
     * What the script answers. A formula the check refuses never reaches it:
     * the answer is then the problem of the check.
     *
     * @param  array<array-key,array{Formula,array<string,string|bool|null>}>  $cases
     * @return array<array-key,string>
     */
    private function browser(array $cases): array
    {
        $refused = [];
        $runs = [];

        foreach ($cases as $name => [$formula, $values]) {
            try {
                $runs[$name] = ['program' => Browser::program($formula, $this->fields()), 'types' => self::FIELDS, 'values' => (object) $values, 'today' => self::TODAY];
            } catch (FormulaError $error) {
                $refused[$name] = $error->problems[0]->code;
            }
        }

        $answers = $this->node(
            'JSON.parse(input).map((run) => AtriumFormula.run(run.program, run))'
            .'.map((found) => found.problem ?? `${found.type}:${found.value ?? \'\'}`)',
            array_values($runs),
        );

        return $refused + array_combine(array_keys($runs), $answers);
    }

    /**
     * Runs an expression in Node with the script loaded and `input` the data as JSON.
     */
    private function node(string $expression, mixed $input): mixed
    {
        $node = (new ExecutableFinder)->find('node');

        if ($node === null) {
            $this->markTestSkipped('Node is not installed.');
        }

        $harness = <<<JS
            const fs = require('fs'); require('vm').runInThisContext(fs.readFileSync(process.argv[1], 'utf8'));
            const input = fs.readFileSync(0, 'utf8');
            process.stdout.write(JSON.stringify({$expression}));
            JS;

        $process = new Process([$node, '-e', $harness, Browser::script()]);
        $process->setInput(json_encode($input, JSON_THROW_ON_ERROR));
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }
}
