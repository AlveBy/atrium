<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Admin;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Atrium\Chat\Realtime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The operator's screen: the conversations of the site picked in the
 * panel, one of them open, and the answer field. It asks for news every
 * few seconds, and while it does its operator counts as online.
 *
 * `chat.view` reads, `chat.update` answers, takes, closes and blocks.
 */
final class ChatController
{
    public const VIEW = 'chat.view';

    public const UPDATE = 'chat.update';

    public const FILTERS = ['waiting', 'mine', 'open', 'closed'];

    /** Conversations in the list. */
    public const LIST = 50;

    public function __construct(private readonly Chat $chat, private readonly Sites $sites) {}

    public function index(Request $request, Realtime $realtime): Response
    {
        $user = $this->authorize($request, self::VIEW);

        return Inertia::render('Admin/Chat/Index', [
            't' => trans('atrium-chat::chat.panel'),
            'canAnswer' => $user->hasAdminPermission(self::UPDATE),
            'socket' => $realtime->server()['socket'] ?? null,
            'feed' => $this->feedFor($request, $user),
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        return new JsonResponse($this->feedFor($request, $this->authorize($request, self::VIEW)));
    }

    /**
     * Lets an operator's socket listen to the conversations of the site
     * chosen in the panel.
     */
    public function socket(Request $request, Realtime $realtime): JsonResponse
    {
        $this->authorize($request, self::VIEW);
        $data = $request->validate(['socket_id' => ['required', 'string', 'regex:'.Realtime::SOCKET]]);
        $site = $this->sites->current()->id;
        $auth = $realtime->auth($site, Realtime::siteChannel($site), $data['socket_id']);
        abort_if($auth === null, 404);

        return new JsonResponse($auth);
    }

    public function reply(Request $request, string $uuid): JsonResponse
    {
        $user = $this->authorize($request, self::UPDATE);
        $conversation = $this->open($uuid);
        $data = $request->validate(['body' => ['required', 'string', 'max:'.Message::MAX_LENGTH]]);

        $message = $this->chat->fromOperator($conversation, $user, $data['body']);
        $conversation->forceFill(['operator_read_id' => $message->id])->save();

        return new JsonResponse(['message' => self::line($message->load('admin'))], 201);
    }

    public function take(Request $request, string $uuid): HttpResponse
    {
        $this->chat->take($this->open($uuid), $this->authorize($request, self::UPDATE));

        return response()->noContent();
    }

    public function close(Request $request, string $uuid): HttpResponse
    {
        $this->authorize($request, self::UPDATE);
        $this->chat->close($this->open($uuid));

        return response()->noContent();
    }

    public function block(Request $request, string $uuid): HttpResponse
    {
        $this->authorize($request, self::UPDATE);
        $this->chat->block($this->open($uuid));

        return response()->noContent();
    }

    /**
     * @return array<string,mixed>
     */
    private function feedFor(Request $request, AdminUser $user): array
    {
        $site = $this->sites->current()->id;
        $this->chat->seen($user, $site);

        $filter = in_array($request->query('filter'), self::FILTERS, true) ? $request->query('filter') : 'waiting';
        $uuid = $request->query('conversation');
        $conversation = is_string($uuid) ? Conversation::query()->with('operator')->where('uuid', $uuid)->first() : null;

        return [
            'filter' => $filter,
            'counts' => [
                'waiting' => $this->filtered('waiting', $user)->count(),
                'mine' => $this->filtered('mine', $user)->count(),
            ],
            'conversations' => $this->filtered($filter, $user)
                ->with('operator')
                ->addSelect(['last_body' => Message::query()->select('body')->whereColumn('id', 'chat_conversations.last_message_id')])
                ->orderByDesc('last_message_at')
                ->orderByDesc('id')
                ->limit(self::LIST)
                ->get()
                ->map(fn (Conversation $item): array => [
                    ...$this->summary($item),
                    'last' => Str::limit((string) $item->getAttribute('last_body'), 120),
                    'unread' => $item->last_message_id > $item->operator_read_id,
                ])
                ->all(),
            'conversation' => $conversation === null ? null : [
                ...$this->summary($conversation),
                'contact' => $conversation->visitor_contact,
                'locale' => $conversation->locale,
                'blocked' => $conversation->blocked_at !== null,
                'seen' => $conversation->visitor_read_id,
            ],
            'messages' => $conversation === null ? [] : $this->messages($conversation, (int) $request->query('after')),
        ];
    }

    /**
     * @return Builder<Conversation>
     */
    private function filtered(string $filter, AdminUser $user): Builder
    {
        $query = Conversation::query();

        return match ($filter) {
            'mine' => $query->where('status', Conversation::OPEN)->where('assigned_to', $user->id),
            'open' => $query->where('status', Conversation::OPEN),
            'closed' => $query->where('status', Conversation::CLOSED),
            default => $query->where('status', Conversation::OPEN)->where('handler', Conversation::WAITING),
        };
    }

    /**
     * @return array<string,mixed>
     */
    private function summary(Conversation $conversation): array
    {
        return [
            'uuid' => $conversation->uuid,
            'label' => $conversation->visitorLabel(),
            'status' => $conversation->status,
            'handler' => $conversation->handler,
            'operator' => $conversation->operator?->name,
            'page' => $conversation->page_url,
            'at' => $conversation->last_message_at->toIso8601String(),
        ];
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function messages(Conversation $conversation, int $after): array
    {
        $messages = $conversation->messages()->with('admin')->where('id', '>', $after)->orderBy('id')->limit(200)->get();

        // A page cut short never takes the mark back.
        $conversation->forceFill(['operator_read_id' => max($conversation->operator_read_id, $messages->last()?->id)])->save();

        return $messages->map(static fn (Message $message): array => self::line($message))->values()->all();
    }

    /**
     * A line as the operator sees it: with where an operator wrote it from
     * (telegram, slack), which the visitor is not told.
     *
     * @return array<string,mixed>
     */
    private static function line(Message $message): array
    {
        return [...$message->toChat(), 'source' => $message->source];
    }

    private function open(string $uuid): Conversation
    {
        $conversation = Conversation::query()->where('uuid', $uuid)->firstOrFail();
        abort_unless($conversation->isOpen(), 409, __('atrium-chat::chat.errors.closed'));

        return $conversation;
    }

    private function authorize(Request $request, string $permission): AdminUser
    {
        $user = $request->user((string) config('atrium.auth.guard', 'admin'));
        abort_unless($user instanceof AdminUser && $user->hasAdminPermission($permission), 403);

        return $user;
    }
}
