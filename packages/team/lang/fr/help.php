<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'Les membres de l’organisation, regroupés par service, chacun avec une page sur le site.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Les membres de l’organisation : photo, fonction, biographie et coordonnées, chacun avec une page sur le site.',
            'about' => 'Une personne appartient à un service, et son code forme l’adresse de sa page. La page équipe du site liste les personnes actives sous leurs services, dans l’ordre de « Tri ». Les noms, fonctions et textes sont rédigés dans chaque langue de contenu.',
            'steps' => [
                'Ajoutez d’abord les services, si les personnes sont regroupées.',
                'Cliquez sur « Ajouter une personne » et remplissez le nom, la fonction et le service.',
                'Téléversez une photo, rédigez la description courte et la biographie, et ajoutez un e-mail ou un téléphone.',
                'Réglez « Tri » pour ordonner les personnes au sein de leur service.',
            ],
            'empty' => 'Les personnes que vous ajoutez apparaissent ici et sur la page équipe du site. Si vous les regroupez, commencez par les services.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Les services qui regroupent les membres de l’équipe sur le site, dans l’ordre que vous fixez.',
            'about' => 'Sur la page équipe du site, les personnes sont listées sous le nom de leur service, et les services suivent l’ordre de « Tri ». Les personnes sans service viennent en dernier.',
            'steps' => [
                'Cliquez sur « Ajouter un service » et donnez-lui un nom.',
                'Réglez « Tri » pour le placer parmi les autres : plus le nombre est petit, plus il est haut.',
                'Ouvrez « Équipe » et choisissez le service de chaque personne.',
            ],
            'empty' => 'Les services que vous ajoutez apparaissent ici. Sans eux, l’équipe forme une seule liste.',
            'related' => ['team_members'],
        ],
    ],
];
