<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the application's own pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules',

    'pages' => [
        'articles' => [
            'summary' => '网站的文章，每篇都有名称、地址、预览文本和详情文本。',
            'about' => '每篇文章在每种内容语言中都有名称、用于生成地址的代码、预览文本和详情文本。“文章”是本应用的示例模块，只用一条命令就生成了：指南介绍了如何照它的样子制作自己的模块。',
            'steps' => [
                '点击“添加条目”并填写名称，代码会根据名称自动生成。',
                '填写预览文本和详情文本，然后保存。',
                '切换表单上方的语言，即可用另一种语言撰写文章。',
            ],
            'empty' => '您添加的文章会显示在这里。',
        ],
    ],
];
