<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'ページ',
    'create' => 'ページを追加',
    'root' => '最上位',
    'actions' => [
        'subpage' => 'サブページ',
        'show' => '表示',
        'hide' => '非表示',
        'shown' => ':count 件のページをサイトに表示しました。',
        'hidden' => ':count 件のページをサイトから非表示にしました。',
    ],
    'fields' => [
        'name' => '名前',
        'code' => 'アドレス',
        'parent' => '親ページ',
        'template' => 'テンプレート',
        'content' => '本文',
        'layout' => 'セクションとブロック',
        'updated_at' => '更新日時',
        'preview' => '検索と共有での表示',
        'old_addresses' => '旧アドレス',
        'menu_places' => 'メニューでの位置',
    ],
    'tabs' => [
        'menus' => 'メニュー',
    ],
    'hints' => [
        'code' => 'ページのアドレスの最後の部分です。同じ親ページの下のページは異なるアドレスが必要です。',
        'layout' => 'セクションのあるページは本文ではなくセクションから表示されます。本文をもう一度表示するには、すべてのセクションを削除してください。ランディングテンプレートには独自の見出しがあります。ページテンプレートは「全幅、見出しなし」を選んでください。',
        'old_addresses' => 'これらのアドレスに来た訪問者と検索エンジンは、このページへ転送されます。公開中のページのアドレスが変わると、以前のアドレスがここに自動で追加されます。',
        'menu_places' => '訪問者がこのページへのリンクを見つける場所です。ページと一緒に保存されます。',
    ],
    'addresses' => [
        'errors' => [
            'source' => '旧アドレスを入力してください（例：/old-page）。',
            'status' => 'リダイレクトの方法を選んでください：301、302、307、308。',
            'home' => 'トップページはここからリダイレクトできません。',
            'own' => ':source はこのページ自身のアドレスです。',
            'page' => ':source では別のページが開きます。',
            'taken' => ':source はすでに :target へ転送されています。「SEO → リダイレクト」で変更してください。',
            'loop' => 'リダイレクトがループします：:chain',
        ],
    ],
    'templates' => [
        'default' => 'ページ',
        'children' => '子ページ一覧付きのページ',
        'landing' => '全幅、見出しなし',
    ],
    'errors' => [
        'code_taken' => '同じ親ページの下に、このアドレスのページがすでにあります。',
    ],
];
