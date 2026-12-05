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
use Atrium\Admin\Modules\Settings;
use Atrium\Chat\ChatSettings;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Modules → Chat: each site has its own.
 */
final class SettingsTest extends TestCase
{
    /** The three lists the screen always sends. */
    private const FORM = ['corner' => 'right', 'ask_contact' => 'offline', 'transport' => 'polling'];

    private const SERVER = ['transport' => 'reverb', 'app_id' => '3', 'key' => 'the-key', 'secret' => 'the-secret', 'host' => 'ws.example.com'];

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
            'transport' => 'polling',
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
            'transport: polling' => ['transport', 'polling', true],
            'transport: reverb' => ['transport', 'reverb', true],
            'transport: pusher' => ['transport', 'pusher', true],
            'transport: another' => ['transport', 'kafka', false],
            'transport: none' => ['transport', '', false],
            'app id: 100' => ['app_id', str_repeat('a', 100), true],
            'app id: 101' => ['app_id', str_repeat('a', 101), false],
            'key: 100' => ['key', str_repeat('a', 100), true],
            'key: 101' => ['key', str_repeat('a', 101), false],
            'secret: 200' => ['secret', str_repeat('a', 200), true],
            'secret: 201' => ['secret', str_repeat('a', 201), false],
            'host: a name' => ['host', 'ws-1.Example.com', true],
            'host: empty' => ['host', '', true],
            'host: 255' => ['host', str_repeat('a', 255), true],
            'host: 256' => ['host', str_repeat('a', 256), false],
            'host: an address' => ['host', 'https://ws.example.com', false],
            'host: a path' => ['host', 'ws.example.com/app', false],
            'port: one' => ['port', 1, true],
            'port: the last' => ['port', 65535, true],
            'port: empty' => ['port', '', true],
            'port: zero' => ['port', 0, false],
            'port: past the last' => ['port', 65536, false],
            'port: a fraction' => ['port', 1.5, false],
            'scheme: https' => ['scheme', 'https', true],
            'scheme: http' => ['scheme', 'http', true],
            'scheme: empty' => ['scheme', '', true],
            'scheme: ftp' => ['scheme', 'ftp', false],
            'cluster: eu' => ['cluster', 'mt1', true],
            'cluster: a dash' => ['cluster', 'us-2', true],
            'cluster: 20' => ['cluster', str_repeat('a', 20), true],
            'cluster: 21' => ['cluster', str_repeat('a', 21), false],
            'cluster: a space' => ['cluster', 'e u', false],
            'cluster: a dot last' => ['cluster', 'eu.', false],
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

    public function test_the_secret_is_kept_encrypted_and_never_shown(): void
    {
        $this->actingAs($this->admin(), 'admin')->put('/admin/modules/chat/settings', [...self::FORM, 'transport' => 'reverb', 'secret' => 'the-secret'])
            ->assertSessionHasNoErrors();

        $this->assertStringNotContainsString('the-secret', (string) DB::table(Settings::TABLE)->where('module', 'chat')->value('values'));
        $this->assertSame('the-secret', Setting::get('chat.secret'));
        $this->assertStringNotContainsString('the-secret', (string) $this->actingAs($this->admin(), 'admin')->get('/admin/modules/chat/settings')->getContent());
    }

    public function test_the_check_button_says_the_server_took_the_keys(): void
    {
        Setting::save('chat', self::SERVER);
        Http::fake(['*' => Http::response('{}')]);

        $this->check()->assertSessionHas('success', 'The WebSocket server took the keys.')->assertSessionMissing('error');
        Http::assertSent(fn (Request $request): bool => str_starts_with($request->url(), 'https://ws.example.com/apps/3/events?')
            && $request->data() === ['name' => 'check', 'channels' => ['atrium-chat-check'], 'data' => '[]']);
    }

    public function test_the_check_button_shows_what_the_server_answered(): void
    {
        Setting::save('chat', self::SERVER);
        Http::fake(['*' => Http::response('{}', 401)]);

        $this->check()
            ->assertSessionHas('error', 'The WebSocket server did not take the event (answer 401). Check the keys, the host and the port.')
            ->assertSessionMissing('success');
    }

    public function test_the_check_button_with_a_server_out_of_reach(): void
    {
        Setting::save('chat', self::SERVER);
        Http::fake(fn () => throw new ConnectionException('Connection refused'));

        $this->check()->assertSessionHas('error', 'The WebSocket server did not take the event (answer —). Check the keys, the host and the port.');
    }

    public function test_the_check_button_of_a_site_that_polls(): void
    {
        Http::fake();

        $this->check()->assertSessionHas('error', 'This site polls, or not all keys are filled in: there is nothing to check.');
        Http::assertNothingSent();
    }

    private function check(): TestResponse
    {
        return $this->actingAs($this->admin(), 'admin')->from('/admin/modules/chat/settings')->post('/admin/modules/chat/settings/actions/check')
            ->assertRedirect('/admin/modules/chat/settings');
    }
}
