<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Fields\MapField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Maps\Location;
use Atrium\Admin\Maps\Maps;
use Atrium\Admin\Maps\Pin;
use Atrium\Theme\Data\HasPlaces;
use Atrium\Theme\Data\Sources;
use Closure;
use Illuminate\Validation\Rule;

/**
 * A map of one place, with the address under it, or of every place of a
 * module's records (Atrium\Theme\Data\HasPlaces), on the chosen provider or
 * the site's. One place on OpenStreetMap is a frame of openstreetmap.org with
 * a link to the full map; the rest is drawn by <x-atrium::map>. Either is
 * loaded when it comes into view.
 */
final class MapBlock extends ThemeBlock
{
    private const ZOOM = 15;

    private const MAX_ZOOM = 19;

    private const PLACES = 100;

    private const MAX_PLACES = 500;

    /** "48.8584, 2.2945": what the block keeps as its point. */
    private const POINT = '/^\s*-?\d{1,2}(?:\.\d+)?\s*,\s*-?\d{1,3}(?:\.\d+)?\s*$/';

    public function __construct(private readonly Sources $sources) {}

    public function label(): string
    {
        return __('atrium-theme::builder.types.map');
    }

    public function fields(): array
    {
        $modules = array_map(static fn (HasPlaces $source): string => $source->label(), $this->offered());

        return [
            SelectField::make('source')
                ->label(__('atrium-theme::builder.map.source'))
                ->options($modules)
                ->hint(__('atrium-theme::builder.map.source_hint'))
                // A select with nothing to offer would take any value.
                ->rules([Rule::in(array_keys($modules))]),
            SelectField::make('provider')
                ->label(__('atrium-theme::builder.map.provider'))
                ->options(Maps::names())
                ->hint(__('atrium-theme::builder.map.provider_hint')),
            NumberField::make('zoom')
                ->label(__('atrium-theme::builder.fields.zoom'))
                ->min(0)
                ->max(self::MAX_ZOOM)
                ->rules('integer')
                ->default(self::ZOOM),
        ];
    }

    public function variantBy(): string
    {
        return 'source';
    }

    public function variants(): array
    {
        // No module chosen: one place, as the block has always had.
        $variants = ['' => fn (): array => [
            MapField::make('point')
                ->label(__('atrium-theme::builder.fields.point'))
                ->required()
                ->rules([function (string $attribute, mixed $value, Closure $fail): void {
                    if ($this->point($value) === null) {
                        $fail(__('atrium-theme::builder.map.invalid_point'));
                    }
                }]),
            TextField::make('address')->label(__('atrium-theme::builder.fields.address'))->maxLength(255),
        ]];

        foreach (array_keys($this->offered()) as $key) {
            $variants[$key] = static fn (): array => [
                NumberField::make('limit')
                    ->label(__('atrium-theme::builder.map.limit'))
                    ->min(1)
                    ->max(self::MAX_PLACES)
                    ->rules('integer')
                    ->default(self::PLACES),
            ];
        }

        return $variants;
    }

    public function translatable(): array
    {
        return ['address'];
    }

    public function view(): string
    {
        return 'atrium-theme::builder.blocks.map';
    }

    public function data(array $settings): ?array
    {
        $source = $this->text($settings, 'source');
        $provider = $this->text($settings, 'provider');
        $provider = $provider === '' ? null : $provider;
        $zoom = $this->number($settings, 'zoom', self::ZOOM, 0, self::MAX_ZOOM);

        if ($source !== '') {
            $records = $this->sources->get($source);
            $pins = $records instanceof HasPlaces
                ? $records->places($this->number($settings, 'limit', self::PLACES, 1, self::MAX_PLACES))
                : [];

            return $pins === [] ? null : ['pins' => $pins, 'provider' => $provider, 'zoom' => $zoom, 'address' => ''];
        }

        $point = $this->point($settings['point'] ?? null);

        if ($point === null) {
            return null;
        }

        $address = $this->text($settings, 'address');

        if (app(Maps::class)->browser($provider)['provider'] !== Maps::OSM) {
            return ['pins' => [new Pin($point)], 'provider' => $provider, 'zoom' => $zoom, 'address' => $address];
        }

        return $this->frame($point->latitude, $point->longitude, $zoom) + ['address' => $address];
    }

    public function styles(): array
    {
        return [$this->css('map')];
    }

    /**
     * The frame of openstreetmap.org around a place, and its full map.
     *
     * @return array{src:string,href:string}
     */
    private function frame(float $latitude, float $longitude, int $zoom): array
    {
        // Two tiles across at this zoom, in a frame twice as wide as high.
        $width = 720 / 2 ** $zoom;
        $height = $width / 2 * cos(deg2rad($latitude));
        $box = [
            max(-180.0, $longitude - $width / 2),
            max(-90.0, $latitude - $height / 2),
            min(180.0, $longitude + $width / 2),
            min(90.0, $latitude + $height / 2),
        ];
        $marker = $this->degrees($latitude).','.$this->degrees($longitude);

        return [
            'src' => 'https://www.openstreetmap.org/export/embed.html?'.http_build_query([
                'bbox' => implode(',', array_map($this->degrees(...), $box)),
                'layer' => 'mapnik',
                'marker' => $marker,
            ]),
            'href' => 'https://www.openstreetmap.org/?'.http_build_query([
                'mlat' => $this->degrees($latitude),
                'mlon' => $this->degrees($longitude),
            ])."#map={$zoom}/{$this->degrees($latitude)}/{$this->degrees($longitude)}",
        ];
    }

    /**
     * The modules whoever is signed in may put on a map.
     *
     * @return array<string,HasPlaces>
     */
    private function offered(): array
    {
        return array_filter(
            $this->sources->all(),
            static fn (mixed $source): bool => $source instanceof HasPlaces && $source->hasPlaces() && $source->allowed(),
        );
    }

    /**
     * A whole number of the settings, brought into its range.
     *
     * @param  array<array-key,mixed>  $settings
     */
    private function number(array $settings, string $name, int $default, int $min, int $max): int
    {
        $value = $settings[$name] ?? null;

        return is_numeric($value) ? max($min, min($max, (int) $value)) : $default;
    }

    private function point(mixed $value): ?Location
    {
        return is_string($value) && preg_match(self::POINT, $value) === 1 ? Location::from($value) : null;
    }

    /** Never in the exponent notation PHP prints small numbers in. */
    private function degrees(float $value): string
    {
        return number_format($value, 6, '.', '');
    }
}
