<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => '您的门店和办公室：地址、电话、电子邮件和地图上的位置。',
            'about' => '每家门店在网站上都有自己的页面，显示地址、电话和地图。安装了目录后，商品可以在“购买门店”字段中列出能买到它的门店。',
            'steps' => [
                '添加门店：名称、地址和电话。',
                '在“地图位置”字段中标出位置。',
                '在目录中打开一个商品，在“购买门店”中选择这家门店。',
            ],
            'empty' => '您添加的门店会显示在这里，每家在网站上都有自己的页面。',
            'related' => ['catalog_products'],
        ],
    ],
];
