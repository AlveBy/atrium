<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Actions;

use Atrium\Admin\Actions\ActionResult;
use Atrium\Admin\Actions\RecordAction;
use Atrium\Notifications\Jobs\SendNotification;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

/**
 * "Send a test message": at once, so the answer says whether the token and
 * the chats are right. The attempt is in the exchange log like any other.
 */
final class SendTest extends RecordAction
{
    public function handle(Model $record): ActionResult
    {
        if (! $record instanceof Channel) {
            return ActionResult::error();
        }

        $message = new Message(
            __('atrium-notifications::notifications.test.title'),
            [__('atrium-notifications::notifications.test.line', ['site' => config()->string('app.name')])],
        );

        try {
            dispatch_sync(new SendNotification($record->id, $record->driver, $message->toArray(), 'test message', evenIfOff: true));
        } catch (Throwable $e) {
            return ActionResult::error(__('atrium-notifications::notifications.test.failed', [
                'error' => Str::replace($record->token ?? [], '***', $e->getMessage()),
            ]));
        }

        return ActionResult::success(__('atrium-notifications::notifications.test.sent'));
    }
}
