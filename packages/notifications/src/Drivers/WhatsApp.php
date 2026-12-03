<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Drivers;

use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use Illuminate\Http\Client\Factory;

/**
 * WhatsApp through Meta's Cloud API. A business may write first only with a
 * template Meta has approved, so the channel names one whose body has a
 * single parameter, {{1}}: the message goes there as one line.
 */
final class WhatsApp implements Driver
{
    public const API = 'https://graph.facebook.com/v21.0/';

    /** Meta takes 1024 characters in a parameter. */
    private const LIMIT = 1000;

    public function __construct(private readonly Factory $http) {}

    public function label(): string
    {
        return 'WhatsApp';
    }

    public function check(array $data): array
    {
        $errors = [];

        if (trim((string) ($data['token'] ?? '')) === '') {
            $errors['token'] = __('atrium-notifications::notifications.errors.token');
        }

        if (preg_match('/^\d{5,20}$/', (string) ($data['sender'] ?? '')) !== 1) {
            $errors['sender'] = __('atrium-notifications::notifications.errors.whatsapp_sender');
        }

        $phones = Channel::split((string) ($data['recipient'] ?? ''));

        if ($phones === [] || array_filter($phones, static fn (string $phone): bool => preg_match('/^\+?\d{7,15}$/', $phone) !== 1) !== []) {
            $errors['recipient'] = __('atrium-notifications::notifications.errors.whatsapp_recipient');
        }

        if (preg_match('/^[a-z0-9_]+(:[A-Za-z_]{2,10})?$/', (string) ($data['template'] ?? '')) !== 1) {
            $errors['template'] = __('atrium-notifications::notifications.errors.whatsapp_template');
        }

        return $errors;
    }

    public function send(Channel $channel, Message $message): string
    {
        [$template, $language] = explode(':', $channel->template.':en_US');
        $phones = array_map(static fn (string $phone): string => ltrim($phone, '+'), $channel->recipients());

        foreach ($phones as $phone) {
            $this->http->timeout(config()->integer('atrium-notifications.timeout'))->withToken((string) $channel->token)
                ->post(self::API.$channel->sender.'/messages', [
                    'messaging_product' => 'whatsapp',
                    'to' => $phone,
                    'type' => 'template',
                    'template' => [
                        'name' => $template,
                        'language' => ['code' => $language],
                        'components' => [[
                            'type' => 'body',
                            'parameters' => [['type' => 'text', 'text' => $this->text($message)]],
                        ]],
                    ],
                ])
                ->throw();
        }

        return 'Sent to '.implode(', ', $phones);
    }

    /**
     * The message as one line: Meta refuses a parameter with a line break, a
     * tab or more than four spaces in a row.
     */
    public function text(Message $message): string
    {
        $text = implode(' · ', [$message->title, ...$message->lines]);
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        $link = $message->link === null ? '' : ' '.$message->link;
        $room = self::LIMIT - mb_strlen($link);

        if (mb_strlen($text) > $room) {
            $text = mb_substr($text, 0, $room - 1).'…';
        }

        return $text.$link;
    }
}
