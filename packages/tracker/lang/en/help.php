<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Tasks for the people who work in the panel: projects, a board, and the lists that describe a task.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Projects hold tasks; each has a key that numbers its tasks (SHOP-1, SHOP-2).',
            'about' => 'A project groups the tasks of one piece of work. It has a lead and members: when members are listed, its tasks can be given only to them. An archived project takes no new tasks, and its old ones stay.',
            'steps' => [
                'Create a project and give it a short key of capital letters, such as SHOP.',
                'Choose the lead and, if only some administrators work on it, the members.',
                'Open Tasks and add the first task to the project.',
            ],
            'empty' => 'Projects you create appear here. Every task belongs to one of them, so start with a project.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'The work itself: who does what, by when, and where it stands. Also shown as a board.',
            'about' => 'A task lives in a project and has a type, a status, a priority and an assignee. Its Comments and history tab keeps what was said and every change of status, assignee and priority. The My tasks button shows what is given to you and not done.',
            'steps' => [
                'Create a project first, if there is none.',
                'Add a task: a title, the project, and who does it.',
                'Move it through the statuses as the work goes, on the form or on the board.',
            ],
            'empty' => 'Tasks appear here once added. Each needs a project, so create one first.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'The stages a task goes through, such as To do, In progress and Done. Used by tasks and the board.',
            'about' => 'Every task is in one status, and the board has a column for each. A status belongs to a category (to do, in progress, done): one of the done category closes the task, whatever it is called. The status marked Default is what a new task gets.',
            'steps' => [
                'Keep the four built-in statuses, or rename them to your team\'s words.',
                'Add the stages you need, in the order the work goes, and pick the category of each.',
                'Mark the one new tasks start in as Default.',
            ],
            'empty' => 'The stages of a task appear here. Tasks and the board need at least one status.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Kinds of task, such as Task, Bug, Story, Epic and Sub-task. Chosen on every task.',
            'about' => 'A type says what kind of work a task is. A type marked No parent (the epic) stands at the top; one marked Needs a parent (the sub-task) always belongs to another task. The type marked Default is what a new task gets.',
            'steps' => [
                'Keep the built-in types or rename them.',
                'Add your own kinds of work, if the built-in ones are not enough.',
                'Mark the most common one as Default.',
            ],
            'empty' => 'The kinds of task appear here. Every task has a type, so keep at least one.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'How urgent a task is, from Lowest to Highest, each with its own arrow.',
            'about' => 'The priority helps the team decide what to do first. Each one has a symbol shown before its name, so it is never told by colour alone. The priority marked Default is what a new task gets.',
            'steps' => [
                'Keep the five built-in priorities, or rename them.',
                'Order them from the least urgent to the most.',
                'Mark the usual one as Default.',
            ],
            'empty' => 'Priorities appear here. Every task has one, so keep at least one.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Why a task was closed: done, won\'t do, duplicate, cannot reproduce.',
            'about' => 'A status says where a task is; a resolution says how it ended. It is chosen by hand when a task is closed, so the list of closed tasks can tell finished work from dropped work.',
            'steps' => [
                'Keep the built-in resolutions or rename them.',
                'Add the endings your team uses.',
            ],
            'empty' => 'The ways a task can end appear here.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Every comment on every task, in one read-only list.',
            'about' => 'Comments are written on a task, in its Comments and history tab, and cannot be changed afterwards. This list gathers them across all tasks, to find what was said.',
            'steps' => [
                'Open a task and write in New comment, then save the task.',
                'Come back here to search the comments of all tasks.',
            ],
            'empty' => 'Comments written on tasks appear here.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
