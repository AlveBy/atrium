<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'categories' => 'Розділи FAQ',
        'questions' => 'Питання FAQ',
    ],
    // What a visitor reads over the FAQ page, and the module's name in the panel.
    'title' => 'Питання та відповіді',
    'create' => [
        'category' => 'Додати розділ',
        'question' => 'Додати питання',
    ],
    'fields' => [
        'category' => 'Розділ',
        'question' => 'Питання',
        'answer' => 'Відповідь',
    ],
];
