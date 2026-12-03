<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => '本网站的新闻，最新的在前，每条都有页面，并提供 RSS 订阅。',
            'about' => '每个网站都有自己的新闻，用该网站的内容语言撰写。“启用开始”日期就是新闻的日期：网站按它排列新闻，日期在未来的新闻会等到那一天才显示。“日历”视图按天显示新闻。',
            'steps' => [
                '添加新闻：填写名称和“启用开始”日期。',
                '为列表写一段简短的预览文本，为新闻页面写详情文本。',
                '切换表单上方的语言，用另一种语言撰写这条新闻。',
            ],
            'empty' => '您添加的新闻会显示在这里，最新的在最上面。',
        ],
    ],
];
