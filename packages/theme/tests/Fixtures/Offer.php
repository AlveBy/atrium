<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\BelongsToManyField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\ContentField;
use Atrium\Admin\Fields\DateField;
use Atrium\Admin\Fields\DateTimeField;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A module with pages on the site, records of its own for each site and a
 * field of every kind the data blocks of the site builder know.
 */
class Offer extends Model implements Administrable
{
    use BelongsToSite, InteractsWithAdmin;

    protected $table = 'offers';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'active_from' => 'datetime', 'active_to' => 'datetime', 'issued' => 'date', 'tags' => 'array', 'hit' => 'boolean'];
    }

    public static function getAdminLabel(): string
    {
        return 'Offers';
    }

    public static function getAdministrationListColumns(): array
    {
        return [];
    }

    public function similar(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'offers_similar', 'offer_id', 'similar_id');
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label('Active'),
            DateTimeField::make('active_from')->label('Published'),
            TextField::make('name')->label('Name'),
            SlugField::make('code')->label('Code'),
            TreeSelectField::make('section_id')->label('Section')->model(ProductSection::class),
            TextField::make('summary')->label('Summary'),
            NumberField::make('price')->label('Price'),
            NumberField::make('stock')->label('Stock'),
            DateField::make('issued')->label('Issued'),
            SelectField::make('color')->label('Color')->options(['silver' => 'Silver', 'black' => 'Black']),
            MultiSelectField::make('tags')->label('Tags')->options(['new' => 'New', 'sale' => 'Sale', '5' => 'Five']),
            BelongsToField::make('brand')->label('Brand')->model(Brand::class),
            BelongsToManyField::make('similar')->label('Similar')->model(self::class),
            CheckboxField::make('orderable')->label('Orderable')->checkedValue('Y'),
            CheckboxField::make('hit')->label('Hit'),
            ImageField::make('preview_picture')->label('Picture'),
            ContentField::make('preview_text')->label('Preview text'),
            TextField::make('meta_title')->label('Meta title'),
        ];
    }
}
