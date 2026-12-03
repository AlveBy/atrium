<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Trechos compartilhados',
    ],
    'create' => [
        'block' => 'Adicionar um trecho',
    ],
    'fields' => [
        'name' => 'Nome',
        'content' => 'Conteúdo',
        'updated' => 'Alterado',
        'code_hint' => 'Curto, em letras latinas. Um modelo mostra o trecho com @block(\'código\'), um texto com o botão + do editor.',
    ],
    'embed' => 'Trecho compartilhado',
    'builder' => [
        'label' => 'Trecho compartilhado',
    ],
];
