<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => '通知',

    'modules' => [
        'channels' => 'チャネル',
        'rules' => 'ルール',
    ],
    'create' => [
        'channel' => 'チャネルを追加',
        'rule' => 'ルールを追加',
    ],
    'actions' => [
        'test' => 'テストメッセージを送信',
        'connect' => '返信を接続',
    ],

    'fields' => [
        'name' => '名前',
        'driver' => 'メッセンジャー',
        'token' => 'トークン',
        'recipient' => '宛先',
        'sender' => '送信元 (WhatsApp)',
        'template' => 'テンプレート (WhatsApp)',
        'events' => 'イベント',
        'channels' => 'チャネル',
        'template_text' => 'メッセージ本文',
        'reply_secret' => 'Signing Secret (Slack の返信用)',
    ],
    'hints' => [
        'token' => 'Telegram: @BotFather から取得したボットのトークン。Slack: 受信 Webhook のアドレス、または下にチャネルを指定する場合はボットトークン (xoxb-…)。WhatsApp: Cloud API のアクセストークン。暗号化して保存され、再表示されません。保存済みの値を変更しない場合は空欄のままにしてください。',
        'recipient' => '1 行に 1 件。Telegram: チャット ID (ボットがグループに参加している必要があります)。ボットトークンを使う Slack: チャネル ID。WhatsApp: 国番号付きの電話番号。',
        'sender' => 'WhatsApp のみ: Meta のビジネス電話番号の ID。',
        'template' => 'WhatsApp のみ: パラメーターを 1 つ ({{1}}) 持つ承認済みテンプレートと、その言語: atrium_alert:ja。',
        'template_text' => '空欄: イベントのすべての値を 1 行ずつ。入力した場合はそのテキストが使われ、{fields.email} や {page_url} はイベントの値に置き換えられます。',
        'reply_secret' => 'Slack のみ、返信用: Slack アプリの Basic Information にある Signing Secret。Telegram ではここに何も入力する必要はありません。「返信を接続」が設定します。暗号化して保存されます。保存済みの値を変更しない場合は空欄のままにしてください。',
    ],

    'errors' => [
        'driver' => 'このメッセンジャーはインストールされていません。',
        'token' => 'トークンを入力してください。',
        'recipient' => '宛先を 1 件以上指定してください。',
        'telegram_token' => 'Telegram のボットトークンは 123456789:AAE… のような形式です。',
        'slack_webhook' => 'チャネルを使わない場合は、Slack の受信 Webhook のアドレスを入力してください (https://hooks.slack.com/…)。',
        'slack_token' => 'チャネルを指定する場合は、Slack のボットトークンを入力してください (xoxb-…)。',
        'whatsapp_sender' => 'ビジネス電話番号の ID を入力してください。数字のみです。',
        'whatsapp_recipient' => '国番号付きの電話番号を数字のみで入力してください: +375291234567。',
        'whatsapp_template' => 'テンプレート名を小文字、数字、_ で入力してください。en_US 以外の場合は、コロンに続けて言語を指定します。',
        'events' => '不明なイベント: :events。',
        'channels' => 'このサイトのチャネルを選択してください。',
    ],

    'message' => [
        'open' => '管理画面で開く',
        'yes' => 'はい',
        'no' => 'いいえ',
    ],

    'test' => [
        'title' => 'テストメッセージ',
        'line' => 'チャネルの設定が完了しました。ここに :site が書き込みます。',
        'sent' => 'テストメッセージを送信しました。',
        'failed' => 'テストメッセージを送信できませんでした: :error',
    ],

    'replies' => [
        'none' => 'このメッセンジャーは返信を送り返しません。',
        'failed' => '返信を接続できませんでした: :error',
        'telegram_connected' => '返信を接続しました。Telegram でボットのメッセージに返信すると、その返信がここに届きます。',
        'slack_webhook' => '返信には、受信 Webhook ではなく、ボットトークンとチャネルが必要です。',
        'slack_secret' => 'まず Slack アプリの Signing Secret を入力して、チャネルを保存してください。',
        'slack_connect' => 'Slack アプリで Event Subscriptions を開いて有効にし、Request URL に :url を入力して、ボットを message.channels、message.groups、message.im に登録してください。',
        'linked' => '管理画面で :name に紐付けました。ボットのメッセージへのあなたの返信は、その人の返信として扱われます。',
        'bad_code' => 'コードが正しくないか、期限切れです。管理画面の「通知」→「マイメッセンジャー」で新しいコードを取得してください。',
        'link_first' => 'まずアカウントを紐付けてください。管理画面の「通知」→「マイメッセンジャー」でコードを取得し、ここに /link CODE を送信してください。',
    ],

    'permissions' => [
        'reply' => 'メッセンジャーから返信する',
    ],

    'messengers' => [
        'title' => 'マイメッセンジャー',
        'hint' => 'Telegram または Slack のアカウントを紐付けると、そこでボットに返信した内容があなたの返信として扱われます。チャットのメッセージへの返信は訪問者に届きます。',
        'linked_title' => '紐付け済みのアカウント',
        'none' => 'まだ紐付けられたメッセンジャーはありません。',
        'who' => 'ユーザー :id',
        'unlink' => '紐付けを解除',
        'link_title' => 'アカウントを紐付け',
        'step_code' => '「コードを取得」をクリックします。コードは数分間有効で、1 回だけ使えます。',
        'step_telegram' => 'Telegram: コードを含む行を、サイトのボットに個人チャットまたはボットが書き込むグループで送信します。',
        'step_slack' => 'Slack: 同じ行を、サイトのアプリにダイレクトメッセージで送信します。',
        'code_label' => 'この行を :minutes 分以内にボットへ送信してください:',
        'get_code' => 'コードを取得',
    ],
];
