<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'サイトで販売する商品です。価格と画像を持つ商品を、セクションのツリーで分類します。',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'カタログの商品です。価格、品番、画像、テキスト、仕様を持ちます。',
            'about' => '商品は一つのカタログセクションに属し、サイト上に独自のページを持ちます。「ブランド」と「店舗」のモジュールがインストールされていれば、フォームに「ブランド」フィールドと「取扱店舗」リストも表示されます。仕入先の価格表は「インポート」で読み込めます。',
            'steps' => [
                '先にカタログのセクションを作成します。',
                '商品を追加します。「全般」タブで名前、価格、品番を入力します。',
                '「プレビュー」と「詳細」タブで画像とテキストを追加します。',
                '「セクション」タブでセクションを選び、保存します。',
            ],
            'empty' => '手動で追加するか、「インポート」でファイルから読み込むと、商品がここに表示されます。',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => '商品を分類するセクションのツリーです（パソコン、ノートパソコンなど）。',
            'about' => 'セクションは別のセクションの中に、必要なだけ深く入れられます。各セクションはサイト上に商品を並べる独自のページを持ち、そのコードがアドレスの一部になります。商品をセクションに入れるのは商品のフォームで行います。',
            'steps' => [
                '「親セクション」を空のまま、最上位のセクションを作成します。',
                'その下のセクションを追加し、それぞれの親を選びます。',
                '一覧に並ぶ順番を設定します。',
            ],
            'empty' => '作成したセクションがここに表示されます。商品はセクションに分類されるので、まずセクションから始めましょう。',
            'related' => ['catalog_products'],
        ],
    ],
];
