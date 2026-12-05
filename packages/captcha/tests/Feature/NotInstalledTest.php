<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Admin\Captcha\ImageCaptcha;
use Atrium\Admin\Captcha\NoCaptcha;
use Atrium\Admin\Support\Menu as AdminMenu;
use Atrium\Captcha\Menu;
use Atrium\Captcha\SiteCaptcha;
use Atrium\Captcha\Tests\TestCase;

/**
 * Required with Composer but not installed with atrium:module:install: the
 * captcha stays the one of the config, and the screen is not there.
 */
final class NotInstalledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', []);
    }

    public function test_the_config_chooses_the_captcha(): void
    {
        $this->assertNull(app(SiteCaptcha::class)->driver());
        $this->assertInstanceOf(NoCaptcha::class, $this->captcha()->driver());

        config(['atrium.captcha.driver' => 'image']);
        $this->captcha()->forgetDrivers();
        $this->assertInstanceOf(ImageCaptcha::class, $this->captcha()->driver());
    }

    public function test_the_screen_is_not_in_the_menu_nor_open(): void
    {
        $admin = $this->admin();

        $this->assertNotContains(Menu::ROUTE, array_column(app(AdminMenu::class)->items($admin), 'route'));
        $this->assertSame([['label' => 'Home', 'route' => 'admin.dashboard']], Menu::add([['label' => 'Home', 'route' => 'admin.dashboard']]));
        $this->actingAs($admin, 'admin')->get('/admin/captcha')->assertNotFound();
    }
}
