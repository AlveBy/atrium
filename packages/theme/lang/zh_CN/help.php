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
            'summary' => '改变网站外观的主题，以及为网站添加现成内容的网站模板。',
            'about' => '主题决定在页头选中的网站的外观。网站模板会添加页面、菜单、表单和其他模块的记录，并附带其配套的主题。网站已有的内容不会被覆盖，每次安装都可以撤销。只有超级管理员能打开此页面。',
            'steps' => [
                '在页头选择网站：这里的一切都针对该网站。',
                '在主题或模板上点击“预览并安装”，查看它会改变什么。',
                '点击“安装”，然后查看网站。',
                '要撤回，请在“此站点已安装”下点击它旁边的“撤销”。',
            ],
            'empty' => '从这里安装的内容会列在“此站点已安装”下，每项都带有“撤销”。',
            'related' => ['pages', 'menus'],
        ],
    ],
];
