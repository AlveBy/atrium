<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the shared snippets' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/blocks',

    'pages' => [
        'blocks' => [
            'summary' => '一段文字只写一次——电话、地址、横幅——插入到哪里就显示在哪里。',
            'about' => '在这里修改片段，所有显示它的地方会立即一起改变。模板按代码显示片段；在文本中，编辑器的 + 按钮按名称插入它。这不是页面编辑器中用来搭建页面的区块：片段是许多页面共用的一段文字。未启用的片段不显示任何内容，每个站点都有自己的片段。',
            'steps' => [
                '添加片段：名称、一个拉丁字母的短代码（例如 phone）以及文字。',
                '在任意文本的可视化编辑器中按 +，选择“公共片段”，再选中该片段。',
                '以后在这里编辑片段：所有显示它的地方都会改变。',
            ],
            'empty' => '你添加的片段会显示在这里，可插入文本和模板。',
            'related' => ['pages'],
        ],
    ],
];
