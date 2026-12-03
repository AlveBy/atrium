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
            'summary' => 'Un elenco di marchi con logo, colore e sito web, da scegliere sui prodotti del catalogo.',
            'about' => 'I marchi non hanno pagine proprie sul sito. Un prodotto del catalogo rimanda a uno di essi nel campo «Marchio», e l’elenco dei prodotti mostra il marchio in una colonna. Scrivi il marchio una volta qui, e ogni prodotto lo sceglie dall’elenco.',
            'steps' => [
                'Aggiungi un marchio: nome, logo e sito web.',
                'Apri un prodotto nel catalogo e scegli il marchio nel campo «Marchio».',
            ],
            'empty' => 'I marchi che aggiungi compaiono qui, pronti da scegliere su un prodotto.',
            'related' => ['catalog_products'],
        ],
    ],
];
