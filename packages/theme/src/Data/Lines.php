<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Fields\BelongsToField;
use Atrium\Theme\Pages;
use Atrium\Theme\RecordView;
use Illuminate\Support\Carbon;

/**
 * The fields a card shows, for a page of records at once: the module's own as
 * the record's page shows them, the added ones read from the record, linked
 * records with one query per field.
 */
final class Lines
{
    public function __construct(private readonly Pages $pages) {}

    /**
     * @param  array<int,RecordView>  $views
     * @param  array<string,ModuleField>  $fields  the ones to show
     * @return array<int,array<int,array{label:string,value:string}>> by the key of the view
     */
    public function of(array $views, array $fields): array
    {
        $lines = array_map(static fn (): array => [], $views);
        $labels = [];

        foreach ($fields as $name => $field) {
            if ($field->value !== null) {
                $labels[$name] = $this->labels($views, $field);
            }
        }

        foreach ($views as $key => $view) {
            $own = count($labels) < count($fields) ? $this->properties($view) : [];

            foreach ($fields as $name => $field) {
                $value = $field->value === null
                    ? ($own[$name] ?? '')
                    : $this->format($field->data->kind, ($field->value)($view->record), $labels[$name]);

                if ($value !== '') {
                    $lines[$key][] = ['label' => $field->data->label, 'value' => $value];
                }
            }
        }

        return $lines;
    }

    /**
     * @return array<string,string> field name => what the record's page shows
     */
    private function properties(RecordView $view): array
    {
        $values = [];

        foreach ($view->blocks() as $block) {
            foreach ($block['items'] ?? [] as $item) {
                $values[$item['code']] = $item['value'];
            }
        }

        return $values;
    }

    /**
     * What the stored values of an added field are called: the options of a
     * choice, the names of the linked records a visitor may see.
     *
     * @param  array<int,RecordView>  $views
     * @return array<array-key,string>
     */
    private function labels(array $views, ModuleField $field): array
    {
        $form = $field->form;

        $class = ModuleFields::related($form);

        if (! $form instanceof BelongsToField || $class === null) {
            return ModuleFields::choices($form);
        }

        $values = array_filter(array_map(static fn (RecordView $view): mixed => ($field->value)($view->record), $views), is_scalar(...));

        if ($values === []) {
            return [];
        }

        $query = $this->pages->visible($class);
        $labels = [];

        foreach ($query->whereIn($query->getModel()->qualifyColumn($form->getValueColumn()), $values)->get() as $record) {
            $labels[(string) $record->getAttribute($form->getValueColumn())] = $this->pages->text($record, $form->getDisplayColumn());
        }

        return $labels;
    }

    /**
     * @param  array<array-key,string>  $labels
     */
    private function format(Kind $kind, mixed $value, array $labels): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        if ($kind->isChoice()) {
            $names = array_map(static fn (mixed $one): string => is_scalar($one) ? ($labels[(string) $one] ?? '') : '', (array) $value);

            return implode(', ', array_filter($names, static fn (string $name): bool => $name !== ''));
        }

        if ($kind === Kind::Date) {
            return Carbon::parse($value)->locale(app()->getLocale())->isoFormat('LL');
        }

        return is_scalar($value) ? (string) $value : '';
    }
}
