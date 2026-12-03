<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the theme's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/themes',

    'pages' => [
        'designs' => [
            'summary' => 'サイトの見た目を変えるテーマと、出来上がったコンテンツを追加するサイトテンプレートです。',
            'about' => 'テーマは、ヘッダーで選んだサイトの見た目を決めます。サイトテンプレートは、ページ、メニュー、フォーム、ほかのモジュールのレコードを、付属のテーマとともに追加します。サイトに既にあるものは上書きされず、どのインストールも取り消せます。この画面を開けるのはスーパー管理者だけです。',
            'steps' => [
                'ヘッダーでサイトを選びます。ここでの操作はすべてそのサイトが対象です。',
                'テーマかテンプレートで「確認してインストール」を押し、何が変わるかを確認します。',
                '「インストール」を押し、サイトを見てみます。',
                '元に戻すには、「このサイトにインストール済み」でその横の「取り消す」を押します。',
            ],
            'empty' => 'ここからインストールしたものは「このサイトにインストール済み」に、それぞれ「取り消す」付きで表示されます。',
            'related' => ['pages', 'menus'],
        ],
    ],
];
