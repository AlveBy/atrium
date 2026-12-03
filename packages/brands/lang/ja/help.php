<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'ロゴ、色、Web サイトを持つブランドの一覧です。カタログの商品で選択します。',
            'about' => 'ブランドにはサイト上の独自のページはありません。カタログの商品は「ブランド」フィールドでブランドにリンクし、商品の一覧ではブランドが列に表示されます。ここでブランドを一度書けば、どの商品でも一覧から選べます。',
            'steps' => [
                'ブランドを追加します。名前、ロゴ、Web サイトを入力します。',
                'カタログで商品を開き、「ブランド」フィールドでブランドを選びます。',
            ],
            'empty' => '追加したブランドがここに表示され、商品で選べるようになります。',
            'related' => ['catalog_products'],
        ],
    ],
];
