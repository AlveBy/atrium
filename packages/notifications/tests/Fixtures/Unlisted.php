<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests\Fixtures;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Model;

/**
 * A record of a module whose screens are not registered.
 */
final class Unlisted extends Model implements Administrable
{
    use InteractsWithAdmin;

    public static function getAdminLabel(): string
    {
        return 'Unlisted';
    }

    public static function getAdministrationFields(): array
    {
        return [];
    }

    public static function getAdministrationListColumns(): array
    {
        return [];
    }
}
