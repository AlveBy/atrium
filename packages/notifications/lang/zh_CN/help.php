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
        'notifications' => '网站上发生事情时，发送到 Telegram、Slack 和 WhatsApp 的消息。',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => '消息发往何处：Telegram 机器人、Slack 频道或 WhatsApp 号码，以及它的令牌和收件人。',
            'about' => '渠道是本网站的一个通讯账号，以及它发送到的聊天、频道或号码。令牌加密保存，之后不再显示。渠道本身不会发送任何内容，哪些事件发往它由规则决定。',
            'steps' => [
                '点击“添加渠道”，选择通讯工具，粘贴从那里获得的令牌。',
                '填写收件人，每行一个，然后保存。',
                '打开渠道，点击“发送测试消息”，确认能够收到。',
            ],
            'empty' => '添加 Telegram 机器人、Slack 频道或 WhatsApp 号码后，渠道会显示在这里。',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => '哪些事件发送到哪些渠道：新的表单提交、订单、监控事件、失败的数据交换。',
            'about' => '规则等待所选事件，并把每个事件连同记录链接发送到它的渠道。规则以其作者的权限运行，因此作者无权查看的模块的事件不会发送。每次发送都是集成日志中的一行，失败原因也可以在那里查看。',
            'steps' => [
                '先添加一个渠道，然后点击“添加规则”。',
                '选择事件和渠道，然后保存。',
                '消息文本留空即发送事件的所有值，或者用 {fields.email} 这样的值编写自己的文本。',
            ],
            'empty' => '选择哪些事件发往哪些渠道后，规则会显示在这里。',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => '关联您的 Telegram 和 Slack 账号，即可在即时通讯工具中回复站点聊天。',
            'about' => '聊天消息送达 Telegram 或 Slack 时，如果您在那里的账号已在此处关联，您在即时通讯工具中的回复会以您的名义发送给访客。聊天仍会检查您是否有权回复此站点的聊天。取消关联后会立即停止。',
            'steps' => [
                '点击“获取代码”。',
                '几分钟内，把包含代码的那一行发送给站点在 Telegram 的机器人，或其在 Slack 的应用。',
                '在即时通讯工具中回复机器人的下一条聊天消息：访客会看到您的回复。',
            ],
            'empty' => '向机器人发送代码后，您的账号会显示在这里。',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
