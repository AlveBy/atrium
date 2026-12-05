<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Http;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Scopes\SiteScope;
use Atrium\Admin\Support\Sites;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Replies;
use Atrium\Notifications\Links;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Reply;
use Atrium\Notifications\Threads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

/**
 * What Telegram and Slack send to the site: "/link CODE" from an
 * administrator, and replies to the bot's messages. Each request proves
 * itself with the channel's secret; nothing else is taken.
 */
final class WebhookController
{
    /** How old a Slack request may be, against replays. */
    private const SLACK_SECONDS = 300;

    public function __construct(private readonly Links $links, private readonly Sites $sites) {}

    public function telegram(Request $request, int $channel): Response
    {
        $channel = $this->channel($channel, 'telegram');
        abort_unless(hash_equals((string) $channel->reply_secret, (string) $request->header('X-Telegram-Bot-Api-Secret-Token')), 403);

        $message = $request->input('message');

        if (is_array($message)) {
            $chat = data_get($message, 'chat.id');
            $answered = data_get($message, 'reply_to_message.message_id');

            $this->hear(
                $channel,
                (string) data_get($message, 'text'),
                (string) data_get($message, 'from.id'),
                $chat.':'.data_get($message, 'message_id'),
                $answered === null ? null : $chat.':'.$answered,
            );
        }

        return response()->noContent();
    }

    public function slack(Request $request, int $channel): Response|JsonResponse
    {
        $channel = $this->channel($channel, 'slack');
        $time = (int) $request->header('X-Slack-Request-Timestamp');
        $signature = 'v0='.hash_hmac('sha256', 'v0:'.$time.':'.$request->getContent(), (string) $channel->reply_secret);
        abort_unless(abs(Carbon::now()->getTimestamp() - $time) <= self::SLACK_SECONDS && hash_equals($signature, (string) $request->header('X-Slack-Signature')), 403);

        // Asked once, when the owner puts the address in the app.
        if ($request->input('type') === 'url_verification') {
            return new JsonResponse(['challenge' => $request->input('challenge')]);
        }

        $event = $request->input('event');

        // A retry of what was taken already, the bot's own messages, edits.
        if ($request->hasHeader('X-Slack-Retry-Num') || ! is_array($event) || data_get($event, 'type') !== 'message'
            || data_get($event, 'bot_id') !== null || data_get($event, 'subtype') !== null) {
            return response()->noContent();
        }

        $to = data_get($event, 'channel');
        $ts = data_get($event, 'ts');
        $thread = data_get($event, 'thread_ts');

        $this->hear(
            $channel,
            htmlspecialchars_decode((string) data_get($event, 'text'), ENT_NOQUOTES),
            (string) data_get($event, 'user'),
            $to.':'.($thread ?? $ts),
            $thread === null || $thread === $ts ? null : $to.':'.$thread,
        );

        return response()->noContent();
    }

    /**
     * @param  string  $here  where the message was written: the bot answers there
     * @param  string|null  $answered  the bot's message it replies to
     */
    private function hear(Channel $channel, string $text, string $user, string $here, ?string $answered): void
    {
        // The framework's TrimStrings has trimmed it already.
        if (preg_match('/^\/?link(?:@\w+)?\s+([a-z0-9]{8})$/i', $text, $match) === 1) {
            $admin = $this->links->claim($match[1], $channel->driver, $user);
            $this->answer($channel, $here, $admin === null
                ? __('atrium-notifications::notifications.replies.bad_code')
                : __('atrium-notifications::notifications.replies.linked', ['name' => $admin->name]));

            return;
        }

        $reference = $answered === null ? null : Threads::referenceOf($channel, $answered);

        if ($reference === null || $text === '') {
            return;
        }

        $admin = $this->links->adminFor($channel->driver, $user);

        if ($admin === null) {
            $this->answer($channel, $here, __('atrium-notifications::notifications.replies.link_first'));

            return;
        }

        Hook::fire(Reply::EVENT, new Reply($channel, $here, $reference, $text, $admin));
    }

    private function answer(Channel $channel, string $here, string $text): void
    {
        $driver = app(Drivers::class)->find($channel->driver);

        if ($driver instanceof Replies) {
            $driver->answer($channel, $here, $text);
        }
    }

    /**
     * The channel the address names, on its own site from now on: the
     * administrator's roles of that site apply to the reply.
     */
    private function channel(int $id, string $driver): Channel
    {
        $channel = Channel::query()->withoutGlobalScope(SiteScope::class)->where('driver', $driver)->find($id);
        abort_if($channel === null || blank($channel->reply_secret), 404);

        $this->sites->setCurrent(Site::query()->findOrFail($channel->site_id));

        return $channel;
    }
}
