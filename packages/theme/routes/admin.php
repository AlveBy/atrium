<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Theme\Http\Controllers\DesignController;
use Illuminate\Support\Facades\Route;

// "Themes and templates". Inside the panel: its middleware, and admin.can,
// which lets only superadmins open admin.designs.* (atrium.superadmin_routes).
Route::prefix(config('atrium.prefix', 'admin').'/designs')
    ->middleware([...config('atrium.middleware', ['web']), 'atrium.site', 'atrium.inertia', 'admin.auth', 'admin.can'])
    ->name('admin.designs.')
    ->group(function (): void {
        Route::get('/', [DesignController::class, 'index'])->name('index');
        Route::get('installs/{install}', [DesignController::class, 'removal'])->whereNumber('install')->name('removal');
        Route::delete('installs/{install}', [DesignController::class, 'undo'])->whereNumber('install')->name('undo');
        Route::get('{kind}/{name}', [DesignController::class, 'show'])->whereIn('kind', ['theme', 'template'])->where('name', '[A-Za-z0-9._-]+')->name('show');
        Route::post('{kind}/{name}', [DesignController::class, 'install'])->whereIn('kind', ['theme', 'template'])->where('name', '[A-Za-z0-9._-]+')->name('install');
    });
