<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The site chat. What the site's owner sets (the button, the greeting, how
 * long conversations are kept) is under Modules → Chat, per site; this is
 * what only the server's administrator should change.
 */
return [
    'limits' => [
        // New conversations from one IP address. The address is used for
        // these counts only and never stored.
        'conversations_per_minute' => (int) env('ATRIUM_CHAT_CONVERSATIONS_PER_MINUTE', 1),
        'conversations_per_hour' => (int) env('ATRIUM_CHAT_CONVERSATIONS_PER_HOUR', 10),
        // Visitor messages in one conversation.
        'messages_per_minute' => (int) env('ATRIUM_CHAT_MESSAGES_PER_MINUTE', 20),
        // A conversation with this many messages takes no more.
        'messages_per_conversation' => (int) env('ATRIUM_CHAT_MESSAGES_PER_CONVERSATION', 500),
    ],

    // The keys of a WebSocket server a site may choose in Modules → Chat
    // instead of polling. What is filled in there wins; these are taken for
    // what is left empty, so one Reverb on the server serves every site.
    'servers' => [
        'reverb' => [
            'app_id' => (string) env('REVERB_APP_ID', ''),
            'key' => (string) env('REVERB_APP_KEY', ''),
            'secret' => (string) env('REVERB_APP_SECRET', ''),
            'host' => (string) env('REVERB_HOST', ''),
            'port' => (string) env('REVERB_PORT', ''),
            'scheme' => (string) env('REVERB_SCHEME', 'https'),
            'cluster' => '',
        ],
        'pusher' => [
            'app_id' => (string) env('PUSHER_APP_ID', ''),
            'key' => (string) env('PUSHER_APP_KEY', ''),
            'secret' => (string) env('PUSHER_APP_SECRET', ''),
            // Empty for Pusher itself (the cluster names the host); the
            // address of Soketi or another compatible server otherwise.
            'host' => (string) env('PUSHER_HOST', ''),
            'port' => (string) env('PUSHER_PORT', ''),
            'scheme' => (string) env('PUSHER_SCHEME', 'https'),
            'cluster' => (string) env('PUSHER_APP_CLUSTER', ''),
        ],
    ],

    // Deletes old conversations every night (atrium:chat:prune); off when
    // the server runs the command on its own schedule.
    'schedule' => (bool) env('ATRIUM_CHAT_SCHEDULE', true),
];
