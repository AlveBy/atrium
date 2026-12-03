<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => '訪問者向けの質問と回答です。トピックごとにまとめ、サイトに FAQ ページを設けます。',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => '質問をまとめるトピックです（配送、支払いなど）。それぞれ独自のページを持ちます。',
            'about' => 'カテゴリーは質問をまとめ、サイト上でそのコードのアドレスに独自のページを持ちます。FAQ ページには、有効なカテゴリーがすべて、その質問とともに「並び順」の順で並びます。',
            'steps' => [
                '「配送」のような名前でカテゴリーを追加します。',
                'カテゴリーが並ぶ順番を設定します。',
                '「FAQの質問」を開き、このカテゴリーの質問を追加します。',
            ],
            'empty' => '追加したカテゴリーがここに表示されます。質問は必ずどれかのカテゴリーに属するので、まずカテゴリーから始めましょう。',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => '質問とその回答です。それぞれ一つのカテゴリーに属し、サイトの FAQ ページに表示されます。',
            'about' => '質問は、質問とそのカテゴリーの両方が有効なときにサイトに表示されます。ある言語で表示されるのは、質問と回答の両方がその言語で書かれてからです。「カンバン」ビューにはカテゴリーごとに列があり、カードをドラッグすると質問を移動できます。',
            'steps' => [
                'カテゴリーがなければ、先に作成します。',
                '質問を追加します。質問、回答、カテゴリーを入力します。',
                'カテゴリー内での質問の並び順を設定します。',
            ],
            'empty' => '追加した質問がここに表示されます。質問にはカテゴリーが必要なので、先にカテゴリーを作成してください。',
            'related' => ['faq_categories'],
        ],
    ],
];
