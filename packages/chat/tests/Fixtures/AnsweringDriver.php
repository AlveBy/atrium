<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests\Fixtures;

use Atrium\Notifications\Drivers\Driver;
use Atrium\Notifications\Drivers\Replies;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;

/**
 * A messenger that writes down what the bot answers in a thread.
 */
final class AnsweringDriver implements Driver, Replies
{
    /** @var list<array{0:string,1:string}> */
    public array $answers = [];

    public function label(): string
    {
        return 'Answering';
    }

    public function check(array $data): array
    {
        return [];
    }

    public function send(Channel $channel, Message $message): string
    {
        return 'Sent';
    }

    public function connect(Channel $channel): string
    {
        return 'Connected';
    }

    public function answer(Channel $channel, string $thread, string $text): void
    {
        $this->answers[] = [$thread, $text];
    }
}
