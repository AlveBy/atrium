<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Umumiy parchalar',
    ],
    'create' => [
        'block' => 'Parcha qo‘shish',
    ],
    'fields' => [
        'name' => 'Nomi',
        'content' => 'Mazmuni',
        'updated' => 'O‘zgartirilgan',
        'code_hint' => 'Qisqa, lotin harflarida. Shablon parchani @block(\'kod\') orqali, matn muharrirdagi + tugmasi orqali ko‘rsatadi.',
    ],
    'embed' => 'Umumiy parcha',
    'builder' => [
        'label' => 'Umumiy parcha',
    ],
];
