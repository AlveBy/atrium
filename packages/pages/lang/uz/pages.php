<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Sahifalar',
    'create' => 'Sahifa qo\'shish',
    'root' => 'Yuqori daraja',
    'actions' => [
        'subpage' => 'Ichki sahifa',
        'show' => 'Ko\'rsatish',
        'hide' => 'Yashirish',
        'shown' => ':count ta sahifa saytda ko\'rsatildi.',
        'hidden' => ':count ta sahifa saytdan yashirildi.',
    ],
    'fields' => [
        'name' => 'Nomi',
        'code' => 'Manzil',
        'parent' => 'Ota sahifa',
        'template' => 'Shablon',
        'content' => 'Matn',
        'layout' => 'Seksiyalar va bloklar',
        'updated_at' => 'O\'zgartirilgan',
        'preview' => 'Qidiruvda va ulashilganda',
        'old_addresses' => 'Eski manzillar',
        'menu_places' => 'Menyulardagi o‘rni',
    ],
    'tabs' => [
        'menus' => 'Menyular',
    ],
    'hints' => [
        'code' => 'Sahifa manzilining oxirgi qismi. Bitta ota sahifa ichidagi sahifalarning manzillari har xil bo\'lishi kerak.',
        'layout' => 'Seksiyalari bor sahifa matn oʻrniga ulardan koʻrsatiladi. Matnni yana koʻrsatish uchun barcha seksiyalarni oʻchiring. Lending andozasining oʻz sarlavhasi bor: u uchun “To\'liq kenglikda, sarlavhasiz” sahifa andozasini tanlang.',
        'old_addresses' => 'Tashrif buyuruvchilar va qidiruv tizimlari shu manzillardan ushbu sahifaga yo‘naltiriladi. E’lon qilingan sahifaning manzili o‘zgarsa, eskisi bu yerga o‘zi qo‘shiladi.',
        'menu_places' => 'Tashrif buyuruvchilar bu sahifaga havolani qayerdan topadi. Sahifa bilan birga saqlanadi.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Eski manzilni yozing, masalan /old-page.',
            'status' => 'Yo‘naltirish turini tanlang: 301, 302, 307 yoki 308.',
            'home' => 'Bosh sahifani bu yerdan yo‘naltirib bo‘lmaydi.',
            'own' => ':source — shu sahifaning o‘z manzili.',
            'page' => ':source manzilida boshqa sahifa ochiladi.',
            'taken' => ':source allaqachon :target manziliga yo‘naltirilgan. Buni SEO → Yo‘naltirishlar bo‘limida o‘zgartiring.',
            'loop' => 'Yo‘naltirish aylanib qoladi: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Sahifa',
        'children' => 'Ichki sahifalar ro\'yxati bilan sahifa',
        'landing' => 'To\'liq kenglikda, sarlavhasiz',
    ],
    'errors' => [
        'code_taken' => 'Shu ota sahifa ichida bunday manzilli sahifa allaqachon bor.',
    ],
];
