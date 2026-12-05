<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'このサイトの訪問者との会話です。各ページのチャットボタンから届きます。',
            'about' => '訪問者がサイトのどのページからでも書き込むと、会話はここで担当者を待ちます。この画面をタブで開いている間、サイトには誰かがオンラインであることが表示されます。会話はサイト自身のデータベースに保存され、モジュールの設定で決めた日数が過ぎると削除されます。',
            'steps' => [
                'このサイトのチャットを、「モジュール」にあるモジュールの設定でオンにします。',
                'この画面を開いたままにして、「音と通知をオンにする」をクリックすると、新しい会話に気づけます。',
                '対応待ちの会話を開き、「担当する」をクリックして返信します。',
            ],
            'empty' => '訪問者がサイトのチャットに書き込むと、すぐここに会話が表示されます。',
            'related' => ['modules', 'roles'],
        ],
    ],
];
