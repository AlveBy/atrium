<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Drivers;

use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Threads;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * A Telegram bot writes to one or more chats: the token from @BotFather, the
 * chat ids (a person, a group or a channel the bot was added to).
 *
 * Replies come to the site's webhook, which Connect replies sets with a
 * secret token of its own; a reply is a message that answers one the bot
 * sent ("chat:message").
 */
final class Telegram implements Driver, Replies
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
            $answer = $this->api()->post(self::url($channel, 'sendMessage'), [
                'chat_id' => $chat,
                'text' => $this->text($message),
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ])->throw();

            if ($message->reference !== null) {
                Threads::remember($channel, $answer->json('result.chat.id').':'.$answer->json('result.message_id'), $message->reference);
            }
        }

        return 'Sent to '.implode(', ', $chats);
    }

    public function connect(Channel $channel): string
    {
        $secret = Str::random(64);
        $answer = $this->api()->post(self::url($channel, 'setWebhook'), [
            'url' => route('atrium-notifications.telegram', ['channel' => $channel->id]),
            'secret_token' => $secret,
            'allowed_updates' => ['message'],
        ])->throw();

        if ($answer->json('ok') !== true) {
            throw new RuntimeException('Telegram refused the webhook: '.$answer->json('description', 'unknown error'));
        }

        $channel->forceFill(['reply_secret' => $secret])->save();

        return __('atrium-notifications::notifications.replies.telegram_connected');
    }

    public function answer(Channel $channel, string $thread, string $text): void
    {
        [$chat, $message] = explode(':', $thread);

        $this->api()->post(self::url($channel, 'sendMessage'), [
            'chat_id' => $chat,
            'text' => $text,
            'reply_parameters' => ['message_id' => (int) $message, 'allow_sending_without_reply' => true],
        ])->throw();
    }

    private function api(): PendingRequest
    {
        return $this->http->timeout(config()->integer('atrium-notifications.timeout'));
    }

    private static function url(Channel $channel, string $method): string
    {
        return 'https://api.telegram.org/bot'.$channel->token.'/'.$method;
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
