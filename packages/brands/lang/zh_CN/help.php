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
            'summary' => '品牌列表，包含徽标、颜色和网站，在目录的商品上选择。',
            'about' => '品牌在网站上没有自己的页面。目录中的商品通过“品牌”字段关联到某个品牌，商品列表会在一列中显示品牌。在这里填写一次品牌，所有商品都可以从列表中选择它。',
            'steps' => [
                '添加品牌：名称、徽标和网站。',
                '在目录中打开一个商品，在“品牌”字段中选择品牌。',
            ],
            'empty' => '您添加的品牌会显示在这里，可供商品选择。',
            'related' => ['catalog_products'],
        ],
    ],
];
