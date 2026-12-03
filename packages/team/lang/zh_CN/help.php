<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => '组织的成员，按部门分组，每人在网站上都有页面。',
    ],

    'pages' => [
        'team_members' => [
            'summary' => '组织的成员：照片、职位、简介和联系方式，每人在网站上都有页面。',
            'about' => '成员属于一个部门，其代码构成其页面的地址。网站的团队页面按“排序”的顺序，在各部门下列出启用的成员。姓名、职位和文字用每种内容语言撰写。',
            'steps' => [
                '如果成员要分组，请先添加部门。',
                '点击“添加成员”，填写姓名、职位和部门。',
                '上传照片，撰写简短描述和简介，并添加电子邮件或电话。',
                '设置“排序”，确定成员在部门内的顺序。',
            ],
            'empty' => '您添加的成员会显示在这里以及网站的团队页面上。如果要分组，请先从部门开始。',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => '在网站上为团队成员分组的部门，按您设定的顺序排列。',
            'about' => '在网站的团队页面上，成员列在其部门名称之下，部门按“排序”的顺序排列。没有部门的成员排在最后。',
            'steps' => [
                '点击“添加部门”并为它命名。',
                '设置“排序”确定它在其他部门中的位置：数字越小，排得越靠前。',
                '打开“团队”，为每位成员选择部门。',
            ],
            'empty' => '您添加的部门会显示在这里。没有部门时，团队就是一个列表。',
            'related' => ['team_members'],
        ],
    ],
];
