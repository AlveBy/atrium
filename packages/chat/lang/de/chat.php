<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Besucher Nr. :id',
    'pruned' => 'Alte Unterhaltungen gelöscht: :count.',

    'permissions' => [
        'view' => 'Chat-Unterhaltungen lesen',
        'update' => 'Chat-Unterhaltungen beantworten',
    ],

    'system' => [
        'joined' => ':name ist der Unterhaltung beigetreten.',
        'closed' => 'Die Unterhaltung ist geschlossen.',
    ],

    'errors' => [
        'too_many' => 'Zu viele Nachrichten. Bitte warten Sie eine Minute.',
        'blocked' => 'Sie können in diesem Chat nicht mehr schreiben.',
        'closed' => 'Diese Unterhaltung ist geschlossen.',
        'full' => 'Diese Unterhaltung ist zu lang. Bitte beginnen Sie eine neue.',
    ],

    'events' => [
        'started' => 'Ein Besucher hat einen Chat begonnen',
        'received' => 'Ein Besucher hat im Chat geschrieben, und niemand antwortet',
        'closed' => 'Eine Chat-Unterhaltung wurde geschlossen',
    ],

    'settings' => [
        'description' => 'Ein Chat-Button auf jeder Seite dieser Website. Mitarbeitende antworten im Panel unter „Chat“.',
        'enabled' => 'Chat auf dieser Website anzeigen',
        'enabled_hint' => 'Der Button erscheint auf jeder Seite der Website, nie im Panel.',
        'button' => 'Button-Text',
        'button_hint' => 'Leer: „Chat“ in der Sprache der Seite.',
        'corner' => 'Ecke',
        'corners' => [
            'right' => 'Unten rechts',
            'left' => 'Unten links',
        ],
        'greeting' => 'Begrüßung',
        'greeting_hint' => 'Die erste Zeile, die ein Besucher sieht. Leer: eine kurze Begrüßung in der Sprache der Seite.',
        'offline_text' => 'Text, wenn niemand online ist',
        'offline_text_hint' => 'Leer: „Wir sind gerade nicht erreichbar. Hinterlassen Sie Ihre E-Mail-Adresse oder Telefonnummer, wir melden uns.“',
        'ask_contact' => 'Nach Name und E-Mail-Adresse oder Telefonnummer fragen',
        'ask' => [
            'never' => 'Nie',
            'offline' => 'Wenn niemand online ist',
            'always' => 'Immer, vor der ersten Nachricht',
        ],
        'privacy' => 'Datenschutzhinweis',
        'privacy_hint' => 'Wird unter den Kontaktfeldern angezeigt: was Sie mit der Adresse tun, ein Link zur Datenschutzerklärung.',
        'retention_days' => 'Unterhaltungen aufbewahren für, Tage',
        'retention_days_hint' => 'Unterhaltungen, in denen länger niemand geschrieben hat, werden jede Nacht samt Nachrichten gelöscht.',
        'transport' => 'So kommen die Antworten an',
        'transport_hint' => 'Polling funktioniert bei jedem Hosting: Das Widget fragt alle paar Sekunden nach. Reverb oder Pusher liefern sofort über einen WebSocket; ist der Server nicht erreichbar, wechselt der Chat von selbst zurück zum Polling.',
        'transports' => [
            'polling' => 'Polling (jedes Hosting)',
            'reverb' => 'Reverb auf diesem Server',
            'pusher' => 'Pusher oder ein kompatibler Server',
        ],
        'app_id' => 'App-ID',
        'keys_hint' => 'Lassen Sie die Schlüssel leer, um REVERB_* oder PUSHER_* aus der .env des Servers zu übernehmen.',
        'key' => 'Schlüssel',
        'secret' => 'Secret',
        'host' => 'Host',
        'host_hint' => 'Wo der WebSocket-Server antwortet, ohne https://. Für Pusher selbst leer lassen und den Cluster eintragen.',
        'port' => 'Port',
        'scheme' => 'Verbindung',
        'cluster' => 'Cluster',
        'cluster_hint' => 'Nur für Pusher, z. B. eu oder mt1.',
        'check' => 'Verbindung prüfen',
        'check_ok' => 'Der WebSocket-Server hat die Schlüssel akzeptiert.',
        'check_polling' => 'Diese Website nutzt Polling oder es sind nicht alle Schlüssel ausgefüllt: Es gibt nichts zu prüfen.',
        'check_failed' => 'Der WebSocket-Server hat das Ereignis nicht angenommen (Antwort :status). Prüfen Sie Schlüssel, Host und Port.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Hallo! Wie können wir Ihnen helfen?',
        'offline' => 'Wir sind gerade nicht erreichbar. Hinterlassen Sie Ihre E-Mail-Adresse oder Telefonnummer, wir melden uns.',
        'online' => 'Online: Wir antworten in wenigen Minuten',
        'closed' => 'Die Unterhaltung ist geschlossen. Ihre nächste Nachricht beginnt eine neue.',
        'closed_notice' => 'Diese Unterhaltung ist geschlossen. Senden Sie Ihre Nachricht erneut, um eine neue zu beginnen.',
        'blocked' => 'Sie können in diesem Chat nicht mehr schreiben.',
        'placeholder' => 'Ihre Nachricht',
        'send' => 'Senden',
        'sending' => 'Wird gesendet…',
        'failed' => 'Nicht gesendet. Bitte versuchen Sie es erneut.',
        'name' => 'Ihr Name',
        'contact' => 'E-Mail-Adresse oder Telefonnummer',
        'contact_purpose' => 'Damit wir Ihnen antworten können, auch wenn Sie die Website verlassen.',
        'close' => 'Chat schließen',
        'menu' => 'Mehr',
        'forget' => 'Vergiss mich: diese Unterhaltung löschen',
        'forget_confirm' => 'Diese Unterhaltung und alle Nachrichten jetzt löschen?',
        'you' => 'Sie',
        'operator' => 'Mitarbeiter',
        'unread' => 'Ungelesene Nachrichten: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'aus Telegram',
            'slack' => 'aus Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Unterhaltungen mit Besuchern dieser Website. Solange dieser Bildschirm geöffnet ist, zeigt die Website an, dass jemand online ist.',
        'filter' => 'Anzeigen',
        'filters' => [
            'waiting' => 'Wartend',
            'mine' => 'Meine',
            'open' => 'Alle offenen',
            'closed' => 'Geschlossen',
        ],
        'list' => 'Unterhaltungen',
        'conversation' => 'Unterhaltung',
        'empty' => 'Hier gibt es keine Unterhaltungen.',
        'choose' => 'Wählen Sie links eine Unterhaltung aus.',
        'unread' => 'neu',
        'states' => [
            'waiting' => 'Wartet auf eine Person',
            'operator' => 'Beantwortet von :name',
            'closed' => 'Geschlossen',
        ],
        'operator' => 'Mitarbeiter',
        'contact' => 'Kontakt',
        'page' => 'Seite',
        'language' => 'Sprache',
        'take' => 'Übernehmen',
        'close' => 'Schließen',
        'close_confirm' => 'Diese Unterhaltung schließen?',
        'block' => 'Sperren',
        'block_confirm' => 'Diesen Besucher sperren? Seine neuen Nachrichten in dieser Unterhaltung werden abgelehnt.',
        'reply' => 'Ihre Antwort',
        'send' => 'Senden',
        'sending' => 'Wird gesendet…',
        'failed' => 'Etwas ist schiefgelaufen. Bitte versuchen Sie es erneut.',
        'seen' => 'Gelesen',
        'read_only' => 'Sie dürfen Unterhaltungen lesen, aber nicht beantworten.',
        'alerts' => 'Ton und Benachrichtigungen einschalten',
        'alerts_on' => 'Ton und Benachrichtigungen sind eingeschaltet',
        'alert_title' => 'Neue Chat-Unterhaltung',
        'alert_body' => 'Ein Besucher wartet auf eine Antwort.',
    ],

    'replies' => [
        'forbidden' => 'Sie dürfen den Chat dieser Website nicht beantworten, daher hat der Besucher diese Antwort nicht erhalten.',
        'closed' => 'Diese Unterhaltung ist geschlossen, daher hat der Besucher diese Antwort nicht erhalten.',
    ],
];
