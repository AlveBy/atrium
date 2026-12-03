<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'categories' => 'FAQ sections',
        'questions' => 'FAQ questions',
    ],
    // What a visitor reads over the FAQ page, and the module's name in the panel.
    'title' => 'FAQ',
    'create' => [
        'category' => 'Add a category',
        'question' => 'Add a question',
    ],
    'fields' => [
        'category' => 'Category',
        'question' => 'Question',
        'answer' => 'Answer',
    ],
];
