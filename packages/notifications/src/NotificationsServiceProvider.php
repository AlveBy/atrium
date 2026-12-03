<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Modules\Modules;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Slack;
use Atrium\Notifications\Drivers\Telegram;
use Atrium\Notifications\Drivers\WhatsApp;
use Atrium\Notifications\Routing\Router;
use Illuminate\Support\ServiceProvider;

/**
 * The models and the migration come from the manifest in composer.json once
 * `atrium:module:install alveby/atrium-notifications` has run; this loads
 * the texts, offers the messengers and listens to the event catalogue.
 */
final class NotificationsServiceProvider extends ServiceProvider
{
    public const MODULE = 'alveby/atrium-notifications';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atrium-notifications.php', 'atrium-notifications');
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'atrium-notifications');

        $this->publishes([
            __DIR__.'/../config/atrium-notifications.php' => config_path('atrium-notifications.php'),
        ], 'atrium-notifications-config');

        $hooks = $this->app->make(Hooks::class);
        $hooks->register(Drivers::REGISTRY, 'telegram', Telegram::class);
        $hooks->register(Drivers::REGISTRY, 'slack', Slack::class);
        $hooks->register(Drivers::REGISTRY, 'whatsapp', WhatsApp::class);

        // Required but not installed: no tables for the rules.
        if (! $this->app->make(Modules::class)->isInstalled(self::MODULE)) {
            return;
        }

        $hooks->on('atrium.event.occurred', static function (Occurrence $occurrence): void {
            // A message that cannot be made must not break the save or the
            // form it is about.
            rescue(static fn () => app(Router::class)->route($occurrence));
        });
    }
}
