<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => '面板中工作人员的任务：项目、看板，以及描述任务的各种列表。',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => '项目包含任务；每个项目都有一个用于给任务编号的键（SHOP-1、SHOP-2）。',
            'about' => '项目把同一项工作的任务归在一起。它有负责人和成员：列出成员后，其任务只能分配给这些成员。归档的项目不再接收新任务，已有任务保留。',
            'steps' => [
                '创建项目，并为它设置一个由大写字母组成的简短键，例如 SHOP。',
                '选择负责人；如果只有部分管理员参与，再选择成员。',
                '打开“任务”，为项目添加第一个任务。',
            ],
            'empty' => '您创建的项目会显示在这里。每个任务都属于某个项目，所以请先从项目开始。',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => '工作本身：谁做什么、何时完成、进展到哪里。也可以看板形式显示。',
            'about' => '任务属于一个项目，有类型、状态、优先级和负责人。“评论与历史”标签页保存讨论内容，以及状态、负责人和优先级的每次变更。“我的任务”按钮显示分配给您且尚未完成的任务。',
            'steps' => [
                '如果还没有项目，请先创建一个。',
                '添加任务：标题、项目和负责人。',
                '随着工作推进，在表单或看板上推进它的状态。',
            ],
            'empty' => '添加后，任务会显示在这里。每个任务都需要一个项目，所以请先创建项目。',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => '任务经历的阶段，例如“待办”“进行中”和“已完成”。供任务和看板使用。',
            'about' => '每个任务都处于一个状态，看板为每个状态设一列。状态属于某个类别（待办、进行中、已完成）：完成类别中的状态会关闭任务，不论它叫什么。标为“默认”的状态会分配给新任务。',
            'steps' => [
                '保留四个内置状态，或按团队的说法重命名。',
                '按工作流程的顺序添加所需的阶段，并为每个阶段选择类别。',
                '把新任务的起始状态标为“默认”。',
            ],
            'empty' => '任务的各个阶段会显示在这里。任务和看板至少需要一个状态。',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => '任务的种类，例如“任务”“缺陷”“故事”“史诗”和“子任务”。每个任务都要选择。',
            'about' => '类型说明任务是哪一类工作。标为“无父级”的类型（史诗）位于最顶层；标为“需要父级”的类型（子任务）总是属于另一个任务。标为“默认”的类型会分配给新任务。',
            'steps' => [
                '保留内置类型，或重命名它们。',
                '如果内置类型不够用，添加您自己的工作类型。',
                '把最常用的类型标为“默认”。',
            ],
            'empty' => '任务的种类会显示在这里。每个任务都有类型，所以请至少保留一个。',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => '任务的紧急程度，从“最低”到“最高”，每个都有自己的箭头。',
            'about' => '优先级帮助团队决定先做什么。每个优先级的名称前都有一个符号，因此不必只靠颜色来区分。标为“默认”的优先级会分配给新任务。',
            'steps' => [
                '保留五个内置优先级，或重命名它们。',
                '从最不紧急到最紧急排列它们。',
                '把常用的那个标为“默认”。',
            ],
            'empty' => '优先级会显示在这里。每个任务都有优先级，所以请至少保留一个。',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => '任务关闭的原因：已完成、不处理、重复、无法复现。',
            'about' => '状态说明任务处在哪里；解决结果说明它是如何结束的。关闭任务时手动选择解决结果，这样在已关闭任务的列表中就能区分完成的工作和放弃的工作。',
            'steps' => [
                '保留内置的解决结果，或重命名它们。',
                '添加团队使用的结束方式。',
            ],
            'empty' => '任务可能的结束方式会显示在这里。',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => '所有任务的全部评论，集中在一个只读列表中。',
            'about' => '评论写在任务的“评论与历史”标签页中，写完后不能修改。此列表汇集所有任务的评论，方便查找讨论过的内容。',
            'steps' => [
                '打开任务，在“新评论”中填写，然后保存任务。',
                '回到这里，搜索所有任务的评论。',
            ],
            'empty' => '在任务上写的评论会显示在这里。',
            'related' => ['tracker_tasks'],
        ],
    ],
];
