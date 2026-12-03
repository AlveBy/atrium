<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Спільні фрагменти',
    ],
    'create' => [
        'block' => 'Додати фрагмент',
    ],
    'fields' => [
        'name' => 'Назва',
        'content' => 'Вміст',
        'updated' => 'Змінено',
        'code_hint' => 'Коротко, латиницею. Шаблон показує фрагмент через @block(\'код\'), текст — кнопкою + у редакторі.',
    ],
    'embed' => 'Спільний фрагмент',
    'builder' => [
        'label' => 'Спільний фрагмент',
    ],
];
