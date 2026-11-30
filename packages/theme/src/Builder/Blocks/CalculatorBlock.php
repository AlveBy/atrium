<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Language\Browser;
use Atrium\Language\FormulaError;
use Atrium\Theme\Builder\Calculator;
use Atrium\Theme\Builder\Preview;
use Closure;

/**
 * A calculator for a landing page: numbers and choices a visitor sets, and
 * results worked out from them by formulas, again with every change.
 */
final class CalculatorBlock extends ThemeBlock
{
    public const KEY = 'calculator';

    public function __construct(
        private readonly ContentLanguages $languages,
        private readonly Preview $preview,
    ) {}

    public function label(): string
    {
        return __('atrium-theme::builder.types.calculator');
    }

    public function fields(): array
    {
        $fields = [];
        $label = static fn (string $name): string => __("atrium-theme::builder.calculator.fields.{$name}");
        $hint = static fn (string $name): string => __("atrium-theme::builder.calculator.hints.{$name}");
        // The settings of one input or result stand folded away together.
        $group = static function (string $of, int $number, array $own) use (&$fields): void {
            $name = __("atrium-theme::builder.calculator.{$of}_group", ['number' => $number]);

            foreach ($own as $field) {
                $fields[] = $field->withAttributes(['group' => $name]);
            }
        };

        foreach (range(1, Calculator::INPUTS) as $number) {
            $of = "input{$number}_";
            $group('input', $number, [
                TextField::make("{$of}name")->label($label('name'))->hint($hint('name'))->maxLength(64),
                TextField::make("{$of}label")->label($label('label'))->maxLength(255),
                SelectField::make("{$of}type")->label($label('type'))->hint($hint('type'))->options([
                    'number' => __('atrium-theme::builder.calculator.number'),
                    'choice' => __('atrium-theme::builder.calculator.choice'),
                ]),
                TextField::make("{$of}default")->label($label('default'))->maxLength(62),
                TextField::make("{$of}min")->label($label('min'))->maxLength(62),
                TextField::make("{$of}max")->label($label('max'))->maxLength(62),
                TextareaField::make("{$of}options")->label($label('options'))->hint($hint('options'))->rows(4)->maxLength(4000),
            ]);
        }

        foreach (range(1, Calculator::RESULTS) as $number) {
            $of = "result{$number}_";
            $group('result', $number, [
                TextField::make("{$of}label")->label($label('result_label'))->maxLength(255),
                TextareaField::make("{$of}formula")->label($label('formula'))->hint($hint('formula'))->rows(2)->maxLength(2000),
                TextField::make("{$of}suffix")->label($label('suffix'))->hint($hint('suffix'))->maxLength(32),
                NumberField::make("{$of}decimals")->label($label('decimals'))->hint($hint('decimals'))->min(0)->max(20)->rules('integer'),
            ]);
        }

        return $fields;
    }

    public function translatable(): array
    {
        return Calculator::translatable();
    }

    public function settingsProblem(array $settings): ?string
    {
        return Calculator::publishingProblem($settings, $this->languages->default());
    }

    public function view(): string
    {
        return 'atrium-theme::builder.blocks.calculator';
    }

    public function dataFor(array $settings, BlockContext $context): ?array
    {
        $calculator = Calculator::of($settings);
        $preview = $this->preview->shown();
        $editor = $preview ? $this->preview->language() : '';
        // Visitors are never told what is wrong with a calculator.
        $problems = $preview ? array_map(static fn (Closure $problem): string => $problem($editor), $calculator->problems) : [];

        if ($calculator->results === [] && $problems === []) {
            return null;
        }

        $format = Calculator::format();
        $today = now();
        $results = [];
        $programs = [];

        foreach ($calculator->results as $result) {
            $value = null;
            $problem = null;

            try {
                $value = $calculator->answer($result, $today);
            } catch (FormulaError $error) {
                $problem = $preview ? $error->problem()->message($editor) : null;
            }

            $results[] = [
                'label' => $result['label'] === '' ? __('atrium-theme::builder.calculator.result') : $result['label'],
                'value' => Calculator::show($value, $format, $result['decimals'], $result['suffix']),
                'problem' => $problem,
            ];
            $programs[] = ['program' => $result['program'], 'decimals' => $result['decimals'], 'suffix' => $result['suffix']];
        }

        $inputs = [];
        $types = [];
        $written = static fn (?string $number): ?string => $number === null ? null : str_replace('.', $format['decimal'], $number);

        foreach ($calculator->inputs as $input) {
            $range = ['min' => $written($input['min']), 'max' => $written($input['max'])];
            $limits = match (true) {
                $input['min'] !== null && $input['max'] !== null => 'between',
                $input['min'] !== null => 'from',
                $input['max'] !== null => 'to',
                default => null,
            };

            $inputs[] = [
                'id' => "calculator-{$context->id}-{$input['number']}",
                'key' => $input['key'],
                'label' => $input['label'],
                'options' => $input['options'],
                'value' => $input['options'] === null ? $written($input['value']) : $input['value'],
                // Under the field: its limits, or, once what is typed does not fit, what it has to be.
                'hint' => __('atrium-theme::builder.calculator.expects.'.($limits ?? 'number'), array_filter($range, static fn (?string $end): bool => $end !== null)),
                'limited' => $limits !== null,
            ];
            $types[$input['key']] = ['type' => $input['type'], 'min' => $input['min'], 'max' => $input['max']];
        }

        return [
            'config' => json_encode([
                'inputs' => (object) $types,
                'results' => $programs,
                'format' => $format,
                'today' => $today->format('Y-m-d'),
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'inputs' => $inputs,
            'results' => $results,
            'problems' => $problems,
            'editorLanguage' => str_replace('_', '-', $editor),
            'heading' => $problems === [] ? '' : __('atrium-theme::builder.calculator.broken', [], $editor),
        ];
    }

    public function styles(): array
    {
        return [$this->css('calculator')];
    }

    public function scripts(): array
    {
        return [Browser::script(), dirname(__DIR__, 3).'/resources/js/builder/calculator.js'];
    }
}
