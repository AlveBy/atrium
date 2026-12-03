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
        'catalog' => 'I prodotti che il sito vende: con prezzi e immagini, ordinati in un albero di sezioni.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'I prodotti del catalogo: prezzo, codice articolo, immagini, testi e caratteristiche.',
            'about' => 'Un prodotto appartiene a una sezione del catalogo e ha una pagina propria sul sito. Con i moduli Marchi e Negozi installati, il suo modulo di modifica ha anche il campo «Marchio» e l’elenco «Dove acquistare». Un listino di un fornitore si può caricare con «Importazione».',
            'steps' => [
                'Crea prima le sezioni del catalogo.',
                'Aggiungi un prodotto: un nome, un prezzo e un codice articolo nella scheda «Generale».',
                'Aggiungi un’immagine e un testo nelle schede «Anteprima» e «Dettagli».',
                'Scegli la sua sezione nella scheda «Sezioni» e salva.',
            ],
            'empty' => 'I prodotti compaiono qui dopo averli aggiunti a mano o caricati da un file con «Importazione».',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'L’albero delle sezioni in cui sono ordinati i prodotti, come Computer e Portatili.',
            'about' => 'Una sezione può stare dentro un’altra, a qualsiasi profondità. Ognuna ha una pagina propria sul sito che elenca i suoi prodotti, e il suo codice diventa parte dell’indirizzo. Un prodotto si assegna a una sezione nel suo modulo di modifica.',
            'steps' => [
                'Crea le sezioni principali, lasciando vuota «Sezione padre».',
                'Aggiungi le sezioni sottostanti e scegli la sezione padre di ciascuna.',
                'Imposta l’ordine in cui vengono elencate.',
            ],
            'empty' => 'Le sezioni che crei compaiono qui. I prodotti vengono ordinati al loro interno, quindi inizia dalle sezioni.',
            'related' => ['catalog_products'],
        ],
    ],
];
