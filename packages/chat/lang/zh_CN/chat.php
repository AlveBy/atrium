<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => '聊天',
    'menu' => '聊天',
    'visitor' => '访客 #:id',
    'pruned' => '已删除的旧会话：:count 个。',

    'permissions' => [
        'view' => '查看聊天会话',
        'update' => '回复聊天会话',
    ],

    'system' => [
        'joined' => ':name 已加入会话。',
        'closed' => '会话已关闭。',
    ],

    'errors' => [
        'too_many' => '消息过多，请稍等一分钟。',
        'blocked' => '您已无法在此聊天中发言。',
        'closed' => '此会话已关闭。',
        'full' => '此会话过长，请开始新的会话。',
    ],

    'events' => [
        'started' => '有访客发起了聊天',
        'received' => '有访客在聊天中留言，但无人回复',
        'closed' => '一个聊天会话已关闭',
    ],

    'settings' => [
        'description' => '本站每个页面上的聊天按钮。客服在后台的“聊天”中回复。',
        'enabled' => '在本站显示聊天',
        'enabled_hint' => '按钮会出现在网站的每个页面上，不会出现在后台中。',
        'button' => '按钮文字',
        'button_hint' => '留空：以页面语言显示“聊天”。',
        'corner' => '位置',
        'corners' => [
            'right' => '右下角',
            'left' => '左下角',
        ],
        'greeting' => '欢迎语',
        'greeting_hint' => '访客看到的第一行文字。留空：以页面语言显示一句简短的问候。',
        'offline_text' => '无人在线时的文字',
        'offline_text_hint' => '留空：“我们暂时不在线。请留下您的邮箱或电话，我们会回复您。”',
        'ask_contact' => '询问姓名及邮箱或电话',
        'ask' => [
            'never' => '从不',
            'offline' => '无人在线时',
            'always' => '始终，在发送第一条消息之前',
        ],
        'privacy' => '隐私说明',
        'privacy_hint' => '显示在联系方式输入框下方：您如何使用这些信息，以及隐私政策的链接。',
        'retention_days' => '会话保留天数',
        'retention_days_hint' => '超过此天数无人发言的会话，会连同消息在每晚被删除。',
        'transport' => '回复的送达方式',
        'transport_hint' => '轮询适用于任何主机：小组件每隔几秒询问一次。Reverb 或 Pusher 通过 WebSocket 即时送达；如果服务器不可用，聊天会自动回到轮询。',
        'transports' => [
            'polling' => '轮询（任何主机均可）',
            'reverb' => '本服务器上的 Reverb',
            'pusher' => 'Pusher 或兼容的服务器',
        ],
        'app_id' => '应用 ID',
        'keys_hint' => '将密钥留空，即可从服务器的 .env 中读取 REVERB_* 或 PUSHER_*。',
        'key' => '密钥',
        'secret' => '密钥（Secret）',
        'host' => '主机',
        'host_hint' => 'WebSocket 服务器的响应地址，不含 https://。使用 Pusher 本身时请留空，并填写集群。',
        'port' => '端口',
        'scheme' => '连接方式',
        'cluster' => '集群',
        'cluster_hint' => '仅适用于 Pusher，例如 eu 或 mt1。',
        'check' => '检查连接',
        'check_ok' => 'WebSocket 服务器已接受密钥。',
        'check_polling' => '本站使用轮询，或密钥未全部填写：无需检查。',
        'check_failed' => 'WebSocket 服务器未接受该事件（响应 :status）。请检查密钥、主机和端口。',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => '聊天',
        'title' => '聊天',
        'greeting' => '您好！有什么可以帮您的吗？',
        'offline' => '我们暂时不在线。请留下您的邮箱或电话，我们会回复您。',
        'online' => '在线：我们将在几分钟内回复',
        'closed' => '会话已关闭。您的下一条消息将开始新的会话。',
        'closed_notice' => '此会话已关闭。请重新发送消息以开始新的会话。',
        'blocked' => '您已无法在此聊天中发言。',
        'placeholder' => '您的消息',
        'send' => '发送',
        'sending' => '发送中…',
        'failed' => '未发送，请重试。',
        'name' => '您的姓名',
        'contact' => '邮箱或电话',
        'contact_purpose' => '这样即使您离开网站，我们也能回复您。',
        'close' => '关闭聊天',
        'menu' => '更多',
        'forget' => '忘记我：删除此会话',
        'forget_confirm' => '现在就删除此会话及其所有消息吗？',
        'you' => '您',
        'operator' => '客服',
        'unread' => '未读消息：:count 条',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => '来自 Telegram',
            'slack' => '来自 Slack',
        ],
        'title' => '聊天',
        'subtitle' => '与本站访客的会话。只要此界面保持打开，网站就会显示有人在线。',
        'filter' => '显示',
        'filters' => [
            'waiting' => '等待中',
            'mine' => '我的',
            'open' => '所有未关闭',
            'closed' => '已关闭',
        ],
        'list' => '会话',
        'conversation' => '会话',
        'empty' => '这里没有会话。',
        'choose' => '请在左侧选择一个会话。',
        'unread' => '新',
        'states' => [
            'waiting' => '等待人工接待',
            'operator' => '由 :name 回复',
            'closed' => '已关闭',
        ],
        'operator' => '客服',
        'contact' => '联系方式',
        'page' => '页面',
        'language' => '语言',
        'take' => '接待',
        'close' => '关闭',
        'close_confirm' => '关闭此会话吗？',
        'block' => '拉黑',
        'block_confirm' => '拉黑此访客吗？其在此会话中的新消息将被拒收。',
        'reply' => '您的回复',
        'send' => '发送',
        'sending' => '发送中…',
        'failed' => '出了点问题，请重试。',
        'seen' => '已读',
        'read_only' => '您可以查看会话，但不能回复。',
        'alerts' => '开启声音和通知',
        'alerts_on' => '声音和通知已开启',
        'alert_title' => '新的聊天会话',
        'alert_body' => '有访客在等待回复。',
    ],

    'replies' => [
        'forbidden' => '您无权回复此站点的聊天，因此访客没有收到这条回复。',
        'closed' => '此会话已关闭，因此访客没有收到这条回复。',
    ],
];
