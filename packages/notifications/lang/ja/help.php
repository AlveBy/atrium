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
        'notifications' => 'サイトで何かが起きたときに Telegram、Slack、WhatsApp へ送るメッセージ。',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'メッセージの送り先。Telegram のボット、Slack のチャネル、WhatsApp の番号と、そのトークンと受信者。',
            'about' => 'チャネルは、このサイトのメッセンジャーのアカウント 1 つと、その送り先のチャット、チャネル、番号です。トークンは暗号化して保存され、二度と表示されません。チャネルは自分では何も送りません。どのイベントを送るかはルールが決めます。',
            'steps' => [
                '「チャネルを追加」をクリックし、メッセンジャーを選んで、そこで取得したトークンを貼り付けます。',
                '受信者を 1 行に 1 つずつ入力して保存します。',
                'チャネルを開き、「テストメッセージを送信」をクリックして届くか確認します。',
            ],
            'empty' => 'Telegram のボット、Slack のチャネル、WhatsApp の番号を追加すると、ここにチャネルが表示されます。',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'どのイベントをどのチャネルへ送るか。フォームの新しい送信、注文、監視のインシデント、失敗した連携。',
            'about' => 'ルールは選んだイベントを待ち、それぞれをレコードへのリンク付きでチャネルへ送ります。ルールは作成者の権限で動くため、作成者が見られないモジュールのイベントは送られません。送信のたびに連携ログに 1 行残り、失敗の理由もそこで確認できます。',
            'steps' => [
                'まずチャネルを追加し、次に「ルールを追加」をクリックします。',
                'イベントとチャネルを選んで保存します。',
                'イベントのすべての値を送るにはメッセージ本文を空のままにし、独自の文面にするには {fields.email} のような値を使って書きます。',
            ],
            'empty' => 'どのイベントをどのチャネルへ送るかを選ぶと、ここにルールが表示されます。',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Telegram と Slack のアカウントを紐付けて、サイトのチャットにメッセンジャーから返信できるようにします。',
            'about' => 'チャットのメッセージが Telegram や Slack に届いたとき、そのアカウントがここで紐付けられていれば、メッセンジャーでの返信があなたの名前で訪問者に届きます。このサイトのチャットに返信できる権限があるかどうかは、これまでどおりチャットが確認します。紐付けを解除すると、すぐに止まります。',
            'steps' => [
                '「コードを取得」をクリックします。',
                'コードを含む行を、数分以内に Telegram のサイトのボット、または Slack のサイトのアプリに送信します。',
                'ボットが次に送るチャットのメッセージにメッセンジャーで返信すると、訪問者にその返信が表示されます。',
            ],
            'empty' => 'ボットにコードを送信すると、ここにアカウントが表示されます。',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
