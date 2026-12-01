<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Альбомы',
    ],
    'create' => 'Добавить альбом',
    'tabs' => [
        'items' => 'Фото и видео',
    ],
    'fields' => [
        'name' => 'Название',
        'cover' => 'Обложка',
        'description' => 'Описание',
        'items' => 'Фото и видео',
        'items_count' => 'Материалы',
    ],
    'hints' => [
        'cover' => 'Без обложки показывается первая картинка альбома.',
    ],
    'block' => [
        'album' => 'Альбом',
        'hint' => 'Показывает фото и видео альбома. Оставьте пустым, чтобы показать картинки ниже.',
    ],
    'site' => [
        'title' => 'Галерея',
        'count' => 'Фото и видео: :count',
        'video' => 'Видео',
        'viewer' => 'Просмотр фото и видео',
        'close' => 'Закрыть',
        'previous' => 'Предыдущее',
        'next' => 'Следующее',
        'photo_alt' => ':album — фото :number',
        'video_alt' => ':album — видео :number',
    ],
    'errors' => [
        'item' => 'Элемент :number: данные не читаются.',
        'image' => 'Элемент :number: неверный адрес картинки.',
        'video_url' => 'Элемент :number: нужна ссылка на видео YouTube, VK Видео или Rutube.',
        'video_file' => 'Элемент :number: нужен видеофайл mp4 или webm.',
        'two_videos' => 'Элемент :number: укажите ссылку на видео или видеофайл, а не оба сразу.',
        'empty' => 'Элемент :number: добавьте картинку, ссылку на видео или видеофайл.',
        'caption' => 'Элемент :number: подпись — это текст до 1000 символов на каждом языке.',
    ],
    'items' => [
        'add_photos' => 'Добавить фото',
        'add_video_file' => 'Загрузить видео',
        'link_label' => 'Ссылка на видео (YouTube, VK Видео, Rutube)',
        'add_link' => 'Добавить ссылку',
        'drop_hint' => 'Перетащите сюда фото и видео. Порядок меняется перетаскиванием картинки.',
        'empty' => 'Пока нет ни фото, ни видео.',
        'photo' => 'Фото',
        'video_link' => 'Видео по ссылке',
        'video_file' => 'Видеофайл',
        'caption' => 'Подпись',
        'preview_upload' => 'Загрузить превью',
        'preview_replace' => 'Заменить превью',
        'preview_remove' => 'Убрать превью',
        'preview_pending' => 'Превью загрузится после сохранения',
        'no_preview' => 'Нет превью',
        'up' => 'Переместить раньше',
        'down' => 'Переместить позже',
        'remove' => 'Убрать',
        'count' => 'Добавлено: :count из :max',
        'uploading' => 'Загрузка: :done из :total',
        'upload_failed' => 'Файл «:name» не загрузился.',
        'too_big' => 'Файл «:name» больше :max МБ.',
        'limit' => 'В альбоме может быть не больше :max фото и видео.',
    ],
];
