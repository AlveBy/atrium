<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Fragments partagés',
    ],
    'create' => [
        'block' => 'Ajouter un fragment',
    ],
    'fields' => [
        'name' => 'Nom',
        'content' => 'Contenu',
        'updated' => 'Modifié',
        'code_hint' => 'Court, en lettres latines. Un modèle affiche le fragment avec @block(\'code\'), un texte avec le bouton + de l’éditeur.',
    ],
    'embed' => 'Fragment partagé',
    'builder' => [
        'label' => 'Fragment partagé',
    ],
];
