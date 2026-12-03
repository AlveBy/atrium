<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'Die eigenen Seiten der Website, etwa Über uns, Kontakt oder Lieferung, in einem Baum, der ihre Adressen bildet.',
            'about' => 'Eine Seite öffnet unter ihrer eigenen Adresse nach denen ihrer übergeordneten Seiten: team unter about öffnet unter /about/team. Jede Website hat ihren eigenen Baum. Eine Seite ist ein einzelner Text oder wird im Seiteneditor aus Abschnitten und Blöcken aufgebaut.',
            'steps' => [
                'Fügen Sie eine Seite hinzu: einen Namen, eine Adresse und eine Vorlage, und schreiben Sie dann den Text.',
                'Klicken Sie bei einer Seite auf „Unterseite“, um darunter eine hinzuzufügen.',
                'Für eine Seite aus Blöcken speichern Sie sie und klicken auf „Seiteneditor öffnen“.',
                'Mit „Anzeigen“ und „Ausblenden“ über den markierten Seiten stellen Sie sie auf die Website oder nehmen sie herunter.',
            ],
            'empty' => 'Hier erscheinen die Seiten, die Sie hinzufügen. Beginnen Sie mit den obersten und fügen Sie dann ihre Unterseiten hinzu.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
