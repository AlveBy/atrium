<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Chat\Admin\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('chat', [ChatController::class, 'index'])->name('admin.chat.index');
Route::get('chat/feed', [ChatController::class, 'feed'])->name('admin.chat.feed');
Route::post('chat/socket', [ChatController::class, 'socket'])->name('admin.chat.socket');
Route::post('chat/{uuid}/messages', [ChatController::class, 'reply'])->whereUuid('uuid')->name('admin.chat.reply');
Route::post('chat/{uuid}/take', [ChatController::class, 'take'])->whereUuid('uuid')->name('admin.chat.take');
Route::post('chat/{uuid}/close', [ChatController::class, 'close'])->whereUuid('uuid')->name('admin.chat.close');
Route::post('chat/{uuid}/block', [ChatController::class, 'block'])->whereUuid('uuid')->name('admin.chat.block');
