<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Strony',
    'create' => 'Dodaj stronę',
    'root' => 'Najwyższy poziom',
    'actions' => [
        'subpage' => 'Podstrona',
        'show' => 'Pokaż',
        'hide' => 'Ukryj',
        'shown' => 'Pokazano na stronie :count podstronę.|Pokazano na stronie :count podstrony.|Pokazano na stronie :count podstron.',
        'hidden' => 'Ukryto :count podstronę.|Ukryto :count podstrony.|Ukryto :count podstron.',
    ],
    'fields' => [
        'name' => 'Nazwa',
        'code' => 'Adres',
        'parent' => 'Strona nadrzędna',
        'template' => 'Szablon',
        'content' => 'Tekst',
        'layout' => 'Sekcje i bloki',
        'updated_at' => 'Zmieniona',
        'preview' => 'W wyszukiwarce i po udostępnieniu',
        'old_addresses' => 'Stare adresy',
        'menu_places' => 'Miejsce w menu',
    ],
    'tabs' => [
        'menus' => 'Menu',
    ],
    'hints' => [
        'code' => 'Ostatnia część adresu strony. Strony w obrębie jednej strony nadrzędnej muszą mieć różne adresy.',
        'layout' => 'Strona z sekcjami jest wyświetlana z nich, a nie z tekstu. Usuń wszystkie sekcje, aby znów wyświetlać tekst. Szablon strony docelowej ma własny nagłówek: wybierz dla niego szablon strony „Pełna szerokość, bez nagłówka”.',
        'old_addresses' => 'Z tych adresów odwiedzający i wyszukiwarki trafiają na tę stronę. Gdy opublikowana strona dostaje nowy adres, stary dopisuje się tutaj sam.',
        'menu_places' => 'Gdzie odwiedzający znajdą link do tej strony. Zapisywane razem ze stroną.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Wpisz stary adres, na przykład /stara-strona.',
            'status' => 'Wybierz rodzaj przekierowania: 301, 302, 307 lub 308.',
            'home' => 'Strony głównej nie można przekierować z tego miejsca.',
            'own' => ':source to adres tej strony.',
            'page' => 'Pod adresem :source otwiera się inna strona.',
            'taken' => ':source już przekierowuje na :target. Zmień to w SEO → Przekierowania.',
            'loop' => 'Przekierowanie zapętliłoby się: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Strona',
        'children' => 'Strona z listą podstron',
        'landing' => 'Pełna szerokość, bez nagłówka',
    ],
    'errors' => [
        'code_taken' => 'Inna strona w obrębie tej samej strony nadrzędnej ma już ten adres.',
    ],
];
