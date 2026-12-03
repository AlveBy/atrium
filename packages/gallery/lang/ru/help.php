<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the gallery's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/gallery',

    'pages' => [
        'gallery_albums' => [
            'summary' => 'Альбомы фото и видео. У каждого своя страница на сайте с просмотрщиком.',
            'about' => 'В альбоме лежат фото и видео: видео — это ссылка на YouTube, VK Видео или Rutube либо файл mp4 или webm. У каждого сайта свои альбомы. Блок «Галерея» в редакторе страницы показывает альбом на любой странице.',
            'steps' => [
                'Добавьте альбом: название, а при желании обложку и описание.',
                'На вкладке «Фото и видео» нажмите «Добавить фото» или перетащите файлы на неё.',
                'Вставьте ссылку на видео и нажмите «Добавить ссылку» либо загрузите файл видео.',
                'Расставьте элементы перетаскиванием, подпишите их и сохраните альбом.',
            ],
            'empty' => 'Здесь будут альбомы с обложкой и числом фото и видео.',
            'related' => ['pages'],
        ],
    ],
];
