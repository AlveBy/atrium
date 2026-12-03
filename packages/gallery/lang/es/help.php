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
            'summary' => 'Álbumes de fotos y vídeos, cada uno con una página en el sitio y un visor.',
            'about' => 'Un álbum contiene fotos y vídeos: un vídeo es un enlace a YouTube, VK Video o Rutube, o un archivo mp4 o webm. Cada sitio tiene sus propios álbumes. El bloque «Galería» del editor de páginas muestra un álbum en cualquier página.',
            'steps' => [
                'Añada un álbum: un nombre y, si quiere, una portada y una descripción.',
                'En la pestaña «Fotos y vídeos», pulse «Añadir fotos» o suelte los archivos sobre ella.',
                'Pegue un enlace de vídeo y pulse «Añadir el enlace», o suba un archivo de vídeo.',
                'Arrastre las imágenes para ordenarlas, escriba sus pies de foto y guarde.',
            ],
            'empty' => 'Aquí aparecen los álbumes que añada, con su portada y su número de elementos.',
            'related' => ['pages'],
        ],
    ],
];
