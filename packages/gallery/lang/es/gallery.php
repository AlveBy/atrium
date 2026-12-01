<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Álbumes',
    ],
    'create' => 'Añadir álbum',
    'tabs' => [
        'items' => 'Fotos y vídeos',
    ],
    'fields' => [
        'name' => 'Nombre',
        'cover' => 'Portada',
        'description' => 'Descripción',
        'items' => 'Fotos y vídeos',
        'items_count' => 'Elementos',
    ],
    'hints' => [
        'cover' => 'Sin portada se muestra la primera imagen del álbum.',
    ],
    'block' => [
        'album' => 'Álbum',
        'hint' => 'Muestra las fotos y los vídeos de un álbum. Déjelo vacío para mostrar las imágenes de abajo.',
    ],
    'site' => [
        'title' => 'Galería',
        'count' => 'Fotos y vídeos: :count',
        'video' => 'Vídeo',
        'viewer' => 'Visor de fotos y vídeos',
        'close' => 'Cerrar',
        'previous' => 'Anterior',
        'next' => 'Siguiente',
        'photo_alt' => ':album: foto :number',
        'video_alt' => ':album: vídeo :number',
    ],
    'errors' => [
        'item' => 'Elemento :number: no se pueden leer los datos.',
        'image' => 'Elemento :number: la dirección de la imagen no es válida.',
        'video_url' => 'Elemento :number: se necesita un enlace a un vídeo de YouTube, VK Video o Rutube.',
        'video_file' => 'Elemento :number: se necesita un archivo de vídeo mp4 o webm.',
        'two_videos' => 'Elemento :number: indique un enlace de vídeo o un archivo, no ambos.',
        'empty' => 'Elemento :number: añada una imagen, un enlace de vídeo o un archivo de vídeo.',
        'caption' => 'Elemento :number: la leyenda es un texto de hasta 1000 caracteres en cada idioma.',
    ],
    'items' => [
        'add_photos' => 'Añadir fotos',
        'add_video_file' => 'Subir un vídeo',
        'link_label' => 'Enlace a un vídeo (YouTube, VK Video, Rutube)',
        'add_link' => 'Añadir el enlace',
        'drop_hint' => 'Suelte aquí fotos y vídeos. Arrastre una imagen para cambiar el orden.',
        'empty' => 'Todavía no hay fotos ni vídeos.',
        'photo' => 'Foto',
        'video_link' => 'Vídeo por enlace',
        'video_file' => 'Archivo de vídeo',
        'caption' => 'Leyenda',
        'preview_upload' => 'Subir una vista previa',
        'preview_replace' => 'Cambiar la vista previa',
        'preview_remove' => 'Quitar la vista previa',
        'preview_pending' => 'La vista previa se descarga al guardar',
        'no_preview' => 'Sin vista previa',
        'up' => 'Mover antes',
        'down' => 'Mover después',
        'remove' => 'Quitar',
        'count' => 'Añadidos: :count de :max',
        'uploading' => 'Subiendo: :done de :total',
        'upload_failed' => 'No se ha subido el archivo «:name».',
        'too_big' => 'El archivo «:name» supera los :max MB.',
        'limit' => 'Un álbum admite como máximo :max fotos y vídeos.',
    ],
];
