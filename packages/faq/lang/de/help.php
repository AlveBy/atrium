<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Fragen und Antworten für Besucher, nach Themen gruppiert, mit einer FAQ-Seite auf der Website.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Die Themen, nach denen die Fragen gruppiert sind, etwa Lieferung oder Zahlung. Jedes hat eine eigene Seite.',
            'about' => 'Eine Kategorie enthält Fragen und hat eine eigene Seite auf der Website, unter der Adresse ihres Codes. Die FAQ-Seite listet jede aktive Kategorie mit ihren Fragen auf, in der Reihenfolge der „Sortierung“.',
            'steps' => [
                'Fügen Sie eine Kategorie mit einem Namen hinzu, etwa Lieferung.',
                'Legen Sie die Reihenfolge fest, in der die Kategorien aufgelistet werden.',
                'Öffnen Sie „FAQ-Fragen“ und fügen Sie die Fragen dieser Kategorie hinzu.',
            ],
            'empty' => 'Hier erscheinen die Kategorien, die Sie hinzufügen. Jede Frage gehört zu einer, beginnen Sie also mit einer Kategorie.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Die Fragen und ihre Antworten, jede in einer Kategorie, gezeigt auf den FAQ-Seiten der Website.',
            'about' => 'Eine Frage erscheint auf der Website, wenn sie und ihre Kategorie aktiv sind, und in einer Sprache, sobald Frage und Antwort in dieser Sprache geschrieben sind. Die Ansicht „Kanban“ zeigt eine Spalte pro Kategorie: Ziehen Sie eine Karte, um die Frage zu verschieben.',
            'steps' => [
                'Legen Sie zuerst eine Kategorie an, falls es noch keine gibt.',
                'Fügen Sie eine Frage hinzu: die Frage, die Antwort und ihre Kategorie.',
                'Legen Sie die Reihenfolge der Fragen innerhalb einer Kategorie fest.',
            ],
            'empty' => 'Fragen erscheinen hier, sobald sie hinzugefügt wurden. Jede braucht eine Kategorie, legen Sie also zuerst eine an.',
            'related' => ['faq_categories'],
        ],
    ],
];
