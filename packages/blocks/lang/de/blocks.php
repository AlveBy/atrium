<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Gemeinsame Textbausteine',
    ],
    'create' => [
        'block' => 'Textbaustein hinzufügen',
    ],
    'fields' => [
        'name' => 'Name',
        'content' => 'Inhalt',
        'updated' => 'Geändert',
        'code_hint' => 'Kurz, in lateinischen Buchstaben. Eine Vorlage zeigt den Textbaustein mit @block(\'code\'), ein Text mit der +-Taste des Editors.',
    ],
    'embed' => 'Gemeinsamer Textbaustein',
    'builder' => [
        'label' => 'Gemeinsamer Textbaustein',
    ],
];
