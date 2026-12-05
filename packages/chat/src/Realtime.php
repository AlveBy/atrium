<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat;

use Atrium\Admin\Facades\Setting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * News at once over a WebSocket server that speaks the Pusher protocol:
 * Reverb on the site's own server, Pusher or a compatible one. Only a
 * conversation's id and a message id travel through it; the message itself
 * is always fetched over HTTPS, so a broken socket loses nothing and the
 * widget and the panel go back to polling by themselves.
 *
 * Events are sent with Pusher's HTTP API, signed with the app's secret,
 * through Laravel's HTTP client: no library to install.
 */
final class Realtime
{
    public const POLLING = 'polling';

    public const REVERB = 'reverb';

    public const PUSHER = 'pusher';

    /** A socket's id, as the WebSocket server gives it. */
    public const SOCKET = '/^\d+\.\d+$/';

    /** What the widget and the panel hear: a new line in a conversation. */
    public const EVENT = 'message';

    /**
     * The server a site's chat uses, or null when it polls (or the keys
     * are not all there). Each key comes from Modules → Chat, or else from
     * REVERB_* or PUSHER_* of .env.
     *
     * @return array{key:string,secret:string,api:string,socket:string}|null
     */
    public function server(?int $site = null): ?array
    {
        $transport = Setting::get('chat.transport', site: $site);
        $defaults = config('atrium-chat.servers.'.$transport);

        if (! is_array($defaults)) {
            return null;
        }

        $get = static fn (string $name): string => trim((string) (Setting::get('chat.'.$name, site: $site) ?: $defaults[$name]));
        [$id, $key, $secret, $host, $cluster] = [$get('app_id'), $get('key'), $get('secret'), $get('host'), $get('cluster')];
        [$api, $socket] = $host === '' && $cluster !== '' ? ["api-{$cluster}.pusher.com", "ws-{$cluster}.pusher.com"] : [$host, $host];

        if (in_array('', [$id, $key, $secret, $api], true)) {
            return null;
        }

        $tls = $get('scheme') !== 'http';
        $port = $get('port') ?: ($tls ? 443 : 80);

        return [
            'key' => $key,
            'secret' => $secret,
            'api' => ($tls ? 'https' : 'http')."://{$api}:{$port}/apps/{$id}",
            'socket' => ($tls ? 'wss' : 'ws')."://{$socket}:{$port}/app/{$key}?protocol=7&client=atrium-chat&version=1",
        ];
    }

    /** @var array<string,array{0:int,1:string,2:int}> */
    private array $pending = [];

    /**
     * Tells a conversation's visitor and its site's operators that it has a
     * new line, when the request ends (flush()). Several lines of one
     * conversation make one event, with the last id.
     */
    public function announce(int $site, string $uuid, int $id): void
    {
        $this->pending[$uuid] = [$site, $uuid, $id];
    }

    public function flush(): void
    {
        [$pending, $this->pending] = [$this->pending, []];

        foreach ($pending as [$site, $uuid, $id]) {
            $this->send($site, [self::conversationChannel($uuid), self::siteChannel($site)], ['conversation' => $uuid, 'id' => $id]);
        }
    }

    /**
     * Sends an event; the HTTP status the server answered, or null when the
     * site polls or the server could not be reached.
     *
     * @param  array<int,string>  $channels
     * @param  array<string,mixed>  $data
     */
    public function send(?int $site, array $channels, array $data, string $event = self::EVENT): ?int
    {
        $server = $this->server($site);

        if ($server === null) {
            return null;
        }

        $body = json_encode(['name' => $event, 'channels' => $channels, 'data' => json_encode($data)]);
        $query = ['auth_key' => $server['key'], 'auth_timestamp' => Carbon::now()->getTimestamp(), 'auth_version' => '1.0', 'body_md5' => md5($body)];
        $signed = "POST\n".parse_url($server['api'], PHP_URL_PATH)."/events\n".implode('&', array_map(static fn (string $name, string|int $value): string => "{$name}={$value}", array_keys($query), $query));

        try {
            $status = Http::timeout(3)->connectTimeout(2)
                ->withQueryParameters([...$query, 'auth_signature' => hash_hmac('sha256', $signed, $server['secret'])])
                ->withBody($body)
                ->post($server['api'].'/events')
                ->status();
        } catch (ConnectionException) {
            $status = null;
        }

        if ($status !== 200) {
            // The status only: the address carries the key and a signature.
            Log::warning('The chat\'s WebSocket server did not take an event.', ['status' => $status]);
        }

        return $status;
    }

    /**
     * What lets one socket listen to a private channel: the client hands it
     * to the WebSocket server, which checks it with the same secret. Null
     * when the site polls.
     *
     * @return array{channel:string,auth:string}|null
     */
    public function auth(int $site, string $channel, string $socket): ?array
    {
        $server = $this->server($site);

        if ($server === null) {
            return null;
        }

        return ['channel' => $channel, 'auth' => $server['key'].':'.hash_hmac('sha256', $socket.':'.$channel, $server['secret'])];
    }

    public static function conversationChannel(string $uuid): string
    {
        return 'private-atrium-chat.'.$uuid;
    }

    public static function siteChannel(int $site): string
    {
        return 'private-atrium-chat-site.'.$site;
    }
}
