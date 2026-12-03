<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Jeder Austausch, bei dem 1C seinen Katalog an die Website gesendet hat: was kam, was aktualisiert wurde, was scheiterte.',
            'about' => '1C sendet Bereiche, Produkte, Preise und Lagerbestände über den CommerceML-Austausch, und sie landen im Katalog. Produkte werden über ihre 1C-Kennung zugeordnet, sodass der nächste Austausch sie aktualisiert, statt Kopien anzulegen. Das Löschen eines Laufs ändert sonst nichts auf der Website.',
            'steps' => [
                'Öffnen Sie „Module“, klicken Sie bei 1C auf „Einstellungen“ und legen Sie „Login“ und „Passwort“ des Austauschs fest.',
                'Geben Sie in 1C die dort angezeigte Austauschadresse mit demselben Login und Passwort an und starten Sie den Katalogexport.',
                'Öffnen Sie einen Lauf, um alle seine Zahlen und die ersten Zeilen der Fehler zu sehen.',
            ],
            'empty' => 'Läufe erscheinen hier, wenn 1C seinen Katalog an die Website sendet. Richten Sie zuerst den Austausch in 1C ein.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
