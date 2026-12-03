<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Questions and answers for visitors, grouped by topic, with a FAQ page on the site.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'The topics the questions are grouped by, such as Delivery or Payment. Each has its own page.',
            'about' => 'A category holds questions and has a page of its own on the site, at the address of its code. The FAQ page lists every active category with its questions, in the order set by Sort.',
            'steps' => [
                'Add a category with a name, such as Delivery.',
                'Set the sort order in which the categories are listed.',
                'Open FAQ questions and add the questions of this category.',
            ],
            'empty' => 'Categories you add appear here. Every question belongs to one, so start with a category.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'The questions and their answers, each in one category, shown on the FAQ pages of the site.',
            'about' => 'A question is shown on the site when it and its category are active, and in a language once both the question and the answer are written in it. The Kanban view shows a column for each category: drag a card to move the question.',
            'steps' => [
                'Create a category first, if there is none.',
                'Add a question: the question, the answer and its category.',
                'Set the sort order of the questions within a category.',
            ],
            'empty' => 'Questions appear here once added. Each needs a category, so create one first.',
            'related' => ['faq_categories'],
        ],
    ],
];
