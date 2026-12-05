<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

use Atrium\Admin\Models\AdminUser;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Replies;
use Atrium\Notifications\Models\Channel;

/**
 * A linked administrator answered, in Telegram or Slack, a message the bot
 * sent with a reference. Fired as EVENT; the module the reference belongs
 * to takes it ("chat:{uuid}" is the site chat's), checks the
 * administrator's rights and may answer back in the thread.
 */
final class Reply
{
    public const EVENT = 'atrium.notifications.replied';

    /**
     * @param  string  $thread  where the reply was written, for answer()
     * @param  string  $reference  what the answered message was about
     */
    public function __construct(
        public readonly Channel $channel,
        public readonly string $thread,
        public readonly string $reference,
        public readonly string $text,
        public readonly AdminUser $admin,
    ) {}

    /** telegram or slack. */
    public function driver(): string
    {
        return $this->channel->driver;
    }

    /**
     * The bot answers in the thread, to say why a reply went nowhere.
     */
    public function answer(string $text): void
    {
        $driver = app(Drivers::class)->find($this->channel->driver);

        if ($driver instanceof Replies) {
            $driver->answer($this->channel, $this->thread, $text);
        }
    }
}
