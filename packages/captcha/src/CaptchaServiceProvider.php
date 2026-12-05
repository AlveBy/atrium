<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Admin\Captcha\CaptchaManager;
use Atrium\Admin\Facades\Hook;
use Atrium\Captcha\Http\Middleware\VerifyCaptcha;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

/**
 * Once installed, the captcha of every public form (the Forms module,
 * reviews, <x-atrium::captcha /> in a theme) is the one each site chose on
 * the "Captcha" screen, in place of `atrium.captcha.driver`.
 */
final class CaptchaServiceProvider extends ServiceProvider
{
    public const PACKAGE = 'alveby/atrium-captcha';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atrium-captcha.php', 'atrium-captcha');
        $this->app->singleton(Providers::class);
        $this->app->singleton(SiteCaptcha::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'atrium-captcha');
        $this->app->make(Router::class)->aliasMiddleware('atrium.captcha', VerifyCaptcha::class);

        $this->callAfterResolving(CaptchaManager::class, static function (CaptchaManager $manager): void {
            $manager->resolveUsing(static fn (): ?CaptchaDriver => app(SiteCaptcha::class)->driver());
        });

        // The screen is the module's settings, for superadmins, like "Maps".
        $this->app['config']->push('atrium.superadmin_routes', 'admin.captcha-settings.');
        $this->loadRoutesFrom(__DIR__.'/../routes/admin.php');
        Hook::filter('atrium.admin.menu', static fn (array $menu): array => Menu::add($menu));

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/atrium-captcha.php' => config_path('atrium-captcha.php'),
            ], 'atrium-captcha-config');
        }
    }
}
