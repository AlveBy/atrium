<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'I moduli che i visitatori compilano sul sito, e ciò che inviano.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'I moduli del sito: i loro campi, a chi vengono inviati per e-mail gli invii e un modulo del pannello in cui possono scrivere.',
            'about' => 'Un modulo si crea qui una volta e si inserisce in qualsiasi pagina tramite il suo codice. Ciò che i visitatori inviano viene conservato in «Invii» e spedito agli indirizzi in «Invia gli invii a». Con «Scrivi anche in un modulo», ogni invio diventa anche un record non pubblicato di quel modulo.',
            'steps' => [
                'Premi «Aggiungi elemento» e dai al modulo un nome e un codice, come contact.',
                'Aggiungi i campi in «Campi»: scegli un tipo, poi imposta l’etichetta e se è obbligatorio.',
                'Compila «Invia gli invii a» con gli indirizzi che devono ricevere ogni invio.',
                'Inserisci il modulo in una pagina: con «Inserisci modulo o frammento» nell’editor di testo, o con lo snippet in «Sul sito».',
            ],
            'empty' => 'I moduli che crei compaiono qui. Un modulo appare sul sito dopo essere stato inserito in una pagina.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Ciò che i visitatori hanno inviato tramite i moduli del sito, dal più recente. Solo lettura.',
            'about' => 'Un invio conserva i campi con le loro etichette com’erano al momento dell’invio, la pagina di provenienza, la lingua, l’indirizzo IP e il browser. Quando il modulo scrive in un modulo del pannello, «Record» indica il record creato, o spiega perché non c’è.',
            'steps' => [
                'Apri un invio per leggere tutto ciò che è stato inviato.',
                'Cerca per nome del modulo per vedere gli invii di un solo modulo.',
                'Per ricevere gli invii per e-mail, compila «Invia gli invii a» nel modulo.',
            ],
            'empty' => 'Gli invii compaiono qui quando i visitatori inviano un modulo sul sito.',
            'related' => ['forms'],
        ],
    ],
];
