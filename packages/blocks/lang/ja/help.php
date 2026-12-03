<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the shared snippets' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/blocks',

    'pages' => [
        'blocks' => [
            'summary' => '電話番号・住所・バナーなど、一度書いたテキストを、挿入したすべての場所に表示します。',
            'about' => 'ここでパーツを編集すると、表示しているすべての場所ですぐに変わります。テンプレートはコードでパーツを表示し、テキストではエディターの + ボタンで名前から挿入します。ページを組み立てるページエディターのブロックとは別物です。パーツは多くのページで共有する一つのテキストです。無効なパーツは何も表示せず、サイトごとに別のパーツを持ちます。',
            'steps' => [
                'パーツを追加します。名前、phone のような半角英字の短いコード、テキストを入力します。',
                '任意のテキストのビジュアルエディターで + を押し、「共通パーツ」を選んでパーツを選びます。',
                'あとはここでパーツを編集するだけで、表示しているすべての場所が変わります。',
            ],
            'empty' => '追加したパーツがここに表示され、テキストやテンプレートに挿入できます。',
            'related' => ['pages'],
        ],
    ],
];
