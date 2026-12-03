<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Notifications\Drivers\Drivers;

final class NotInstalledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', []);
    }

    public function test_required_but_not_installed_it_listens_to_nothing_but_offers_its_messengers(): void
    {
        $this->assertFalse(app(Hooks::class)->has('atrium.event.occurred'));
        $this->assertSame(['telegram', 'slack', 'whatsapp'], array_keys(app(Drivers::class)->all()));
        $this->assertSame('Notifications', __('atrium-notifications::notifications.title'));
        $this->assertNull(config('atrium-notifications.queue'));
        $this->assertSame([500, 30], [config('atrium-notifications.value_length'), config('atrium-notifications.lines')]);
    }
}
