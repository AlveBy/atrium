<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Notifications\Http\WebhookController;
use Illuminate\Support\Facades\Route;

// No `web` group: messengers bring no session and no CSRF token; each
// request is checked against the channel's secret instead.
Route::prefix('atrium/notifications')->group(function (): void {
    Route::post('telegram/{channel}', [WebhookController::class, 'telegram'])->whereNumber('channel')->name('atrium-notifications.telegram');
    Route::post('slack/{channel}', [WebhookController::class, 'slack'])->whereNumber('channel')->name('atrium-notifications.slack');
});
