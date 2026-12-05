<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => '与本站访客的会话，来自其页面上的聊天按钮。',
            'about' => '访客在网站的任意页面留言后，会话会在这里等待人工接待。只要此界面在标签页中保持打开，网站就会显示有人在线。会话保存在网站自己的数据库中，超过模块设置中指定的天数后会被删除。',
            'steps' => [
                '在“模块”下的模块设置中，为本站开启聊天。',
                '保持此界面打开，并点击“开启声音和通知”，以便及时知道有新会话。',
                '打开一个等待中的会话，点击“接待”并回复。',
            ],
            'empty' => '访客一旦在网站上的聊天中留言，会话就会出现在这里。',
            'related' => ['modules', 'roles'],
        ],
    ],
];
