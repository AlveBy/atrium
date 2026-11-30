<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

/**
 * What a visitor asked for in the address:
 * `?f[news][color][]=red&f[news][price][min]=10`. Only the fields the page's
 * filter blocks offer for that source count, and only values they offer; the
 * rest of the address is ignored.
 */
final class FilterRequest
{
    /** The query parameter of the filters. */
    public const PARAM = 'f';

    /**
     * The fields among those a filter block names that can be filtered by.
     *
     * @param  array<string,DataField>  $fields  those of the source
     * @return array<string,DataField>
     */
    public static function facets(mixed $names, array $fields): array
    {
        $facets = [];

        foreach (is_array($names) ? $names : [] as $name) {
            if (is_string($name) && ($fields[$name] ?? null)?->filterable) {
                $facets[$name] = $fields[$name];
            }
        }

        return $facets;
    }

    /**
     * @param  array<array-key,mixed>  $query  the query parameters of the request
     * @param  array<string,DataField>  $facets
     * @return array<string,Condition> by field
     */
    public static function conditions(array $query, string $key, Source $source, array $facets): array
    {
        $asked = $query[self::PARAM] ?? null;
        $asked = is_array($asked) ? ($asked[$key] ?? null) : null;
        $conditions = [];

        foreach (is_array($asked) ? $facets : [] as $name => $field) {
            $value = $asked[$name] ?? null;

            if ($value === null) {
                continue;
            }

            $condition = match (true) {
                $field->kind->isRange() => is_array($value) ? Condition::range($field, $value['min'] ?? null, $value['max'] ?? null) : null,
                $field->kind === Kind::Flag => in_array($value, ['0', '1'], true) ? new Condition($name, [$value]) : null,
                default => self::chosen($name, $source->options($name), (array) $value),
            };

            if ($condition !== null) {
                $conditions[$name] = $condition;
            }
        }

        return $conditions;
    }

    /**
     * @param  array<array-key,string>  $options
     * @param  array<array-key,mixed>  $values
     */
    private static function chosen(string $name, array $options, array $values): ?Condition
    {
        $values = array_values(array_filter($values, static fn (mixed $value): bool => is_string($value) && isset($options[$value])));

        return $values === [] ? null : new Condition($name, $values);
    }
}
