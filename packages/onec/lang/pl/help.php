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
            'summary' => 'Każda wymiana, w której 1C wysłał swój katalog do witryny: co przyszło, co zaktualizowano, co się nie udało.',
            'about' => '1C wysyła sekcje, produkty, ceny i stany magazynowe przez wymianę CommerceML, a one trafiają do katalogu. Produkty są dopasowywane po identyfikatorze 1C, więc kolejna wymiana je aktualizuje zamiast dodawać kopie. Usunięcie przebiegu nie zmienia niczego innego w witrynie.',
            'steps' => [
                'Otwórz „Moduły”, naciśnij „Ustawienia” przy 1C i ustaw „Login” i „Hasło” wymiany.',
                'W 1C podaj pokazany tam adres wymiany z tym samym loginem i hasłem i uruchom eksport katalogu.',
                'Otwórz przebieg, aby zobaczyć wszystkie jego liczby i pierwsze wiersze błędów.',
            ],
            'empty' => 'Przebiegi pojawiają się tutaj, gdy 1C wyśle swój katalog do witryny. Najpierw skonfiguruj wymianę w 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
