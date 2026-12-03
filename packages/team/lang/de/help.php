<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'Die Menschen der Organisation, in Abteilungen gruppiert, jeder mit einer Seite auf der Website.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Die Menschen der Organisation: Foto, Position, Lebenslauf und Kontakte, jeder mit einer Seite auf der Website.',
            'about' => 'Eine Person gehört zu einer Abteilung, und ihr Code bildet die Adresse ihrer Seite. Die Team-Seite der Website listet die aktiven Personen unter ihren Abteilungen auf, in der Reihenfolge der „Sortierung“. Namen, Positionen und Texte werden in jeder Inhaltssprache geschrieben.',
            'steps' => [
                'Fügen Sie zuerst die Abteilungen hinzu, wenn die Personen gruppiert werden.',
                'Klicken Sie auf „Person hinzufügen“ und füllen Sie Name, Position und Abteilung aus.',
                'Laden Sie ein Foto hoch, schreiben Sie die Kurzbeschreibung und den Lebenslauf und fügen Sie eine E-Mail-Adresse oder Telefonnummer hinzu.',
                'Stellen Sie die „Sortierung“ ein, um die Personen innerhalb ihrer Abteilung zu ordnen.',
            ],
            'empty' => 'Personen, die Sie hinzufügen, erscheinen hier und auf der Team-Seite der Website. Wenn Sie sie gruppieren, beginnen Sie mit den Abteilungen.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Abteilungen, die die Personen des Teams auf der Website gruppieren, in der von Ihnen festgelegten Reihenfolge.',
            'about' => 'Auf der Team-Seite der Website werden die Personen unter dem Namen ihrer Abteilung aufgeführt, und die Abteilungen folgen der Reihenfolge der „Sortierung“. Personen ohne Abteilung kommen zuletzt.',
            'steps' => [
                'Klicken Sie auf „Abteilung hinzufügen“ und geben Sie ihr einen Namen.',
                'Stellen Sie die „Sortierung“ ein, um sie unter den anderen einzuordnen: Je kleiner die Zahl, desto weiter oben steht sie.',
                'Öffnen Sie „Team“ und wählen Sie die Abteilung jeder Person.',
            ],
            'empty' => 'Hier erscheinen die Abteilungen, die Sie hinzufügen. Ohne sie ist das Team eine einzige Liste.',
            'related' => ['team_members'],
        ],
    ],
];
