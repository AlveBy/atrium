<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Jak każdy formularz trafia do Bitrix24: jako lead lub jako deal i które pole gdzie.',
            'about' => 'Gdy w ustawieniach modułu jest ustawiony webhook, każdy formularz trafia do Bitrix24 jako lead, a jego pola są rozmieszczane według typu. Wiersz tutaj zmienia to dla jednego formularza: wysyła go jako deal z kontaktem, pozwala samodzielnie rozmieścić pola albo nie wysyłać go do Bitrix24. Każda wysyłka to wiersz w dzienniku wymiany.',
            'steps' => [
                'Otwórz „Moduły”, naciśnij „Ustawienia” przy Bitrix24, wklej „Webhook przychodzący” i naciśnij „Sprawdź połączenie”.',
                'Naciśnij „Dodaj element” i wybierz „Formularz”.',
                'Wybierz „Wyślij jako” i, jeśli ustawienia domyślne nie pasują, wpisz w „Pola” wiersze takie jak phone = PHONE.',
                'Wyślij formularz na stronie i znajdź jego wiersz w „Dzienniku wymiany”.',
            ],
            'empty' => 'Bez wierszy tutaj każdy formularz trafia do Bitrix24 jako lead, gdy tylko webhook jest ustawiony. Dodaj wiersz, aby wysyłać formularz inaczej.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
