<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => '1C 向网站发送目录的每次交换：收到了什么、更新了什么、哪些失败了。',
            'about' => '1C 通过 CommerceML 交换发送分类、商品、价格和库存，它们会进入目录。商品按其 1C 标识符匹配，因此下一次交换会更新它们，而不是添加副本。删除一次运行记录不会改变网站上的其他任何内容。',
            'steps' => [
                '打开“模块”，在 1C 处点击“设置”，设置交换用的“登录名”和“密码”。',
                '在 1C 中填写那里显示的交换地址以及相同的登录名和密码，然后运行目录导出。',
                '打开一次运行记录，查看它的所有数字和错误的前几行。',
            ],
            'empty' => '1C 向网站发送目录后，运行记录会显示在这里。请先在 1C 中设置交换。',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
