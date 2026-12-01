<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Альбоми',
    ],
    'create' => 'Додати альбом',
    'tabs' => [
        'items' => 'Фото та відео',
    ],
    'fields' => [
        'name' => 'Назва',
        'cover' => 'Обкладинка',
        'description' => 'Опис',
        'items' => 'Фото та відео',
        'items_count' => 'Матеріали',
    ],
    'hints' => [
        'cover' => 'Без обкладинки показується перше зображення альбому.',
    ],
    'block' => [
        'album' => 'Альбом',
        'hint' => 'Показує фото та відео альбому. Залиште порожнім, щоб показати зображення нижче.',
    ],
    'site' => [
        'title' => 'Галерея',
        'count' => 'Фото та відео: :count',
        'video' => 'Відео',
        'viewer' => 'Перегляд фото та відео',
        'close' => 'Закрити',
        'previous' => 'Попереднє',
        'next' => 'Наступне',
        'photo_alt' => ':album — фото :number',
        'video_alt' => ':album — відео :number',
    ],
    'errors' => [
        'item' => 'Елемент :number: дані неможливо прочитати.',
        'image' => 'Елемент :number: неправильна адреса зображення.',
        'video_url' => 'Елемент :number: потрібне посилання на відео YouTube, VK Видео або Rutube.',
        'video_file' => 'Елемент :number: потрібен відеофайл mp4 або webm.',
        'two_videos' => 'Елемент :number: вкажіть посилання на відео або відеофайл, а не обидва одразу.',
        'empty' => 'Елемент :number: додайте зображення, посилання на відео або відеофайл.',
        'caption' => 'Елемент :number: підпис — це текст до 1000 символів кожною мовою.',
    ],
    'items' => [
        'add_photos' => 'Додати фото',
        'add_video_file' => 'Завантажити відео',
        'link_label' => 'Посилання на відео (YouTube, VK Видео, Rutube)',
        'add_link' => 'Додати посилання',
        'drop_hint' => 'Перетягніть сюди фото та відео. Порядок змінюється перетягуванням зображення.',
        'empty' => 'Поки що немає ні фото, ні відео.',
        'photo' => 'Фото',
        'video_link' => 'Відео за посиланням',
        'video_file' => 'Відеофайл',
        'caption' => 'Підпис',
        'preview_upload' => 'Завантажити прев’ю',
        'preview_replace' => 'Замінити прев’ю',
        'preview_remove' => 'Прибрати прев’ю',
        'preview_pending' => 'Прев’ю завантажиться після збереження',
        'no_preview' => 'Немає прев’ю',
        'up' => 'Перемістити раніше',
        'down' => 'Перемістити пізніше',
        'remove' => 'Прибрати',
        'count' => 'Додано: :count із :max',
        'uploading' => 'Завантаження: :done із :total',
        'upload_failed' => 'Файл «:name» не завантажився.',
        'too_big' => 'Файл «:name» більший за :max МБ.',
        'limit' => 'В альбомі може бути не більше :max фото та відео.',
    ],
];
