<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\Attributes\DefineEnvironment;

/**
 * The routes an installed module adds: the messengers' webhooks outside
 * the web group, "My messengers" behind the panel's middleware.
 */
final class ProviderTest extends TestCase
{
    protected function moreMiddleware($app): void
    {
        $app['config']->set('atrium.middleware', ['web', 'throttle:120,1']);
    }

    protected function noMiddlewareSet($app): void
    {
        $atrium = $app['config']->get('atrium');
        unset($atrium['middleware']);
        $app['config']->set('atrium', $atrium);
    }

    public function test_the_webhooks_take_no_session_and_the_page_needs_a_signed_in_admin(): void
    {
        foreach (['atrium-notifications.telegram' => 'atrium/notifications/telegram/{channel}', 'atrium-notifications.slack' => 'atrium/notifications/slack/{channel}'] as $name => $uri) {
            $this->assertSame($uri, Route::getRoutes()->getByName($name)?->uri());
            $this->assertNotContains('web', Route::getRoutes()->getByName($name)?->gatherMiddleware() ?? []);
        }

        foreach (['admin.notifications.messengers', 'admin.notifications.messengers.code', 'admin.notifications.messengers.unlink'] as $name) {
            $middleware = Route::getRoutes()->getByName($name)?->gatherMiddleware() ?? [];
            $this->assertContains('web', $middleware, $name);
            $this->assertContains('atrium.inertia', $middleware, $name);
            $this->assertContains('admin.auth', $middleware, $name);
            $this->assertContains('admin.can', $middleware, $name);
        }
    }

    #[DefineEnvironment('moreMiddleware')]
    public function test_the_page_takes_the_panels_middleware(): void
    {
        $middleware = Route::getRoutes()->getByName('admin.notifications.messengers')?->gatherMiddleware() ?? [];

        $this->assertContains('web', $middleware);
        $this->assertContains('throttle:120,1', $middleware);
    }

    #[DefineEnvironment('noMiddlewareSet')]
    public function test_without_the_panels_middleware_set_it_is_the_web_group(): void
    {
        $this->assertContains('web', Route::getRoutes()->getByName('admin.notifications.messengers')?->gatherMiddleware() ?? []);
    }
}
