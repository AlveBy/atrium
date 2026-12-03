<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Vos magasins et bureaux : adresse, téléphones, e-mail et un point sur la carte.',
            'about' => 'Chaque magasin a sa propre page sur le site, avec son adresse, ses téléphones et sa carte. Si le catalogue est installé, un produit indique dans son champ « Où acheter » les magasins où on peut l’acheter.',
            'steps' => [
                'Ajoutez un magasin : son nom, son adresse et ses téléphones.',
                'Marquez l’emplacement dans le champ « Sur la carte ».',
                'Ouvrez un produit du catalogue et choisissez ce magasin dans « Où acheter ».',
            ],
            'empty' => 'Les magasins que vous ajoutez apparaissent ici, chacun avec sa propre page sur le site.',
            'related' => ['catalog_products'],
        ],
    ],
];
