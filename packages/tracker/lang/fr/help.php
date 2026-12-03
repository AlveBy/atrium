<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Des tâches pour les personnes qui travaillent dans le panneau : projets, tableau et listes qui décrivent une tâche.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Les projets contiennent les tâches ; chacun a une clé qui numérote ses tâches (SHOP-1, SHOP-2).',
            'about' => 'Un projet regroupe les tâches d’un même travail. Il a un responsable et des membres : quand des membres sont indiqués, ses tâches ne peuvent être attribuées qu’à eux. Un projet archivé ne reçoit plus de nouvelles tâches, et les anciennes restent.',
            'steps' => [
                'Créez un projet et donnez-lui une clé courte en majuscules, comme SHOP.',
                'Choisissez le responsable et, si seuls certains administrateurs y travaillent, les membres.',
                'Ouvrez « Tâches » et ajoutez la première tâche du projet.',
            ],
            'empty' => 'Les projets que vous créez apparaissent ici. Chaque tâche appartient à un projet, alors commencez par en créer un.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'Le travail lui-même : qui fait quoi, pour quand, et où il en est. Également visible sous forme de tableau.',
            'about' => 'Une tâche vit dans un projet et a un type, un statut, une priorité et un responsable. Son onglet « Commentaires et historique » garde ce qui a été dit et chaque changement de statut, de responsable et de priorité. Le bouton « Mes tâches » montre ce qui vous est attribué et n’est pas terminé.',
            'steps' => [
                'Créez d’abord un projet, s’il n’y en a pas.',
                'Ajoutez une tâche : un titre, le projet et la personne qui s’en charge.',
                'Faites-la passer d’un statut à l’autre au fil du travail, dans le formulaire ou sur le tableau.',
            ],
            'empty' => 'Les tâches apparaissent ici une fois ajoutées. Chacune a besoin d’un projet, alors créez-en un d’abord.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Les étapes par lesquelles passe une tâche, comme « À faire », « En cours » et « Terminé ». Utilisées par les tâches et le tableau.',
            'about' => 'Chaque tâche a un statut, et le tableau a une colonne par statut. Un statut appartient à une catégorie (à faire, en cours, terminé) : un statut de la catégorie « Terminé » clôt la tâche, quel que soit son nom. Le statut marqué « Par défaut » est celui que reçoit une nouvelle tâche.',
            'steps' => [
                'Gardez les quatre statuts fournis, ou renommez-les avec les mots de votre équipe.',
                'Ajoutez les étapes dont vous avez besoin, dans l’ordre du travail, et choisissez la catégorie de chacune.',
                'Marquez comme « Par défaut » celui par lequel commencent les nouvelles tâches.',
            ],
            'empty' => 'Les étapes d’une tâche apparaissent ici. Les tâches et le tableau ont besoin d’au moins un statut.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Les types de tâche, comme « Tâche », « Bogue », « Récit », « Epic » et « Sous-tâche ». Choisis sur chaque tâche.',
            'about' => 'Un type indique de quel genre de travail il s’agit. Un type marqué « Sans parent » (l’epic) se place tout en haut ; un type marqué « Parent requis » (la sous-tâche) appartient toujours à une autre tâche. Le type marqué « Par défaut » est celui que reçoit une nouvelle tâche.',
            'steps' => [
                'Gardez les types fournis ou renommez-les.',
                'Ajoutez vos propres genres de travail, si ceux fournis ne suffisent pas.',
                'Marquez le plus courant comme « Par défaut ».',
            ],
            'empty' => 'Les types de tâche apparaissent ici. Chaque tâche a un type, alors gardez-en au moins un.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'L’urgence d’une tâche, de « La plus basse » à « La plus haute », chacune avec sa propre flèche.',
            'about' => 'La priorité aide l’équipe à décider quoi faire en premier. Chacune a un symbole affiché devant son nom, pour qu’on ne la reconnaisse jamais à la seule couleur. La priorité marquée « Par défaut » est celle que reçoit une nouvelle tâche.',
            'steps' => [
                'Gardez les cinq priorités fournies, ou renommez-les.',
                'Classez-les de la moins urgente à la plus urgente.',
                'Marquez la plus habituelle comme « Par défaut ».',
            ],
            'empty' => 'Les priorités apparaissent ici. Chaque tâche en a une, alors gardez-en au moins une.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Pourquoi une tâche a été close : terminée, ne sera pas traitée, doublon, non reproductible.',
            'about' => 'Un statut dit où en est une tâche ; une résolution dit comment elle s’est terminée. Elle est choisie à la main à la clôture d’une tâche, pour que la liste des tâches closes distingue le travail achevé du travail abandonné.',
            'steps' => [
                'Gardez les résolutions fournies ou renommez-les.',
                'Ajoutez les issues qu’utilise votre équipe.',
            ],
            'empty' => 'Les façons dont une tâche peut se terminer apparaissent ici.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Tous les commentaires de toutes les tâches, dans une seule liste en lecture seule.',
            'about' => 'Les commentaires s’écrivent dans une tâche, dans son onglet « Commentaires et historique », et ne peuvent plus être modifiés ensuite. Cette liste les rassemble pour toutes les tâches, afin de retrouver ce qui a été dit.',
            'steps' => [
                'Ouvrez une tâche, écrivez dans « Nouveau commentaire », puis enregistrez la tâche.',
                'Revenez ici pour chercher dans les commentaires de toutes les tâches.',
            ],
            'empty' => 'Les commentaires écrits sur les tâches apparaissent ici.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
