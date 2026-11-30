<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\FilterRequest;
use Atrium\Theme\Data\Kind;
use Atrium\Theme\Data\Source;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * The filter of the lists of a source on the same page: a plain GET form, so
 * it works without JavaScript and its address can be shared.
 */
final class FilterBlock extends DataBlock
{
    public const KEY = 'filter';

    public function label(): string
    {
        return __('atrium-theme::builder.types.filter');
    }

    public function view(): string
    {
        return 'atrium-theme::builder.data.filter';
    }

    public function dataFor(array $settings, BlockContext $context): ?array
    {
        $found = $this->source($settings);

        if ($found === null) {
            return null;
        }

        [$key, $source] = $found;
        $fields = $source->fields();
        $own = FilterRequest::facets($settings['facets'] ?? null, $fields);
        $asked = FilterRequest::conditions(request()->query(), $key, $source, $this->pageFacets($context, $key, $fields));
        $controls = [];

        foreach ($own as $name => $field) {
            $options = $field->kind->isChoice() ? $source->options($name) : [];

            // Nothing to choose from: no section is written, say.
            if ($field->kind->isChoice() && $options === []) {
                continue;
            }

            $controls[] = [
                'field' => FilterRequest::PARAM."[{$key}][{$name}]",
                'label' => $field->label,
                'type' => $this->control($field),
                'options' => $options,
                'selected' => ($asked[$name] ?? null)->values ?? [],
                'min' => ($asked[$name] ?? null)?->min,
                'max' => ($asked[$name] ?? null)?->max,
            ];
        }

        if ($controls === []) {
            return null;
        }

        // A new choice starts the lists of the source at their first page.
        $query = Arr::except(request()->query(), array_map(
            static fn (string|int $id): string => 'page_'.$id,
            array_keys(array_filter(
                $context->settingsOf(ListBlock::KEY),
                static fn (array $list): bool => ($list['source'] ?? null) === $key,
            )),
        ));
        $others = $query;
        Arr::forget($others, FilterRequest::PARAM.'.'.$key);
        $reset = Arr::query($others);

        // The form sends its own fields; everything else of the address goes with it.
        foreach (array_keys($own) as $name) {
            Arr::forget($query, FilterRequest::PARAM.".{$key}.{$name}");
        }

        return [
            'id' => 'filter-'.$context->id,
            'action' => request()->url(),
            'controls' => $controls,
            'hidden' => $this->flatten($query),
            'reset' => $asked === [] ? null : request()->url().($reset === '' ? '' : '?'.$reset),
        ];
    }

    protected function settingsFor(string $key, Source $source): array
    {
        $options = array_map(
            static fn (DataField $field): string => $field->label,
            array_filter($source->fields(), static fn (DataField $field): bool => $field->filterable),
        );

        return [
            MultiSelectField::make('facets')->label(__('atrium-theme::builder.data.facets'))->options($options)->required()
                ->rules([Rule::in(array_keys($options))]),
        ];
    }

    /**
     * @return 'choice'|'flag'|'number'|'date'
     */
    private function control(DataField $field): string
    {
        return match (true) {
            $field->kind === Kind::Flag => 'flag',
            $field->kind === Kind::Date => 'date',
            $field->kind === Kind::Number => 'number',
            default => 'choice',
        };
    }

    /**
     * Query parameters as the hidden inputs that send them again.
     *
     * @param  array<array-key,mixed>  $params
     * @return array<int,array{0:string,1:string}> name and value
     */
    private function flatten(array $params, string $prefix = ''): array
    {
        $inputs = [];

        foreach ($params as $key => $value) {
            $name = $prefix === '' ? (string) $key : "{$prefix}[{$key}]";

            if (is_array($value)) {
                array_push($inputs, ...$this->flatten($value, $name));
            } elseif (is_scalar($value) && (string) $value !== '') {
                $inputs[] = [$name, (string) $value];
            }
        }

        return $inputs;
    }
}
