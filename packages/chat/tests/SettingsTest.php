<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Http\Middleware\ResolveSite;
use Atrium\Admin\Models\Site;
use Atrium\Chat\ChatSettings;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Modules → Chat: each site has its own.
 */
final class SettingsTest extends TestCase
{
    /** The two lists the screen always sends. */
    private const FORM = ['corner' => 'right', 'ask_contact' => 'offline'];

    public function test_the_settings_screen_explains_itself(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/modules/chat/settings')
            ->assertOk()
            ->assertSee(json_encode(__('atrium-chat::chat.settings.description'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), false)
            ->assertSee(json_encode(__('atrium-chat::chat.settings.retention_days_hint'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), false);
    }

    public function test_the_defaults(): void
    {
        $this->assertTrue((new ChatSettings)->perSite);
        $this->assertSame([
            'enabled' => false,
            'corner' => 'right',
            'ask_contact' => 'offline',
            'retention_days' => 180,
        ], array_filter((new ChatSettings)->defaults(), static fn (mixed $value): bool => $value !== null));
    }

    /** @return array<string,array{0:string,1:mixed,2:bool}> */
    public static function values(): array
    {
        return [
            'button: forty letters' => ['button', str_repeat('a', 40), true],
            'button: empty' => ['button', '', true],
            'greeting: empty' => ['greeting', '', true],
            'offline text: empty' => ['offline_text', '', true],
            'privacy: empty' => ['privacy', '', true],
            'button: forty-one' => ['button', str_repeat('a', 41), false],
            'corner: left' => ['corner', 'left', true],
            'corner: right' => ['corner', 'right', true],
            'corner: top' => ['corner', 'top', false],
            'greeting: 500' => ['greeting', str_repeat('a', 500), true],
            'greeting: 501' => ['greeting', str_repeat('a', 501), false],
            'offline text: 500' => ['offline_text', str_repeat('a', 500), true],
            'offline text: 501' => ['offline_text', str_repeat('a', 501), false],
            'ask: never' => ['ask_contact', 'never', true],
            'ask: always' => ['ask_contact', 'always', true],
            'ask: sometimes' => ['ask_contact', 'sometimes', false],
            'ask: none' => ['ask_contact', '', false],
            'corner: none' => ['corner', '', false],
            'privacy: 1000' => ['privacy', str_repeat('a', 1000), true],
            'privacy: 1001' => ['privacy', str_repeat('a', 1001), false],
            'button: a list' => ['button', ['a'], false],
            'greeting: a list' => ['greeting', ['a'], false],
            'offline text: a list' => ['offline_text', ['a'], false],
            'privacy: a list' => ['privacy', ['a'], false],
            'days: one' => ['retention_days', 1, true],
            'days: ten years' => ['retention_days', 3650, true],
            'days: zero' => ['retention_days', 0, false],
            'days: too many' => ['retention_days', 3651, false],
            'days: a fraction' => ['retention_days', 2.5, false],
        ];
    }

    #[DataProvider('values')]
    public function test_each_field_keeps_what_is_right_and_refuses_the_rest(string $field, mixed $value, bool $valid): void
    {
        $before = Setting::get('chat.'.$field);
        $response = $this->actingAs($this->admin(), 'admin')->put('/admin/modules/chat/settings', [...self::FORM, $field => $value]);

        if ($valid) {
            $response->assertSessionHasNoErrors();
            $this->assertEquals($value, Setting::get('chat.'.$field));
        } else {
            $response->assertSessionHasErrors($field);
            $this->assertSame($before, Setting::get('chat.'.$field));
        }
    }

    public function test_the_texts_get_two_lines(): void
    {
        $rows = [];

        foreach ((new ChatSettings)->fields() as $field) {
            $data = $field->toArray();
            if (isset($data['rows'])) {
                $rows[$data['name']] = $data['rows'];
            }
        }

        $this->assertSame(['greeting' => 2, 'offline_text' => 2, 'privacy' => 2], $rows);
    }

    public function test_each_site_has_its_own(): void
    {
        $second = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        $main = Site::query()->where('code', '!=', 'second')->firstOrFail();

        $this->actingAs($this->admin(), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id])
            ->put('/admin/modules/chat/settings', [...self::FORM, 'enabled' => true])->assertSessionHasNoErrors();

        $this->assertTrue((bool) Setting::get('chat.enabled', false, $second));
        $this->assertFalse((bool) Setting::get('chat.enabled', false, $main));
    }
}
