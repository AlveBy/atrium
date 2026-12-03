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
 * A Telegram bot writes to one or more chats: the token from @BotFather, the
 * chat ids (a person, a group or a channel the bot was added to).
 */
final class Telegram implements Driver
{
    /** Telegram takes 4096 characters; the rest is left for the link. */
    private const LIMIT = 3800;

    public function __construct(private readonly Factory $http) {}

    public function label(): string
    {
        return 'Telegram';
    }

    public function check(array $data): array
    {
        $errors = [];

        if (preg_match('/^\d+:[A-Za-z0-9_-]{20,}$/', (string) ($data['token'] ?? '')) !== 1) {
            $errors['token'] = __('atrium-notifications::notifications.errors.telegram_token');
        }

        if (Channel::split((string) ($data['recipient'] ?? '')) === []) {
            $errors['recipient'] = __('atrium-notifications::notifications.errors.recipient');
        }

        return $errors;
    }

    public function send(Channel $channel, Message $message): string
    {
        $chats = $channel->recipients();

        foreach ($chats as $chat) {
            $this->http->timeout(config()->integer('atrium-notifications.timeout'))
                ->post('https://api.telegram.org/bot'.$channel->token.'/sendMessage', [
                    'chat_id' => $chat,
                    'text' => $this->text($message),
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ])
                ->throw();
        }

        return 'Sent to '.implode(', ', $chats);
    }

    /**
     * The message in Telegram's HTML: the title in bold, as many lines as fit,
     * and the link.
     */
    public function text(Message $message): string
    {
        $text = '<b>'.e($message->title).'</b>';

        foreach ($message->lines as $line) {
            $next = "\n".e($line);

            if (mb_strlen($text) + mb_strlen($next) > self::LIMIT) {
                $text .= "\n…";

                break;
            }

            $text .= $next;
        }

        if ($message->link !== null) {
            $text .= "\n\n".'<a href="'.e($message->link).'">'.e(__('atrium-notifications::notifications.message.open')).'</a>';
        }

        return $text;
    }
}
