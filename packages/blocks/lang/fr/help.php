<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the shared snippets' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/blocks',

    'pages' => [
        'blocks' => [
            'summary' => 'Un texte écrit une seule fois – téléphone, adresse, bandeau – et affiché partout où il est inséré.',
            'about' => 'Modifiez un fragment ici et il change aussitôt partout où il s’affiche. Un modèle l’affiche par son code ; dans un texte, le bouton + de l’éditeur l’insère par son nom. Ce ne sont pas les blocs de l’éditeur de pages, dont une page est faite : un fragment est un seul texte que de nombreuses pages partagent. Un fragment inactif n’affiche rien, et chaque site a ses propres fragments.',
            'steps' => [
                'Ajoutez un fragment : un nom, un code court en lettres latines, par exemple phone, et le texte.',
                'Dans l’éditeur visuel de n’importe quel texte, appuyez sur +, choisissez « Fragment partagé » puis le fragment.',
                'Ensuite, modifiez le fragment ici : chaque endroit qui l’affiche change.',
            ],
            'empty' => 'Les fragments que vous ajoutez apparaissent ici, prêts à être insérés dans les textes et les modèles.',
            'related' => ['pages'],
        ],
    ],
];
