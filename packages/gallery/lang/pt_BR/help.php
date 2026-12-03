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
            'summary' => 'Álbuns de fotos e vídeos, cada um com uma página no site e um visualizador.',
            'about' => 'Um álbum reúne fotos e vídeos: um vídeo é um link do YouTube, VK Video ou Rutube, ou um arquivo mp4 ou webm. Cada site tem seus próprios álbuns. O bloco “Galeria” do editor de página mostra um álbum em qualquer página.',
            'steps' => [
                'Adicione um álbum: um nome e, se quiser, uma capa e uma descrição.',
                'Na aba “Fotos e vídeos”, clique em “Adicionar fotos” ou solte os arquivos nela.',
                'Cole o link de um vídeo e clique em “Adicionar o link”, ou envie um arquivo de vídeo.',
                'Arraste as imagens para colocá-las em ordem, escreva as legendas e salve.',
            ],
            'empty' => 'Os álbuns que você adicionar aparecem aqui, com a capa e o número de itens.',
            'related' => ['pages'],
        ],
    ],
];
