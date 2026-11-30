<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

/**
 * What the records have to match in one field: one of the values, or for a
 * number and a date a range. A flag takes the value "1" or "0".
 */
final class Condition
{
    /**
     * @param  array<int,string>  $values
     */
    public function __construct(
        public readonly string $field,
        public readonly array $values = [],
        public readonly ?string $min = null,
        public readonly ?string $max = null,
    ) {}

    /**
     * A range of a number or a date field from what a request or a block's
     * settings hold. A bound that is no number (or date) is left out; null
     * when neither is one.
     */
    public static function range(DataField $field, mixed $min, mixed $max): ?self
    {
        $min = self::bound($field->kind, $min);
        $max = self::bound($field->kind, $max);

        return $min === null && $max === null ? null : new self($field->name, [], $min, $max);
    }

    private static function bound(Kind $kind, mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        if ($kind === Kind::Date) {
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
                return null;
            }

            [$year, $month, $day] = array_map(intval(...), explode('-', $value));

            return checkdate($month, $day, $year) ? $value : null;
        }

        // Either decimal separator, and no number a column cannot hold.
        $value = str_replace(',', '.', $value);

        return preg_match('/^-?\d{1,12}(\.\d{1,6})?$/', $value) === 1 ? $value : null;
    }
}
