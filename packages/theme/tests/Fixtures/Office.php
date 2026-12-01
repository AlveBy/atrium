<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\MapField;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A module with pages on the site and points on a map. Of its map fields the
 * first has no column and the second is translated, so neither is where its
 * places are.
 */
class Office extends Model implements Administrable
{
    use InteractsWithAdmin;

    protected $table = 'offices';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'routes' => 'array', 'location' => 'array'];
    }

    public static function getAdminLabel(): string
    {
        return 'Offices';
    }

    public static function getAdministrationListColumns(): array
    {
        return [];
    }

    public function isTranslatableAttribute(string $attribute): bool
    {
        return $attribute === 'routes';
    }

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('name')->label('Name'),
            SlugField::make('code')->label('Code'),
            MapField::make('showroom')->label('Showroom'),
            MapField::make('routes')->label('Routes'),
            MapField::make('location')->label('Location'),
            MapField::make('entrance')->label('Entrance'),
        ];
    }
}
