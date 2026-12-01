<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Fixtures;

use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A module with ways of its own: a `getTranslation()` without translatable
 * attributes, and a number for a title.
 */
final class Label extends Model implements Administrable
{
    use InteractsWithAdmin;

    public $timestamps = false;

    protected $table = 'countries';

    protected $guarded = [];

    public static function getAdminLabel(): string
    {
        return 'Labels';
    }

    public static function getAdminRoutePrefix(): string
    {
        return 'labels';
    }

    /**
     * @return int
     */
    public function getAdminTitle()
    {
        return (int) $this->code;
    }

    public function getTranslation(string $key, string $locale): string
    {
        return "{$key} in {$locale}";
    }

    public static function getAdministrationFields(): array
    {
        return [TextField::make('name')->label('Name')];
    }

    public static function getAdministrationListColumns(): array
    {
        return [TextColumn::make('name')->label('Name')];
    }
}
