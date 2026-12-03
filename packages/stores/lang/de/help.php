<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Ihre Geschäfte und Büros: Adresse, Telefonnummern, E-Mail und ein Punkt auf der Karte.',
            'about' => 'Jede Filiale hat eine eigene Seite auf der Website, mit Adresse, Telefonnummern und Karte. Ist der Katalog installiert, nennt ein Produkt in seinem Feld „Erhältlich in“ die Filialen, in denen es gekauft werden kann.',
            'steps' => [
                'Fügen Sie eine Filiale hinzu: Name, Adresse und Telefonnummern.',
                'Markieren Sie den Ort im Feld „Auf der Karte“.',
                'Öffnen Sie ein Produkt im Katalog und wählen Sie diese Filiale unter „Erhältlich in“.',
            ],
            'empty' => 'Hier erscheinen die Filialen, die Sie hinzufügen, jede mit einer eigenen Seite auf der Website.',
            'related' => ['catalog_products'],
        ],
    ],
];
