<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Fixtures;

use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\ContentField;
use Atrium\Admin\Fields\LayoutField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\WysiwygField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A module with a page of blocks and a text: where a form may stand.
 */
final class Notice extends Model implements Administrable
{
    use InteractsWithAdmin;

    protected $table = 'notices';

    public $timestamps = false;

    protected $fillable = ['title', 'layout', 'body', 'intro'];

    protected function casts(): array
    {
        return ['layout' => 'array', 'body' => 'array'];
    }

    public static function getAdminLabel(): string
    {
        return 'Notices';
    }

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('title')->label('Title'),
            LayoutField::make('layout')->label('Page'),
            WysiwygField::make('body')->label('Text'),
            ContentField::make('intro')->label('Intro'),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [TextColumn::make('title')->label('Title')];
    }
}
