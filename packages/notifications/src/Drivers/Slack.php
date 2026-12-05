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
use Illuminate\Http\Client\Response;
use RuntimeException;

/**
 * Slack, one of two ways: an incoming webhook (its address is the token, the
 * channel is the one the webhook was made for), or a bot token (xoxb-...)
 * with the channels to write to.
 */
final class Slack implements Driver, Replies
{
    public function __construct(private readonly Factory $http) {}

    public function label(): string
    {
        return 'Slack';
    }

    public function check(array $data): array
    {
        $token = (string) ($data['token'] ?? '');

        if (Channel::split((string) ($data['recipient'] ?? '')) === []) {
            return str_starts_with($token, 'https://') && filter_var($token, FILTER_VALIDATE_URL) !== false
                ? []
                : ['token' => __('atrium-notifications::notifications.errors.slack_webhook')];
        }

        return str_starts_with($token, 'xox') ? [] : ['token' => __('atrium-notifications::notifications.errors.slack_token')];
    }

    public function send(Channel $channel, Message $message): string
    {
        $channels = $channel->recipients();

        if ($channels === []) {
            $this->http->timeout(config()->integer('atrium-notifications.timeout'))->post((string) $channel->token, ['text' => $this->text($message)])->throw();

            return 'Sent to the webhook';
        }

        foreach ($channels as $to) {
            $answer = $this->post($channel, ['channel' => $to, 'text' => $this->text($message)]);

            if ($message->reference !== null) {
                Threads::remember($channel, $answer->json('channel').':'.$answer->json('ts'), $message->reference);
            }
        }

        return 'Sent to '.implode(', ', $channels);
    }

    /**
     * Slack sends nothing anywhere by itself: the owner puts the site's
     * address in the app's Event Subscriptions, and the signing secret in
     * the channel, which this checks.
     */
    public function connect(Channel $channel): string
    {
        if ($channel->recipients() === []) {
            throw new RuntimeException(__('atrium-notifications::notifications.replies.slack_webhook'));
        }

        if (blank($channel->reply_secret)) {
            throw new RuntimeException(__('atrium-notifications::notifications.replies.slack_secret'));
        }

        return __('atrium-notifications::notifications.replies.slack_connect', ['url' => route('atrium-notifications.slack', ['channel' => $channel->id])]);
    }

    public function answer(Channel $channel, string $thread, string $text): void
    {
        [$to, $ts] = explode(':', $thread);

        $this->post($channel, ['channel' => $to, 'thread_ts' => $ts, 'text' => $this->escape($text)]);
    }

    /**
     * @param  array<string,string>  $data
     */
    private function post(Channel $channel, array $data): Response
    {
        $answer = $this->http->timeout(config()->integer('atrium-notifications.timeout'))->withToken((string) $channel->token)
            ->post('https://slack.com/api/chat.postMessage', $data)
            ->throw();

        // Slack answers 200 to a refused message too, with ok: false.
        if ($answer->json('ok') !== true) {
            throw new RuntimeException('Slack refused the message to '.$data['channel'].': '.$answer->json('error', 'unknown error'));
        }

        return $answer;
    }

    /**
     * The message in Slack's mrkdwn: the title in bold, the lines, the link.
     */
    private function text(Message $message): string
    {
        $text = '*'.$this->escape($message->title).'*';

        foreach ($message->lines as $line) {
            $text .= "\n".$this->escape($line);
        }

        if ($message->link !== null) {
            $text .= "\n\n<".$message->link.'|'.$this->escape(__('atrium-notifications::notifications.message.open')).'>';
        }

        return $text;
    }

    private function escape(string $text): string
    {
        return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $text);
    }
}
