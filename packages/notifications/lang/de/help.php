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
        'notifications' => 'Nachrichten an Telegram, Slack und WhatsApp, wenn auf der Website etwas passiert.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Wohin Nachrichten gehen – ein Telegram-Bot, ein Slack-Kanal oder eine WhatsApp-Nummer, mit Token und Empfängern.',
            'about' => 'Ein Kanal ist ein Messenger-Konto dieser Website und die Chats, Kanäle oder Nummern, an die es schreibt. Das Token wird verschlüsselt gespeichert und nie wieder angezeigt. Ein Kanal sendet nichts von selbst; welche Ereignisse zu ihm gehen, entscheidet eine Regel.',
            'steps' => [
                'Klicken Sie auf „Kanal hinzufügen“, wählen Sie den Messenger und fügen Sie das Token ein, das Sie dort erhalten haben.',
                'Tragen Sie die Empfänger ein, einen pro Zeile, und speichern Sie.',
                'Öffnen Sie den Kanal und klicken Sie auf „Testnachricht senden“, um zu sehen, ob sie ankommt.',
            ],
            'empty' => 'Kanäle erscheinen hier, sobald Sie einen Telegram-Bot, einen Slack-Kanal oder eine WhatsApp-Nummer hinzufügen.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Welche Ereignisse an welche Kanäle gesendet werden – neue Formulareinträge, Bestellungen, Monitoring-Vorfälle, fehlgeschlagene Austausche.',
            'about' => 'Eine Regel wartet auf die gewählten Ereignisse und sendet jedes an ihre Kanäle, mit einem Link zum Eintrag. Sie handelt mit den Rechten ihres Autors; ein Ereignis eines Moduls, das der Autor nicht sehen darf, wird nicht gesendet. Jeder Versand ist eine Zeile im Integrationsprotokoll, wo man auch den Grund eines Fehlers liest.',
            'steps' => [
                'Fügen Sie zuerst einen Kanal hinzu und klicken Sie dann auf „Regel hinzufügen“.',
                'Wählen Sie die Ereignisse und die Kanäle und speichern Sie.',
                'Lassen Sie den Nachrichtentext leer, um alle Werte des Ereignisses zu senden, oder schreiben Sie Ihren eigenen mit Werten wie {fields.email}.',
            ],
            'empty' => 'Regeln erscheinen hier, sobald Sie festlegen, welche Ereignisse an welche Kanäle gehen.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
    ],
];
