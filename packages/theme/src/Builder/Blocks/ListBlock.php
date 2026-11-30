<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\DateField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\FilterRequest;
use Atrium\Theme\Data\Kind;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Illuminate\Pagination\Paginator;

/**
 * The records of a source as cards: which ones, in what order, how many to a
 * page and what a card shows. A filter block of the same source on the page
 * narrows them.
 */
final class ListBlock extends DataBlock
{
    public const KEY = 'list';

    private const PER_PAGE = 12;

    private const MAX_PER_PAGE = 48;

    /** No list has more pages, and no database an offset past a number it holds. */
    private const MAX_PAGE = 100000;

    /** A card of .cards is at least this wide, with this between two (theme.css). */
    private const CARD_WIDTH = 16;

    private const CARD_GAP = 1.25;

    public function label(): string
    {
        return __('atrium-theme::builder.types.list');
    }

    public function view(): string
    {
        return 'atrium-theme::builder.data.list';
    }

    public function fields(): array
    {
        return array_merge(parent::fields(), [
            NumberField::make('per_page')->label(__('atrium-theme::builder.data.per_page'))->min(1)->max(self::MAX_PER_PAGE)->default(self::PER_PAGE),
            CheckboxField::make('pages')->label(__('atrium-theme::builder.data.pages'))->default(true),
            CheckboxField::make('filtered')->label(__('atrium-theme::builder.data.filtered'))->default(true),
        ]);
    }

    public function dataFor(array $settings, BlockContext $context): ?array
    {
        $found = $this->source($settings);

        if ($found === null) {
            return null;
        }

        [$key, $source] = $found;
        $fields = $source->fields();
        $asked = ($settings['filtered'] ?? true)
            ? FilterRequest::conditions(request()->query(), $key, $source, $this->pageFacets($context, $key, $fields))
            : [];
        $paginated = $settings['pages'] ?? true;
        $pageName = 'page_'.$context->id;
        $perPage = is_numeric($settings['per_page'] ?? null) ? max(1, min(self::MAX_PER_PAGE, (int) $settings['per_page'])) : self::PER_PAGE;
        $anchor = 'list-'.$context->id;

        $items = $source->items(new Selection(
            [...$this->presets($fields, $settings), ...array_values($asked)],
            $this->text($settings, 'sort'),
            ($settings['direction'] ?? null) === 'desc',
            $perPage,
            $paginated ? min(self::MAX_PAGE, Paginator::resolveCurrentPage($pageName)) : 1,
            $pageName,
            $this->show($settings),
        ));

        $width = $this->columnWidth($context->span);
        $across = max(1, (int) floor(($width + self::CARD_GAP) / (self::CARD_WIDTH + self::CARD_GAP)));

        return [
            'id' => $anchor,
            'items' => $items->items(),
            'paginator' => $paginated ? $items->withQueryString()->fragment($anchor) : null,
            'filtered' => $asked !== [],
            'picture' => $this->picture(($width - ($across - 1) * self::CARD_GAP) / $across),
        ];
    }

    protected function settingsFor(string $key, Source $source): array
    {
        $sorts = [
            Selection::MODULE_ORDER => __('atrium-theme::builder.data.module_order'),
            Selection::BY_TITLE => __('atrium-theme::builder.data.title'),
        ];
        $only = [];

        foreach ($source->fields() as $name => $field) {
            if ($field->sortable) {
                $sorts[$name] = $field->label;
            }

            if ($field->filterable) {
                array_push($only, ...$this->presetFields($source, $field));
            }
        }

        $group = __('atrium-theme::builder.data.only');

        return [
            SelectField::make('sort')->label(__('atrium-theme::builder.data.sort'))->options($sorts)->default(Selection::MODULE_ORDER),
            SelectField::make('direction')->label(__('atrium-theme::builder.data.direction'))->options([
                'asc' => __('atrium-theme::builder.data.asc'),
                'desc' => __('atrium-theme::builder.data.desc'),
            ])->default('asc'),
            $this->showField($source),
            ...array_map(static fn (Field $field): Field => $field->withAttributes(['group' => $group]), $only),
        ];
    }

    /**
     * The settings that narrow a list to some of the records, by one field.
     *
     * @return array<int,Field>
     */
    private function presetFields(Source $source, DataField $field): array
    {
        $name = 'only__'.$field->name;

        if ($field->kind->isRange()) {
            return array_map(function (string $bound) use ($field, $name): Field {
                $input = $field->kind === Kind::Date ? DateField::make("{$name}__{$bound}") : NumberField::make("{$name}__{$bound}")->decimals(2);

                return $input->label(__("atrium-theme::builder.data.{$bound}", ['field' => $field->label]));
            }, ['from', 'to']);
        }

        $options = $field->kind === Kind::Flag
            ? ['1' => __('atrium-theme::builder.data.yes'), '0' => __('atrium-theme::builder.data.no')]
            : $source->options($field->name);

        return $options === [] ? [] : [SelectField::make($name)->label($field->label)->options($options)];
    }

    /**
     * What the editor narrowed the list to.
     *
     * @param  array<string,DataField>  $fields
     * @param  array<array-key,mixed>  $settings
     * @return array<int,Condition>
     */
    private function presets(array $fields, array $settings): array
    {
        $conditions = [];

        foreach ($fields as $name => $field) {
            if (! $field->filterable) {
                continue;
            }

            if ($field->kind->isRange()) {
                $condition = Condition::range($field, $settings["only__{$name}__from"] ?? null, $settings["only__{$name}__to"] ?? null);
            } else {
                $value = $settings["only__{$name}"] ?? null;
                $value = is_scalar($value) ? (string) $value : '';
                $condition = $value !== '' ? new Condition($name, [$value]) : null;
            }

            if ($condition !== null) {
                $conditions[] = $condition;
            }
        }

        return $conditions;
    }
}
