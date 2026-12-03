<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Każda wymiana z 1C, Bitrix24 i innymi systemami: co zostało zrobione, jak się skończyło i dlaczego się nie udało.',
            'about' => 'Każda próba konektora to jeden wiersz. Nieudane wywołanie jest ponawiane, łącznie pięć prób, a gdy ostatnia się nie powiedzie, administratorzy dostają wiadomość e-mail. Wiersze starsze niż liczba dni ustawiona w ustawieniach modułu są usuwane co noc.',
            'steps' => [
                'Filtruj według „Integracja”, aby zobaczyć jeden konektor, lub według „Wynik”, aby znaleźć niepowodzenia.',
                'Otwórz wiersz, aby przeczytać całą wiadomość i błąd.',
                'Ustaw „Adresy e-mail alertów” i czas przechowywania dziennika w ustawieniach „Integracje”, w sekcji „Moduły”.',
            ],
            'empty' => 'Wiersze pojawiają się tutaj, gdy konektor, taki jak Bitrix24 lub 1C, wymienia dane z innym systemem.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
