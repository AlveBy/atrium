<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Album',
    ],
    'create' => 'Aggiungi un album',
    'tabs' => [
        'items' => 'Foto e video',
    ],
    'fields' => [
        'name' => 'Nome',
        'cover' => 'Copertina',
        'description' => 'Descrizione',
        'items' => 'Foto e video',
        'items_count' => 'Elementi',
    ],
    'hints' => [
        'cover' => 'Senza copertina viene mostrata la prima immagine dell’album.',
    ],
    'block' => [
        'album' => 'Album',
        'hint' => 'Mostra le foto e i video di un album. Lasciare vuoto per mostrare le immagini sotto.',
    ],
    'site' => [
        'title' => 'Galleria',
        'count' => 'Foto e video: :count',
        'video' => 'Video',
        'viewer' => 'Visualizzatore di foto e video',
        'close' => 'Chiudi',
        'previous' => 'Precedente',
        'next' => 'Successivo',
        'photo_alt' => ':album — foto :number',
        'video_alt' => ':album — video :number',
    ],
    'errors' => [
        'item' => 'Elemento :number: i dati non sono leggibili.',
        'image' => 'Elemento :number: l’indirizzo dell’immagine non è valido.',
        'video_url' => 'Elemento :number: serve un link a un video di YouTube, VK Video o Rutube.',
        'video_file' => 'Elemento :number: serve un file video mp4 o webm.',
        'two_videos' => 'Elemento :number: indicare un link video o un file video, non entrambi.',
        'empty' => 'Elemento :number: aggiungere un’immagine, un link video o un file video.',
        'caption' => 'Elemento :number: la didascalia è un testo di al massimo 1000 caratteri per lingua.',
    ],
    'items' => [
        'add_photos' => 'Aggiungi foto',
        'add_video_file' => 'Carica un video',
        'link_label' => 'Link a un video (YouTube, VK Video, Rutube)',
        'add_link' => 'Aggiungi il link',
        'drop_hint' => 'Trascina qui foto e video. Trascina un’immagine per cambiare l’ordine.',
        'empty' => 'Non ci sono ancora foto o video.',
        'photo' => 'Foto',
        'video_link' => 'Video da link',
        'video_file' => 'File video',
        'caption' => 'Didascalia',
        'preview_upload' => 'Carica un’anteprima',
        'preview_replace' => 'Sostituisci l’anteprima',
        'preview_remove' => 'Rimuovi l’anteprima',
        'preview_pending' => 'L’anteprima viene scaricata dopo il salvataggio',
        'no_preview' => 'Nessuna anteprima',
        'up' => 'Sposta prima',
        'down' => 'Sposta dopo',
        'remove' => 'Rimuovi',
        'count' => 'Aggiunti: :count di :max',
        'uploading' => 'Caricamento: :done di :total',
        'upload_failed' => 'Il file «:name» non è stato caricato.',
        'too_big' => 'Il file «:name» supera :max MB.',
        'limit' => 'Un album contiene al massimo :max foto e video.',
    ],
];
