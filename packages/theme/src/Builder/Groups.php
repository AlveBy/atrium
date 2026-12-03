<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Fields\Field;

/**
 * Settings of a block that come in numbered groups, such as the steps of the
 * steps block: `step1_title`, `step1_text`, `step2_title`… The editor shows
 * each group folded under its own heading.
 */
final class Groups
{
    /**
     * The fields of every group: those make() gives for a group's prefix, each
     * marked with the group's heading.
     *
     * @param  callable(string $prefix): array<int,Field>  $make
     * @param  callable(int $number): string  $heading
     * @return array<int,Field>
     */
    public static function fields(string $prefix, int $count, callable $make, callable $heading): array
    {
        $fields = [];

        foreach (range(1, $count) as $number) {
            foreach ($make("{$prefix}{$number}_") as $field) {
                $fields[] = $field->withAttributes(['group' => $heading($number)]);
            }
        }

        return $fields;
    }

    /**
     * The groups that are there, in order and by number: those whose first
     * setting is written. Each is its settings by name without the prefix,
     * as text.
     *
     * @param  array<array-key,mixed>  $settings  as data() gets them, in one language
     * @param  array<int,string>  $names  the settings of a group, the one it needs first
     * @return array<int,array<string,string>>
     */
    public static function of(array $settings, string $prefix, int $count, array $names): array
    {
        $groups = [];

        foreach (range(1, $count) as $number) {
            $group = [];

            foreach ($names as $name) {
                $value = $settings["{$prefix}{$number}_{$name}"] ?? null;
                $group[$name] = is_string($value) ? trim($value) : '';
            }

            if ($group[$names[0]] !== '') {
                $groups[$number] = $group;
            }
        }

        return $groups;
    }

    /**
     * The number of the first group that has one of $others written in the
     * language but not $needed; null when every group is complete.
     *
     * @param  array<array-key,mixed>  $settings  as stored: translatable ones by language
     * @param  array<int,string>  $others
     */
    public static function missing(array $settings, string $prefix, int $count, string $needed, array $others, string $language): ?int
    {
        foreach (range(1, $count) as $number) {
            $written = static fn (string $name): bool => self::written($settings["{$prefix}{$number}_{$name}"] ?? null, $language);

            if (! $written($needed) && array_filter($others, $written) !== []) {
                return $number;
            }
        }

        return null;
    }

    /**
     * Whether a translatable setting has a text in the language.
     */
    public static function written(mixed $value, string $language): bool
    {
        $value = is_array($value) ? ($value[$language] ?? null) : $value;

        return is_string($value) && trim($value) !== '';
    }

    /**
     * The names of every group's settings among these: the translatable ones
     * of a block.
     *
     * @param  array<int,string>  $names
     * @return array<int,string>
     */
    public static function names(string $prefix, int $count, array $names): array
    {
        $all = [];

        foreach (range(1, $count) as $number) {
            foreach ($names as $name) {
                $all[] = "{$prefix}{$number}_{$name}";
            }
        }

        return $all;
    }
}
