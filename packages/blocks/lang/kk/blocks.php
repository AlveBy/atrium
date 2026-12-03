<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Ортақ үзінділер',
    ],
    'create' => [
        'block' => 'Үзінді қосу',
    ],
    'fields' => [
        'name' => 'Атауы',
        'content' => 'Мазмұны',
        'updated' => 'Өзгертілді',
        'code_hint' => 'Қысқа, латын әріптерімен. Шаблон үзіндіні @block(\'код\') арқылы, мәтін редактордағы + түймесі арқылы көрсетеді.',
    ],
    'embed' => 'Ортақ үзінді',
    'builder' => [
        'label' => 'Ортақ үзінді',
    ],
];
