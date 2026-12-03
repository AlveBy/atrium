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
        'faq' => 'Domande e risposte per i visitatori, raggruppate per argomento, con una pagina FAQ sul sito.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Gli argomenti in cui sono raggruppate le domande, come Consegna o Pagamento. Ognuno ha la sua pagina.',
            'about' => 'Una categoria contiene domande e ha una pagina propria sul sito, all’indirizzo del suo codice. La pagina FAQ elenca ogni categoria attiva con le sue domande, nell’ordine impostato da «Ordinamento».',
            'steps' => [
                'Aggiungi una categoria con un nome, come Consegna.',
                'Imposta l’ordine in cui vengono elencate le categorie.',
                'Apri «Domande FAQ» e aggiungi le domande di questa categoria.',
            ],
            'empty' => 'Le categorie che aggiungi compaiono qui. Ogni domanda appartiene a una categoria, quindi inizia da una categoria.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Le domande e le loro risposte, ognuna in una categoria, mostrate nelle pagine FAQ del sito.',
            'about' => 'Una domanda viene mostrata sul sito quando sia lei sia la sua categoria sono attive, e in una lingua quando domanda e risposta sono scritte entrambe in quella lingua. La vista «Kanban» mostra una colonna per ogni categoria: trascina una scheda per spostare la domanda.',
            'steps' => [
                'Crea prima una categoria, se non ce n’è nessuna.',
                'Aggiungi una domanda: la domanda, la risposta e la sua categoria.',
                'Imposta l’ordine delle domande all’interno di una categoria.',
            ],
            'empty' => 'Le domande compaiono qui dopo averle aggiunte. Ognuna richiede una categoria, quindi creane prima una.',
            'related' => ['faq_categories'],
        ],
    ],
];
