<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Chat\Http\VisitorController;
use Illuminate\Support\Facades\Route;

// No `web` group: the widget brings no session and gets no cookie back, so
// the site's pages stay cacheable and need no cookie banner for the chat.
// The site is still the one of the page (by its domain and folder).
Route::prefix('atrium/chat')->middleware('atrium.site')->group(function (): void {
    Route::get('widget.js', [VisitorController::class, 'script'])->name('atrium-chat.script');
    Route::get('open', [VisitorController::class, 'open'])->name('atrium-chat.open');
    Route::post('/', [VisitorController::class, 'start'])->name('atrium-chat.start');
    Route::get('{uuid}/messages', [VisitorController::class, 'messages'])->whereUuid('uuid')->name('atrium-chat.messages');
    Route::post('{uuid}/messages', [VisitorController::class, 'post'])->whereUuid('uuid')->name('atrium-chat.post');
    Route::post('{uuid}/socket', [VisitorController::class, 'socket'])->whereUuid('uuid')->name('atrium-chat.socket');
    Route::delete('{uuid}', [VisitorController::class, 'forget'])->whereUuid('uuid')->name('atrium-chat.forget');
});
