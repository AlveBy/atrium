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
use Atrium\Admin\Fields\DateField;
use Atrium\Admin\Fields\DateTimeField;
use Atrium\Admin\Fields\DisplayField;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Where requests from the site land: a field of every kind a form can fill,
 * and every kind it must leave alone.
 *
 * @property int $id
 */
final class Inquiry extends Model implements Administrable
{
    use InteractsWithAdmin;

    public $timestamps = false;

    protected $guarded = [];

    protected $hidden = ['passport'];

    /** @var array<string,array<int,string>> rules a test adds to the module's own */
    public static array $extraRules = [];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'urgent' => 'boolean',
            'subscribed' => 'boolean',
            'amount' => 'decimal:2',
            'due_on' => 'date',
            'due_at' => 'datetime',
            'tags' => 'array',
        ];
    }

    /**
     * @return BelongsToMany<City,$this>
     */
    public function branchCities(): BelongsToMany
    {
        return $this->belongsToMany(City::class, 'city_inquiry');
    }

    public static function usesAdminSchedule(): bool
    {
        return false;
    }

    public static function getCreateValidationRules(): array
    {
        return self::$extraRules;
    }

    public static function getAdminLabel(): string
    {
        return 'Inquiries';
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label('Active')->default(true),
            TextField::make('title')->label('Title')->required()->maxLength(40),
            TextareaField::make('details')->label('Details'),
            NumberField::make('amount')->label('Amount'),
            DateField::make('due_on')->label('Due on'),
            DateTimeField::make('due_at')->label('Due at'),
            CheckboxField::make('urgent')->label('Urgent'),
            CheckboxField::make('subscribed')->label('Subscribed')->default(true),
            SelectField::make('kind')->label('Kind')->options(['order' => 'Order', 'delivery' => 'Delivery']),
            SelectField::make('stage')->label('Stage')->options(['new' => 'New', 'done' => 'Done'])->default('new'),
            MultiSelectField::make('tags')->label('Tags')->options(['gift' => 'Gift', 'bulk' => 'Bulk']),
            BelongsToField::make('city_id')->label('City')->model(City::class),
            BelongsToManyField::make('branch_cities')->label('Branches')->model(City::class),
            TreeSelectField::make('region_id')->label('Region')->model(Region::class),
            SlugField::make('slug')->label('Address')->from('title'),
            // From here on nothing a visitor may fill.
            TextField::make('active_from')->label('Active from'),
            TextField::make('active_to')->label('Active to'),
            TextField::make('publish_at')->label('Publish at'),
            TextField::make('unpublish_at')->label('Unpublish at'),
            NumberField::make('sort')->label('Sort')->default(500),
            TextField::make('site_id')->label('Site'),
            TextField::make('meta_title')->label('Meta title'),
            TextField::make('canonical')->label('Canonical')->tab('seo'),
            TextField::make('total')->label('Total')->readonly(),
            TextField::make('number')->label('Number')->disabled(),
            TextField::make('pin')->label('PIN')->password(),
            TextField::make('access_token')->label('Token'),
            TextField::make('passport')->label('Passport'),
            ImageField::make('picture')->label('Picture'),
            TreeSelectField::make('region_ids')->label('Regions')->model(Region::class)->multiple(),
            BelongsToField::make('language_id')->label('Language')->model(Language::class),
            BelongsToField::make('country_code')->label('Country')->model(Country::class)->valueColumn('code'),
            TreeSelectField::make('region_name')->label('Region by name')->model(Region::class)->valueColumn('name'),
            TextField::make('internal')->label('Internal')->hideOnCreate(),
            DisplayField::make('summary')->label('Summary'),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [TextColumn::make('title')->label('Title')];
    }
}
