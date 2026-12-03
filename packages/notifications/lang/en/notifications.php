<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Notifications',

    'modules' => [
        'channels' => 'Channels',
        'rules' => 'Rules',
    ],
    'create' => [
        'channel' => 'Add a channel',
        'rule' => 'Add a rule',
    ],
    'actions' => [
        'test' => 'Send a test message',
    ],

    'fields' => [
        'name' => 'Name',
        'driver' => 'Messenger',
        'token' => 'Token',
        'recipient' => 'Recipients',
        'sender' => 'Sender (WhatsApp)',
        'template' => 'Template (WhatsApp)',
        'events' => 'Events',
        'channels' => 'Channels',
        'template_text' => 'Message text',
    ],
    'hints' => [
        'token' => 'Telegram: the bot token from @BotFather. Slack: the incoming webhook address, or a bot token (xoxb-…) when channels are listed below. WhatsApp: the access token of the Cloud API. Stored encrypted and never shown again; leave empty to keep the saved one.',
        'recipient' => 'One per line. Telegram: chat ids (the bot must be in the group). Slack with a bot token: channel ids. WhatsApp: phone numbers with the country code.',
        'sender' => 'WhatsApp only: the id of the business phone number in Meta.',
        'template' => 'WhatsApp only: an approved template with one parameter, {{1}}, and its language: atrium_alert:en_US.',
        'template_text' => 'Empty: every value of the event, one per line. Otherwise your text, where {fields.email} or {page_url} is replaced by the value of the event.',
    ],

    'errors' => [
        'driver' => 'This messenger is not installed.',
        'token' => 'Enter the token.',
        'recipient' => 'Enter at least one recipient.',
        'telegram_token' => 'A Telegram bot token looks like 123456789:AAE….',
        'slack_webhook' => 'Without channels, enter the address of a Slack incoming webhook (https://hooks.slack.com/…).',
        'slack_token' => 'With channels listed, enter a Slack bot token (xoxb-…).',
        'whatsapp_sender' => 'Enter the id of the business phone number: digits only.',
        'whatsapp_recipient' => 'Enter phone numbers with the country code, digits only: +375291234567.',
        'whatsapp_template' => 'Enter the template name in small letters, digits and _, with its language after a colon if it is not en_US.',
        'events' => 'Unknown events: :events.',
        'channels' => 'Pick channels of this site.',
    ],

    'message' => [
        'open' => 'Open in the admin',
        'yes' => 'yes',
        'no' => 'no',
    ],

    'test' => [
        'title' => 'Test message',
        'line' => 'The channel is set up: :site will write here.',
        'sent' => 'The test message is sent.',
        'failed' => 'The test message was not sent: :error',
    ],
];
