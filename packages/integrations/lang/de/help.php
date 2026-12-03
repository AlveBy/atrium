<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Jeder Austausch mit 1C, Bitrix24 und anderen Systemen: was getan wurde, wie es endete und warum es scheiterte.',
            'about' => 'Jeder Versuch eines Konnektors ist eine Zeile. Ein fehlgeschlagener Aufruf wird erneut versucht, insgesamt fünfmal, und scheitert auch der letzte Versuch, erhalten die Administratoren eine E-Mail. Zeilen, die älter sind als die in den Einstellungen des Moduls festgelegten Tage, werden jede Nacht gelöscht.',
            'steps' => [
                'Filtern Sie nach „Integration“, um einen Konnektor zu sehen, oder nach „Ergebnis“, um die Fehlschläge zu finden.',
                'Öffnen Sie eine Zeile, um die ganze Meldung und den Fehler zu lesen.',
                'Legen Sie die „Benachrichtigungs-E-Mails“ und die Aufbewahrungsdauer des Protokolls in den Einstellungen von „Integrationen“ unter „Module“ fest.',
            ],
            'empty' => 'Zeilen erscheinen hier, wenn ein Konnektor wie Bitrix24 oder 1C Daten mit einem anderen System austauscht.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
