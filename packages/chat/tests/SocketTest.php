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
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Http\VisitorController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * The site's side of the WebSocket: who may listen to which channel, and
 * the address the widget and the panel connect to.
 */
final class SocketTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(['*' => Http::response('{}')]);
    }

    protected function defineRoutes($router): void
    {
        Route::middleware('web')->get('/page', static fn () => response('<html><body><p>Hello</p></body></html>'));
    }

    private const SERVER = ['ask_contact' => 'never', 'transport' => 'reverb', 'app_id' => '3', 'key' => 'the-key', 'secret' => 'the-secret', 'host' => 'ws.example.com'];

    private const SOCKET = 'wss://ws.example.com:443/app/the-key?protocol=7&client=atrium-chat&version=1';

    public function test_a_visitor_may_listen_to_their_own_conversation(): void
    {
        $this->enable(self::SERVER);
        [$conversation, $token] = $this->conversation();
        $channel = 'private-atrium-chat.'.$conversation->uuid;

        $this->postJson("/atrium/chat/{$conversation->uuid}/socket", ['socket_id' => '1234.1234'], [VisitorController::HEADER => $token])
            ->assertOk()
            ->assertExactJson(['channel' => $channel, 'auth' => 'the-key:'.hash_hmac('sha256', '1234.1234:'.$channel, 'the-secret')]);
    }

    public function test_a_visitor_may_not_listen_to_anything_else(): void
    {
        $this->enable(self::SERVER);
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/socket";

        $this->postJson($url, ['socket_id' => '1234.1234'])->assertUnauthorized();
        $this->postJson($url, ['socket_id' => '1234.1234'], [VisitorController::HEADER => 'not-the-token'])->assertNotFound();
        $this->postJson($url, ['socket_id' => '1234'], [VisitorController::HEADER => $token])->assertJsonValidationErrors('socket_id');
        $this->postJson($url, ['socket_id' => ['1234.1234']], [VisitorController::HEADER => $token])->assertJsonValidationErrors('socket_id');
        $this->postJson($url, [], [VisitorController::HEADER => $token])->assertJsonValidationErrors('socket_id');
    }

    public function test_a_site_that_polls_or_has_no_chat_signs_nothing(): void
    {
        $this->enable();
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/socket";

        $this->postJson($url, ['socket_id' => '1234.1234'], [VisitorController::HEADER => $token])->assertNotFound();

        Setting::save('chat', [...self::SERVER, 'enabled' => false]);
        $this->postJson($url, ['socket_id' => '1234.1234'], [VisitorController::HEADER => $token])->assertNotFound();
    }

    public function test_an_operator_may_listen_to_the_site_picked_in_the_panel(): void
    {
        $second = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        Setting::save('chat', self::SERVER, $second);
        $channel = 'private-atrium-chat-site.'.$second->id;

        $this->actingAs($this->operator(['chat.view']), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id])
            ->postJson('/admin/chat/socket', ['socket_id' => '1234.1234'])
            ->assertOk()
            ->assertExactJson(['channel' => $channel, 'auth' => 'the-key:'.hash_hmac('sha256', '1234.1234:'.$channel, 'the-secret')]);
    }

    public function test_an_operator_of_a_site_that_polls_gets_nothing(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/chat/socket', ['socket_id' => '1234.1234'])
            ->assertNotFound();
    }

    public function test_only_those_who_may_see_the_chat_listen(): void
    {
        Setting::save('chat', self::SERVER);

        $this->postJson('/admin/chat/socket', ['socket_id' => '1234.1234'])->assertUnauthorized();
        $this->actingAs($this->operator(['pages.view']), 'admin')->postJson('/admin/chat/socket', ['socket_id' => '1234.1234'])->assertForbidden();
        $this->actingAs($this->admin(), 'admin')->postJson('/admin/chat/socket', ['socket_id' => '1234'])->assertJsonValidationErrors('socket_id');
        $this->actingAs($this->admin(), 'admin')->postJson('/admin/chat/socket', ['socket_id' => ['1234.1234']])->assertJsonValidationErrors('socket_id');
        $this->actingAs($this->admin(), 'admin')->postJson('/admin/chat/socket', [])->assertJsonValidationErrors('socket_id');
    }

    public function test_the_widget_and_the_panel_know_where_to_connect(): void
    {
        $this->enable(self::SERVER);
        $this->conversation();

        $this->assertSame(self::SOCKET, $this->widget()['socket']);
        $this->actingAs($this->admin(), 'admin')->get('/admin/chat')
            ->assertInertia(fn (Assert $page) => $page->where('socket', self::SOCKET));
    }

    public function test_a_site_that_polls_gives_no_address(): void
    {
        $this->enable();

        $this->assertNull($this->widget()['socket']);
        $this->actingAs($this->admin(), 'admin')->get('/admin/chat')
            ->assertInertia(fn (Assert $page) => $page->where('socket', null));
    }

    public function test_every_new_line_is_announced(): void
    {
        $this->enable(self::SERVER);

        $response = $this->postJson('/atrium/chat', ['body' => 'Hello']);
        $uuid = $response->json('conversation');
        $this->postJson("/atrium/chat/{$uuid}/messages", ['body' => 'Anyone?'], [VisitorController::HEADER => $response->json('token')])->assertCreated();

        $sent = Http::recorded()->map(fn (array $pair): array => $pair[0]->data())->all();
        $site = app(Sites::class)->current()->id;
        $this->assertSame([
            ['private-atrium-chat.'.$uuid, 'private-atrium-chat-site.'.$site],
            ['private-atrium-chat.'.$uuid, 'private-atrium-chat-site.'.$site],
        ], array_column($sent, 'channels'));
        $this->assertSame(['message', 'message'], array_column($sent, 'name'));
    }

    public function test_a_site_that_polls_announces_nothing(): void
    {
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => 'Hello'])->assertCreated();

        Http::assertNothingSent();
    }

    /**
     * @return array<string,mixed>
     */
    private function widget(): array
    {
        preg_match('/data-config="([^"]*)"/', (string) $this->get('/page')->getContent(), $match);

        return (array) json_decode(html_entity_decode($match[1] ?? ''), true);
    }
}
