<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Messaggi su Telegram, Slack e WhatsApp quando succede qualcosa sul sito.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Dove vanno i messaggi: un bot di Telegram, un canale di Slack o un numero WhatsApp, con il suo token e i destinatari.',
            'about' => 'Un canale è un account di messaggistica di questo sito e le chat, i canali o i numeri a cui scrive. Il token è salvato cifrato e non viene più mostrato. Un canale non invia nulla da solo; è una regola a decidere quali eventi gli arrivano.',
            'steps' => [
                'Fai clic su «Aggiungi un canale», scegli il servizio di messaggistica e incolla il token ricevuto.',
                'Elenca i destinatari, uno per riga, e salva.',
                'Apri il canale e fai clic su «Invia un messaggio di prova» per verificare che arrivi.',
            ],
            'empty' => 'I canali compaiono qui quando aggiungi un bot di Telegram, un canale di Slack o un numero WhatsApp.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Quali eventi inviare e a quali canali: nuove compilazioni dei moduli, ordini, incidenti del monitoraggio, scambi falliti.',
            'about' => 'Una regola attende gli eventi scelti e invia ciascuno ai suoi canali, con un link al record. Agisce con i permessi del suo autore, quindi un evento di un modulo che l’autore non può vedere non viene inviato. Ogni invio è una riga del registro delle integrazioni, dove si legge anche la causa di un errore.',
            'steps' => [
                'Aggiungi prima un canale, poi fai clic su «Aggiungi una regola».',
                'Scegli gli eventi e i canali e salva.',
                'Lascia vuoto il testo del messaggio per inviare tutti i valori dell’evento, oppure scrivi il tuo con valori come {fields.email}.',
            ],
            'empty' => 'Le regole compaiono qui quando scegli quali eventi vanno a quali canali.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'I tuoi account Telegram e Slack, collegati per poter rispondere alla chat del sito dal messenger.',
            'about' => 'Quando un messaggio della chat arriva su Telegram o Slack, la tua risposta nel messenger va al visitatore a tuo nome, se il tuo account lì è collegato qui. La chat controlla comunque che tu possa rispondere alle chat di questo sito. Scollegando, tutto si ferma subito.',
            'steps' => [
                'Fai clic su «Ottieni un codice».',
                'Invia la riga con il codice al bot del sito su Telegram, o alla sua app su Slack, entro pochi minuti.',
                'Rispondi nel messenger al prossimo messaggio della chat inviato dal bot: il visitatore vede la tua risposta.',
            ],
            'empty' => 'I tuoi account compaiono qui dopo che invii un codice al bot.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
