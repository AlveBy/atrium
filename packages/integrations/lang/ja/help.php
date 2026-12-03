<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => '1C、Bitrix24 などのシステムとのすべてのやり取りです。何を行い、どう終わり、なぜ失敗したかがわかります。',
            'about' => 'コネクターの試行は 1 回ごとに 1 行です。失敗した呼び出しは合計 5 回まで再試行され、最後の試行も失敗すると管理者にメールが届きます。モジュールの設定で決めた日数より古い行は、毎晩削除されます。',
            'steps' => [
                '「連携」で絞り込むと一つのコネクターを、「結果」で絞り込むと失敗を確認できます。',
                '行を開くと、メッセージ全体とエラーを読めます。',
                '「アラート用メールアドレス」とログの保存期間は、「モジュール」にある「連携」の設定で決めます。',
            ],
            'empty' => 'Bitrix24 や 1C などのコネクターがほかのシステムとデータをやり取りすると、ここに行が表示されます。',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
