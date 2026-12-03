<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Общие фрагменты',
    ],
    'create' => [
        'block' => 'Добавить фрагмент',
    ],
    'fields' => [
        'name' => 'Название',
        'content' => 'Содержимое',
        'updated' => 'Изменён',
        'code_hint' => 'Коротко, латиницей. Шаблон показывает фрагмент через @block(\'код\'), текст — кнопкой + в редакторе.',
    ],
    'embed' => 'Общий фрагмент',
    'builder' => [
        'label' => 'Общий фрагмент',
    ],
];
