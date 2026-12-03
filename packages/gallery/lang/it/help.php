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
            'summary' => 'Album di foto e video, ognuno con una pagina sul sito e un visualizzatore.',
            'about' => 'Un album contiene foto e video: un video è un link a YouTube, VK Video o Rutube, oppure un file mp4 o webm. Ogni sito ha i suoi album. Il blocco «Galleria» dell’editor di pagina mostra un album in qualsiasi pagina.',
            'steps' => [
                'Aggiungi un album: un nome e, se vuoi, una copertina e una descrizione.',
                'Nella scheda «Foto e video», premi «Aggiungi foto» o trascina lì i file.',
                'Incolla il link di un video e premi «Aggiungi il link», oppure carica un file video.',
                'Trascina le immagini nell’ordine giusto, scrivi le didascalie e salva.',
            ],
            'empty' => 'Gli album che aggiungi compaiono qui, con la copertina e il numero di elementi.',
            'related' => ['pages'],
        ],
    ],
];
