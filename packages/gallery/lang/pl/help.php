<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the gallery's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/gallery',

    'pages' => [
        'gallery_albums' => [
            'summary' => 'Albumy zdjęć i filmów, każdy ze stroną w witrynie i przeglądarką.',
            'about' => 'Album zawiera zdjęcia i filmy: film to link do YouTube, VK Video lub Rutube albo plik mp4 lub webm. Każda witryna ma własne albumy. Blok „Galeria” w edytorze strony pokazuje album na dowolnej stronie.',
            'steps' => [
                'Dodaj album: nazwę i, jeśli chcesz, okładkę i opis.',
                'Na zakładce „Zdjęcia i filmy” naciśnij „Dodaj zdjęcia” lub upuść na nią pliki.',
                'Wklej link do filmu i naciśnij „Dodaj link” albo prześlij plik wideo.',
                'Przeciągnij zdjęcia w odpowiedniej kolejności, napisz podpisy i zapisz.',
            ],
            'empty' => 'Tutaj pojawią się dodane albumy, z okładką i liczbą elementów.',
            'related' => ['pages'],
        ],
    ],
];
