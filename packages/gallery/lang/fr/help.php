<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the gallery's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/gallery',

    'pages' => [
        'gallery_albums' => [
            'summary' => 'Des albums de photos et de vidéos, chacun avec une page sur le site et une visionneuse.',
            'about' => 'Un album contient des photos et des vidéos : une vidéo est un lien vers YouTube, VK Video ou Rutube, ou un fichier mp4 ou webm. Chaque site a ses propres albums. Le bloc « Galerie » de l’éditeur de page affiche un album sur n’importe quelle page.',
            'steps' => [
                'Ajoutez un album : un nom et, si vous le souhaitez, une couverture et une description.',
                'Dans l’onglet « Photos et vidéos », cliquez sur « Ajouter des photos » ou déposez-y les fichiers.',
                'Collez un lien vidéo et cliquez sur « Ajouter le lien », ou téléversez un fichier vidéo.',
                'Faites glisser les images dans l’ordre voulu, écrivez leurs légendes et enregistrez.',
            ],
            'empty' => 'Les albums que vous ajoutez apparaissent ici, avec leur couverture et leur nombre d’éléments.',
            'related' => ['pages'],
        ],
    ],
];
