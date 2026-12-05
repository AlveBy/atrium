<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Actions;

use Atrium\Admin\Actions\ActionResult;
use Atrium\Admin\Actions\RecordAction;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Replies;
use Atrium\Notifications\Models\Channel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

/**
 * The channel's "Connect replies" button: Telegram gets the site's webhook,
 * Slack's owner gets the address to put in the app.
 */
final class ConnectReplies extends RecordAction
{
    public function handle(Model $record): ActionResult
    {
        if (! $record instanceof Channel) {
            return ActionResult::error();
        }

        $driver = app(Drivers::class)->find($record->driver);

        if (! $driver instanceof Replies) {
            return ActionResult::error(__('atrium-notifications::notifications.replies.none'));
        }

        try {
            return ActionResult::success($driver->connect($record));
        } catch (Throwable $e) {
            return ActionResult::error(__('atrium-notifications::notifications.replies.failed', [
                'error' => Str::replace([$record->token ?? '', $record->reply_secret ?? ''], '***', $e->getMessage()),
            ]));
        }
    }
}
