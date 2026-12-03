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
            'summary' => '网站自己的页面，例如关于我们、联系方式或配送，按树形排列并由此生成地址。',
            'about' => '页面的地址由其上级页面的地址加上自己的地址组成：about 下的 team 在 /about/team 打开。每个网站都有自己的页面树。页面可以是一段文本，也可以在页面编辑器中由区段和区块搭建而成。',
            'steps' => [
                '添加页面：填写名称、地址并选择模板，然后撰写正文。',
                '在页面上点击“子页面”，在它下面添加页面。',
                '对于由区块组成的页面，先保存，再点击“打开页面编辑器”。',
                '对勾选的页面使用“显示”和“隐藏”，让它们在网站上显示或下线。',
            ],
            'empty' => '您添加的页面会显示在这里。先添加顶级页面，再添加它们的子页面。',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
