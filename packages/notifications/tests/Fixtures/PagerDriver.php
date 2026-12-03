<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests\Fixtures;

use Atrium\Notifications\Drivers\Driver;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;

final class PagerDriver implements Driver
{
    /** @var list<array{channel:int,message:Message}> */
    public static array $sent = [];

    public function label(): string
    {
        return 'Pager';
    }

    public function check(array $data): array
    {
        return [];
    }

    public function send(Channel $channel, Message $message): string
    {
        self::$sent[] = ['channel' => $channel->id, 'message' => $message];

        return 'Paged';
    }
}
