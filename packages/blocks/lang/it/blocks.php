<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Frammenti condivisi',
    ],
    'create' => [
        'block' => 'Aggiungi un frammento',
    ],
    'fields' => [
        'name' => 'Nome',
        'content' => 'Contenuto',
        'updated' => 'Modificato',
        'code_hint' => 'Breve, in lettere latine. Un modello mostra il frammento con @block(\'codice\'), un testo con il pulsante + dell’editor.',
    ],
    'embed' => 'Frammento condiviso',
    'builder' => [
        'label' => 'Frammento condiviso',
    ],
];
