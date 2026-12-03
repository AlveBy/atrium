<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => '通过 Google、Yandex、Apple、Telegram 等服务登录面板和个人账户。',
            'about' => '“登录服务商”列出各项服务，可以逐个设置并开启其按钮。“已绑定账号”显示与您自己的账号绑定的服务。这种方式不会在面板中注册新用户：社交账号只能登录已存在且处于启用状态的管理员。',
            'steps' => [
                '在“登录服务商”中点击某项服务旁的“设置”，把它的“重定向 URL”复制到您在该服务注册的应用中。',
                '粘贴该服务提供的“Client ID”和“Client secret”。',
                '勾选按钮应出现的位置（管理面板或个人账户），然后保存。',
                '管理员在“已绑定账号”中绑定自己的账号，Microsoft、Entra ID、VK ID 和 Telegram 需要这样做。',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
