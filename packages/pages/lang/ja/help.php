<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => '会社概要、お問い合わせ、配送など、サイト独自のページです。ツリーの位置がアドレスになります。',
            'about' => 'ページは、親ページのアドレスに続く独自のアドレスで開きます。about の下の team は /about/team で開きます。ツリーはサイトごとに別々です。ページは一つのテキストか、ページエディターでセクションとブロックから組み立てます。',
            'steps' => [
                'ページを追加します。名前、アドレス、テンプレートを指定し、テキストを書きます。',
                'ページで「サブページ」を押すと、その下にページを追加できます。',
                'ブロックで作るページは、保存してから「ページエディターを開く」を押します。',
                'チェックしたページに「表示」や「非表示」を使うと、サイトに出したり外したりできます。',
            ],
            'empty' => '追加したページがここに表示されます。最上位のページから始め、そのサブページを追加しましょう。',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
