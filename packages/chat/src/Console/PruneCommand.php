<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Console;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Conversation;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Deletes the conversations nobody has written in for longer than each
 * site keeps them (Modules → Chat, 180 days by default), with their
 * messages. One still open is closed first, so its event is heard.
 */
final class PruneCommand extends Command
{
    protected $signature = 'atrium:chat:prune';

    protected $description = 'Delete chat conversations older than each site keeps them';

    public function handle(Chat $chat, Sites $sites): int
    {
        $deleted = 0;

        foreach ($sites->all() as $site) {
            $days = max(1, (int) Setting::get('chat.retention_days', site: $site));

            Conversation::query()->withoutGlobalScopes()
                ->where('site_id', $site->id)
                ->where('last_message_at', '<', Carbon::now()->subDays($days))
                ->each(function (Conversation $conversation) use ($chat, &$deleted): void {
                    if ($conversation->isOpen()) {
                        $chat->close($conversation);
                    }

                    $chat->forget($conversation);
                    $deleted++;
                });
        }

        $this->info(__('atrium-chat::chat.pruned', ['count' => $deleted]));

        return self::SUCCESS;
    }
}
