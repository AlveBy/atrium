<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Http\Controllers\ModuleController;
use Atrium\Captcha\Menu;
use Atrium\Captcha\SiteCaptcha;
use Illuminate\Support\Facades\Route;

// The "Captcha" screen: the module's settings, with an entry of its own in the
// menu. admin.can lets only superadmins in (atrium.superadmin_routes); saving
// goes through the settings of the modules, which want "captcha.settings".
Route::middleware([...config('atrium.middleware', ['web']), 'atrium.site', 'atrium.inertia', 'admin.auth', 'admin.can'])
    ->get(config('atrium.prefix', 'admin').'/captcha', [ModuleController::class, 'settings'])
    ->defaults('module', SiteCaptcha::MODULE)
    ->name(Menu::ROUTE);
