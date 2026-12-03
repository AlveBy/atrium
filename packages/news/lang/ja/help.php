<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'このサイトのニュースです。新しい順に並び、各ニュースのページと RSS フィードがあります。',
            'about' => 'ニュースはサイトごとに別々で、そのサイトのコンテンツの言語で書きます。「有効期間の開始」の日付がニュースの日付です。サイトはこの日付順にニュースを並べ、未来の日付のニュースはその日まで公開を待ちます。「カレンダー」ビューではニュースを日ごとに表示します。',
            'steps' => [
                'ニュースを追加します。名前と「有効期間の開始」を入力します。',
                '一覧用の短いプレビューテキストと、ページ用の詳細テキストを書きます。',
                'フォームの上で言語を切り替えると、別の言語でニュースを書けます。',
            ],
            'empty' => '追加したニュースがここに表示されます。新しいものが一番上です。',
        ],
    ],
];
