<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Alben',
    ],
    'create' => 'Album hinzufügen',
    'tabs' => [
        'items' => 'Fotos und Videos',
    ],
    'fields' => [
        'name' => 'Name',
        'cover' => 'Titelbild',
        'description' => 'Beschreibung',
        'items' => 'Fotos und Videos',
        'items_count' => 'Elemente',
    ],
    'hints' => [
        'cover' => 'Ohne Titelbild wird das erste Bild des Albums gezeigt.',
    ],
    'block' => [
        'album' => 'Album',
        'hint' => 'Zeigt die Fotos und Videos eines Albums. Leer lassen, um die Bilder unten zu zeigen.',
    ],
    'site' => [
        'title' => 'Galerie',
        'count' => 'Fotos und Videos: :count',
        'video' => 'Video',
        'viewer' => 'Foto- und Videoanzeige',
        'close' => 'Schließen',
        'previous' => 'Zurück',
        'next' => 'Weiter',
        'photo_alt' => ':album – Foto :number',
        'video_alt' => ':album – Video :number',
    ],
    'errors' => [
        'item' => 'Element :number: Die Daten sind nicht lesbar.',
        'image' => 'Element :number: Die Bildadresse ist ungültig.',
        'video_url' => 'Element :number: Erwartet wird ein Link zu einem Video auf YouTube, VK Video oder Rutube.',
        'video_file' => 'Element :number: Erwartet wird eine Videodatei im Format mp4 oder webm.',
        'two_videos' => 'Element :number: Bitte entweder einen Videolink oder eine Videodatei angeben, nicht beides.',
        'empty' => 'Element :number: Bitte ein Bild, einen Videolink oder eine Videodatei hinzufügen.',
        'caption' => 'Element :number: Eine Bildunterschrift ist je Sprache ein Text mit höchstens 1000 Zeichen.',
    ],
    'items' => [
        'add_photos' => 'Fotos hinzufügen',
        'add_video_file' => 'Video hochladen',
        'link_label' => 'Link zu einem Video (YouTube, VK Video, Rutube)',
        'add_link' => 'Link hinzufügen',
        'drop_hint' => 'Fotos und Videos hierher ziehen. Die Reihenfolge ändern Sie durch Ziehen eines Bildes.',
        'empty' => 'Noch keine Fotos oder Videos.',
        'photo' => 'Foto',
        'video_link' => 'Videolink',
        'video_file' => 'Videodatei',
        'caption' => 'Bildunterschrift',
        'preview_upload' => 'Vorschaubild hochladen',
        'preview_replace' => 'Vorschaubild ersetzen',
        'preview_remove' => 'Vorschaubild entfernen',
        'preview_pending' => 'Das Vorschaubild wird nach dem Speichern geladen',
        'no_preview' => 'Kein Vorschaubild',
        'up' => 'Nach vorn',
        'down' => 'Nach hinten',
        'remove' => 'Entfernen',
        'count' => 'Hinzugefügt: :count von :max',
        'uploading' => 'Hochladen: :done von :total',
        'upload_failed' => 'Die Datei „:name“ wurde nicht hochgeladen.',
        'too_big' => 'Die Datei „:name“ ist größer als :max MB.',
        'limit' => 'Ein Album fasst höchstens :max Fotos und Videos.',
    ],
];
