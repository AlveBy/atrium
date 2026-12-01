<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Альбомдар',
    ],
    'create' => 'Альбом қосу',
    'tabs' => [
        'items' => 'Фото мен бейне',
    ],
    'fields' => [
        'name' => 'Атауы',
        'cover' => 'Мұқаба',
        'description' => 'Сипаттама',
        'items' => 'Фото мен бейне',
        'items_count' => 'Элементтер',
    ],
    'hints' => [
        'cover' => 'Мұқаба болмаса, альбомның бірінші суреті көрсетіледі.',
    ],
    'block' => [
        'album' => 'Альбом',
        'hint' => 'Альбомның фотосуреттері мен бейнелерін көрсетеді. Төмендегі суреттерді көрсету үшін бос қалдырыңыз.',
    ],
    'site' => [
        'title' => 'Галерея',
        'count' => 'Фото мен бейне: :count',
        'video' => 'Бейне',
        'viewer' => 'Фото мен бейнені қарау',
        'close' => 'Жабу',
        'previous' => 'Алдыңғы',
        'next' => 'Келесі',
        'photo_alt' => ':album — фото :number',
        'video_alt' => ':album — бейне :number',
    ],
    'errors' => [
        'item' => ':number-элемент: деректер оқылмайды.',
        'image' => ':number-элемент: сурет мекенжайы жарамсыз.',
        'video_url' => ':number-элемент: YouTube, VK Video немесе Rutube бейнесіне сілтеме қажет.',
        'video_file' => ':number-элемент: mp4 немесе webm бейнефайлы қажет.',
        'two_videos' => ':number-элемент: бейне сілтемесін немесе бейнефайлды көрсетіңіз, екеуін бірге емес.',
        'empty' => ':number-элемент: сурет, бейне сілтемесін немесе бейнефайл қосыңыз.',
        'caption' => ':number-элемент: жазба — әр тілде 1000 таңбаға дейінгі мәтін.',
    ],
    'items' => [
        'add_photos' => 'Фото қосу',
        'add_video_file' => 'Бейне жүктеу',
        'link_label' => 'Бейнеге сілтеме (YouTube, VK Video, Rutube)',
        'add_link' => 'Сілтемені қосу',
        'drop_hint' => 'Фото мен бейнені осында сүйреңіз. Ретін өзгерту үшін суретті сүйреңіз.',
        'empty' => 'Әзірге фото да, бейне де жоқ.',
        'photo' => 'Фото',
        'video_link' => 'Сілтемедегі бейне',
        'video_file' => 'Бейнефайл',
        'caption' => 'Жазба',
        'preview_upload' => 'Алдын ала суретті жүктеу',
        'preview_replace' => 'Алдын ала суретті ауыстыру',
        'preview_remove' => 'Алдын ала суретті алып тастау',
        'preview_pending' => 'Алдын ала сурет сақтағаннан кейін жүктеледі',
        'no_preview' => 'Алдын ала сурет жоқ',
        'up' => 'Алға жылжыту',
        'down' => 'Артқа жылжыту',
        'remove' => 'Алып тастау',
        'count' => 'Қосылды: :count / :max',
        'uploading' => 'Жүктелуде: :done / :total',
        'upload_failed' => '«:name» файлы жүктелмеді.',
        'too_big' => '«:name» файлы :max МБ-тан үлкен.',
        'limit' => 'Альбомда ең көбі :max фото мен бейне болады.',
    ],
];
