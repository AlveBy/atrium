<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'Eine Liste von Marken mit Logo, Farbe und Website, die bei den Produkten des Katalogs ausgewählt werden.',
            'about' => 'Marken haben keine eigenen Seiten auf der Website. Ein Produkt des Katalogs verweist im Feld „Marke“ auf eine Marke, und die Produktliste zeigt die Marke in einer Spalte. Legen Sie die Marke hier einmal an, und jedes Produkt wählt sie aus der Liste.',
            'steps' => [
                'Fügen Sie eine Marke hinzu: Name, Logo und Website.',
                'Öffnen Sie ein Produkt im Katalog und wählen Sie die Marke im Feld „Marke“.',
            ],
            'empty' => 'Hier erscheinen die Marken, die Sie hinzufügen, bereit zur Auswahl bei einem Produkt.',
            'related' => ['catalog_products'],
        ],
    ],
];
