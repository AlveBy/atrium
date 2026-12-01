<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Gallery\Http\Controllers\VideoUploadController;
use Illuminate\Support\Facades\Route;

// Inside the panel: its middleware. The controller asks for the module's
// permission: admin.can does not know this address.
Route::prefix(config('atrium.prefix', 'admin').'/gallery')
    ->middleware([...config('atrium.middleware', ['web']), 'atrium.site', 'atrium.inertia', 'admin.auth', 'admin.can'])
    ->name('admin.gallery.')
    ->group(function (): void {
        Route::post('video', VideoUploadController::class)->name('video');
    });
