<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => '各フォームを Bitrix24 にどう送るか（リードかディールか、どのフィールドをどこに入れるか）を決めます。',
            'about' => 'モジュールの設定で Webhook を設定すると、すべてのフォームがリードとして Bitrix24 に送られ、フィールドは種類に応じて配置されます。ここに行を追加すると、一つのフォームについてそれを変えられます。コンタクト付きのディールとして送る、フィールドの配置を自分で決める、Bitrix24 に送らない、のいずれかです。送信のたびに交換ログに 1 行記録されます。',
            'steps' => [
                '「モジュール」を開き、Bitrix24 の「設定」を押して「着信 Webhook」を貼り付け、「接続を確認」を押します。',
                '「項目を追加」を押し、「フォーム」を選びます。',
                '「送信形式」を選び、既定の配置が合わなければ「項目」に phone = PHONE のような行を書きます。',
                'サイトでフォームを送信し、「交換ログ」でその行を探します。',
            ],
            'empty' => 'ここに行がなければ、Webhook を設定した時点で、すべてのフォームがリードとして Bitrix24 に送られます。フォームを別の形で送るには行を追加します。',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
