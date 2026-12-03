<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Benachrichtigungen',

    'modules' => [
        'channels' => 'Kanäle',
        'rules' => 'Regeln',
    ],
    'create' => [
        'channel' => 'Kanal hinzufügen',
        'rule' => 'Regel hinzufügen',
    ],
    'actions' => [
        'test' => 'Testnachricht senden',
    ],

    'fields' => [
        'name' => 'Name',
        'driver' => 'Messenger',
        'token' => 'Token',
        'recipient' => 'Empfänger',
        'sender' => 'Absender (WhatsApp)',
        'template' => 'Vorlage (WhatsApp)',
        'events' => 'Ereignisse',
        'channels' => 'Kanäle',
        'template_text' => 'Nachrichtentext',
    ],
    'hints' => [
        'token' => 'Telegram: der Bot-Token von @BotFather. Slack: die Adresse des eingehenden Webhooks oder ein Bot-Token (xoxb-…), wenn unten Kanäle angegeben sind. WhatsApp: der Zugriffstoken der Cloud API. Wird verschlüsselt gespeichert und nicht mehr angezeigt; leer lassen, um den gespeicherten zu behalten.',
        'recipient' => 'Einer pro Zeile. Telegram: Chat-IDs (der Bot muss in der Gruppe sein). Slack mit Bot-Token: Kanal-IDs. WhatsApp: Telefonnummern mit Landesvorwahl.',
        'sender' => 'Nur WhatsApp: die ID der Geschäftsrufnummer in Meta.',
        'template' => 'Nur WhatsApp: eine genehmigte Vorlage mit einem Parameter {{1}} und ihre Sprache: atrium_alert:de.',
        'template_text' => 'Leer: alle Werte des Ereignisses, einer pro Zeile. Sonst Ihr Text, in dem {fields.email} oder {page_url} durch den Wert des Ereignisses ersetzt wird.',
    ],

    'errors' => [
        'driver' => 'Dieser Messenger ist nicht installiert.',
        'token' => 'Geben Sie den Token ein.',
        'recipient' => 'Geben Sie mindestens einen Empfänger an.',
        'telegram_token' => 'Ein Telegram-Bot-Token sieht so aus: 123456789:AAE….',
        'slack_webhook' => 'Ohne Kanäle geben Sie die Adresse eines eingehenden Slack-Webhooks ein (https://hooks.slack.com/…).',
        'slack_token' => 'Wenn Kanäle angegeben sind, geben Sie einen Slack-Bot-Token ein (xoxb-…).',
        'whatsapp_sender' => 'Geben Sie die ID der Geschäftsrufnummer ein: nur Ziffern.',
        'whatsapp_recipient' => 'Geben Sie Nummern mit Landesvorwahl ein, nur Ziffern: +375291234567.',
        'whatsapp_template' => 'Geben Sie den Vorlagennamen in Kleinbuchstaben, Ziffern und _ ein, danach nach einem Doppelpunkt die Sprache, wenn sie nicht en_US ist.',
        'events' => 'Unbekannte Ereignisse: :events.',
        'channels' => 'Wählen Sie Kanäle dieser Website.',
    ],

    'message' => [
        'open' => 'Im Admin-Bereich öffnen',
        'yes' => 'ja',
        'no' => 'nein',
    ],

    'test' => [
        'title' => 'Testnachricht',
        'line' => 'Der Kanal ist eingerichtet: :site schreibt künftig hierher.',
        'sent' => 'Die Testnachricht wurde gesendet.',
        'failed' => 'Die Testnachricht wurde nicht gesendet: :error',
    ],
];
