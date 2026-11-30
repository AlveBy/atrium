<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Language\Browser;
use Atrium\Language\Context;
use Atrium\Language\Formula;
use Atrium\Language\FormulaError;
use Atrium\Language\Functions\Functions;
use Atrium\Language\Ir\Field;
use Atrium\Language\Names;
use Atrium\Language\Schema;
use Atrium\Language\Types\Type;
use Atrium\Language\Values\Date;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Closure;
use DateTimeInterface;
use NumberFormatter;

/**
 * What the settings of a calculator block describe: the inputs a visitor fills
 * in and the results, each a formula over them. The server works the results
 * out here and the page does so again as the visitor types (calculator.js), to
 * the same text.
 *
 * What cannot be used is left out and told in `problems`, each a message in a
 * language asked for.
 */
final class Calculator
{
    public const INPUTS = 6;

    public const RESULTS = 4;

    /** The most options a choice offers. */
    public const OPTIONS = 50;

    /** The decimal places of a result whose settings name none. */
    public const DECIMALS = 2;

    /** What stands for a result there is none of. */
    public const NOTHING = '—';

    /** A number as the language reads it. */
    private const NUMBER = '/^-?\d{1,40}(?:\.\d{1,20})?$/D';

    /**
     * @param  list<array{number:int,key:string,name:string,label:string,type:'number'|'text',value:string,min:?string,max:?string,options:?list<array{label:string,value:string}>}>  $inputs
     * @param  list<array{label:string,suffix:string,decimals:int,formula:Formula,program:array<string,mixed>}>  $results
     * @param  list<Closure(string): string>  $problems
     */
    private function __construct(
        public readonly array $inputs,
        public readonly array $results,
        public readonly array $problems,
        private readonly Schema $schema,
    ) {}

    /**
     * The names of the settings written per content language.
     *
     * @return list<string>
     */
    public static function translatable(): array
    {
        $names = [];

        foreach (range(1, self::INPUTS) as $number) {
            array_push($names, "input{$number}_label", "input{$number}_options");
        }

        foreach (range(1, self::RESULTS) as $number) {
            array_push($names, "result{$number}_label", "result{$number}_suffix");
        }

        return $names;
    }

    /**
     * @param  array<array-key,mixed>  $settings  the translatable ones in one language
     */
    public static function of(array $settings): self
    {
        $schema = Schema::make();
        $inputs = [];
        $results = [];
        $problems = [];
        $names = [];

        foreach (range(1, self::INPUTS) as $number) {
            $name = self::text($settings, "input{$number}_name");

            if ($name === '') {
                if (self::filled($settings, "input{$number}_", ['label', 'default', 'min', 'max', 'options'])) {
                    $problems[] = self::problem('input', $number, 'no_name');
                }

                continue;
            }

            if (! self::isName($name)) {
                $problems[] = self::problem('input', $number, 'bad_name');

                continue;
            }

            if (isset($names[Names::normalise($name)])) {
                $problems[] = self::problem('input', $number, 'duplicate_name');

                continue;
            }

            $input = self::input($settings, $number, $name);

            if ($input instanceof Closure) {
                $problems[] = $input;

                continue;
            }

            $names[Names::normalise($name)] = true;
            // The key is nothing a formula can name by chance: it names the input.
            $schema->field($input['key'], $input['type'] === 'number' ? Type::number() : Type::text(), $name);
            $inputs[] = $input;
        }

        foreach (range(1, self::RESULTS) as $number) {
            $source = self::text($settings, "result{$number}_formula");

            if ($source === '') {
                if (self::filled($settings, "result{$number}_", ['label', 'suffix'])) {
                    $problems[] = self::problem('result', $number, 'no_formula');
                }

                continue;
            }

            try {
                $formula = Formula::parse($source);
                $program = Browser::program($formula, $schema);
            } catch (FormulaError $error) {
                foreach ($error->problems as $problem) {
                    $problems[] = static fn (string $locale): string => __('atrium-theme::builder.calculator.problems.result', ['number' => $number, 'message' => $problem->message($locale)], $locale);
                }

                continue;
            }

            $decimals = $settings["result{$number}_decimals"] ?? null;
            $results[] = [
                'label' => self::text($settings, "result{$number}_label"),
                'suffix' => self::text($settings, "result{$number}_suffix"),
                'decimals' => is_numeric($decimals) ? max(0, min(20, (int) $decimals)) : self::DECIMALS,
                'formula' => $formula,
                'program' => $program,
            ];
        }

        return new self($inputs, $results, $problems, $schema);
    }

    /**
     * What keeps a calculator from being published, in the application's
     * language; null when nothing does.
     *
     * @param  array<array-key,mixed>  $settings  as stored: the translatable ones by language
     * @param  string  $default  the main content language, which the others have to agree with
     */
    public static function publishingProblem(array $settings, string $default): ?string
    {
        $main = $settings;

        foreach (self::translatable() as $name) {
            $main[$name] = is_array($settings[$name] ?? null) ? ($settings[$name][$default] ?? null) : null;
        }

        $calculator = self::of($main);
        $locale = app()->getLocale();

        if ($calculator->problems !== []) {
            return $calculator->problems[0]($locale);
        }

        if ($calculator->results === []) {
            return __('atrium-theme::builder.calculator.problems.no_results');
        }

        foreach ($calculator->inputs as $input) {
            if ($input['options'] === null) {
                continue;
            }

            $written = $settings["input{$input['number']}_options"] ?? null;

            foreach (is_array($written) ? $written : [] as $language => $text) {
                // A language left empty shows the main one.
                if (! is_string($text) || trim($text) === '') {
                    continue;
                }

                $values = array_map(
                    static fn (array $option): string => $input['type'] === 'number' ? (self::number($option['value']) ?? $option['value']) : $option['value'],
                    self::options($text) ?? [],
                );

                if ($values !== array_column($input['options'], 'value')) {
                    return self::problem('input', $input['number'], 'option_values', ['language' => (string) $language])($locale);
                }
            }
        }

        return null;
    }

    /**
     * A result with the values the inputs start with.
     *
     * @param  array{formula:Formula}  $result  one of $results
     *
     * @throws FormulaError
     */
    public function answer(array $result, DateTimeInterface $today): mixed
    {
        $context = Context::make($this->schema, array_column($this->inputs, 'value', 'key'))
            ->withFunctions(Functions::standard())
            ->withToday($today);

        return $result['formula']->evaluate($context)->value;
    }

    /**
     * How the current language writes values.
     *
     * @return array{decimal:string,group:string,date:string,yes:string,no:string}
     */
    public static function format(): array
    {
        $numbers = new NumberFormatter(app()->getLocale(), NumberFormatter::DECIMAL);

        return [
            'decimal' => (string) $numbers->getSymbol(NumberFormatter::DECIMAL_SEPARATOR_SYMBOL),
            'group' => (string) $numbers->getSymbol(NumberFormatter::GROUPING_SEPARATOR_SYMBOL),
            'date' => __('atrium-theme::builder.calculator.date'),
            'yes' => __('atrium-theme::builder.calculator.yes'),
            'no' => __('atrium-theme::builder.calculator.no'),
        ];
    }

    /**
     * A value as the visitor reads it. show() of calculator.js writes the same.
     *
     * @param  array{decimal:string,group:string,date:string,yes:string,no:string}  $format
     * @param  int  $decimals  the most decimal places of a number
     */
    public static function show(mixed $value, array $format, int $decimals, string $suffix): string
    {
        if ($value instanceof BigDecimal) {
            [$whole, $fraction] = explode('.', $value->toScale($decimals, RoundingMode::HalfUp)->strippedOfTrailingZeros().'.');
            $text = preg_replace('/\B(?=(\d{3})+$)/', $format['group'], $whole).($fraction === '' ? '' : $format['decimal'].$fraction);
        } elseif ($value instanceof Date) {
            [$year, $month, $day] = explode('-', (string) $value);
            $text = strtr($format['date'], ['Y' => $year, 'm' => $month, 'd' => $day]);
        } elseif (is_bool($value)) {
            $text = $value ? $format['yes'] : $format['no'];
        } else {
            $text = is_string($value) ? $value : '';
        }

        if ($text === '') {
            return self::NOTHING;
        }

        return $suffix === '' ? $text : "{$text}\u{A0}{$suffix}";
    }

    /**
     * The lines of a choice, `Label = value` or a value alone; null when a
     * line has no value.
     *
     * @return list<array{label:string,value:string}>|null
     */
    public static function options(string $text): ?array
    {
        $options = [];

        foreach (explode("\n", $text) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $at = strrpos($line, '=');
            $value = $at === false ? $line : trim(substr($line, $at + 1));
            $label = $at === false ? $line : trim(substr($line, 0, $at));

            if ($value === '') {
                return null;
            }

            $options[] = ['label' => $label === '' ? $value : $label, 'value' => $value];
        }

        return $options;
    }

    /** The number a text writes, with a point or a comma; null when it is none. */
    private static function number(string $text): ?string
    {
        $text = str_replace(',', '.', $text);

        return preg_match(self::NUMBER, $text) === 1 ? $text : null;
    }

    /**
     * The input of this number, or what is wrong with it.
     *
     * @param  array<array-key,mixed>  $settings
     * @return array{number:int,key:string,name:string,label:string,type:'number'|'text',value:string,min:?string,max:?string,options:?list<array{label:string,value:string}>}|Closure(string): string
     */
    private static function input(array $settings, int $number, string $name): array|Closure
    {
        $label = self::text($settings, "input{$number}_label");
        $input = [
            'number' => $number,
            'key' => "#{$number}",
            'name' => $name,
            'label' => $label === '' ? $name : $label,
            'type' => 'number',
            'value' => '',
            'min' => null,
            'max' => null,
            'options' => null,
        ];

        if (self::text($settings, "input{$number}_type") === 'choice') {
            $options = self::options(self::text($settings, "input{$number}_options"));

            if ($options === null) {
                return self::problem('input', $number, 'bad_option');
            }

            if ($options === []) {
                return self::problem('input', $number, 'no_options');
            }

            if (count($options) > self::OPTIONS) {
                return self::problem('input', $number, 'too_many_options', ['max' => (string) self::OPTIONS]);
            }

            $numbers = array_map(static fn (array $option): ?string => self::number($option['value']), $options);

            // Numbers only when every one of them is.
            if (in_array(null, $numbers, true)) {
                $input['type'] = 'text';
            } else {
                $options = array_map(static fn (array $option, string $value): array => ['label' => $option['label'], 'value' => $value], $options, $numbers);
            }

            $values = array_column($options, 'value');

            if (count(array_unique($values)) !== count($values)) {
                return self::problem('input', $number, 'duplicate_option');
            }

            return [...$input, 'value' => $values[0], 'options' => $options];
        }

        $given = [];

        foreach (['default', 'min', 'max'] as $setting) {
            $text = self::text($settings, "input{$number}_{$setting}");
            $given[$setting] = $text === '' ? null : self::number($text);

            if ($text !== '' && $given[$setting] === null) {
                return self::problem('input', $number, "bad_{$setting}");
            }
        }

        ['default' => $default, 'min' => $min, 'max' => $max] = $given;

        if ($min !== null && $max !== null && BigDecimal::of($min)->isGreaterThan($max)) {
            return self::problem('input', $number, 'range');
        }

        if ($default !== null && (($min !== null && BigDecimal::of($default)->isLessThan($min)) || ($max !== null && BigDecimal::of($default)->isGreaterThan($max)))) {
            return self::problem('input', $number, 'default_range');
        }

        return [...$input, 'value' => $default ?? '', 'min' => $min, 'max' => $max];
    }

    /** Whether a formula can name a field by this text, without brackets. */
    private static function isName(string $name): bool
    {
        try {
            $root = Formula::parse($name)->root;
        } catch (FormulaError) {
            return false;
        }

        return $root instanceof Field && $root->name === Names::tidy($name);
    }

    /**
     * @param  'input'|'result'  $place
     * @param  array<string,string>  $params
     * @return Closure(string): string
     */
    private static function problem(string $place, int $number, string $code, array $params = []): Closure
    {
        return static fn (string $locale): string => __("atrium-theme::builder.calculator.problems.{$place}", [
            'number' => $number,
            'message' => __("atrium-theme::builder.calculator.problems.{$code}", $params, $locale),
        ], $locale);
    }

    /**
     * @param  array<array-key,mixed>  $settings
     * @param  list<string>  $names
     */
    private static function filled(array $settings, string $prefix, array $names): bool
    {
        foreach ($names as $name) {
            if (self::text($settings, $prefix.$name) !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<array-key,mixed>  $settings
     */
    private static function text(array $settings, string $name): string
    {
        return is_string($settings[$name] ?? null) ? trim($settings[$name]) : '';
    }
}
