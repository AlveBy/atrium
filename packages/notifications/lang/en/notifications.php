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
        'connect' => 'Connect replies',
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
        'reply_secret' => 'Signing secret (Slack replies)',
    ],
    'hints' => [
        'token' => 'Telegram: the bot token from @BotFather. Slack: the incoming webhook address, or a bot token (xoxb-…) when channels are listed below. WhatsApp: the access token of the Cloud API. Stored encrypted and never shown again; leave empty to keep the saved one.',
        'recipient' => 'One per line. Telegram: chat ids (the bot must be in the group). Slack with a bot token: channel ids. WhatsApp: phone numbers with the country code.',
        'sender' => 'WhatsApp only: the id of the business phone number in Meta.',
        'template' => 'WhatsApp only: an approved template with one parameter, {{1}}, and its language: atrium_alert:en_US.',
        'template_text' => 'Empty: every value of the event, one per line. Otherwise your text, where {fields.email} or {page_url} is replaced by the value of the event.',
        'reply_secret' => 'Slack only, for replies: the Signing Secret from Basic Information of your Slack app. Telegram needs nothing here: Connect replies sets it up. Stored encrypted; leave empty to keep the saved one.',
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

    'replies' => [
        'none' => 'This messenger does not send replies back.',
        'failed' => 'Replies are not connected: :error',
        'telegram_connected' => 'Replies are connected: answer the bot\'s messages in Telegram and they come back here.',
        'slack_webhook' => 'Replies need a bot token and channels, not an incoming webhook.',
        'slack_secret' => 'Enter the Signing Secret of your Slack app first and save the channel.',
        'slack_connect' => 'In your Slack app, open Event Subscriptions, switch it on, enter :url as the Request URL and subscribe the bot to message.channels, message.groups and message.im.',
        'linked' => 'Linked to :name in the panel. Your replies to the bot\'s messages now count as theirs.',
        'bad_code' => 'This code is wrong or too old. Take a new one in the panel, under Notifications → My messengers.',
        'link_first' => 'Link your account first: take a code in the panel, under Notifications → My messengers, and send /link CODE here.',
    ],

    'permissions' => [
        'reply' => 'Answer from a messenger',
    ],

    'messengers' => [
        'title' => 'My messengers',
        'hint' => 'Link your Telegram or Slack account, and what you answer the bot there counts as yours: a reply to a chat message reaches the visitor.',
        'linked_title' => 'Linked accounts',
        'none' => 'No messenger is linked yet.',
        'who' => 'User :id',
        'unlink' => 'Unlink',
        'link_title' => 'Link an account',
        'step_code' => 'Click Get a code. It works once, for a few minutes.',
        'step_telegram' => 'Telegram: send the line with the code to the site\'s bot, in a private chat or in the group where it writes.',
        'step_slack' => 'Slack: send the same line to the site\'s app in a direct message.',
        'code_label' => 'Send this line to the bot within :minutes minutes:',
        'get_code' => 'Get a code',
    ],
];
