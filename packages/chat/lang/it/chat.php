<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Visitatore n. :id',
    'pruned' => 'Vecchie conversazioni eliminate: :count.',

    'permissions' => [
        'view' => 'Leggere le conversazioni della chat',
        'update' => 'Rispondere alle conversazioni della chat',
    ],

    'system' => [
        'joined' => ':name si è unito alla conversazione.',
        'closed' => 'La conversazione è chiusa.',
    ],

    'errors' => [
        'too_many' => 'Troppi messaggi. Attendere un minuto.',
        'blocked' => 'Non è più possibile scrivere in questa chat.',
        'closed' => 'Questa conversazione è chiusa.',
        'full' => 'Questa conversazione è troppo lunga. Iniziarne una nuova.',
    ],

    'events' => [
        'started' => 'Un visitatore ha avviato una chat',
        'received' => 'Un visitatore ha scritto nella chat e nessuno risponde',
        'closed' => 'Una conversazione della chat è stata chiusa',
    ],

    'settings' => [
        'description' => 'Un pulsante della chat su ogni pagina di questo sito. Gli operatori rispondono in “Chat” nel pannello.',
        'enabled' => 'Mostra la chat su questo sito',
        'enabled_hint' => 'Il pulsante compare su ogni pagina del sito, mai nel pannello.',
        'button' => 'Testo del pulsante',
        'button_hint' => 'Vuoto: “Chat” nella lingua della pagina.',
        'corner' => 'Angolo',
        'corners' => [
            'right' => 'In basso a destra',
            'left' => 'In basso a sinistra',
        ],
        'greeting' => 'Saluto',
        'greeting_hint' => 'La prima riga che vede il visitatore. Vuoto: un breve saluto nella lingua della pagina.',
        'offline_text' => 'Testo quando nessuno è online',
        'offline_text_hint' => 'Vuoto: “Al momento non siamo online. Lascia la tua e-mail o il tuo telefono e ti risponderemo.”',
        'ask_contact' => 'Chiedere nome ed e-mail o telefono',
        'ask' => [
            'never' => 'Mai',
            'offline' => 'Quando nessuno è online',
            'always' => 'Sempre, prima del primo messaggio',
        ],
        'privacy' => 'Informativa sulla privacy',
        'privacy_hint' => 'Mostrata sotto i campi di contatto: cosa si fa con l’indirizzo, un link all’informativa sulla privacy.',
        'retention_days' => 'Conserva le conversazioni per (giorni)',
        'retention_days_hint' => 'Le conversazioni in cui nessuno scrive da più tempo vengono eliminate ogni notte insieme ai messaggi.',
        'transport' => 'Come arrivano le risposte',
        'transport_hint' => 'Il polling funziona su qualsiasi hosting: il widget chiede ogni pochi secondi. Reverb o Pusher consegnano subito tramite WebSocket; se il server non risponde, la chat torna da sola al polling.',
        'transports' => [
            'polling' => 'Polling (qualsiasi hosting)',
            'reverb' => 'Reverb su questo server',
            'pusher' => 'Pusher o un server compatibile',
        ],
        'app_id' => 'ID dell’app',
        'keys_hint' => 'Lascia vuote le chiavi per prendere REVERB_* o PUSHER_* dal .env del server.',
        'key' => 'Chiave',
        'secret' => 'Secret',
        'host' => 'Host',
        'host_hint' => 'Dove risponde il server WebSocket, senza https://. Per Pusher stesso lascia vuoto e compila il cluster.',
        'port' => 'Porta',
        'scheme' => 'Connessione',
        'cluster' => 'Cluster',
        'cluster_hint' => 'Solo per Pusher, ad esempio eu o mt1.',
        'check' => 'Verifica la connessione',
        'check_ok' => 'Il server WebSocket ha accettato le chiavi.',
        'check_polling' => 'Questo sito usa il polling oppure non tutte le chiavi sono compilate: non c’è nulla da verificare.',
        'check_failed' => 'Il server WebSocket non ha accettato l’evento (risposta :status). Controlla le chiavi, l’host e la porta.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Ciao! Come possiamo aiutarti?',
        'offline' => 'Al momento non siamo online. Lascia la tua e-mail o il tuo telefono e ti risponderemo.',
        'online' => 'Online: rispondiamo in pochi minuti',
        'closed' => 'La conversazione è chiusa. Il tuo prossimo messaggio ne avvierà una nuova.',
        'closed_notice' => 'Questa conversazione è chiusa. Invia di nuovo il messaggio per avviarne una nuova.',
        'blocked' => 'Non è più possibile scrivere in questa chat.',
        'placeholder' => 'Il tuo messaggio',
        'send' => 'Invia',
        'sending' => 'Invio in corso…',
        'failed' => 'Non inviato. Riprova.',
        'name' => 'Il tuo nome',
        'contact' => 'E-mail o telefono',
        'contact_purpose' => 'Così possiamo risponderti anche se lasci il sito.',
        'close' => 'Chiudi la chat',
        'menu' => 'Altro',
        'forget' => 'Dimenticami: elimina questa conversazione',
        'forget_confirm' => 'Eliminare ora questa conversazione e tutti i suoi messaggi?',
        'you' => 'Tu',
        'operator' => 'Operatore',
        'unread' => 'Messaggi non letti: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'da Telegram',
            'slack' => 'da Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Conversazioni con i visitatori di questo sito. Finché questa schermata è aperta, il sito mostra che qualcuno è online.',
        'filter' => 'Mostra',
        'filters' => [
            'waiting' => 'In attesa',
            'mine' => 'Mie',
            'open' => 'Tutte le aperte',
            'closed' => 'Chiuse',
        ],
        'list' => 'Conversazioni',
        'conversation' => 'Conversazione',
        'empty' => 'Qui non ci sono conversazioni.',
        'choose' => 'Scegli una conversazione a sinistra.',
        'unread' => 'nuovo',
        'states' => [
            'waiting' => 'In attesa di una persona',
            'operator' => 'Risponde :name',
            'closed' => 'Chiusa',
        ],
        'operator' => 'Operatore',
        'contact' => 'Contatto',
        'page' => 'Pagina',
        'language' => 'Lingua',
        'take' => 'Prendi in carico',
        'close' => 'Chiudi',
        'close_confirm' => 'Chiudere questa conversazione?',
        'block' => 'Blocca',
        'block_confirm' => 'Bloccare questo visitatore? I suoi nuovi messaggi in questa conversazione verranno rifiutati.',
        'reply' => 'La tua risposta',
        'send' => 'Invia',
        'sending' => 'Invio in corso…',
        'failed' => 'Qualcosa è andato storto. Riprova.',
        'seen' => 'Letto',
        'read_only' => 'Puoi leggere le conversazioni, ma non rispondere.',
        'alerts' => 'Attiva suono e notifiche',
        'alerts_on' => 'Suono e notifiche attivi',
        'alert_title' => 'Nuova conversazione in chat',
        'alert_body' => 'Un visitatore attende una risposta.',
    ],

    'replies' => [
        'forbidden' => 'Non puoi rispondere alla chat di questo sito, quindi il visitatore non ha ricevuto questa risposta.',
        'closed' => 'Questa conversazione è chiusa, quindi il visitatore non ha ricevuto questa risposta.',
    ],
];
