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
            'summary' => 'Google、Yandex、Apple、Telegram などのサービスで、パネルとマイアカウントにログインします。',
            'about' => '「プロバイダー」ではサービスの一覧を確認し、それぞれを設定してボタンをオンにできます。「連携済みアカウント」には、あなた自身のアカウントに連携したサービスが表示されます。この方法でパネルに新規登録されることはありません。ソーシャルアカウントでログインできるのは、既存の有効な管理者だけです。',
            'steps' => [
                '「プロバイダー」でサービスの横の「設定」をクリックし、その「リダイレクト URL」を、そのサービスで登録するアプリにコピーします。',
                'サービスから受け取った「Client ID」と「Client secret」を貼り付けます。',
                'ボタンを表示する場所（管理パネルかマイアカウント）にチェックを入れて保存します。',
                '管理者は「連携済みアカウント」で自分のアカウントを連携します。Microsoft、Entra ID、VK ID、Telegram ではこれが必要です。',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
