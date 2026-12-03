<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'Les actualités de ce site, les plus récentes en premier, avec une page pour chacune et un flux RSS.',
            'about' => 'Chaque site a ses propres actualités, rédigées dans ses langues de contenu. La date « Actif à partir du » est la date de l’actualité : le site classe les actualités selon elle, et une actualité datée dans le futur attend ce jour-là. La vue « Calendrier » montre les actualités par jour.',
            'steps' => [
                'Ajoutez une actualité : un nom et la date « Actif à partir du ».',
                'Rédigez un court texte d’aperçu pour la liste et le texte détaillé pour sa page.',
                'Changez la langue au-dessus du formulaire pour écrire l’actualité dans une autre langue.',
            ],
            'empty' => 'Les actualités que vous ajoutez apparaissent ici, la plus récente en haut.',
        ],
    ],
];
