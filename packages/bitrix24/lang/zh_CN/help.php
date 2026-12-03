<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => '每个表单如何发送到 Bitrix24：作为线索还是交易，以及每个字段放到哪里。',
            'about' => '在模块设置中设置 Webhook 后，每个表单都会作为线索发送到 Bitrix24，字段按类型放置。这里的一行可以为某个表单改变这种方式：作为带联系人的交易发送、自己指定字段的位置，或者不发送到 Bitrix24。每次发送都会在交换日志中记一行。',
            'steps' => [
                '打开“模块”，在 Bitrix24 处点击“设置”，粘贴“传入 Webhook”，然后点击“检查连接”。',
                '点击“添加条目”，选择“表单”。',
                '选择“发送为”；如果默认设置不合适，在“字段”中写下 phone = PHONE 这样的行。',
                '在网站上提交表单，然后在“交换日志”中找到对应的行。',
            ],
            'empty' => '如果这里没有任何行，设置 Webhook 后每个表单都会作为线索发送到 Bitrix24。要以其他方式发送某个表单，请添加一行。',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
