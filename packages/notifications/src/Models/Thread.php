<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A message the bot sent about something that takes replies. Kept for
 * Threads::DAYS days: a reply to an older message, or to anything else, goes nowhere.
 *
 * @property int $notification_channel_id
 * @property string $external_id
 * @property string $reference
 */
class Thread extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'notification_threads';

    protected $fillable = ['notification_channel_id', 'external_id', 'reference'];
}
