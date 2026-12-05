<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'チャット',
    'menu' => 'チャット',
    'visitor' => '訪問者 #:id',
    'pruned' => '削除した古い会話：:count 件。',

    'permissions' => [
        'view' => 'チャットの会話を閲覧',
        'update' => 'チャットの会話に返信',
    ],

    'system' => [
        'joined' => ':name が会話に参加しました。',
        'closed' => '会話は終了しました。',
    ],

    'errors' => [
        'too_many' => 'メッセージが多すぎます。1 分ほどお待ちください。',
        'blocked' => 'このチャットには、これ以上書き込めません。',
        'closed' => 'この会話は終了しています。',
        'full' => 'この会話が長くなりすぎました。新しい会話を始めてください。',
    ],

    'events' => [
        'started' => '訪問者がチャットを開始しました',
        'received' => '訪問者がチャットに書き込みましたが、対応する人がいません',
        'closed' => 'チャットの会話が終了しました',
    ],

    'settings' => [
        'description' => 'このサイトのすべてのページにチャットボタンを表示します。オペレーターは管理画面の「チャット」で返信します。',
        'enabled' => 'このサイトにチャットを表示する',
        'enabled_hint' => 'ボタンはサイトのすべてのページに表示され、管理画面には表示されません。',
        'button' => 'ボタンの文言',
        'button_hint' => '空の場合：ページの言語で「チャット」。',
        'corner' => '表示位置',
        'corners' => [
            'right' => '右下',
            'left' => '左下',
        ],
        'greeting' => 'あいさつ文',
        'greeting_hint' => '訪問者に最初に表示される一行です。空の場合：ページの言語での短いあいさつ。',
        'offline_text' => 'オフライン時の文言',
        'offline_text_hint' => '空の場合：「ただいま対応しておりません。メールアドレスまたは電話番号をお残しください。折り返しご連絡します。」',
        'ask_contact' => '名前とメールアドレスまたは電話番号を尋ねる',
        'ask' => [
            'never' => 'しない',
            'offline' => 'オフラインのとき',
            'always' => '常に、最初のメッセージの前',
        ],
        'privacy' => 'プライバシーに関する注記',
        'privacy_hint' => '連絡先欄の下に表示されます。アドレスの使い道や、プライバシーポリシーへのリンクなどを記載します。',
        'retention_days' => '会話の保存期間（日）',
        'retention_days_hint' => 'この期間より長く誰も書き込んでいない会話は、メッセージとともに毎晩削除されます。',
        'transport' => '返信の届け方',
        'transport_hint' => 'ポーリングはどのホスティングでも動作します。ウィジェットが数秒おきに確認します。ReverbやPusherはWebSocketですぐに届けます。サーバーが落ちている場合、チャットは自動的にポーリングに戻ります。',
        'transports' => [
            'polling' => 'ポーリング（どのホスティングでも可）',
            'reverb' => 'このサーバー上のReverb',
            'pusher' => 'Pusherまたは互換サーバー',
        ],
        'app_id' => 'アプリID',
        'keys_hint' => 'キーを空のままにすると、サーバーの.envにあるREVERB_*またはPUSHER_*が使われます。',
        'key' => 'キー',
        'secret' => 'シークレット',
        'host' => 'ホスト',
        'host_hint' => 'WebSocketサーバーが応答する場所です（https://は付けません）。Pusher自体を使う場合は空のままにして、クラスターを入力してください。',
        'port' => 'ポート',
        'scheme' => '接続方式',
        'cluster' => 'クラスター',
        'cluster_hint' => 'Pusherのみ。例：eu、mt1。',
        'check' => '接続を確認',
        'check_ok' => 'WebSocketサーバーがキーを受け付けました。',
        'check_polling' => 'このサイトはポーリングを使っているか、キーがすべて入力されていないため、確認するものがありません。',
        'check_failed' => 'WebSocketサーバーがイベントを受け付けませんでした（応答 :status）。キー、ホスト、ポートを確認してください。',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'チャット',
        'title' => 'チャット',
        'greeting' => 'こんにちは！ご用件をお聞かせください。',
        'offline' => 'ただいま対応しておりません。メールアドレスまたは電話番号をお残しください。折り返しご連絡します。',
        'online' => 'オンライン：数分以内に返信します',
        'closed' => '会話は終了しました。次のメッセージで新しい会話が始まります。',
        'closed_notice' => 'この会話は終了しています。新しい会話を始めるには、メッセージをもう一度送信してください。',
        'blocked' => 'このチャットには、これ以上書き込めません。',
        'placeholder' => 'メッセージ',
        'send' => '送信',
        'sending' => '送信中…',
        'failed' => '送信できませんでした。もう一度お試しください。',
        'name' => 'お名前',
        'contact' => 'メールアドレスまたは電話番号',
        'contact_purpose' => 'サイトを離れても、こちらから返信できるようにするためです。',
        'close' => 'チャットを閉じる',
        'menu' => 'その他',
        'forget' => '私を忘れる：この会話を削除',
        'forget_confirm' => 'この会話とすべてのメッセージを今すぐ削除しますか？',
        'you' => 'あなた',
        'operator' => 'オペレーター',
        'unread' => '未読メッセージ：:count 件',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'Telegram から',
            'slack' => 'Slack から',
        ],
        'title' => 'チャット',
        'subtitle' => 'このサイトの訪問者との会話です。この画面を開いている間、サイトには誰かがオンラインであることが表示されます。',
        'filter' => '表示',
        'filters' => [
            'waiting' => '対応待ち',
            'mine' => '自分の担当',
            'open' => '未完了のすべて',
            'closed' => '終了',
        ],
        'list' => '会話一覧',
        'conversation' => '会話',
        'empty' => 'ここには会話がありません。',
        'choose' => '左から会話を選んでください。',
        'unread' => '新着',
        'states' => [
            'waiting' => '担当者を待っています',
            'operator' => ':name が対応中',
            'closed' => '終了',
        ],
        'operator' => 'オペレーター',
        'contact' => '連絡先',
        'page' => 'ページ',
        'language' => '言語',
        'take' => '担当する',
        'close' => '終了する',
        'close_confirm' => 'この会話を終了しますか？',
        'block' => 'ブロック',
        'block_confirm' => 'この訪問者をブロックしますか？この会話での新しいメッセージは受け付けられなくなります。',
        'reply' => '返信',
        'send' => '送信',
        'sending' => '送信中…',
        'failed' => '問題が発生しました。もう一度お試しください。',
        'seen' => '既読',
        'read_only' => '会話の閲覧のみ可能で、返信はできません。',
        'alerts' => '音と通知をオンにする',
        'alerts_on' => '音と通知はオンです',
        'alert_title' => '新しいチャットの会話',
        'alert_body' => '訪問者が返信を待っています。',
    ],

    'replies' => [
        'forbidden' => 'このサイトのチャットには返信できないため、訪問者にこの返信は届きませんでした。',
        'closed' => 'この会話は終了しているため、訪問者にこの返信は届きませんでした。',
    ],
];
