<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Tekst',
        'picture' => 'Obraz',
        'gallery' => 'Galeria',
        'button' => 'Przycisk',
        'map' => 'Mapa',
        'list' => 'Lista',
        'card' => 'Karta',
        'filter' => 'Filtr',
    ],
    'fields' => [
        'html' => 'Tekst',
        'image' => 'Obraz',
        'alt' => 'Opis dla czytników ekranu',
        'caption' => 'Podpis',
        'link' => 'Odnośnik',
        'images' => 'Obrazy',
        'label' => 'Tekst przycisku',
        'style' => 'Wygląd',
        'new_tab' => 'Otwieraj w nowej karcie',
        'point' => 'Miejsce (szerokość, długość geograficzna)',
        'zoom' => 'Powiększenie',
        'address' => 'Adres',
    ],
    'styles' => [
        'primary' => 'Wypełniony',
        'secondary' => 'Z obramowaniem',
    ],
    'image' => 'Obraz :number',
    'map' => [
        'invalid_point' => 'Podaj miejsce jako szerokość i długość geograficzną, na przykład 48.8584, 2.2945.',
        'open' => 'Otwórz mapę',
        'title' => 'Mapa',
    ],
    'data' => [
        'source' => 'Moduł',
        'record' => 'Rekord',
        'per_page' => 'Rekordów na stronie',
        'pages' => 'Dziel na strony',
        'filtered' => 'Uwzględniaj blok filtra na tej stronie',
        'sort' => 'Sortuj według',
        'module_order' => 'Kolejność z modułu',
        'title' => 'Tytuł',
        'direction' => 'Kierunek',
        'asc' => 'Rosnąco',
        'desc' => 'Malejąco',
        'show' => 'Pokaż na karcie',
        'picture' => 'Obraz',
        'date' => 'Data',
        'text' => 'Zajawka',
        'only' => 'Pokazuj tylko',
        'from' => ':field od',
        'to' => ':field do',
        'yes' => 'Tak',
        'no' => 'Nie',
        'any' => 'Obojętnie',
        'facets' => 'Filtruj według',
        'empty' => 'Nie ma tu jeszcze nic.',
        'nothing_found' => 'Nic nie pasuje do filtra.',
        'apply' => 'Zastosuj',
        'reset' => 'Wyczyść',
        'range_from' => 'Od',
        'range_to' => 'Do',
    ],
    'condition' => [
        'group' => 'Widoczność',
        'label' => 'Pokazuj tylko, gdy',
        'hint' => 'Formuła dająca „tak” lub „nie”, na przykład Language = "pl" lub PARAM("promo") = "1". Gdy pole jest puste, blok jest zawsze widoczny. To niczego nie chroni: nie ukrywaj tak tajemnic.',
        'problem' => ':label: :message',
        'broken' => 'Odwiedzający nie widzą tego bloku: w jego warunku jest błąd.',
    ],
];
