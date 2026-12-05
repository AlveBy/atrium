<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Chat\Admin\Menu;
use PHPUnit\Framework\TestCase as BaseTestCase;

final class MenuTest extends BaseTestCase
{
    private const ENTRY = ['label' => 'atrium-chat::chat.menu', 'route' => 'admin.chat.index', 'icon' => 'chat'];

    public function test_it_goes_right_before_modules(): void
    {
        $home = ['label' => 'Home', 'route' => 'admin.dashboard'];
        $news = ['label' => 'News'];
        $modules = ['label' => 'Modules', 'route' => 'admin.modules.index'];

        $this->assertSame([$home, $news, self::ENTRY, $modules], Menu::add([$home, $news, $modules]));
        $this->assertSame([self::ENTRY, $modules], Menu::add([$modules]));
        $this->assertSame([$home, self::ENTRY, $modules, $news], Menu::add([$home, $modules, $news]));
    }

    public function test_without_modules_it_goes_last(): void
    {
        $home = ['label' => 'Home', 'route' => 'admin.dashboard'];

        $this->assertSame([$home, self::ENTRY], Menu::add([$home]));
        $this->assertSame([self::ENTRY], Menu::add([]));
    }
}
