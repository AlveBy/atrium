<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Drivers;

use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;

/**
 * A messenger. Drivers are registered in `atrium.notifications.drivers`
 * under their key (telegram, slack, whatsapp); another module adds its own
 * the same way.
 */
interface Driver
{
    public function label(): string;

    /**
     * What the channel form must hold for this driver, by column: an error
     * message for every column that is missing or wrong. $data is the
     * channel as it will be saved, the token included even when the form
     * left it empty to keep the saved one.
     *
     * @param  array<string,mixed>  $data
     * @return array<string,string>
     */
    public function check(array $data): array;

    /**
     * Sends the message; an exception means it did not go. What it returns
     * goes to the exchange log as what was done.
     */
    public function send(Channel $channel, Message $message): string;
}
