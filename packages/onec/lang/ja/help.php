<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => '1C がサイトにカタログを送ったすべての交換です。何が届き、何が更新され、何が失敗したかがわかります。',
            'about' => '1C は CommerceML 交換でセクション、商品、価格、在庫を送り、それがカタログに入ります。商品は 1C の識別子で照合されるので、次の交換では複製を追加せずに更新します。実行記録を削除しても、サイトのほかの部分は何も変わりません。',
            'steps' => [
                '「モジュール」を開き、1C の「設定」を押して、交換用の「ログイン」と「パスワード」を設定します。',
                '1C で、そこに表示された交換アドレスと同じログイン、パスワードを指定し、カタログのエクスポートを実行します。',
                '実行記録を開くと、すべての数値とエラーの最初の数行がわかります。',
            ],
            'empty' => '1C がサイトにカタログを送ると、実行記録がここに表示されます。先に 1C で交換を設定してください。',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
