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
            'summary' => 'Lista marek z logo, kolorem i stroną internetową, wybieranych w produktach katalogu.',
            'about' => 'Marki nie mają własnych stron w witrynie. Produkt katalogu wskazuje jedną z nich w polu „Marka”, a lista produktów pokazuje markę w kolumnie. Wpisz markę raz tutaj, a każdy produkt wybierze ją z listy.',
            'steps' => [
                'Dodaj markę: jej nazwę, logo i stronę internetową.',
                'Otwórz produkt w katalogu i wybierz markę w polu „Marka”.',
            ],
            'empty' => 'Tutaj pojawią się dodane marki, gotowe do wybrania w produkcie.',
            'related' => ['catalog_products'],
        ],
    ],
];
