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
        'faq' => 'Pytania i odpowiedzi dla odwiedzających, pogrupowane tematycznie, ze stroną FAQ w witrynie.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Tematy, według których grupowane są pytania, na przykład Dostawa lub Płatność. Każdy ma własną stronę.',
            'about' => 'Kategoria zawiera pytania i ma w witrynie własną stronę, pod adresem swojego kodu. Strona FAQ wyświetla każdą aktywną kategorię z jej pytaniami, w kolejności ustawionej w „Sortowanie”.',
            'steps' => [
                'Dodaj kategorię z nazwą, na przykład Dostawa.',
                'Ustaw kolejność, w jakiej wyświetlane są kategorie.',
                'Otwórz „Pytania FAQ” i dodaj pytania tej kategorii.',
            ],
            'empty' => 'Tutaj pojawią się dodane kategorie. Każde pytanie należy do jednej z nich, więc zacznij od kategorii.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Pytania i odpowiedzi, każde w jednej kategorii, pokazywane na stronach FAQ witryny.',
            'about' => 'Pytanie jest widoczne w witrynie, gdy ono i jego kategoria są aktywne, a w danym języku, gdy zarówno pytanie, jak i odpowiedź są w nim napisane. Widok „Kanban” ma kolumnę dla każdej kategorii: przeciągnij kartę, aby przenieść pytanie.',
            'steps' => [
                'Najpierw utwórz kategorię, jeśli jeszcze żadnej nie ma.',
                'Dodaj pytanie: pytanie, odpowiedź i jego kategorię.',
                'Ustaw kolejność pytań w obrębie kategorii.',
            ],
            'empty' => 'Pytania pojawią się tutaj po dodaniu. Każde wymaga kategorii, więc najpierw utwórz kategorię.',
            'related' => ['faq_categories'],
        ],
    ],
];
