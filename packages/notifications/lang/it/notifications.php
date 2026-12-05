<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Notifiche',

    'modules' => [
        'channels' => 'Canali',
        'rules' => 'Regole',
    ],
    'create' => [
        'channel' => 'Aggiungi un canale',
        'rule' => 'Aggiungi una regola',
    ],
    'actions' => [
        'test' => 'Invia un messaggio di prova',
        'connect' => 'Collega le risposte',
    ],

    'fields' => [
        'name' => 'Nome',
        'driver' => 'Messenger',
        'token' => 'Token',
        'recipient' => 'Destinatari',
        'sender' => 'Mittente (WhatsApp)',
        'template' => 'Modello (WhatsApp)',
        'events' => 'Eventi',
        'channels' => 'Canali',
        'template_text' => 'Testo del messaggio',
        'reply_secret' => 'Signing secret (risposte da Slack)',
    ],
    'hints' => [
        'token' => 'Telegram: il token del bot da @BotFather. Slack: l’indirizzo del webhook in entrata, oppure un token del bot (xoxb-…) se sotto sono indicati dei canali. WhatsApp: il token di accesso della Cloud API. Viene salvato cifrato e non viene più mostrato; lascia vuoto per mantenere quello salvato.',
        'recipient' => 'Uno per riga. Telegram: id delle chat (il bot deve essere nel gruppo). Slack con token del bot: id dei canali. WhatsApp: numeri di telefono con il prefisso internazionale.',
        'sender' => 'Solo WhatsApp: l’id del numero di telefono aziendale in Meta.',
        'template' => 'Solo WhatsApp: un modello approvato con un parametro, {{1}}, e la sua lingua: atrium_alert:it.',
        'template_text' => 'Vuoto: tutti i valori dell’evento, uno per riga. Altrimenti il tuo testo, dove {fields.email} o {page_url} viene sostituito dal valore dell’evento.',
        'reply_secret' => 'Solo Slack, per le risposte: il Signing Secret da Basic Information della tua app Slack. Telegram qui non richiede nulla: ci pensa «Collega le risposte». Viene salvato cifrato; lascialo vuoto per mantenere quello salvato.',
    ],

    'errors' => [
        'driver' => 'Questo messenger non è installato.',
        'token' => 'Inserisci il token.',
        'recipient' => 'Indica almeno un destinatario.',
        'telegram_token' => 'Un token di bot Telegram ha questo aspetto: 123456789:AAE….',
        'slack_webhook' => 'Senza canali, inserisci l’indirizzo di un webhook in entrata di Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Se sono indicati dei canali, inserisci un token di bot Slack (xoxb-…).',
        'whatsapp_sender' => 'Inserisci l’id del numero di telefono aziendale: solo cifre.',
        'whatsapp_recipient' => 'Inserisci i numeri con il prefisso internazionale, solo cifre: +375291234567.',
        'whatsapp_template' => 'Inserisci il nome del modello in minuscolo, cifre e _, seguito da due punti e dalla lingua se non è en_US.',
        'events' => 'Eventi sconosciuti: :events.',
        'channels' => 'Scegli i canali di questo sito.',
    ],

    'message' => [
        'open' => 'Apri nel pannello di amministrazione',
        'yes' => 'sì',
        'no' => 'no',
    ],

    'test' => [
        'title' => 'Messaggio di prova',
        'line' => 'Il canale è configurato: qui scriverà :site.',
        'sent' => 'Il messaggio di prova è stato inviato.',
        'failed' => 'Il messaggio di prova non è stato inviato: :error',
    ],

    'replies' => [
        'none' => 'Questo messenger non rimanda indietro le risposte.',
        'failed' => 'Le risposte non sono collegate: :error',
        'telegram_connected' => 'Le risposte sono collegate: rispondi ai messaggi del bot su Telegram e torneranno qui.',
        'slack_webhook' => 'Per le risposte servono un token del bot e dei canali, non un webhook in entrata.',
        'slack_secret' => 'Inserisci prima il Signing Secret della tua app Slack e salva il canale.',
        'slack_connect' => 'Nella tua app Slack apri Event Subscriptions, attivale, inserisci :url come Request URL e iscrivi il bot a message.channels, message.groups e message.im.',
        'linked' => 'Collegato a :name nel pannello. Le tue risposte ai messaggi del bot ora valgono come sue.',
        'bad_code' => 'Questo codice è sbagliato o scaduto. Ottienine uno nuovo nel pannello, in Notifiche → I miei messenger.',
        'link_first' => 'Collega prima il tuo account: ottieni un codice nel pannello, in Notifiche → I miei messenger, e invia qui /link CODE.',
    ],

    'permissions' => [
        'reply' => 'Rispondere da un messenger',
    ],

    'messengers' => [
        'title' => 'I miei messenger',
        'hint' => 'Collega il tuo account Telegram o Slack, e ciò che rispondi lì al bot vale come tuo: la risposta a un messaggio della chat arriva al visitatore.',
        'linked_title' => 'Account collegati',
        'none' => 'Nessun messenger è ancora collegato.',
        'who' => 'Utente :id',
        'unlink' => 'Scollega',
        'link_title' => 'Collega un account',
        'step_code' => 'Fai clic su «Ottieni un codice». Vale una sola volta e per pochi minuti.',
        'step_telegram' => 'Telegram: invia la riga con il codice al bot del sito, in una chat privata o nel gruppo in cui scrive.',
        'step_slack' => 'Slack: invia la stessa riga all’app del sito in un messaggio diretto.',
        'code_label' => 'Invia questa riga al bot entro :minutes minuti:',
        'get_code' => 'Ottieni un codice',
    ],
];
