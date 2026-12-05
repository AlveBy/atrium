<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Modules;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Slack;
use Atrium\Notifications\Drivers\Telegram;
use Atrium\Notifications\Drivers\WhatsApp;
use Atrium\Notifications\Http\MessengersController;
use Atrium\Notifications\Routing\Router;
use Illuminate\Support\Facades\Route;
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

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        Route::prefix((string) config('atrium.prefix', 'admin'))
            ->middleware([...config('atrium.middleware', ['web']), 'atrium.inertia', 'admin.auth', 'admin.can'])
            ->group(__DIR__.'/../routes/admin.php');

        $hooks->filter('atrium.admin.menu', static function (array $items, ?AdminUser $user = null): array {
            return $user === null || $user->hasAdminPermission(MessengersController::PERMISSION) ? self::menu($items) : $items;
        });
    }

    /**
     * "My messengers" at the end of the module's group.
     *
     * @param  array<int,array<string,mixed>>  $items
     * @return array<int,array<string,mixed>>
     */
    private static function menu(array $items): array
    {
        $entry = ['label' => 'atrium-notifications::notifications.messengers.title', 'route' => 'admin.notifications.messengers', 'icon' => 'chat'];

        foreach ($items as $at => $item) {
            if (($item['key'] ?? null) === 'notifications') {
                $items[$at]['children'][] = $entry;

                return $items;
            }
        }

        $items[] = $entry;

        return $items;
    }
}
