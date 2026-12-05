<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Visitor #:id',
    'pruned' => 'Old conversations deleted: :count.',

    'permissions' => [
        'view' => 'Read chat conversations',
        'update' => 'Answer chat conversations',
    ],

    'system' => [
        'joined' => ':name joined the conversation.',
        'closed' => 'The conversation is closed.',
    ],

    'errors' => [
        'too_many' => 'Too many messages. Please wait a minute.',
        'blocked' => 'You can no longer write in this chat.',
        'closed' => 'This conversation is closed.',
        'full' => 'This conversation is too long. Please start a new one.',
    ],

    'events' => [
        'started' => 'A visitor started a chat',
        'received' => 'A visitor wrote in the chat and nobody is answering',
        'closed' => 'A chat conversation was closed',
    ],

    'settings' => [
        'description' => 'A chat button on every page of this site. Operators answer under Chat in the panel.',
        'enabled' => 'Show the chat on this site',
        'enabled_hint' => 'The button appears on every page of the site, never in the panel.',
        'button' => 'Button text',
        'button_hint' => 'Empty: «Chat» in the language of the page.',
        'corner' => 'Corner',
        'corners' => [
            'right' => 'Bottom right',
            'left' => 'Bottom left',
        ],
        'greeting' => 'Greeting',
        'greeting_hint' => 'The first line a visitor sees. Empty: a short greeting in the language of the page.',
        'offline_text' => 'Text when nobody is online',
        'offline_text_hint' => 'Empty: «We are offline. Leave your e-mail or phone and we will write back.»',
        'ask_contact' => 'Ask for a name and an e-mail or phone',
        'ask' => [
            'never' => 'Never',
            'offline' => 'When nobody is online',
            'always' => 'Always, before the first message',
        ],
        'privacy' => 'Privacy note',
        'privacy_hint' => 'Shown under the contact fields: what you do with the address, a link to your privacy policy.',
        'retention_days' => 'Keep conversations for, days',
        'retention_days_hint' => 'Conversations nobody has written in for longer are deleted every night with their messages.',
        'transport' => 'How answers arrive',
        'transport_hint' => 'Polling works on any hosting: the widget asks every few seconds. Reverb or Pusher deliver at once over a WebSocket; if the server is down, the chat goes back to polling by itself.',
        'transports' => [
            'polling' => 'Polling (any hosting)',
            'reverb' => 'Reverb on this server',
            'pusher' => 'Pusher or a compatible server',
        ],
        'app_id' => 'App ID',
        'keys_hint' => 'Leave the keys empty to take REVERB_* or PUSHER_* from the server\'s .env.',
        'key' => 'Key',
        'secret' => 'Secret',
        'host' => 'Host',
        'host_hint' => 'Where the WebSocket server answers, without https://. For Pusher itself leave it empty and fill in the cluster.',
        'port' => 'Port',
        'scheme' => 'Connection',
        'cluster' => 'Cluster',
        'cluster_hint' => 'Pusher only, such as eu or mt1.',
        'check' => 'Check the connection',
        'check_ok' => 'The WebSocket server took the keys.',
        'check_polling' => 'This site polls, or not all keys are filled in: there is nothing to check.',
        'check_failed' => 'The WebSocket server did not take the event (answer :status). Check the keys, the host and the port.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Hello! How can we help you?',
        'offline' => 'We are offline. Leave your e-mail or phone and we will write back.',
        'online' => 'Online: we answer in a few minutes',
        'closed' => 'The conversation is closed. Your next message starts a new one.',
        'closed_notice' => 'This conversation is closed. Send your message again to start a new one.',
        'blocked' => 'You can no longer write in this chat.',
        'placeholder' => 'Your message',
        'send' => 'Send',
        'sending' => 'Sending…',
        'failed' => 'Not sent. Please try again.',
        'name' => 'Your name',
        'contact' => 'E-mail or phone',
        'contact_purpose' => 'So that we can answer you if you leave the site.',
        'close' => 'Close the chat',
        'menu' => 'More',
        'forget' => 'Forget me: delete this conversation',
        'forget_confirm' => 'Delete this conversation and all its messages now?',
        'you' => 'You',
        'operator' => 'Operator',
        'unread' => 'Unread messages: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'from Telegram',
            'slack' => 'from Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Conversations with visitors of this site. While this screen is open, the site shows that someone is online.',
        'filter' => 'Show',
        'filters' => [
            'waiting' => 'Waiting',
            'mine' => 'Mine',
            'open' => 'All open',
            'closed' => 'Closed',
        ],
        'list' => 'Conversations',
        'conversation' => 'Conversation',
        'empty' => 'No conversations here.',
        'choose' => 'Choose a conversation on the left.',
        'unread' => 'new',
        'states' => [
            'waiting' => 'Waiting for a person',
            'operator' => 'Answered by :name',
            'closed' => 'Closed',
        ],
        'operator' => 'Operator',
        'contact' => 'Contact',
        'page' => 'Page',
        'language' => 'Language',
        'take' => 'Take',
        'close' => 'Close',
        'close_confirm' => 'Close this conversation?',
        'block' => 'Block',
        'block_confirm' => 'Block this visitor? Their new messages in this conversation will be refused.',
        'reply' => 'Your answer',
        'send' => 'Send',
        'sending' => 'Sending…',
        'failed' => 'Something went wrong. Please try again.',
        'seen' => 'Seen',
        'read_only' => 'You may read conversations but not answer them.',
        'alerts' => 'Turn on sound and notifications',
        'alerts_on' => 'Sound and notifications are on',
        'alert_title' => 'New chat conversation',
        'alert_body' => 'A visitor is waiting for an answer.',
    ],

    'replies' => [
        'forbidden' => 'You may not answer the chat of this site, so the visitor did not get this reply.',
        'closed' => 'This conversation is closed, so the visitor did not get this reply.',
    ],
];
