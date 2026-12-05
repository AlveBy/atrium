<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * What happens to a conversation, whoever does it: the widget, the panel,
 * the nightly clean-up. Every new line also moves the conversation's mark
 * in the cache, which is all a poll with nothing new reads.
 */
final class Chat
{
    public const STARTED = 'atrium.chat.conversation.started';

    public const RECEIVED = 'atrium.chat.message.received';

    public const CLOSED = 'atrium.chat.conversation.closed';

    /** An operator is online for this long after the Chat screen last asked for news. */
    public const ONLINE_SECONDS = 120;

    public function __construct(private readonly Cache $cache, private readonly Realtime $realtime) {}

    /**
     * The first message makes the conversation and the visitor's token.
     *
     * @param  array{body:string,name?:string|null,contact?:string|null,locale?:string|null,page?:string|null}  $data
     * @return array{0:Conversation,1:string,2:Message}
     */
    public function start(array $data): array
    {
        $token = Str::random(40);

        [$conversation, $message] = DB::transaction(function () use ($data, $token): array {
            $conversation = Conversation::query()->create([
                'uuid' => (string) Str::uuid(),
                'token_hash' => self::hash($token),
                'status' => Conversation::OPEN,
                'handler' => Conversation::WAITING,
                'visitor_name' => self::clean($data['name'] ?? null, 100),
                'visitor_contact' => self::clean($data['contact'] ?? null, 191),
                'locale' => self::clean($data['locale'] ?? null, 12),
                'page_url' => self::page($data['page'] ?? null),
            ]);

            return [$conversation, $this->write($conversation, Message::VISITOR, $data['body'], null, 'widget')];
        });

        Hook::fire(self::STARTED, $conversation, $message);

        return [$conversation, $token, $message];
    }

    public function fromVisitor(Conversation $conversation, string $body): Message
    {
        $message = $this->write($conversation, Message::VISITOR, $body, null, 'widget');

        if ($conversation->handler === Conversation::WAITING || ! $this->online($conversation->site_id)) {
            Hook::fire(self::RECEIVED, $conversation, $message);
        }

        return $message;
    }

    /**
     * An operator's answer takes the conversation when nobody has it.
     */
    public function fromOperator(Conversation $conversation, AdminUser $operator, string $body, string $source = 'panel'): Message
    {
        if ($conversation->assigned_to === null) {
            $this->take($conversation, $operator);
        }

        return $this->write($conversation, Message::OPERATOR, $body, $operator, $source);
    }

    public function take(Conversation $conversation, AdminUser $operator): void
    {
        $conversation->forceFill(['handler' => Conversation::OPERATOR, 'assigned_to' => $operator->id])->save();
        $this->write($conversation, Message::SYSTEM, __('atrium-chat::chat.system.joined', ['name' => $operator->name], $conversation->locale), null, 'panel');
    }

    public function close(Conversation $conversation): void
    {
        $this->write($conversation, Message::SYSTEM, __('atrium-chat::chat.system.closed', [], $conversation->locale), null, 'panel');
        $conversation->forceFill(['status' => Conversation::CLOSED, 'closed_at' => Carbon::now()])->save();

        Hook::fire(self::CLOSED, $conversation, $conversation->messages()->count());
    }

    public function block(Conversation $conversation): void
    {
        $conversation->forceFill(['blocked_at' => Carbon::now()])->save();
        $this->close($conversation);
    }

    /**
     * "Forget me", or the end of the time conversations are kept.
     */
    public function forget(Conversation $conversation): void
    {
        DB::transaction(static function () use ($conversation): void {
            $conversation->messages()->delete();
            $conversation->delete();
        });
        $this->cache->forget(self::key($conversation->uuid));
    }

    /**
     * Whether a poll for messages after this id would find none: read from
     * the cache alone. Null when the cache does not know the conversation.
     */
    public function nothingNew(string $uuid, string $token, int $after): ?bool
    {
        $mark = $this->cache->get(self::key($uuid));

        if (! is_array($mark) || ! hash_equals($mark['hash'], self::hash($token))) {
            return null;
        }

        return $after >= $mark['last'];
    }

    /**
     * What the table keeps of a visitor's token.
     */
    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public function remember(Conversation $conversation): void
    {
        $this->cache->put(self::key($conversation->uuid), ['hash' => $conversation->token_hash, 'last' => $conversation->last_message_id], Carbon::now()->addDay());
    }

    public function seen(AdminUser $operator, int $site): void
    {
        DB::table('chat_presence')->upsert(
            [['admin_user_id' => $operator->id, 'site_id' => $site, 'seen_at' => Carbon::now()]],
            ['admin_user_id', 'site_id'],
            ['seen_at'],
        );
        $this->cache->forget(self::onlineKey($site));
    }

    /**
     * Whether an operator has the Chat screen open for this site; asked by
     * every page of the site, so kept for a few seconds.
     */
    public function online(int $site): bool
    {
        return (bool) $this->cache->remember(self::onlineKey($site), 15, static fn (): bool => DB::table('chat_presence')
            ->where('site_id', $site)
            ->where('seen_at', '>=', Carbon::now()->subSeconds(self::ONLINE_SECONDS))
            ->exists());
    }

    /**
     * @return array{status:string,handler:string,blocked:bool,online:bool}
     */
    public function state(Conversation $conversation): array
    {
        return [
            'status' => $conversation->status,
            'handler' => $conversation->handler,
            'blocked' => $conversation->blocked_at !== null,
            'online' => $this->online($conversation->site_id),
        ];
    }

    private function write(Conversation $conversation, string $author, string $body, ?AdminUser $admin, string $source): Message
    {
        $message = $conversation->messages()->create([
            'author' => $author,
            'admin_user_id' => $admin?->id,
            'body' => $body,
            'source' => $source,
            'created_at' => Carbon::now(),
        ]);

        $conversation->forceFill(['last_message_id' => $message->id, 'last_message_at' => $message->created_at])->save();
        $this->remember($conversation);
        $this->realtime->announce($conversation->site_id, $conversation->uuid, $message->id);

        return $message;
    }

    private static function clean(?string $value, int $length): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : mb_substr($value, 0, $length);
    }

    /**
     * The page the visitor wrote from, without its query string or
     * fragment; the panel links to it, so only a web address is kept.
     */
    private static function page(?string $url): ?string
    {
        if (preg_match('#^https?://#i', (string) $url) !== 1) {
            return null;
        }

        return self::clean(preg_replace('/[?#].*$/s', '', (string) $url), 500);
    }

    private static function key(string $uuid): string
    {
        return 'atrium-chat:'.$uuid;
    }

    private static function onlineKey(int $site): string
    {
        return 'atrium-chat:online:'.$site;
    }
}
