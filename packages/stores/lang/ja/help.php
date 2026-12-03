<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => '店舗や事務所です。住所、電話番号、メールアドレス、地図上の位置を持ちます。',
            'about' => '各店舗はサイト上に、住所、電話番号、地図を載せた独自のページを持ちます。カタログがインストールされていれば、商品の「取扱店舗」フィールドで、その商品を買える店舗を指定できます。',
            'steps' => [
                '店舗を追加します。名前、住所、電話番号を入力します。',
                '「地図」フィールドで場所に印を付けます。',
                'カタログで商品を開き、「取扱店舗」でこの店舗を選びます。',
            ],
            'empty' => '追加した店舗がここに表示されます。それぞれサイト上に独自のページを持ちます。',
            'related' => ['catalog_products'],
        ],
    ],
];
