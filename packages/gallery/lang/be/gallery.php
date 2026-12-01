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
    'create' => 'Дадаць альбом',
    'tabs' => [
        'items' => 'Фота і відэа',
    ],
    'fields' => [
        'name' => 'Назва',
        'cover' => 'Вокладка',
        'description' => 'Апісанне',
        'items' => 'Фота і відэа',
        'items_count' => 'Матэрыялы',
    ],
    'hints' => [
        'cover' => 'Без вокладкі паказваецца першы малюнак альбома.',
    ],
    'block' => [
        'album' => 'Альбом',
        'hint' => 'Паказвае фота і відэа альбома. Пакіньце пустым, каб паказаць малюнкі ніжэй.',
    ],
    'site' => [
        'title' => 'Галерэя',
        'count' => 'Фота і відэа: :count',
        'video' => 'Відэа',
        'viewer' => 'Прагляд фота і відэа',
        'close' => 'Закрыць',
        'previous' => 'Папярэдняе',
        'next' => 'Наступнае',
        'photo_alt' => ':album — фота :number',
        'video_alt' => ':album — відэа :number',
    ],
    'errors' => [
        'item' => 'Элемент :number: даныя не чытаюцца.',
        'image' => 'Элемент :number: няправільны адрас малюнка.',
        'video_url' => 'Элемент :number: патрэбна спасылка на відэа YouTube, VK Відэа або Rutube.',
        'video_file' => 'Элемент :number: патрэбны відэафайл mp4 або webm.',
        'two_videos' => 'Элемент :number: пакажыце спасылку на відэа або відэафайл, а не абодва адразу.',
        'empty' => 'Элемент :number: дадайце малюнак, спасылку на відэа або відэафайл.',
        'caption' => 'Элемент :number: подпіс — гэта тэкст да 1000 сімвалаў на кожнай мове.',
    ],
    'items' => [
        'add_photos' => 'Дадаць фота',
        'add_video_file' => 'Запампаваць відэа',
        'link_label' => 'Спасылка на відэа (YouTube, VK Відэа, Rutube)',
        'add_link' => 'Дадаць спасылку',
        'drop_hint' => 'Перацягніце сюды фота і відэа. Парадак мяняецца перацягваннем малюнка.',
        'empty' => 'Пакуль няма ні фота, ні відэа.',
        'photo' => 'Фота',
        'video_link' => 'Відэа па спасылцы',
        'video_file' => 'Відэафайл',
        'caption' => 'Подпіс',
        'preview_upload' => 'Запампаваць прэв’ю',
        'preview_replace' => 'Замяніць прэв’ю',
        'preview_remove' => 'Прыбраць прэв’ю',
        'preview_pending' => 'Прэв’ю загрузіцца пасля захавання',
        'no_preview' => 'Няма прэв’ю',
        'up' => 'Перамясціць раней',
        'down' => 'Перамясціць пазней',
        'remove' => 'Прыбраць',
        'count' => 'Дададзена: :count з :max',
        'uploading' => 'Запампоўванне: :done з :total',
        'upload_failed' => 'Файл «:name» не запампаваўся.',
        'too_big' => 'Файл «:name» большы за :max МБ.',
        'limit' => 'У альбоме можа быць не больш за :max фота і відэа.',
    ],
];
