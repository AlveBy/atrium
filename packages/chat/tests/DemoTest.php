<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Database\ChatDemoSeeder;

/**
 * The demo shows the chat: it is turned on for the site the demo fills.
 */
final class DemoTest extends TestCase
{
    public function test_the_package_names_its_demo(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__.'/../composer.json'), true);

        $this->assertSame(ChatDemoSeeder::class, $composer['extra']['atrium']['demo']);
    }

    public function test_the_demo_turns_the_chat_on_for_the_current_site_only(): void
    {
        $default = app(Sites::class)->default();
        $second = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        $this->assertFalse(Setting::get('chat.enabled', null, $default));

        $this->assertTrue($this->seeder()->run());

        $this->assertTrue(Setting::get('chat.enabled', null, $default));
        $this->assertFalse(Setting::get('chat.enabled', null, $second));
        // Only the switch: the rest keeps its defaults.
        $this->assertSame(['enabled' => true], app(Settings::class)->stored('chat', $default->id));
    }

    public function test_a_chat_switched_off_by_hand_stays_off(): void
    {
        Setting::save('chat', ['enabled' => false]);

        $this->assertFalse($this->seeder()->run());

        $this->assertFalse(Setting::get('chat.enabled'));
    }

    public function test_settings_saved_with_the_chat_on_are_left_as_they_are(): void
    {
        Setting::save('chat', ['enabled' => true, 'greeting' => 'Hello!']);

        $this->assertFalse($this->seeder()->run());

        $this->assertSame(['enabled' => true, 'greeting' => 'Hello!'], app(Settings::class)->stored('chat', app(Sites::class)->current()->id));
    }

    public function test_the_chat_of_another_site_does_not_keep_the_demo_from_this_one(): void
    {
        $second = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        Setting::save('chat', ['enabled' => false], $second);

        $this->assertTrue($this->seeder()->run());

        $this->assertTrue(Setting::get('chat.enabled'));
        $this->assertFalse(Setting::get('chat.enabled', null, $second));
    }

    private function seeder(): ChatDemoSeeder
    {
        return app(ChatDemoSeeder::class);
    }
}
