<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Albomlar',
    ],
    'create' => 'Albom qo‘shish',
    'tabs' => [
        'items' => 'Foto va videolar',
    ],
    'fields' => [
        'name' => 'Nomi',
        'cover' => 'Muqova',
        'description' => 'Tavsif',
        'items' => 'Foto va videolar',
        'items_count' => 'Elementlar',
    ],
    'hints' => [
        'cover' => 'Muqova bo‘lmasa, albomning birinchi rasmi ko‘rsatiladi.',
    ],
    'block' => [
        'album' => 'Albom',
        'hint' => 'Albomdagi foto va videolarni ko‘rsatadi. Quyidagi rasmlarni ko‘rsatish uchun bo‘sh qoldiring.',
    ],
    'site' => [
        'title' => 'Galereya',
        'count' => 'Foto va videolar: :count',
        'video' => 'Video',
        'viewer' => 'Foto va videolarni ko‘rish',
        'close' => 'Yopish',
        'previous' => 'Oldingi',
        'next' => 'Keyingi',
        'photo_alt' => ':album — foto :number',
        'video_alt' => ':album — video :number',
    ],
    'errors' => [
        'item' => ':number-element: ma’lumotlarni o‘qib bo‘lmaydi.',
        'image' => ':number-element: rasm manzili noto‘g‘ri.',
        'video_url' => ':number-element: YouTube, VK Video yoki Rutube videosiga havola kerak.',
        'video_file' => ':number-element: mp4 yoki webm video fayli kerak.',
        'two_videos' => ':number-element: video havolasini yoki video faylini ko‘rsating, ikkalasini emas.',
        'empty' => ':number-element: rasm, video havolasi yoki video fayli qo‘shing.',
        'caption' => ':number-element: izoh har bir tilda 1000 belgigacha matn bo‘ladi.',
    ],
    'items' => [
        'add_photos' => 'Foto qo‘shish',
        'add_video_file' => 'Video yuklash',
        'link_label' => 'Videoga havola (YouTube, VK Video, Rutube)',
        'add_link' => 'Havolani qo‘shish',
        'drop_hint' => 'Foto va videolarni shu yerga tashlang. Tartibni o‘zgartirish uchun rasmni suring.',
        'empty' => 'Hozircha foto yoki video yo‘q.',
        'photo' => 'Foto',
        'video_link' => 'Havoladagi video',
        'video_file' => 'Video fayli',
        'caption' => 'Izoh',
        'preview_upload' => 'Oldindan ko‘rish rasmini yuklash',
        'preview_replace' => 'Oldindan ko‘rish rasmini almashtirish',
        'preview_remove' => 'Oldindan ko‘rish rasmini olib tashlash',
        'preview_pending' => 'Oldindan ko‘rish rasmi saqlangandan keyin yuklanadi',
        'no_preview' => 'Oldindan ko‘rish rasmi yo‘q',
        'up' => 'Oldinga surish',
        'down' => 'Orqaga surish',
        'remove' => 'Olib tashlash',
        'count' => 'Qo‘shildi: :count / :max',
        'uploading' => 'Yuklanmoqda: :done / :total',
        'upload_failed' => '«:name» fayli yuklanmadi.',
        'too_big' => '«:name» fayli :max MB dan katta.',
        'limit' => 'Albomda ko‘pi bilan :max ta foto va video bo‘ladi.',
    ],
];
