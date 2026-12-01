<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Cache\Card;
use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\MapField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Http\Controllers\AdminController;
use Atrium\Admin\Maps\Location;
use Atrium\Admin\Maps\Pin;
use Atrium\Theme\Pages;
use Atrium\Theme\RecordView;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

/**
 * A module whose records have pages on the site. What it lists for a visitor
 * is what has such a page now: active, inside its active period, of the
 * current site and written in the current language.
 */
final class ModuleSource implements HasPlaces
{
    /** The values a field offers to choose from, at most. */
    public const MAX_OPTIONS = 200;

    /** @var array<string,ModuleField>|null */
    private ?array $fields = null;

    /**
     * @param  class-string<Model&Administrable>  $model
     */
    public function __construct(
        private readonly string $key,
        private readonly string $model,
        private readonly Pages $pages,
        private readonly RecordCache $cache,
        private readonly Permissions $permissions,
        private readonly ModuleFields $moduleFields,
        private readonly ModuleQuery $moduleQuery,
        private readonly Lines $lines,
    ) {}

    public function label(): string
    {
        return $this->model::getAdminLabel();
    }

    public function allowed(): bool
    {
        return $this->permissions->currentMay($this->key, Permissions::VIEW) !== false;
    }

    public function fields(): array
    {
        return array_map(static fn (ModuleField $field): DataField => $field->data, $this->moduleFields());
    }

    public function options(string $field): array
    {
        $found = $this->moduleFields()[$field] ?? null;

        if ($found === null || ! $found->data->kind->isChoice()) {
            return [];
        }

        $form = $found->form;

        $related = ModuleFields::related($form);

        if ($form instanceof TreeSelectField && $related !== null) {
            return $this->sections($related, $form);
        }

        if ($form instanceof BelongsToField && $related !== null) {
            return $this->records($related, $form->getValueColumn(), $form->getDisplayColumn());
        }

        return ModuleFields::choices($form);
    }

    public function items(Selection $selection): LengthAwarePaginator
    {
        $fields = $this->moduleFields();
        $query = $this->listed();
        $reads = $this->moduleQuery->filter($query, $fields, $selection->conditions);
        $this->moduleQuery->sort($query, $fields, $selection->sort, $selection->descending);
        $shown = $this->shown($selection->show);

        // An empty list changes too, when a record appears.
        $this->cache->markRead(array_map(static fn (string $class): string => 'list:'.$class, [$this->model, ...$reads]));

        if ($this->pages->isCached($this->model)) {
            $page = $this->cache->paginate($query, $selection->perPage, $selection->pageName, $selection->page, dependsOn: $reads);
            $views = array_map(fn (Card $card): RecordView => RecordView::fromCard($card, $this->pages), $page->items());
        } else {
            $page = $query->paginate($selection->perPage, ['*'], $selection->pageName, $selection->page);
            $records = $query->getModel()->newCollection($page->items());

            if (array_filter($shown, static fn (ModuleField $field): bool => $field->value === null) !== []) {
                $this->pages->preloadLinks($records);
            }

            $views = array_map(fn (Model $record): RecordView => new RecordView($record, $this->pages), $records->all());
        }

        $items = $this->cards($views, $shown, $selection->show);
        $this->pages->forgetLinks();

        return new LengthAwarePaginator($items, $page->total(), $selection->perPage, $selection->page, [
            'path' => Paginator::resolveCurrentPath(),
            'pageName' => $selection->pageName,
        ]);
    }

    public function item(string $id, array $show): ?Item
    {
        // PostgreSQL refuses to compare a numeric key with other text.
        if ((new $this->model)->getKeyType() === 'int' && ! ctype_digit($id)) {
            return null;
        }

        $this->cache->markRead(['list:'.$this->model]);
        $views = $this->pages->records($this->listed()->whereKey($id));

        return $this->cards($views, $this->shown($show), $show)[0] ?? null;
    }

    public function hasPlaces(): bool
    {
        return $this->placeColumn() !== null;
    }

    public function places(int $limit): array
    {
        $column = $this->placeColumn();

        if ($column === null) {
            return [];
        }

        $query = $this->listed();
        $query->whereNotNull($query->getModel()->qualifyColumn($column))->limit($limit);
        $this->cache->markRead(['list:'.$this->model]);
        $pins = [];

        foreach ($this->pages->records($query) as $view) {
            $location = Location::from($view->record->getAttribute($column));

            if ($location !== null) {
                $pins[] = new Pin($location, $view->title(), $view->url());
            }
        }

        return $pins;
    }

    public function picker(string $name, string $searchUrl): Field
    {
        return BelongsToField::make($name)->model($this->model)->searchRoute($searchUrl);
    }

    public function search(string $text, int $page): array
    {
        return BelongsToField::make('record')->model($this->model)->search($text, $page);
    }

    /**
     * The column of the first map field of the module's form the database has.
     */
    private function placeColumn(): ?string
    {
        $model = new $this->model;

        foreach (AdminController::fieldsOf($this->model) as $field) {
            $column = $field->getColumn();

            if ($field instanceof MapField && isset($this->pages->columns($model)[$column]) && ! $this->pages->isTranslatable($model, $column)) {
                return $column;
            }
        }

        return null;
    }

    /**
     * @return array<string,ModuleField>
     */
    private function moduleFields(): array
    {
        return $this->fields ??= $this->moduleFields->of($this->model);
    }

    /**
     * The records a visitor may open a page of, in the current language.
     *
     * @return Builder<Model>
     */
    private function listed(): Builder
    {
        $query = $this->pages->visible($this->model);
        $model = $query->getModel();

        foreach (['name', 'code'] as $attribute) {
            $translated = $this->pages->isTranslatable($model, $attribute);

            // An address is made of the code; a translated name has to be
            // written in the language too.
            if ($translated || $attribute === 'code') {
                $column = $model->qualifyColumn($translated ? $attribute.'->'.app()->getLocale() : $attribute);
                $query->whereNotNull($column)->where($column, '!=', '');
            }
        }

        return $query;
    }

    /**
     * The fields a card is asked to show, in the form's order.
     *
     * @param  array<int,string>  $show
     * @return array<string,ModuleField>
     */
    private function shown(array $show): array
    {
        return array_filter(
            $this->moduleFields(),
            static fn (ModuleField $field, string $name): bool => $field->data->shown && in_array($name, $show, true),
            ARRAY_FILTER_USE_BOTH,
        );
    }

    /**
     * Only the parts that were asked for are worked out.
     *
     * @param  array<int,RecordView>  $views
     * @param  array<string,ModuleField>  $fields
     * @param  array<int,string>  $show
     * @return array<int,Item>
     */
    private function cards(array $views, array $fields, array $show): array
    {
        $lines = $this->lines->of($views, $fields);

        return array_map(static fn (RecordView $view, array $line): Item => new Item(
            $view->title(),
            (string) $view->url(),
            in_array(Selection::PICTURE, $show, true) ? $view->thumbnail() : null,
            in_array(Selection::DATE, $show, true) ? $view->date() : null,
            in_array(Selection::TEXT, $show, true) ? $view->teaser() : null,
            $line,
        ), $views, $lines);
    }

    /**
     * @param  class-string<Model>  $class
     * @return array<array-key,string>
     */
    private function records(string $class, string $value, string $display): array
    {
        $this->cache->markRead(['list:'.$class]);
        $options = [];

        foreach ($this->pages->visible($class)->limit(self::MAX_OPTIONS)->get() as $record) {
            if (($label = $this->pages->text($record, $display)) !== '') {
                $options[$record->getAttribute($value)] = $label;
            }
        }

        return $options;
    }

    /**
     * The sections as a list that shows which is below which.
     *
     * @param  class-string<Model>  $tree
     * @return array<array-key,string>
     */
    private function sections(string $tree, TreeSelectField $form): array
    {
        $this->cache->markRead(['list:'.$tree]);
        $sections = $this->pages->visible($tree)->get()->keyBy($form->getValueColumn());
        $children = [];

        foreach ($sections as $key => $section) {
            $parent = $section->getAttribute($form->getParentColumn()) ?? '';
            // One below a section that is not shown stands on its own.
            $children[$sections->has($parent) ? $parent : ''][] = $key;
        }

        $options = [];
        $walk = function (string $parent, int $depth) use (&$walk, &$options, $children, $sections, $form): void {
            foreach ($children[$parent] ?? [] as $key) {
                if (($label = $this->pages->text($sections[$key], $form->getDisplayColumn())) !== '') {
                    $options[$key] = str_repeat('— ', $depth).$label;
                }

                $walk((string) $key, $depth + 1);
            }
        };
        $walk('', 0);

        return array_slice($options, 0, self::MAX_OPTIONS, true);
    }
}
