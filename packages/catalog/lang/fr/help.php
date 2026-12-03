<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Les articles que vend le site : des produits avec leurs prix et leurs images, rangés dans une arborescence de rubriques.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Les produits du catalogue : prix, référence, images, textes et caractéristiques.',
            'about' => 'Un produit appartient à une rubrique du catalogue et a sa propre page sur le site. Si les modules « Marques » et « Magasins » sont installés, son formulaire a aussi un champ « Marque » et une liste « Où acheter ». Le tarif d’un fournisseur peut être chargé avec « Import ».',
            'steps' => [
                'Créez d’abord les rubriques du catalogue.',
                'Ajoutez un produit : un nom, un prix et une référence dans l’onglet « Général ».',
                'Ajoutez une image et un texte dans les onglets « Aperçu » et « Détails ».',
                'Choisissez sa rubrique dans l’onglet « Rubriques » et enregistrez.',
            ],
            'empty' => 'Les produits apparaissent ici une fois ajoutés à la main ou chargés depuis un fichier avec « Import ».',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'L’arborescence des rubriques dans lesquelles les produits sont rangés, comme Ordinateurs et Portables.',
            'about' => 'Une rubrique peut se trouver dans une autre, sur autant de niveaux que nécessaire. Chacune a sa propre page sur le site, qui liste ses produits, et son code entre dans l’adresse. Un produit est placé dans une rubrique depuis son propre formulaire.',
            'steps' => [
                'Créez les rubriques de premier niveau en laissant « Rubrique parente » vide.',
                'Ajoutez les rubriques en dessous et choisissez le parent de chacune.',
                'Réglez l’ordre dans lequel elles sont listées.',
            ],
            'empty' => 'Les rubriques que vous créez apparaissent ici. Les produits y sont rangés, alors commencez par les rubriques.',
            'related' => ['catalog_products'],
        ],
    ],
];
