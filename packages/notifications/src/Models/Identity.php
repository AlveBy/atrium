<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * An administrator's account in a messenger, linked with a one-time code.
 *
 * @property int $id
 * @property int $admin_user_id
 * @property string $driver
 * @property string $external_id
 */
class Identity extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'notification_identities';

    protected $fillable = ['admin_user_id', 'driver', 'external_id'];
}
