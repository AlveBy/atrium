<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Support;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;

/**
 * A module with a list on the site whose name cannot be read.
 */
final class Nameless extends Model
{
    public static function getPublicLabel(): string
    {
        throw new RuntimeException('No name.');
    }
}
