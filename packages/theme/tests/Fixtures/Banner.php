<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\DateField;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A record whose page a condition is worked out on. It is never saved: its
 * attributes are what a test gives it, as a database would (no casts).
 */
class Banner extends Model implements Administrable
{
    use InteractsWithAdmin;

    protected $guarded = [];

    public static function getAdminLabel(): string
    {
        return 'Banners';
    }

    public static function getAdministrationListColumns(): array
    {
        return [];
    }

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('title')->label('Title'),
            NumberField::make('price')->label('Price'),
            NumberField::make('cost')->label('Cost')->column('cost_total'),
            CheckboxField::make('stocked')->label('Stocked'),
            CheckboxField::make('promoted')->label('Promoted')->checkedValue('Y'),
            DateField::make('starts')->label('Starts'),
            MultiSelectField::make('tags')->label('Tags')->options(['new' => 'New', 'sale' => 'Sale']),
            ImageField::make('picture')->label('Picture'),
            // The names the page keeps for itself, whatever their case.
            TextField::make('Language')->label('Own language'),
            TextField::make('сайт')->label('Own site'),
            TextField::make('meta_title')->label('Meta title')->tab('seo'),
            NumberField::make('rank')->label('Rank'),
        ];
    }
}
