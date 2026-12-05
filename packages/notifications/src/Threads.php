<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Thread;
use Illuminate\Support\Carbon;

/**
 * The bot's messages that carry a reference, by their id in the messenger
 * ("chat:message" in Telegram, "channel:ts" in Slack): a reply to one of
 * them is about that reference, for 30 days.
 */
final class Threads
{
    public const DAYS = 30;

    /**
     * Remembers a message the bot sent, and forgets those too old to answer.
     */
    public static function remember(Channel $channel, string $external, string $reference): void
    {
        Thread::query()->where('created_at', '<', Carbon::now()->subDays(self::DAYS))->delete();
        Thread::query()->create(['notification_channel_id' => $channel->id, 'external_id' => $external, 'reference' => $reference]);
    }

    /**
     * What a reply to this message of the channel is about, or null.
     */
    public static function referenceOf(Channel $channel, string $external): ?string
    {
        return Thread::query()
            ->where('notification_channel_id', $channel->id)
            ->where('external_id', $external)
            ->where('created_at', '>=', Carbon::now()->subDays(self::DAYS))
            ->latest('id')
            ->first()
            ?->reference;
    }
}
