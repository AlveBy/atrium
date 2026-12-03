<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'Les pages propres au site, comme À propos, Contact ou Livraison, dans une arborescence qui forme leurs adresses.',
            'about' => 'Une page s’ouvre à sa propre adresse, à la suite de celles de ses parents : team sous about s’ouvre à /about/team. Chaque site a sa propre arborescence. Une page est un simple texte, ou se construit à partir de sections et de blocs dans l’éditeur de page.',
            'steps' => [
                'Ajoutez une page : un nom, une adresse et un modèle, puis rédigez le texte.',
                'Cliquez sur « Sous-page » sur une page pour en ajouter une en dessous.',
                'Pour une page faite de blocs, enregistrez-la et cliquez sur « Ouvrir l’éditeur de page ».',
                'Utilisez « Afficher » et « Masquer » au-dessus des pages cochées pour les mettre en ligne ou les retirer du site.',
            ],
            'empty' => 'Les pages que vous ajoutez apparaissent ici. Commencez par celles du premier niveau, puis ajoutez leurs sous-pages.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
