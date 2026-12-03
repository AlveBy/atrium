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
        'catalog' => '网站销售的商品：带价格和图片的商品，按分类树整理。',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => '目录中的商品：价格、货号、图片、文字和规格。',
            'about' => '商品属于一个目录分类，并在网站上有自己的页面。安装了“品牌”和“门店”模块后，其表单中还会有“品牌”字段和“购买门店”列表。供应商的价目表可以通过“导入”载入。',
            'steps' => [
                '先创建目录分类。',
                '添加商品：在“常规”标签页填写名称、价格和货号。',
                '在“预览”和“详情”标签页添加图片和文字。',
                '在“分类”标签页选择它的分类，然后保存。',
            ],
            'empty' => '手动添加或通过“导入”从文件载入后，商品会显示在这里。',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => '商品所归属的分类树，例如电脑和笔记本电脑。',
            'about' => '分类可以放在另一个分类之下，层级不限。每个分类在网站上都有列出其商品的页面，它的代码会成为地址的一部分。商品归入哪个分类，在商品自己的表单中设置。',
            'steps' => [
                '创建顶级分类，“上级分类”留空。',
                '添加下级分类，并为每个分类选择上级。',
                '设置它们在列表中的排列顺序。',
            ],
            'empty' => '您创建的分类会显示在这里。商品要归入分类，所以请先从分类开始。',
            'related' => ['catalog_products'],
        ],
    ],
];
