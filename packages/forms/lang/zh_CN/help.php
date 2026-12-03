<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => '访客在网站上填写的表单，以及他们提交的内容。',
    ],

    'pages' => [
        'forms' => [
            'summary' => '网站的表单：字段、提交内容发送到的邮箱，以及可以写入的模块。',
            'about' => '表单在这里创建一次，即可通过代码放到任意页面上。访客通过它提交的内容保存在“提交记录”中，并发送到“提交发送至”中的地址。启用“同时写入某个模块”后，每条提交还会成为该模块的一条未发布记录。',
            'steps' => [
                '点击“添加条目”，为表单填写名称和代码，例如 contact。',
                '在“字段”下添加字段：选择类型，然后设置标签以及是否必填。',
                '在“提交发送至”中填写应收到每条提交的地址。',
                '把表单放到页面上：使用文本编辑器中的“插入表单或片段”，或“放到网站上”下的代码片段。',
            ],
            'empty' => '您创建的表单会显示在这里。表单放到页面上后才会在网站上显示。',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => '访客通过网站表单提交的内容，最新的在前。只读。',
            'about' => '每条提交都保留发送时的字段及其标签、来源页面、语言、IP 地址和浏览器。当表单写入某个模块时，“记录”会给出所创建的记录，或说明没有创建的原因。',
            'steps' => [
                '打开一条提交，阅读发送的全部内容。',
                '按表单名称搜索，查看某个表单的提交。',
                '要通过邮件接收提交，请在表单上填写“提交发送至”。',
            ],
            'empty' => '访客在网站上提交表单后，内容会显示在这里。',
            'related' => ['forms'],
        ],
    ],
];
