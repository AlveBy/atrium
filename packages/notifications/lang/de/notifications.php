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
        'connect' => 'Antworten verbinden',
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
        'reply_secret' => 'Signing Secret (Slack-Antworten)',
    ],
    'hints' => [
        'token' => 'Telegram: der Bot-Token von @BotFather. Slack: die Adresse des eingehenden Webhooks oder ein Bot-Token (xoxb-…), wenn unten Kanäle angegeben sind. WhatsApp: der Zugriffstoken der Cloud API. Wird verschlüsselt gespeichert und nicht mehr angezeigt; leer lassen, um den gespeicherten zu behalten.',
        'recipient' => 'Einer pro Zeile. Telegram: Chat-IDs (der Bot muss in der Gruppe sein). Slack mit Bot-Token: Kanal-IDs. WhatsApp: Telefonnummern mit Landesvorwahl.',
        'sender' => 'Nur WhatsApp: die ID der Geschäftsrufnummer in Meta.',
        'template' => 'Nur WhatsApp: eine genehmigte Vorlage mit einem Parameter {{1}} und ihre Sprache: atrium_alert:de.',
        'template_text' => 'Leer: alle Werte des Ereignisses, einer pro Zeile. Sonst Ihr Text, in dem {fields.email} oder {page_url} durch den Wert des Ereignisses ersetzt wird.',
        'reply_secret' => 'Nur Slack, für Antworten: das Signing Secret aus Basic Information Ihrer Slack-App. Telegram braucht hier nichts: „Antworten verbinden“ richtet es ein. Wird verschlüsselt gespeichert; leer lassen, um den gespeicherten zu behalten.',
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

    'replies' => [
        'none' => 'Dieser Messenger sendet keine Antworten zurück.',
        'failed' => 'Antworten sind nicht verbunden: :error',
        'telegram_connected' => 'Antworten sind verbunden: Antworten Sie in Telegram auf die Nachrichten des Bots, und sie kommen hierher zurück.',
        'slack_webhook' => 'Für Antworten sind ein Bot-Token und Kanäle nötig, kein eingehender Webhook.',
        'slack_secret' => 'Tragen Sie zuerst das Signing Secret Ihrer Slack-App ein und speichern Sie den Kanal.',
        'slack_connect' => 'Öffnen Sie in Ihrer Slack-App Event Subscriptions, schalten Sie sie ein, tragen Sie :url als Request URL ein und abonnieren Sie den Bot für message.channels, message.groups und message.im.',
        'linked' => 'Im Admin-Bereich mit :name verknüpft. Ihre Antworten auf die Nachrichten des Bots gelten jetzt als dessen Antworten.',
        'bad_code' => 'Dieser Code ist falsch oder zu alt. Holen Sie sich im Admin-Bereich einen neuen unter Benachrichtigungen → Meine Messenger.',
        'link_first' => 'Verknüpfen Sie zuerst Ihr Konto: Holen Sie im Admin-Bereich unter Benachrichtigungen → Meine Messenger einen Code und senden Sie /link CODE hierher.',
    ],

    'permissions' => [
        'reply' => 'Aus einem Messenger antworten',
    ],

    'messengers' => [
        'title' => 'Meine Messenger',
        'hint' => 'Verknüpfen Sie Ihr Telegram- oder Slack-Konto, und was Sie dort dem Bot antworten, gilt als Ihre Antwort: Eine Antwort auf eine Chat-Nachricht erreicht den Besucher.',
        'linked_title' => 'Verknüpfte Konten',
        'none' => 'Noch kein Messenger verknüpft.',
        'who' => 'Benutzer :id',
        'unlink' => 'Trennen',
        'link_title' => 'Konto verknüpfen',
        'step_code' => 'Klicken Sie auf „Code anfordern“. Der Code gilt einmal und einige Minuten lang.',
        'step_telegram' => 'Telegram: Senden Sie die Zeile mit dem Code an den Bot der Website, in einem privaten Chat oder in der Gruppe, in die er schreibt.',
        'step_slack' => 'Slack: Senden Sie dieselbe Zeile als Direktnachricht an die App der Website.',
        'code_label' => 'Senden Sie diese Zeile innerhalb von :minutes Minuten an den Bot:',
        'get_code' => 'Code anfordern',
    ],
];
