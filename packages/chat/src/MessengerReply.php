<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat;

use Atrium\Chat\Admin\ChatController;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Atrium\Notifications\Reply;

/**
 * An operator answered a chat message in Telegram or Slack (with
 * alveby/atrium-notifications): the answer goes to the visitor as if
 * written in the panel, from the administrator the messenger account is
 * linked to.
 */
final class MessengerReply
{
    /** How the chat's messages are referred to in a messenger. */
    public const PREFIX = 'chat:';

    public function __construct(private readonly Chat $chat) {}

    public static function reference(Conversation $conversation): string
    {
        return self::PREFIX.$conversation->uuid;
    }

    public function take(Reply $reply): void
    {
        if (! str_starts_with($reply->reference, self::PREFIX)) {
            return;
        }

        // On the channel's site only: the webhook made it the current one.
        $conversation = Conversation::query()->where('uuid', substr($reply->reference, strlen(self::PREFIX)))->first();

        if ($conversation === null) {
            return;
        }

        if (! $reply->admin->hasAdminPermission(ChatController::UPDATE)) {
            $reply->answer(__('atrium-chat::chat.replies.forbidden'));

            return;
        }

        if (! $conversation->isOpen()) {
            $reply->answer(__('atrium-chat::chat.replies.closed'));

            return;
        }

        $this->chat->fromOperator($conversation, $reply->admin, mb_substr($reply->text, 0, Message::MAX_LENGTH), $reply->driver());
    }
}
