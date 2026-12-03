<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Aufgaben für die Menschen, die im Admin-Bereich arbeiten: Projekte, ein Board und die Listen, die eine Aufgabe beschreiben.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Projekte enthalten Aufgaben; jedes hat einen Schlüssel, der seine Aufgaben nummeriert (SHOP-1, SHOP-2).',
            'about' => 'Ein Projekt bündelt die Aufgaben eines Arbeitspakets. Es hat einen Leiter und Mitglieder: Sind Mitglieder eingetragen, können seine Aufgaben nur ihnen zugewiesen werden. Ein archiviertes Projekt nimmt keine neuen Aufgaben an, seine alten bleiben erhalten.',
            'steps' => [
                'Legen Sie ein Projekt an und geben Sie ihm einen kurzen Schlüssel aus Großbuchstaben, etwa SHOP.',
                'Wählen Sie den Leiter und, falls nur einige Administratoren daran arbeiten, die Mitglieder.',
                'Öffnen Sie „Aufgaben“ und fügen Sie die erste Aufgabe des Projekts hinzu.',
            ],
            'empty' => 'Hier erscheinen die Projekte, die Sie anlegen. Jede Aufgabe gehört zu einem, beginnen Sie also mit einem Projekt.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'Die eigentliche Arbeit: wer was bis wann erledigt und wo sie steht. Auch als Board zu sehen.',
            'about' => 'Eine Aufgabe gehört zu einem Projekt und hat einen Typ, einen Status, eine Priorität und eine zuständige Person. Ihr Reiter „Kommentare und Verlauf“ bewahrt, was gesagt wurde, und jede Änderung von Status, Zuständigkeit und Priorität. Die Schaltfläche „Meine Aufgaben“ zeigt, was Ihnen zugewiesen und nicht erledigt ist.',
            'steps' => [
                'Legen Sie zuerst ein Projekt an, falls es noch keines gibt.',
                'Fügen Sie eine Aufgabe hinzu: einen Titel, das Projekt und wer sie erledigt.',
                'Bewegen Sie sie im Laufe der Arbeit durch die Status, im Formular oder auf dem Board.',
            ],
            'empty' => 'Aufgaben erscheinen hier, sobald sie hinzugefügt wurden. Jede braucht ein Projekt, legen Sie also zuerst eines an.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Die Stufen, die eine Aufgabe durchläuft, etwa „Zu erledigen“, „In Arbeit“ und „Erledigt“. Genutzt von Aufgaben und Board.',
            'about' => 'Jede Aufgabe hat genau einen Status, und das Board hat eine Spalte pro Status. Ein Status gehört zu einer Kategorie (zu erledigen, in Arbeit, erledigt): Ein Status der Kategorie „Erledigt“ schließt die Aufgabe, wie auch immer er heißt. Der mit „Standard“ markierte Status ist der, den eine neue Aufgabe erhält.',
            'steps' => [
                'Behalten Sie die vier mitgelieferten Status oder benennen Sie sie in die Worte Ihres Teams um.',
                'Fügen Sie die Stufen hinzu, die Sie brauchen, in der Reihenfolge der Arbeit, und wählen Sie jeweils die Kategorie.',
                'Markieren Sie den Status, mit dem neue Aufgaben beginnen, als „Standard“.',
            ],
            'empty' => 'Hier erscheinen die Stufen einer Aufgabe. Aufgaben und Board brauchen mindestens einen Status.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Arten von Aufgaben, etwa „Aufgabe“, „Fehler“, „Story“, „Epic“ und „Unteraufgabe“. Bei jeder Aufgabe gewählt.',
            'about' => 'Ein Typ sagt, um welche Art von Arbeit es sich handelt. Ein Typ mit „Ohne übergeordnete Aufgabe“ (das Epic) steht ganz oben; einer mit „Übergeordnete Aufgabe nötig“ (die Unteraufgabe) gehört immer zu einer anderen Aufgabe. Der mit „Standard“ markierte Typ ist der, den eine neue Aufgabe erhält.',
            'steps' => [
                'Behalten Sie die mitgelieferten Typen oder benennen Sie sie um.',
                'Fügen Sie eigene Arten von Arbeit hinzu, falls die mitgelieferten nicht reichen.',
                'Markieren Sie den häufigsten als „Standard“.',
            ],
            'empty' => 'Hier erscheinen die Arten von Aufgaben. Jede Aufgabe hat einen Typ, behalten Sie also mindestens einen.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Wie dringend eine Aufgabe ist, von „Niedrigste“ bis „Höchste“, jede mit eigenem Pfeil.',
            'about' => 'Die Priorität hilft dem Team zu entscheiden, was zuerst zu tun ist. Jede hat ein Symbol vor ihrem Namen, sodass sie nie allein an der Farbe erkannt werden muss. Die mit „Standard“ markierte Priorität ist die, die eine neue Aufgabe erhält.',
            'steps' => [
                'Behalten Sie die fünf mitgelieferten Prioritäten oder benennen Sie sie um.',
                'Ordnen Sie sie von der am wenigsten dringenden bis zur dringendsten.',
                'Markieren Sie die übliche als „Standard“.',
            ],
            'empty' => 'Hier erscheinen die Prioritäten. Jede Aufgabe hat eine, behalten Sie also mindestens eine.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Warum eine Aufgabe geschlossen wurde: erledigt, wird nicht umgesetzt, Duplikat, nicht reproduzierbar.',
            'about' => 'Ein Status sagt, wo eine Aufgabe steht; eine Lösung sagt, wie sie endete. Sie wird beim Schließen einer Aufgabe von Hand gewählt, sodass die Liste der geschlossenen Aufgaben fertige Arbeit von aufgegebener unterscheiden kann.',
            'steps' => [
                'Behalten Sie die mitgelieferten Lösungen oder benennen Sie sie um.',
                'Fügen Sie die Abschlüsse hinzu, die Ihr Team verwendet.',
            ],
            'empty' => 'Hier erscheinen die Arten, wie eine Aufgabe enden kann.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Alle Kommentare zu allen Aufgaben in einer schreibgeschützten Liste.',
            'about' => 'Kommentare werden in einer Aufgabe auf ihrem Reiter „Kommentare und Verlauf“ geschrieben und lassen sich danach nicht mehr ändern. Diese Liste sammelt sie über alle Aufgaben hinweg, damit Sie finden, was gesagt wurde.',
            'steps' => [
                'Öffnen Sie eine Aufgabe, schreiben Sie in „Neuer Kommentar“ und speichern Sie die Aufgabe.',
                'Kommen Sie hierher zurück, um die Kommentare aller Aufgaben zu durchsuchen.',
            ],
            'empty' => 'Hier erscheinen Kommentare, die zu Aufgaben geschrieben wurden.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
