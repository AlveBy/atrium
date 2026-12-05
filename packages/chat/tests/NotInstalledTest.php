<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Facades\Hook;
use Atrium\Chat\Http\InjectWidget;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/** Required by composer but not installed: no tables, so nothing is wired. */
final class NotInstalledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', []);
    }

    public function test_nothing_is_shown_routed_or_scheduled(): void
    {
        $this->assertNotContains(InjectWidget::class, app('router')->getMiddlewareGroups()['web'] ?? []);
        $this->assertFalse(Route::has('atrium-chat.start'));
        $this->assertFalse(Route::has('admin.chat.index'));
        $this->assertSame([], Hook::apply('atrium.admin.menu', [], $this->admin()));
        $this->assertArrayNotHasKey('chat.conversation.started', app(Events::class)->all());
        $this->assertArrayNotHasKey('atrium:chat:prune', Artisan::all());
        $this->assertSame([], array_values(array_filter(
            app(Schedule::class)->events(),
            static fn ($event): bool => str_contains((string) $event->command, 'atrium:chat'),
        )));
        // The translations and the config are there for the install screen.
        $this->assertSame('Chat', __('atrium-chat::chat.title'));
        $this->assertSame(500, config('atrium-chat.limits.messages_per_conversation'));
    }
}
