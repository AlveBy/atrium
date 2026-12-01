<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures\Designs;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A record all sites share, deleted for good: it has no trash. A test may
 * have it refuse to be deleted.
 */
class Tag extends Model implements Administrable
{
    use InteractsWithAdmin;

    /** Whether a tag refuses to go. */
    public static bool $keep = false;

    protected $table = 'design_tags';

    protected $guarded = [];

    public static function getAdminLabel(): string
    {
        return 'Tags';
    }

    public static function getAdministrationFields(): array
    {
        return [TextField::make('name')->label('Name')];
    }

    public static function getAdministrationListColumns(): array
    {
        return [];
    }

    public static function usesAdminTrash(): bool
    {
        return false;
    }

    public function beforeAdminDelete(): bool
    {
        return ! self::$keep;
    }
}
