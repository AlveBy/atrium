<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\FilterRequest;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;
use Illuminate\Validation\Rule;

/**
 * A block that draws records of a data source (Atrium\Theme\Data\Source):
 * the editor picks the source, and the rest of the settings are its.
 */
abstract class DataBlock extends ThemeBlock
{
    /** The widest a column of the page gets, in rem, and the gap between the twelve. */
    private const PAGE_WIDTH = 72;

    private const COLUMN_GAP = 1.5;

    public function __construct(protected readonly Sources $sources) {}

    public function available(): bool
    {
        return $this->sources->all() !== [];
    }

    public function fields(): array
    {
        $labels = array_map(static fn (Source $source): string => $source->label(), $this->allowed());

        return [
            SelectField::make('source')->label(__('atrium-theme::builder.data.source'))->options($labels)->required()
                // Said even when there is nothing to offer: an empty list of
                // options would otherwise let any value through.
                ->rules([Rule::in(array_keys($labels))]),
        ];
    }

    public function variantBy(): ?string
    {
        return 'source';
    }

    public function variants(): array
    {
        $variants = [];

        foreach ($this->allowed() as $key => $source) {
            $variants[$key] = fn (): array => $this->settingsFor((string) $key, $source);
        }

        return $variants;
    }

    public function styles(): array
    {
        return [$this->css('data')];
    }

    /**
     * The settings of a block that draws this source.
     *
     * @return array<int,Field>
     */
    abstract protected function settingsFor(string $key, Source $source): array;

    /**
     * The source the settings name, with its key; null when it is gone.
     *
     * @param  array<array-key,mixed>  $settings
     * @return array{0:string,1:Source}|null
     */
    protected function source(array $settings): ?array
    {
        $key = $this->text($settings, 'source');
        $source = $this->sources->get($key);

        return $source === null ? null : [$key, $source];
    }

    /**
     * What the cards show besides the title.
     */
    protected function showField(Source $source): Field
    {
        $options = [
            Selection::PICTURE => __('atrium-theme::builder.data.picture'),
            Selection::DATE => __('atrium-theme::builder.data.date'),
            Selection::TEXT => __('atrium-theme::builder.data.text'),
        ];

        foreach ($source->fields() as $name => $field) {
            if ($field->shown) {
                $options[$name] = $field->label;
            }
        }

        return MultiSelectField::make('show')->label(__('atrium-theme::builder.data.show'))->options($options)
            ->default([Selection::PICTURE, Selection::DATE, Selection::TEXT])
            ->rules([Rule::in(array_keys($options))]);
    }

    /**
     * @param  array<array-key,mixed>  $settings
     * @return array<int,string>
     */
    protected function show(array $settings): array
    {
        return is_array($settings['show'] ?? null)
            ? array_values(array_filter($settings['show'], is_string(...)))
            : [Selection::PICTURE, Selection::DATE, Selection::TEXT];
    }

    /**
     * The fields the page's filter blocks offer for a source.
     *
     * @param  array<string,DataField>  $fields
     * @return array<string,DataField>
     */
    protected function pageFacets(BlockContext $context, string $key, array $fields): array
    {
        $facets = [];

        foreach ($context->settingsOf(FilterBlock::KEY) as $settings) {
            if (($settings['source'] ?? null) === $key) {
                $facets += FilterRequest::facets($settings['facets'] ?? null, $fields);
            }
        }

        return $facets;
    }

    /**
     * The width of a column that takes this many of the grid's twelve, in rem.
     */
    protected function columnWidth(int $span): float
    {
        return $span * (self::PAGE_WIDTH + self::COLUMN_GAP) / 12 - self::COLUMN_GAP;
    }

    /**
     * How a picture this wide is asked for: in CSS and in pixels.
     *
     * @return array{rem:float,px:int}
     */
    protected function picture(float $width): array
    {
        return ['rem' => round($width, 2), 'px' => (int) ceil($width * 16)];
    }

    /**
     * @return array<string,Source> the ones whoever is signed in may offer
     */
    private function allowed(): array
    {
        return array_filter($this->sources->all(), static fn (Source $source): bool => $source->allowed());
    }
}
