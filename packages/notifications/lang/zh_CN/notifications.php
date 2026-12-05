<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => '通知',

    'modules' => [
        'channels' => '渠道',
        'rules' => '规则',
    ],
    'create' => [
        'channel' => '添加渠道',
        'rule' => '添加规则',
    ],
    'actions' => [
        'test' => '发送测试消息',
        'connect' => '连接回复',
    ],

    'fields' => [
        'name' => '名称',
        'driver' => '即时通讯工具',
        'token' => '令牌',
        'recipient' => '接收者',
        'sender' => '发送方（WhatsApp）',
        'template' => '模板（WhatsApp）',
        'events' => '事件',
        'channels' => '渠道',
        'template_text' => '消息文本',
        'reply_secret' => 'Signing Secret（Slack 回复）',
    ],
    'hints' => [
        'token' => 'Telegram：来自 @BotFather 的机器人令牌。Slack：传入 Webhook 的地址；如果下方指定了渠道，则填写机器人令牌（xoxb-…）。WhatsApp：Cloud API 的访问令牌。令牌加密存储，不会再次显示；留空则保留已保存的令牌。',
        'recipient' => '每行一个。Telegram：聊天 ID（机器人必须在群组中）。使用机器人令牌的 Slack：渠道 ID。WhatsApp：带国家区号的电话号码。',
        'sender' => '仅限 WhatsApp：Meta 中商务电话号码的 ID。',
        'template' => '仅限 WhatsApp：带一个参数 {{1}} 的已审核模板及其语言：atrium_alert:zh_CN。',
        'template_text' => '留空：事件的所有值，每行一个。否则使用您的文本，其中的 {fields.email} 或 {page_url} 会替换为事件的值。',
        'reply_secret' => '仅 Slack，用于回复：Slack 应用 Basic Information 中的 Signing Secret。Telegram 此处无需填写：“连接回复”会自动设置。加密存储；留空则保留已保存的值。',
    ],

    'errors' => [
        'driver' => '未安装此即时通讯工具。',
        'token' => '请输入令牌。',
        'recipient' => '请至少指定一个接收者。',
        'telegram_token' => 'Telegram 机器人令牌的格式如下：123456789:AAE….',
        'slack_webhook' => '未指定渠道时，请输入 Slack 传入 Webhook 的地址（https://hooks.slack.com/…）。',
        'slack_token' => '指定了渠道时，请输入 Slack 机器人令牌（xoxb-…）。',
        'whatsapp_sender' => '请输入商务电话号码的 ID：仅限数字。',
        'whatsapp_recipient' => '请输入带国家区号的号码，仅限数字：+375291234567。',
        'whatsapp_template' => '请用小写字母、数字和 _ 输入模板名称；如果语言不是 en_US，请在冒号后加上语言。',
        'events' => '未知事件：:events。',
        'channels' => '请选择此站点的渠道。',
    ],

    'message' => [
        'open' => '在管理面板中打开',
        'yes' => '是',
        'no' => '否',
    ],

    'test' => [
        'title' => '测试消息',
        'line' => '渠道已设置：:site 将向此处发送消息。',
        'sent' => '测试消息已发送。',
        'failed' => '测试消息未能发送：:error',
    ],

    'replies' => [
        'none' => '此即时通讯工具不会把回复发回来。',
        'failed' => '回复未连接：:error',
        'telegram_connected' => '回复已连接：在 Telegram 中回复机器人的消息，回复会回到这里。',
        'slack_webhook' => '回复需要机器人令牌和渠道，而不是传入 Webhook。',
        'slack_secret' => '请先填写 Slack 应用的 Signing Secret，并保存渠道。',
        'slack_connect' => '在 Slack 应用中打开 Event Subscriptions 并启用，将 :url 填入 Request URL，并让机器人订阅 message.channels、message.groups 和 message.im。',
        'linked' => '已在管理面板中关联到 :name。您对机器人消息的回复现在会算作其本人的回复。',
        'bad_code' => '此代码错误或已过期。请在管理面板的“通知 → 我的即时通讯工具”中获取新代码。',
        'link_first' => '请先关联您的账号：在管理面板的“通知 → 我的即时通讯工具”中获取代码，然后把 /link CODE 发送到这里。',
    ],

    'permissions' => [
        'reply' => '从即时通讯工具回复',
    ],

    'messengers' => [
        'title' => '我的即时通讯工具',
        'hint' => '关联您的 Telegram 或 Slack 账号后，您在那里对机器人的回复就算作您本人的回复：对聊天消息的回复会送达访客。',
        'linked_title' => '已关联的账号',
        'none' => '尚未关联任何即时通讯工具。',
        'who' => '用户 :id',
        'unlink' => '取消关联',
        'link_title' => '关联账号',
        'step_code' => '点击“获取代码”。代码只能使用一次，有效期为几分钟。',
        'step_telegram' => 'Telegram：把包含代码的那一行发送给站点的机器人，可以在私聊中，也可以在它发消息的群组中。',
        'step_slack' => 'Slack：把同一行以私信发送给站点的应用。',
        'code_label' => '请在 :minutes 分钟内把这一行发送给机器人：',
        'get_code' => '获取代码',
    ],
];
