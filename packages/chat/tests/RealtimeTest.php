<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Realtime;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The keys and the signatures are the examples of Pusher's own HTTP API
 * documentation, so a signature that passes here passes on Pusher, Reverb
 * and Soketi alike.
 */
final class RealtimeTest extends TestCase
{
    /** The application id, key and secret of the examples. */
    private const EXAMPLE = ['3', '278d425bdf160c739803', '7ad3773142a6692b25b8'];

    /** The signature the documentation works out for its example event. */
    private const SIGNED = 'da454824c97ba181a32ccc17a72625ba02771f50b50e1e7430e47a1f3f457e6c';

    private const KEYS = ['app_id' => self::EXAMPLE[0], 'key' => self::EXAMPLE[1], 'secret' => self::EXAMPLE[2]];

    private const SOCKET = '/app/278d425bdf160c739803?protocol=7&client=atrium-chat&version=1';

    public function test_a_site_that_polls_has_no_server(): void
    {
        Setting::save('chat', self::KEYS + ['host' => 'ws.example.com']);

        $this->assertNull(app(Realtime::class)->server());
        $this->assertNull(app(Realtime::class)->auth(1, 'private-foobar', '1234.1234'));
        $this->assertNull(app(Realtime::class)->send(1, ['x'], []));
        Http::assertNothingSent();
    }

    public function test_reverb_on_the_sites_own_server(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => ' ws.example.com ']);

        $this->assertSame([
            'key' => self::EXAMPLE[1],
            'secret' => self::EXAMPLE[2],
            'api' => 'https://ws.example.com:443/apps/3',
            'socket' => 'wss://ws.example.com:443'.self::SOCKET,
        ], app(Realtime::class)->server());
    }

    public function test_a_plain_connection_and_a_port_of_its_own(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => '127.0.0.1', 'scheme' => 'http']);
        $this->assertSame(['http://127.0.0.1:80/apps/3', 'ws://127.0.0.1:80'.self::SOCKET], $this->urls());

        Setting::save('chat', ['port' => 8080]);
        $this->assertSame(['http://127.0.0.1:8080/apps/3', 'ws://127.0.0.1:8080'.self::SOCKET], $this->urls());

        Setting::save('chat', ['scheme' => 'https']);
        $this->assertSame(['https://127.0.0.1:8080/apps/3', 'wss://127.0.0.1:8080'.self::SOCKET], $this->urls());
    }

    public function test_pusher_is_found_by_its_cluster(): void
    {
        Setting::save('chat', ['transport' => 'pusher', ...self::KEYS, 'cluster' => 'eu']);

        $this->assertSame(['https://api-eu.pusher.com:443/apps/3', 'wss://ws-eu.pusher.com:443'.self::SOCKET], $this->urls());
    }

    public function test_a_compatible_server_is_found_by_its_host_whatever_the_cluster(): void
    {
        Setting::save('chat', ['transport' => 'pusher', ...self::KEYS, 'cluster' => 'eu', 'host' => 'soketi.example.com']);

        $this->assertSame(['https://soketi.example.com:443/apps/3', 'wss://soketi.example.com:443'.self::SOCKET], $this->urls());
    }

    public function test_what_the_screen_leaves_empty_comes_from_the_env(): void
    {
        config(['atrium-chat.servers.reverb' => ['app_id' => '7', 'key' => 'env-key', 'secret' => 'env-secret', 'host' => 'env.example.com', 'port' => '6001', 'scheme' => 'http', 'cluster' => '']]);
        Setting::save('chat', ['transport' => 'reverb']);

        $this->assertSame([
            'key' => 'env-key',
            'secret' => 'env-secret',
            'api' => 'http://env.example.com:6001/apps/7',
            'socket' => 'ws://env.example.com:6001/app/env-key?protocol=7&client=atrium-chat&version=1',
        ], app(Realtime::class)->server());

        Setting::save('chat', [...self::KEYS, 'host' => 'ws.example.com', 'port' => 443, 'scheme' => 'https']);
        $this->assertSame(['https://ws.example.com:443/apps/3', 'wss://ws.example.com:443'.self::SOCKET], $this->urls());
    }

    public function test_the_cluster_comes_from_the_env_too(): void
    {
        config(['atrium-chat.servers.pusher.cluster' => 'mt1']);
        Setting::save('chat', ['transport' => 'pusher', ...self::KEYS]);

        $this->assertSame('https://api-mt1.pusher.com:443/apps/3', app(Realtime::class)->server()['api'] ?? null);
    }

    /**
     * @return array<string,array{array<string,string>}>
     */
    public static function missing(): array
    {
        return [
            'no app' => [['app_id' => '']],
            'no key' => [['key' => '']],
            'no secret' => [['secret' => '']],
            'no host' => [['host' => '']],
            'a host of spaces' => [['host' => '  ']],
        ];
    }

    /**
     * @param  array<string,string>  $gap
     */
    #[DataProvider('missing')]
    public function test_a_server_without_all_its_keys_is_no_server(array $gap): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com', ...$gap]);

        $this->assertNull(app(Realtime::class)->server());
    }

    public function test_an_event_is_signed_as_pusher_says(): void
    {
        $this->travelTo(Carbon::createFromTimestamp(1353088179));
        Setting::save('chat', ['transport' => 'pusher', ...self::KEYS, 'cluster' => 'eu']);
        $options = [];
        Http::fake(function (Request $request, array $sent) use (&$options) {
            $options = $sent;

            return Http::response('{}');
        });

        $this->assertSame(200, app(Realtime::class)->send(1, ['project-3'], ['some' => 'data'], 'foo'));

        Http::assertSent(function (Request $request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return $request->method() === 'POST'
                && str_starts_with($request->url(), 'https://api-eu.pusher.com/apps/3/events?')
                && $request->body() === '{"name":"foo","channels":["project-3"],"data":"{\"some\":\"data\"}"}'
                && $request->header('Content-Type') === ['application/json']
                && $query === [
                    'auth_key' => self::EXAMPLE[1],
                    'auth_timestamp' => '1353088179',
                    'auth_version' => '1.0',
                    'body_md5' => 'ec365a775a4cd0599faeb73354201b6f',
                    'auth_signature' => self::SIGNED,
                ];
        });
        // After the response, but never a worker held for long.
        $this->assertSame([3, 2], [$options['timeout'], $options['connect_timeout']]);
    }

    public function test_new_lines_are_announced_on_the_conversation_and_the_site_when_the_request_ends(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com']);
        Http::fake(['*' => Http::response('{}')]);
        $site = app(Sites::class)->current()->id;
        $first = 'a9d1c2e0-0000-4000-8000-000000000001';
        $second = 'a9d1c2e0-0000-4000-8000-000000000002';

        app(Realtime::class)->announce($site, $first, 17);
        app(Realtime::class)->announce($site, $second, 20);
        app(Realtime::class)->announce($site, $first, 18);
        Http::assertNothingSent();
        $this->app->terminate();
        $this->app->terminate();

        $this->assertSame([
            ['name' => 'message', 'channels' => ['private-atrium-chat.'.$first, 'private-atrium-chat-site.'.$site], 'data' => '{"conversation":"'.$first.'","id":18}'],
            ['name' => 'message', 'channels' => ['private-atrium-chat.'.$second, 'private-atrium-chat-site.'.$site], 'data' => '{"conversation":"'.$second.'","id":20}'],
        ], Http::recorded()->map(fn (array $pair): array => $pair[0]->data())->all());
    }

    public function test_a_refused_event_is_written_down_without_the_keys(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com']);
        Http::fake(['*' => Http::response('{"error":"Invalid signature"}', 401)]);
        Log::spy();

        $this->assertSame(401, app(Realtime::class)->send(1, ['x'], []));

        Log::shouldHaveReceived('warning')->once()->with('The chat\'s WebSocket server did not take an event.', ['status' => 401]);
    }

    public function test_a_server_out_of_reach_is_written_down_too(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com']);
        Http::fake(fn () => throw new ConnectionException('Connection refused'));
        Log::spy();

        $this->assertNull(app(Realtime::class)->send(1, ['x'], []));

        Log::shouldHaveReceived('warning')->once()->with('The chat\'s WebSocket server did not take an event.', ['status' => null]);
    }

    public function test_a_taken_event_writes_nothing(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com']);
        Http::fake(['*' => Http::response('{}')]);
        Log::spy();

        app(Realtime::class)->send(1, ['x'], []);

        Log::shouldNotHaveReceived('warning');
    }

    public function test_a_channel_is_signed_for_one_socket(): void
    {
        Setting::save('chat', ['transport' => 'reverb', ...self::KEYS, 'host' => 'ws.example.com']);

        $this->assertSame([
            'channel' => 'private-foobar',
            'auth' => '278d425bdf160c739803:58df8b0c36d6982b82c3ecf6b4662e34fe8c25bba48f5369f135bf843651c3a4',
        ], app(Realtime::class)->auth(1, 'private-foobar', '1234.1234'));
    }

    public function test_the_channels_and_the_socket_ids(): void
    {
        $this->assertSame('private-atrium-chat.abc', Realtime::conversationChannel('abc'));
        $this->assertSame('private-atrium-chat-site.12', Realtime::siteChannel(12));
        $this->assertSame(1, preg_match(Realtime::SOCKET, '123.456'));
        $this->assertSame(0, preg_match(Realtime::SOCKET, '123.456x'));
        $this->assertSame(0, preg_match(Realtime::SOCKET, 'x123.456'));
        $this->assertSame(0, preg_match(Realtime::SOCKET, '123456'));
    }

    /**
     * @return array{0:string|null,1:string|null}
     */
    private function urls(): array
    {
        $server = app(Realtime::class)->server();

        return [$server['api'] ?? null, $server['socket'] ?? null];
    }
}
