<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Designs;

use Illuminate\Database\Eloquent\Model;

/**
 * What an install made, as it was then, to tell whether it was changed since.
 */
final class Fingerprint
{
    /**
     * The record's row as the database holds it now.
     */
    public static function of(Model $record): string
    {
        return self::value($record->newQueryWithoutScopes()->toBase()->where($record->getKeyName(), $record->getKey())->first());
    }

    public static function value(mixed $value): string
    {
        return sha1((string) json_encode($value));
    }
}
