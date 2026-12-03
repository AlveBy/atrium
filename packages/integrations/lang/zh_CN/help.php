<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => '与 1C、Bitrix24 等系统的每次交换：做了什么、结果如何、为何失败。',
            'about' => '连接器的每次尝试都是一行。失败的调用会重试，总共五次；最后一次也失败时，管理员会收到一封邮件。早于模块设置中天数的行会在每天夜里删除。',
            'steps' => [
                '按“集成”筛选查看某个连接器，或按“结果”筛选找出失败。',
                '打开一行，阅读完整的消息和错误。',
                '在“模块”中“集成”的设置里设置“警报邮箱”和日志保留时长。',
            ],
            'empty' => '当 Bitrix24 或 1C 等连接器与其他系统交换数据时，这里会出现记录行。',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
