<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'Une liste de marques avec leur logo, leur couleur et leur site web, à choisir sur les produits du catalogue.',
            'about' => 'Les marques n’ont pas de pages propres sur le site. Un produit du catalogue renvoie à une marque dans son champ « Marque », et la liste des produits affiche la marque dans une colonne. Saisissez la marque une fois ici, et chaque produit la choisit dans la liste.',
            'steps' => [
                'Ajoutez une marque : son nom, son logo et son site web.',
                'Ouvrez un produit du catalogue et choisissez la marque dans le champ « Marque ».',
            ],
            'empty' => 'Les marques que vous ajoutez apparaissent ici, prêtes à être choisies sur un produit.',
            'related' => ['catalog_products'],
        ],
    ],
];
