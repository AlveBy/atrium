<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Http\Controllers\AdminController;
use Atrium\Admin\Support\Sites;
use Atrium\Language\Context;
use Atrium\Language\Formula;
use Atrium\Language\FormulaError;
use Atrium\Language\Functions\FormulaFunction;
use Atrium\Language\Functions\Functions;
use Atrium\Language\Functions\Invocation;
use Atrium\Language\Functions\Parameter;
use Atrium\Language\LazyValues;
use Atrium\Language\Problem;
use Atrium\Language\RecordFields;
use Atrium\Language\Schema;
use Atrium\Language\Types\Type;
use Atrium\Theme\Data\Sources;
use Illuminate\Database\Eloquent\Model;

/**
 * The condition of a block: a formula that says whether the block is on the
 * page (docs/site-builder.md). It names the site and the language of the page,
 * the fields of the record whose page it is, and PARAM() reads the address.
 *
 * A field goes by its name in the form, not by its label: a label changes with
 * the language, a condition must not.
 */
final class Visibility
{
    /** The setting of a block that keeps its condition. */
    public const SETTING = 'visible_if';

    public function __construct(
        private readonly Sites $sites,
        private readonly Hooks $hooks,
    ) {}

    /** Whether a block's settings hold a condition at all. */
    public static function isSet(mixed $source): bool
    {
        return $source !== null && (! is_string($source) || trim($source) !== '');
    }

    /**
     * What is wrong with a condition before it runs.
     *
     * @param  Model|null  $record  whose page the block is on; null while it is being created
     * @return array<int,Problem>
     */
    public function problems(string $source, ?Model $record): array
    {
        try {
            $formula = Formula::parse($source);
        } catch (FormulaError $error) {
            return $error->problems;
        }

        $check = $formula->check($this->context($record));
        // The fields of a record that is only being made cannot be told yet.
        $problems = $record === null
            ? array_values(array_filter($check->problems, static fn (Problem $problem): bool => $problem->code !== 'check.unknown_field'))
            : $check->problems;

        if ($problems === [] && ! Type::boolean()->accepts($check->type)) {
            $problems[] = new Problem('check.condition', ['actual' => $check->type], $formula->root->at);
        }

        return $problems;
    }

    /**
     * Whether the condition is true; an empty result is not.
     *
     * @param  Context  $context  context() of the page's record
     *
     * @throws FormulaError when the condition cannot be worked out, or comes to neither yes nor no
     */
    public function holds(mixed $source, Context $context): bool
    {
        if (! is_string($source)) {
            throw FormulaError::of('ir.invalid', null, ['path' => self::SETTING]);
        }

        $formula = Formula::parse($source);
        $value = $formula->evaluate($context)->value;

        if ($value !== null && ! is_bool($value)) {
            throw FormulaError::of('check.condition', $formula->root->at, ['actual' => Type::of($value)]);
        }

        return $value === true;
    }

    /** What a condition is worked out against: no permissions, and no field is read until it is named. */
    public function context(?Model $record): Context
    {
        $schema = Schema::make()->text('site', 'Сайт')->text('language', 'Язык');
        $read = [
            'site' => fn (): string => $this->sites->current()->code,
            'language' => static fn (): string => app()->getLocale(),
        ];

        if ($record instanceof Administrable) {
            $added = $this->hooks->apply(Sources::FIELDS, [], $record::class);

            foreach (AdminController::fieldsOf($record::class) as $field) {
                $name = $field->getName();
                $type = RecordFields::type($field->getType());

                // The SEO fields are not on the record, and the page keeps
                // the two names above.
                if ($type === null || $field->getTab() === 'seo' || $schema->find($name) !== null) {
                    continue;
                }

                $schema->field($name, $type);
                $value = $added[$name]['value'] ?? null;
                $checked = $field instanceof CheckboxField ? $field->getCheckedValue() : null;
                $read[$name] = static fn (): mixed => RecordFields::value($type, $value === null ? $record->getAttribute($field->getColumn()) : $value($record), $checked);
            }
        }

        return Context::make($schema, new LazyValues($read))->withFunctions($this->functions());
    }

    /** The application's functions, and the one only a condition has. */
    private function functions(): Functions
    {
        return (clone app(Functions::class))->add(new FormulaFunction(
            ['PARAM', 'ПАРАМЕТР'],
            [Parameter::of(Type::text())],
            Type::text(),
            // A parameter of the address; empty when it is not one text.
            static function (Invocation $call): ?string {
                $value = request()->query()[$call->text(0)] ?? null;

                return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : null;
            },
        ));
    }
}
