<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Models\Site;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Conversation;
use Closure;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;

/**
 * The widget and the panel over a WebSocket server. The browser's
 * WebSocket is replaced before the page loads by one the test plays the
 * Pusher server with: it gives the socket an id, reads what the page sends
 * and says when there is news. The server side (signatures, who may
 * listen) has its own tests in the package.
 */
final class ChatRealtimeTest extends AdminTestCase
{
    // Nothing listens on port 9: the events the app sends are refused at once.
    private const SERVER = ['transport' => 'reverb', 'app_id' => '3', 'key' => 'the-key', 'secret' => 'the-secret', 'host' => '127.0.0.1', 'port' => 9, 'scheme' => 'http'];

    private const URL = 'ws://127.0.0.1:9/app/the-key?protocol=7&client=atrium-chat&version=1';

    private const FAKE = <<<'JS'
        window.__sockets = [];
        window.WebSocket = function (url) { this.url = url; this.sent = []; window.__sockets.push(this); };
        window.WebSocket.prototype.send = function (frame) { this.sent.push(JSON.parse(frame)); };
        window.WebSocket.prototype.close = function () { var ws = this; setTimeout(function () { if (ws.onclose) ws.onclose({}); }, 0); };
        window.WebSocket.prototype.emit = function (event, data) { this.onmessage({ data: JSON.stringify({ event: event, data: JSON.stringify(data) }) }); };
        JS;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Setting::save('chat', ['enabled' => true, 'ask_contact' => 'never', ...self::SERVER]);
    }

    public function test_the_widget_hears_the_news_at_once(): void
    {
        $this->browse(function (Browser $visitor): void {
            $this->withFakeSockets($visitor, function () use ($visitor): void {
                $visitor->visit('/')
                    ->waitFor('#atrium-chat .ac-button')
                    ->click('#atrium-chat .ac-button')
                    ->waitFor('#atrium-chat-body')
                    ->type('#atrium-chat-body', 'Do you ship to Lyon?')
                    ->click('#atrium-chat .ac-send')
                    ->waitForTextIn('#atrium-chat .ac-visitor', 'Do you ship to Lyon?');

                // The first message opens a socket to the site's server.
                $this->waitUntil($visitor, 'window.__sockets.length === 1');
                $this->assertSame(self::URL, $visitor->script('return window.__sockets[0].url')[0]);

                // The site signs the conversation's channel for the socket's id.
                $conversation = Conversation::query()->withoutGlobalScopes()->sole();
                $channel = 'private-atrium-chat.'.$conversation->uuid;
                $visitor->script("window.__sockets[0].emit('pusher:connection_established', {socket_id: '123.456', activity_timeout: 30})");
                $this->waitUntil($visitor, 'window.__sockets[0].sent.length === 1');
                // The browser hands objects back with their keys sorted.
                $this->assertEquals(
                    ['event' => 'pusher:subscribe', 'data' => ['channel' => $channel, 'auth' => 'the-key:'.hash_hmac('sha256', '123.456:'.$channel, 'the-secret')]],
                    $visitor->script('return window.__sockets[0].sent[0]')[0],
                );

                // Subscribed, polling slows to once a minute; a ping gets its pong.
                $visitor->script("window.__sockets[0].emit('pusher_internal:subscription_succeeded', {})");
                $visitor->script("window.__sockets[0].emit('pusher:ping', {})");
                $this->assertEquals(['event' => 'pusher:pong', 'data' => []], $visitor->script('return window.__sockets[0].sent[1]')[0]);

                // An event fetches the answer at once, long before the next poll.
                app(Chat::class)->fromOperator($conversation, $this->admin(), 'Yes, we do.');
                // Written here, the line moved the mark in this process's cache,
                // not in the file store the served app reads it from.
                Cache::store('file')->forget('atrium-chat:'.$conversation->uuid);
                $visitor->script("window.__sockets[0].emit('message', {conversation: '{$conversation->uuid}', id: 2})");
                $visitor->waitForTextIn('#atrium-chat .ac-operator:last-child', 'Yes, we do.', 5);

                // A dropped socket is opened again.
                $visitor->script('window.__sockets[0].close()');
                $this->waitUntil($visitor, 'window.__sockets.length === 2', 10);
            });
        });
    }

    public function test_the_panel_hears_a_new_conversation_at_once(): void
    {
        $admin = $this->admin();
        $site = (int) Site::query()->value('id');

        $this->browse(function (Browser $operator) use ($admin, $site): void {
            $this->withFakeSockets($operator, function () use ($operator, $admin, $site): void {
                $operator->loginAs($admin, 'admin')
                    ->visit('/admin/chat')
                    ->waitFor('@chat-empty');

                $this->waitUntil($operator, 'window.__sockets.length === 1');
                $this->assertSame(self::URL, $operator->script('return window.__sockets[0].url')[0]);

                $channel = 'private-atrium-chat-site.'.$site;
                $operator->script("window.__sockets[0].emit('pusher:connection_established', {socket_id: '123.456', activity_timeout: 30})");
                $this->waitUntil($operator, 'window.__sockets[0].sent.length === 1');
                // The browser hands objects back with their keys sorted.
                $this->assertEquals(
                    ['event' => 'pusher:subscribe', 'data' => ['channel' => $channel, 'auth' => 'the-key:'.hash_hmac('sha256', '123.456:'.$channel, 'the-secret')]],
                    $operator->script('return window.__sockets[0].sent[0]')[0],
                );

                $operator->script("window.__sockets[0].emit('pusher_internal:subscription_succeeded', {})");
                [$conversation] = app(Chat::class)->start(['body' => 'Hello, anyone there?']);
                $operator->script("window.__sockets[0].emit('message', {conversation: '{$conversation->uuid}', id: 1})");
                $operator->waitFor("@chat-item-{$conversation->uuid}", 5);
            });
        });
    }

    /**
     * Runs $steps with the fake WebSocket in every page the browser opens,
     * and takes it away after.
     */
    private function withFakeSockets(Browser $browser, Closure $steps): void
    {
        $added = $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST',
            ['cmd' => 'Page.addScriptToEvaluateOnNewDocument', 'params' => ['source' => self::FAKE]]);

        try {
            $steps();
        } finally {
            $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST',
                ['cmd' => 'Page.removeScriptToEvaluateOnNewDocument', 'params' => ['identifier' => $added['identifier']]]);
        }
    }

    private function waitUntil(Browser $browser, string $condition, int $seconds = 5): void
    {
        $browser->waitUsing($seconds, 100, static fn (): bool => $browser->script("return {$condition};")[0] === true, "Waited for {$condition}.");
    }
}
