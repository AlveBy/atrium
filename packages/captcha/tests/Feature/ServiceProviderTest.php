<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Captcha\CaptchaServiceProvider;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Orchestra\Testbench\Attributes\DefineEnvironment;

final class ServiceProviderTest extends TestCase
{
    protected function outsideTheConsole(Application $app): void
    {
        (fn () => $this->isRunningInConsole = false)->call($app);
        ServiceProvider::$publishes = [];
        ServiceProvider::$publishGroups = [];
    }

    public function test_the_console_publishes_the_config(): void
    {
        $published = ServiceProvider::pathsToPublish(CaptchaServiceProvider::class, 'atrium-captcha-config');

        $this->assertSame([realpath(__DIR__.'/../../config/atrium-captcha.php')], array_map(realpath(...), array_keys($published)));
        $this->assertSame([config_path('atrium-captcha.php')], array_values($published));
    }

    #[DefineEnvironment('outsideTheConsole')]
    public function test_outside_the_console_nothing_is_published(): void
    {
        $this->assertFalse($this->app->runningInConsole());
        $this->assertSame([], ServiceProvider::pathsToPublish(CaptchaServiceProvider::class, 'atrium-captcha-config'));
        $this->assertTrue($this->app['router']->has('admin.captcha-settings.index'), 'the screen is still there');
    }
}
