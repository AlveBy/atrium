<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Google, Yandex, Apple, Telegram va boshqa xizmatlar orqali panelga va shaxsiy kabinetga kirish.',
            'about' => '«Provayderlar» xizmatlarni sanab oʻtadi va har birini sozlash hamda uning tugmasini yoqish imkonini beradi. «Bogʻlangan akkauntlar» oʻz akkauntingizga bogʻlangan xizmatlarni koʻrsatadi. Panelda bu yoʻl bilan hech kim roʻyxatdan oʻtmaydi: ijtimoiy akkaunt orqali faqat mavjud, faol administrator kiradi.',
            'steps' => [
                '«Provayderlar»da xizmat yonidagi «Sozlash»ni bosing va uning «Qayta yoʻnaltirish manzillari»ni u yerda roʻyxatdan oʻtkazadigan ilovangizga koʻchiring.',
                'Xizmat bergan Client ID va Client secret ni qoʻying.',
                'Tugma qayerda chiqishini — «Administrator paneli» yoki «Shaxsiy kabinet» — belgilang va saqlang.',
                'Administratorlar oʻz akkauntlarini «Bogʻlangan akkauntlar»da bogʻlaydi; bu Microsoft, Entra ID, VK ID va Telegram uchun kerak.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
