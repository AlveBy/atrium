<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Towary, które sprzedaje witryna: produkty z cenami i zdjęciami, ułożone w drzewo sekcji.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Produkty katalogu: cena, numer artykułu, zdjęcia, teksty i specyfikacja.',
            'about' => 'Produkt należy do jednej sekcji katalogu i ma własną stronę w witrynie. Gdy zainstalowane są moduły Marki i Sklepy, jego formularz ma też pole „Marka” i listę „Gdzie kupić”. Cennik od dostawcy można wczytać przez „Import”.',
            'steps' => [
                'Najpierw utwórz sekcje katalogu.',
                'Dodaj produkt: nazwę, cenę i numer artykułu na zakładce „Ogólne”.',
                'Dodaj zdjęcie i tekst na zakładkach „Zapowiedź” i „Szczegóły”.',
                'Wybierz jego sekcję na zakładce „Sekcje” i zapisz.',
            ],
            'empty' => 'Produkty pojawią się tutaj po dodaniu ręcznie lub wczytaniu z pliku przez „Import”.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'Drzewo sekcji, w które ułożone są produkty, na przykład Komputery i Laptopy.',
            'about' => 'Sekcja może leżeć wewnątrz innej, na dowolnej głębokości. Każda ma w witrynie własną stronę z listą swoich produktów, a jej kod staje się częścią adresu. Produkt przypisuje się do sekcji w jego własnym formularzu.',
            'steps' => [
                'Utwórz sekcje najwyższego poziomu, zostawiając puste pole „Sekcja nadrzędna”.',
                'Dodaj sekcje pod nimi i wybierz sekcję nadrzędną każdej z nich.',
                'Ustaw kolejność, w jakiej są wyświetlane.',
            ],
            'empty' => 'Tutaj pojawią się utworzone sekcje. Produkty są w nie układane, więc zacznij od sekcji.',
            'related' => ['catalog_products'],
        ],
    ],
];
