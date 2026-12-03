<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Агульныя фрагменты',
    ],
    'create' => [
        'block' => 'Дадаць фрагмент',
    ],
    'fields' => [
        'name' => 'Назва',
        'content' => 'Змест',
        'updated' => 'Зменены',
        'code_hint' => 'Коратка, лацінкай. Шаблон паказвае фрагмент праз @block(\'код\'), тэкст — кнопкай + у рэдактары.',
    ],
    'embed' => 'Агульны фрагмент',
    'builder' => [
        'label' => 'Агульны фрагмент',
    ],
];
