<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Des questions et réponses pour les visiteurs, regroupées par thème, avec une page FAQ sur le site.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Les thèmes qui regroupent les questions, comme Livraison ou Paiement. Chacun a sa propre page.',
            'about' => 'Une catégorie contient des questions et a sa propre page sur le site, à l’adresse de son code. La page FAQ liste toutes les catégories actives avec leurs questions, dans l’ordre fixé par « Tri ».',
            'steps' => [
                'Ajoutez une catégorie avec un nom, comme Livraison.',
                'Réglez l’ordre dans lequel les catégories sont listées.',
                'Ouvrez « Questions de la FAQ » et ajoutez les questions de cette catégorie.',
            ],
            'empty' => 'Les catégories que vous ajoutez apparaissent ici. Chaque question appartient à une catégorie, alors commencez par en créer une.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Les questions et leurs réponses, chacune dans une catégorie, affichées sur les pages FAQ du site.',
            'about' => 'Une question s’affiche sur le site quand elle et sa catégorie sont actives, et dans une langue dès que la question et la réponse y sont rédigées. La vue « Kanban » montre une colonne par catégorie : faites glisser une carte pour déplacer la question.',
            'steps' => [
                'Créez d’abord une catégorie, s’il n’y en a pas.',
                'Ajoutez une question : la question, la réponse et sa catégorie.',
                'Réglez l’ordre des questions au sein d’une catégorie.',
            ],
            'empty' => 'Les questions apparaissent ici une fois ajoutées. Chacune a besoin d’une catégorie, alors créez-en une d’abord.',
            'related' => ['faq_categories'],
        ],
    ],
];
