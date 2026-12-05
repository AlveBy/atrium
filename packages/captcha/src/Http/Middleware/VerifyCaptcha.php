<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Http\Middleware;

use Atrium\Admin\Captcha\CaptchaManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/**
 * The captcha of a form of your own, checked before the controller:
 *
 *     Route::post('/order', OrderController::class)->middleware('atrium.captcha');
 *
 * A failed check goes back to the form with the error of the `captcha`
 * field (422 with the errors for a request that wants JSON).
 */
final class VerifyCaptcha
{
    public function handle(Request $request, Closure $next): Response
    {
        Validator::make($request->all(), app(CaptchaManager::class)->rules())->validate();

        return $next($request);
    }
}
