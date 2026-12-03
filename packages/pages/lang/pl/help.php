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
            'summary' => 'Własne strony witryny, takie jak O nas, Kontakt czy Dostawa, w drzewie, które tworzy ich adresy.',
            'about' => 'Strona otwiera się pod własnym adresem po adresach stron nadrzędnych: team pod about otwiera się pod /about/team. Każda witryna ma własne drzewo. Strona to jeden tekst albo jest zbudowana z sekcji i bloków w edytorze strony.',
            'steps' => [
                'Dodaj stronę: nazwę, adres i szablon, a potem napisz tekst.',
                'Naciśnij „Podstrona” przy stronie, aby dodać stronę pod nią.',
                'Dla strony złożonej z bloków zapisz ją i naciśnij „Otwórz edytor strony”.',
                'Użyj „Pokaż” i „Ukryj” na zaznaczonych stronach, aby opublikować je w witrynie lub z niej zdjąć.',
            ],
            'empty' => 'Tutaj pojawią się dodane strony. Zacznij od stron najwyższego poziomu, a potem dodaj ich podstrony.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
