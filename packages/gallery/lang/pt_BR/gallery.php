<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Álbuns',
    ],
    'create' => 'Adicionar álbum',
    'tabs' => [
        'items' => 'Fotos e vídeos',
    ],
    'fields' => [
        'name' => 'Nome',
        'cover' => 'Capa',
        'description' => 'Descrição',
        'items' => 'Fotos e vídeos',
        'items_count' => 'Itens',
    ],
    'hints' => [
        'cover' => 'Sem capa, é mostrada a primeira imagem do álbum.',
    ],
    'block' => [
        'album' => 'Álbum',
        'hint' => 'Mostra as fotos e os vídeos de um álbum. Deixe vazio para mostrar as imagens abaixo.',
    ],
    'site' => [
        'title' => 'Galeria',
        'count' => 'Fotos e vídeos: :count',
        'video' => 'Vídeo',
        'viewer' => 'Visualizador de fotos e vídeos',
        'close' => 'Fechar',
        'previous' => 'Anterior',
        'next' => 'Próximo',
        'photo_alt' => ':album — foto :number',
        'video_alt' => ':album — vídeo :number',
    ],
    'errors' => [
        'item' => 'Item :number: não é possível ler os dados.',
        'image' => 'Item :number: o endereço da imagem não é válido.',
        'video_url' => 'Item :number: informe um link de vídeo do YouTube, VK Video ou Rutube.',
        'video_file' => 'Item :number: informe um arquivo de vídeo mp4 ou webm.',
        'two_videos' => 'Item :number: informe um link de vídeo ou um arquivo, não os dois.',
        'empty' => 'Item :number: adicione uma imagem, um link de vídeo ou um arquivo de vídeo.',
        'caption' => 'Item :number: a legenda é um texto de até 1000 caracteres em cada idioma.',
    ],
    'items' => [
        'add_photos' => 'Adicionar fotos',
        'add_video_file' => 'Enviar um vídeo',
        'link_label' => 'Link de um vídeo (YouTube, VK Video, Rutube)',
        'add_link' => 'Adicionar o link',
        'drop_hint' => 'Solte fotos e vídeos aqui. Arraste uma imagem para mudar a ordem.',
        'empty' => 'Ainda não há fotos nem vídeos.',
        'photo' => 'Foto',
        'video_link' => 'Vídeo por link',
        'video_file' => 'Arquivo de vídeo',
        'caption' => 'Legenda',
        'preview_upload' => 'Enviar uma miniatura',
        'preview_replace' => 'Trocar a miniatura',
        'preview_remove' => 'Remover a miniatura',
        'preview_pending' => 'A miniatura é baixada após salvar',
        'no_preview' => 'Sem miniatura',
        'up' => 'Mover para antes',
        'down' => 'Mover para depois',
        'remove' => 'Remover',
        'count' => 'Adicionados: :count de :max',
        'uploading' => 'Enviando: :done de :total',
        'upload_failed' => 'O arquivo ":name" não foi enviado.',
        'too_big' => 'O arquivo ":name" tem mais de :max MB.',
        'limit' => 'Um álbum comporta no máximo :max fotos e vídeos.',
    ],
];
