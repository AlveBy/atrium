<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Messages to Telegram, Slack and WhatsApp when something happens on the site.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Where messages go: a Telegram bot, a Slack channel or a WhatsApp number, with its token and recipients.',
            'about' => 'A channel is one messenger account of this site and the chats, channels or phone numbers it writes to. The token is stored encrypted and is never shown again. A channel sends nothing by itself: a rule decides which events go to it.',
            'steps' => [
                'Click Add a channel, pick the messenger and paste the token you got from it.',
                'List the recipients, one per line, and save.',
                'Open the channel and click Send a test message to see that it arrives.',
            ],
            'empty' => 'Channels appear here when you add a Telegram bot, a Slack channel or a WhatsApp number.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Which events are sent, and to which channels: new form entries, orders, monitoring incidents, failed exchanges.',
            'about' => 'A rule waits for the events you pick and sends each of them to its channels, with a link to the record. It speaks with its author\'s rights, so an event of a module the author may not see is not sent. Every sending is a line in the integrations log, where a failure can be read.',
            'steps' => [
                'Add a channel first, then click Add a rule.',
                'Pick the events and the channels, and save.',
                'Leave the message text empty to send every value of the event, or write your own with values such as {fields.email}.',
            ],
            'empty' => 'Rules appear here when you choose which events go to which channels.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Your Telegram and Slack accounts, linked so that you can answer the site chat from the messenger.',
            'about' => 'When a chat message reaches Telegram or Slack, a reply to it in the messenger goes to the visitor, in your name, if your account there is linked here. The chat still checks that you may answer chats on this site. Unlinking stops it at once.',
            'steps' => [
                'Click Get a code.',
                'Send the line with the code to the site\'s bot in Telegram, or to its app in Slack, within a few minutes.',
                'Answer the bot\'s next chat message in the messenger: the visitor sees your reply.',
            ],
            'empty' => 'Your accounts appear here once you send a code to the bot.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
