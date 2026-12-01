<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Fixtures;

use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\BelongsToManyField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Atrium\Admin\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Cities of one site, each published for a while and named per language:
 * what a dependent list of a form offers.
 */
final class City extends Model implements Administrable
{
    use BelongsToSite, InteractsWithAdmin, Translatable;

    public $timestamps = false;

    protected $guarded = [];

    /** @var array<int,string> */
    protected array $translatable = ['name'];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'zone' => Zone::class, 'tags' => 'array'];
    }

    /**
     * @return BelongsToMany<Country,$this>
     */
    public function twinCountries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'city_country');
    }

    public static function getAdminLabel(): string
    {
        return 'Cities';
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label('Active')->default(true),
            TextField::make('name')->label('Name')->required(),
            SelectField::make('country')->label('Country')->options(['de' => 'Germany', 'fr' => 'France']),
            SelectField::make('zone')->label('Zone')->options(['north' => 'North', 'south' => 'South']),
            MultiSelectField::make('tags')->label('Tags')->options(['sea' => 'Sea', 'hills' => 'Hills']),
            BelongsToField::make('country_id')->label('State')->model(Country::class),
            BelongsToManyField::make('twin_countries')->label('Twinned with')->model(Country::class),
            TreeSelectField::make('region_id')->label('Region')->model(Region::class),
            TextField::make('code')->label('Code'),
            NumberField::make('population')->label('Population'),
            ImageField::make('picture')->label('Picture'),
            NumberField::make('sort')->label('Sort')->default(500),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [TextColumn::make('name')->label('Name')];
    }
}
