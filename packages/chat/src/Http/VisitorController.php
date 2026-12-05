<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Http;

use Atrium\Admin\Captcha\CaptchaManager;
use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Chat;
use Atrium\Chat\ChatSettings;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Atrium\Chat\Realtime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;

/**
 * What the widget talks to. No session and no CSRF token: the token the
 * first message gave the browser is the key to its conversation, sent in
 * the X-Atrium-Chat header. The IP address counts requests and is never
 * stored.
 */
final class VisitorController
{
    public const HEADER = 'X-Atrium-Chat';

    /** The most messages one answer carries; the widget asks again for the rest. */
    public const PAGE = 100;

    public function __construct(private readonly Chat $chat, private readonly Sites $sites) {}

    public function start(Request $request, CaptchaManager $captcha): JsonResponse
    {
        $this->enabled();

        $minute = 'atrium-chat:start:m:'.$request->ip();
        $hour = 'atrium-chat:start:h:'.$request->ip();
        abort_if(
            RateLimiter::tooManyAttempts($minute, config('atrium-chat.limits.conversations_per_minute')) || RateLimiter::tooManyAttempts($hour, config('atrium-chat.limits.conversations_per_hour')),
            429,
            __('atrium-chat::chat.errors.too_many'),
        );

        $ask = Setting::get('chat.ask_contact');
        $contact = $ask === ChatSettings::ALWAYS || ($ask === ChatSettings::OFFLINE && ! $this->chat->online($this->sites->current()->id));

        $data = $request->validate([
            'body' => ['required', 'string', 'max:'.Message::MAX_LENGTH],
            'name' => ['nullable', 'string', 'max:100'],
            'contact' => [$contact ? 'required' : 'nullable', 'string', 'max:191', 'regex:/^([^@\s]+@[^@\s]+\.[^@\s]+|\+?[0-9][0-9 ()-]{5,24})$/'],
            'locale' => ['nullable', 'string', 'max:12'],
            'page' => ['nullable', 'string', 'max:2000'],
            // Filled only by robots: people do not see it.
            'website' => ['prohibited'],
            ...$captcha->rules(),
        ]);

        RateLimiter::hit($minute, 60);
        RateLimiter::hit($hour, 3600);

        [$conversation, $token, $message] = $this->chat->start($data);

        return new JsonResponse([
            'conversation' => $conversation->uuid,
            'token' => $token,
            'messages' => [$message->toChat()],
            'state' => $this->chat->state($conversation),
        ], 201);
    }

    /**
     * The messages after an id. Nothing new is a 204 found in the cache,
     * without a query.
     */
    public function messages(Request $request, string $uuid): JsonResponse|Response
    {
        $after = (int) $request->query('after');

        if ($this->chat->nothingNew($uuid, $this->token($request), $after) === true) {
            return response()->noContent();
        }

        $conversation = $this->conversation($request, $uuid);
        $this->chat->remember($conversation);

        $messages = $conversation->messages()->with('admin')->where('id', '>', $after)->orderBy('id')->limit(self::PAGE)->get();

        if ($messages->isEmpty()) {
            return response()->noContent();
        }

        $conversation->forceFill(['visitor_read_id' => $messages->last()->id])->save();

        return new JsonResponse([
            'messages' => $messages->map(static fn (Message $message): array => $message->toChat())->all(),
            'state' => $this->chat->state($conversation),
        ]);
    }

    public function post(Request $request, string $uuid): JsonResponse
    {
        $conversation = $this->conversation($request, $uuid);

        abort_if($conversation->blocked_at !== null, 403, __('atrium-chat::chat.errors.blocked'));
        abort_unless($conversation->isOpen(), 409, __('atrium-chat::chat.errors.closed'));
        abort_if(RateLimiter::tooManyAttempts('atrium-chat:post:'.$uuid, config('atrium-chat.limits.messages_per_minute')), 429, __('atrium-chat::chat.errors.too_many'));
        abort_if($conversation->messages()->count() >= config('atrium-chat.limits.messages_per_conversation'), 409, __('atrium-chat::chat.errors.full'));

        $data = $request->validate(['body' => ['required', 'string', 'max:'.Message::MAX_LENGTH]]);
        RateLimiter::hit('atrium-chat:post:'.$uuid, 60);

        $message = $this->chat->fromVisitor($conversation, $data['body']);

        return new JsonResponse(['message' => $message->toChat(), 'state' => $this->chat->state($conversation)], 201);
    }

    /** "Forget me": the conversation and its messages are deleted at once. */
    /**
     * Lets the visitor's socket listen to their own conversation, and to
     * nothing else: the channel is the one of the conversation the token
     * opens.
     */
    public function socket(Request $request, string $uuid, Realtime $realtime): JsonResponse
    {
        $this->enabled();
        $conversation = $this->conversation($request, $uuid);
        $data = $request->validate(['socket_id' => ['required', 'string', 'regex:'.Realtime::SOCKET]]);
        $auth = $realtime->auth($conversation->site_id, Realtime::conversationChannel($conversation->uuid), $data['socket_id']);
        abort_if($auth === null, 404);

        return new JsonResponse($auth);
    }

    public function forget(Request $request, string $uuid): Response
    {
        $this->chat->forget($this->conversation($request, $uuid));

        return response()->noContent();
    }

    /**
     * Asked when the visitor opens the panel, not with every page (which
     * may come from the page cache): whether someone is online, and the
     * site's captcha for the first message.
     */
    public function open(CaptchaManager $captcha): JsonResponse
    {
        $this->enabled();

        return new JsonResponse([
            'online' => $this->chat->online($this->sites->current()->id),
            'captcha' => $captcha->enabled() ? (string) $captcha->driver()->widget() : null,
        ]);
    }

    public function script(): Response
    {
        return response((string) file_get_contents(Widget::SCRIPT), 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    private function enabled(): void
    {
        abort_unless(Setting::get('chat.enabled'), 404);
    }

    private function token(Request $request): string
    {
        $token = $request->headers->get(self::HEADER);

        if ($token === null || $token === '') {
            abort(401);
        }

        return $token;
    }

    private function conversation(Request $request, string $uuid): Conversation
    {
        $conversation = Conversation::query()
            ->where('uuid', $uuid)
            ->where('token_hash', Chat::hash($this->token($request)))
            ->first();
        abort_if($conversation === null, 404);

        return $conversation;
    }
}
