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
    ],
    'hints' => [
        'token' => 'Telegram: il token del bot da @BotFather. Slack: l’indirizzo del webhook in entrata, oppure un token del bot (xoxb-…) se sotto sono indicati dei canali. WhatsApp: il token di accesso della Cloud API. Viene salvato cifrato e non viene più mostrato; lascia vuoto per mantenere quello salvato.',
        'recipient' => 'Uno per riga. Telegram: id delle chat (il bot deve essere nel gruppo). Slack con token del bot: id dei canali. WhatsApp: numeri di telefono con il prefisso internazionale.',
        'sender' => 'Solo WhatsApp: l’id del numero di telefono aziendale in Meta.',
        'template' => 'Solo WhatsApp: un modello approvato con un parametro, {{1}}, e la sua lingua: atrium_alert:it.',
        'template_text' => 'Vuoto: tutti i valori dell’evento, uno per riga. Altrimenti il tuo testo, dove {fields.email} o {page_url} viene sostituito dal valore dell’evento.',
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
];
