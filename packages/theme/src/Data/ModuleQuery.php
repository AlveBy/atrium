<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Theme\Pages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * The conditions and the order of a selection, put on the query of a module.
 * A name that is not one of the module's filterable (or sortable) fields is
 * ignored: nothing a visitor sends is ever a column name. Values are bound.
 */
final class ModuleQuery
{
    public function __construct(
        private readonly Pages $pages,
        private readonly Hooks $hooks,
    ) {}

    /**
     * @param  Builder<Model>  $query
     * @param  array<string,ModuleField>  $fields
     * @param  array<int,Condition>  $conditions
     * @return array<int,class-string<Model>> the other models the query reads
     */
    public function filter(Builder $query, array $fields, array $conditions): array
    {
        $reads = [];

        foreach ($conditions as $condition) {
            $field = $fields[$condition->field] ?? null;

            if ($field === null || ! $field->data->filterable) {
                continue;
            }

            if ($field->value !== null) {
                // The package that added the field knows where its values are.
                $this->hooks->apply('atrium.query.filter', false, $query, $condition->field, match (true) {
                    $field->data->kind->isRange() => ['min' => $condition->min, 'max' => $condition->max],
                    $field->data->kind === Kind::Flag => $condition->values[0] ?? null,
                    default => $condition->values,
                });

                continue;
            }

            if (($read = $this->own($query, $field, $condition)) !== null) {
                $reads[] = $read;
            }
        }

        return $reads;
    }

    /**
     * Order the records as the selection asks, the ones without a value
     * last; the module's own order stays when it asks for none it has.
     *
     * @param  Builder<Model>  $query
     * @param  array<string,ModuleField>  $fields
     */
    public function sort(Builder $query, array $fields, string $sort, bool $descending): void
    {
        $model = $query->getModel();
        $direction = $descending ? 'desc' : 'asc';
        $field = $fields[$sort] ?? null;

        if ($field !== null && $field->data->sortable && $field->value !== null) {
            $query->reorder();
            $this->hooks->apply('atrium.query.sort', false, $query, $sort, $direction);
        } else {
            $column = match (true) {
                $sort === Selection::BY_TITLE => $this->pages->isTranslatable($model, 'name') ? 'name->'.app()->getLocale() : 'name',
                $field !== null && $field->data->sortable => $field->form->getColumn(),
                default => null,
            };

            if ($column === null) {
                return;
            }

            $column = $model->qualifyColumn($column);
            $query->reorder()
                ->orderByRaw($query->getQuery()->getGrammar()->wrap($column).' is null')
                ->orderBy($column, $direction);
        }

        // Equal values keep their places from page to page.
        $query->orderBy($model->getQualifiedKeyName());
    }

    /**
     * @param  Builder<Model>  $query
     * @return class-string<Model>|null the related model the condition reads
     */
    private function own(Builder $query, ModuleField $field, Condition $condition): ?string
    {
        $form = $field->form;
        $column = $query->getModel()->qualifyColumn($form->getColumn());
        $values = $condition->values;

        if ($field->data->kind->isRange()) {
            $this->range($query, $column, $field->data->kind, $condition);

            return null;
        }

        // A condition with nothing to choose from asks for nothing.
        if ($values === []) {
            return null;
        }

        if ($form instanceof CheckboxField) {
            $on = $form->getCheckedValue() ?? true;

            if ($values[0] === '1') {
                $query->where($column, $on);
            } else {
                $query->where(fn (Builder $off) => $off->whereNull($column)->orWhere($column, '!=', $on));
            }

            return null;
        }

        $related = ModuleFields::related($form);

        if ($form instanceof TreeSelectField && $related !== null) {
            $query->whereIn($column, $this->withDescendants($related, $form->getValueColumn(), $form->getParentColumn(), $values));

            return $related;
        }

        if ($field->data->kind === Kind::Links && $form instanceof BelongsToField) {
            $query->whereHas($form->getName(), fn (Builder $linked) => $linked->whereIn($linked->getModel()->qualifyColumn($form->getValueColumn()), $values));

            return $related;
        }

        if ($field->data->kind === Kind::Choices) {
            $query->where(function (Builder $any) use ($column, $values): void {
                foreach ($values as $value) {
                    $any->orWhereJsonContains($column, $value);

                    // A list of numbers may be stored as numbers.
                    if (ctype_digit($value)) {
                        $any->orWhereJsonContains($column, (int) $value);
                    }
                }
            });

            return null;
        }

        $query->whereIn($column, $values);

        return null;
    }

    /**
     * @param  Builder<Model>  $query
     */
    private function range(Builder $query, string $column, Kind $kind, Condition $condition): void
    {
        foreach (['>=' => $condition->min, '<=' => $condition->max] as $operator => $bound) {
            if ($bound === null) {
                continue;
            }

            if ($kind === Kind::Date) {
                $query->whereDate($column, $operator, $bound);

                continue;
            }

            // Cast: PostgreSQL takes no "1.5" for a column of whole numbers.
            $query->whereRaw($query->getQuery()->getGrammar()->wrap($column)." {$operator} cast(? as decimal(20,6))", [$bound]);
        }
    }

    /**
     * The sections and every section below them.
     *
     * @param  class-string<Model>  $tree
     * @param  array<int,string>  $sections
     * @return array<int,string>
     */
    private function withDescendants(string $tree, string $key, string $parent, array $sections): array
    {
        $children = [];

        foreach ($tree::query()->get([$key, $parent]) as $section) {
            $children[(string) $section->getAttribute($parent)][] = (string) $section->getAttribute($key);
        }

        $found = [];

        // The list grows while it is walked; a section met twice stops there.
        for ($i = 0; $i < count($sections); $i++) {
            if (! isset($found[$sections[$i]])) {
                $found[$sections[$i]] = $sections[$i];
                array_push($sections, ...($children[$sections[$i]] ?? []));
            }
        }

        return array_values($found);
    }
}
