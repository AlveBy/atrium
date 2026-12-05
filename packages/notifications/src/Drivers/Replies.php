<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Drivers;

use Atrium\Notifications\Models\Channel;

/**
 * A messenger whose answers come back to the site: Telegram, and Slack with
 * a bot token.
 */
interface Replies
{
    /**
     * Readies the messenger to send replies to the site (Connect replies);
     * what to tell the owner. An exception says what is missing or wrong.
     */
    public function connect(Channel $channel): string;

    /**
     * The bot writes in a thread: $thread as the webhook gave it.
     */
    public function answer(Channel $channel, string $thread, string $text): void;
}
