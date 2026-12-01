<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language;

use Atrium\Language\Types\Kind;
use Atrium\Language\Types\Type;
use BackedEnum;
use DateTimeInterface;

/**
 * The fields of a record in a formula: the type behind a field of an admin
 * form, and a stored value as the language takes it. A database gives a flag
 * as 0 or 1 and a date with its time; a model with no cast gives both as they
 * are.
 */
final class RecordFields
{
    /** The type of a field of an admin form (Field::getType()), or null when a formula cannot read it. */
    public static function type(string $field): ?Type
    {
        return match ($field) {
            'text', 'textarea', 'slug', 'color', 'content', 'wysiwyg', 'select' => Type::text(),
            'number' => Type::number(),
            'date', 'datetime' => Type::date(),
            'checkbox' => Type::boolean(),
            'multiSelect' => Type::listOf(Type::text()),
            default => null,
        };
    }

    /**
     * A record's value for a field of this type. What does not fit stays as it
     * is: the run says which field holds it.
     *
     * @param  string|null  $checked  what a flag that is kept as a text holds when it is on ('Y'); anything else is off
     */
    public static function value(Type $type, mixed $stored, ?string $checked = null): mixed
    {
        if ($stored instanceof BackedEnum) {
            $stored = $stored->value;
        }

        if ($checked !== null && $type->kind === Kind::Boolean) {
            return $stored === $checked;
        }

        return match ($type->kind) {
            Kind::Text => is_int($stored) || is_float($stored) ? (string) $stored : $stored,
            Kind::Boolean => in_array($stored, [0, 1, '0', '1'], true) ? (bool) $stored : $stored,
            Kind::Date => self::day($stored),
            Kind::List => self::items($type, $stored),
            default => $stored,
        };
    }

    /** The day of a moment written as text; a moment itself is read by the run. */
    private static function day(mixed $stored): mixed
    {
        if ($stored instanceof DateTimeInterface || ! is_string($stored)) {
            return $stored;
        }

        return preg_match('/^(\d{4}-\d{2}-\d{2})[ T]\d{2}:\d{2}/', $stored, $found) === 1 ? $found[1] : $stored;
    }

    /** A list kept as JSON text by a model that does not cast it. */
    private static function items(Type $type, mixed $stored): mixed
    {
        if (is_string($stored)) {
            $stored = $stored === '' ? null : (json_decode($stored, true) ?? $stored);
        }

        return is_array($stored)
            ? array_map(static fn (mixed $one): mixed => self::value($type->of, $one), array_values($stored))
            : $stored;
    }
}
