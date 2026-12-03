<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Wie jedes Formular an Bitrix24 geht: als Lead oder als Deal, und welches Feld wohin.',
            'about' => 'Sobald in den Einstellungen des Moduls ein Webhook eingetragen ist, geht jedes Formular als Lead an Bitrix24, die Felder nach ihrem Typ zugeordnet. Eine Zeile hier ändert das für ein Formular: als Deal mit Kontakt senden, die Felder selbst zuordnen oder das Formular aus Bitrix24 heraushalten. Jede Übertragung ist eine Zeile im Austauschprotokoll.',
            'steps' => [
                'Öffnen Sie „Module“, klicken Sie bei Bitrix24 auf „Einstellungen“, fügen Sie den Webhook unter „Eingehender Webhook“ ein und klicken Sie auf „Verbindung prüfen“.',
                'Klicken Sie auf „Eintrag hinzufügen“ und wählen Sie das „Formular“.',
                'Wählen Sie „Senden als“ und tragen Sie, falls die Standardzuordnung nicht passt, unter „Felder“ Zeilen wie phone = PHONE ein.',
                'Senden Sie das Formular auf der Website ab und suchen Sie seine Zeile im „Austauschprotokoll“.',
            ],
            'empty' => 'Ohne Zeile hier geht jedes Formular als Lead an Bitrix24, sobald der Webhook eingetragen ist. Fügen Sie eine Zeile hinzu, um ein Formular anders zu senden.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
