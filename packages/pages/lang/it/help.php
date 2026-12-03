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
            'summary' => 'Le pagine proprie del sito, come Chi siamo, Contatti o Consegna, in un albero che forma i loro indirizzi.',
            'about' => 'Una pagina si apre al proprio indirizzo dopo quelli delle pagine padre: team sotto about si apre su /about/team. Ogni sito ha il suo albero. Una pagina è un unico testo, oppure è costruita con sezioni e blocchi nell’editor di pagina.',
            'steps' => [
                'Aggiungi una pagina: un nome, un indirizzo e un modello, poi scrivi il testo.',
                'Premi «Sottopagina» su una pagina per aggiungerne una sotto di essa.',
                'Per una pagina fatta di blocchi, salvala e premi «Apri l’editor della pagina».',
                'Usa «Mostra» e «Nascondi» sulle pagine selezionate per pubblicarle sul sito o toglierle.',
            ],
            'empty' => 'Le pagine che aggiungi compaiono qui. Inizia da quelle principali, poi aggiungi le sottopagine.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
