<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Fragmentos compartidos',
    ],
    'create' => [
        'block' => 'Añadir un fragmento',
    ],
    'fields' => [
        'name' => 'Nombre',
        'content' => 'Contenido',
        'updated' => 'Modificado',
        'code_hint' => 'Corto, en letras latinas. Una plantilla muestra el fragmento con @block(\'código\'), un texto con el botón + del editor.',
    ],
    'embed' => 'Fragmento compartido',
    'builder' => [
        'label' => 'Fragmento compartido',
    ],
];
