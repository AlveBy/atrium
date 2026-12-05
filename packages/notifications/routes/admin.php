<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Notifications\Http\MessengersController;
use Illuminate\Support\Facades\Route;

Route::get('notifications/messengers', [MessengersController::class, 'index'])->name('admin.notifications.messengers');
Route::post('notifications/messengers/code', [MessengersController::class, 'code'])->name('admin.notifications.messengers.code');
Route::delete('notifications/messengers/{identity}', [MessengersController::class, 'unlink'])->whereNumber('identity')->name('admin.notifications.messengers.unlink');
