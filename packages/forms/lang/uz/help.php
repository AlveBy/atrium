<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Tashrif buyuruvchilar saytda toʻldiradigan formalar va ular yuboradigan maʼlumotlar.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Sayt uchun formalar: maydonlari, arizalar qayerga yuborilishi va ular yozilishi mumkin boʻlgan modul.',
            'about' => 'Forma shu yerda bir marta yigʻiladi va kodi boʻyicha istalgan sahifaga qoʻyiladi. Tashrif buyuruvchilar u orqali yuborgan hamma narsa «Arizalar»da saqlanadi va «Arizalar qayerga yuborilsin»dagi manzillarga yuboriladi. «Modulga ham yozilsin»da modul tanlansa, har bir ariza oʻsha modulda nashr etilmagan yozuvga aylanadi.',
            'steps' => [
                '«Element qoʻshish»ni bosing va formaga nom va kod bering, masalan contact.',
                '«Maydonlar»da maydonlar qoʻshing: turini tanlang, soʻng yorligʻini va majburiyligini belgilang.',
                '«Arizalar qayerga yuborilsin»ga har bir ariza kelishi kerak boʻlgan manzillarni yozing.',
                'Formani sahifaga qoʻying: matn muharriridagi «Forma yoki parcha qoʻshish» tugmasi bilan yoki «Saytda» boʻlimidagi kod bilan.',
            ],
            'empty' => 'Siz yaratgan formalar shu yerda koʻrinadi. Forma sahifaga qoʻyilgach saytda koʻrinadi.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Tashrif buyuruvchilar sayt formalari orqali yuborgan maʼlumotlar, yangilari yuqorida. Faqat oʻqish uchun.',
            'about' => 'Arizada maydonlar yuborilgan paytdagi yorliqlari bilan, u kelgan sahifa, til, IP manzil va brauzer saqlanadi. Forma modulga yozsa, «Yozuv» yaratilgan yozuvni yoki nima uchun u yoʻqligini koʻrsatadi.',
            'steps' => [
                'Yuborilgan hamma narsani oʻqish uchun arizani oching.',
                'Bitta formaning arizalarini koʻrish uchun forma nomi boʻyicha qidiring.',
                'Arizalarni pochtaga olish uchun formaning oʻzida «Arizalar qayerga yuborilsin»ni toʻldiring.',
            ],
            'empty' => 'Tashrif buyuruvchilar saytda formani yuborganda arizalar shu yerda paydo boʻladi.',
            'related' => ['forms'],
        ],
    ],
];
