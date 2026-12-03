<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Shared snippets',
    ],
    'create' => [
        'block' => 'Add a snippet',
    ],
    'fields' => [
        'name' => 'Name',
        'content' => 'Content',
        'updated' => 'Changed',
        'code_hint' => 'Short, in Latin letters. A template shows the snippet with @block(\'code\'), a text with the + button of the editor.',
    ],
    'embed' => 'Shared snippet',
    'builder' => [
        'label' => 'Shared snippet',
    ],
];
