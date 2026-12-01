<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Albumy',
    ],
    'create' => 'Dodaj album',
    'tabs' => [
        'items' => 'Zdjęcia i filmy',
    ],
    'fields' => [
        'name' => 'Nazwa',
        'cover' => 'Okładka',
        'description' => 'Opis',
        'items' => 'Zdjęcia i filmy',
        'items_count' => 'Elementy',
    ],
    'hints' => [
        'cover' => 'Bez okładki wyświetlany jest pierwszy obraz z albumu.',
    ],
    'block' => [
        'album' => 'Album',
        'hint' => 'Pokazuje zdjęcia i filmy z albumu. Pozostaw puste, aby pokazać obrazy poniżej.',
    ],
    'site' => [
        'title' => 'Galeria',
        'count' => 'Zdjęcia i filmy: :count',
        'video' => 'Film',
        'viewer' => 'Przeglądarka zdjęć i filmów',
        'close' => 'Zamknij',
        'previous' => 'Poprzedni',
        'next' => 'Następny',
        'photo_alt' => ':album — zdjęcie :number',
        'video_alt' => ':album — film :number',
    ],
    'errors' => [
        'item' => 'Element :number: nie można odczytać danych.',
        'image' => 'Element :number: nieprawidłowy adres obrazu.',
        'video_url' => 'Element :number: wymagany jest link do filmu w serwisie YouTube, VK Video lub Rutube.',
        'video_file' => 'Element :number: wymagany jest plik wideo mp4 lub webm.',
        'two_videos' => 'Element :number: podaj link do filmu albo plik wideo, nie oba naraz.',
        'empty' => 'Element :number: dodaj obraz, link do filmu lub plik wideo.',
        'caption' => 'Element :number: podpis to tekst do 1000 znaków w każdym języku.',
    ],
    'items' => [
        'add_photos' => 'Dodaj zdjęcia',
        'add_video_file' => 'Prześlij film',
        'link_label' => 'Link do filmu (YouTube, VK Video, Rutube)',
        'add_link' => 'Dodaj link',
        'drop_hint' => 'Upuść tutaj zdjęcia i filmy. Przeciągnij obraz, aby zmienić kolejność.',
        'empty' => 'Nie ma jeszcze zdjęć ani filmów.',
        'photo' => 'Zdjęcie',
        'video_link' => 'Film z linku',
        'video_file' => 'Plik wideo',
        'caption' => 'Podpis',
        'preview_upload' => 'Prześlij podgląd',
        'preview_replace' => 'Zmień podgląd',
        'preview_remove' => 'Usuń podgląd',
        'preview_pending' => 'Podgląd zostanie pobrany po zapisaniu',
        'no_preview' => 'Brak podglądu',
        'up' => 'Przesuń wcześniej',
        'down' => 'Przesuń później',
        'remove' => 'Usuń',
        'count' => 'Dodano: :count z :max',
        'uploading' => 'Przesyłanie: :done z :total',
        'upload_failed' => 'Plik „:name” nie został przesłany.',
        'too_big' => 'Plik „:name” jest większy niż :max MB.',
        'limit' => 'Album może zawierać najwyżej :max zdjęć i filmów.',
    ],
];
