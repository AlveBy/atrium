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
        'team' => 'Le persone dell’organizzazione, raggruppate in reparti, ognuna con una pagina sul sito.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Le persone dell’organizzazione: foto, ruolo, biografia e contatti, ognuna con una pagina sul sito.',
            'about' => 'Una persona appartiene a un reparto, e il suo codice forma l’indirizzo della sua pagina. La pagina del team sul sito elenca le persone attive sotto i loro reparti, nell’ordine di «Ordinamento». Nomi, ruoli e testi si scrivono in ogni lingua dei contenuti.',
            'steps' => [
                'Aggiungi prima i reparti, se le persone sono raggruppate.',
                'Premi «Aggiungi una persona» e compila il nome, il ruolo e il reparto.',
                'Carica una foto, scrivi la descrizione breve e la biografia, e aggiungi un’e-mail o un telefono.',
                'Imposta «Ordinamento» per ordinare le persone all’interno del loro reparto.',
            ],
            'empty' => 'Le persone che aggiungi compaiono qui e nella pagina del team sul sito. Se le raggruppi, inizia dai reparti.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'I reparti che raggruppano le persone del team sul sito, nell’ordine che imposti.',
            'about' => 'Nella pagina del team sul sito, le persone sono elencate sotto il nome del loro reparto, e i reparti seguono l’ordine di «Ordinamento». Le persone senza reparto vengono per ultime.',
            'steps' => [
                'Premi «Aggiungi un reparto» e dagli un nome.',
                'Imposta «Ordinamento» per collocarlo tra gli altri: più piccolo è il numero, più in alto si trova.',
                'Apri «Team» e scegli il reparto di ogni persona.',
            ],
            'empty' => 'I reparti che aggiungi compaiono qui. Senza di essi il team è un unico elenco.',
            'related' => ['team_members'],
        ],
    ],
];
