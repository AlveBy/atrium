<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Har bir forma Bitrix24 ga qanday yuboriladi: lid yoki bitim sifatida va qaysi maydon qayerga.',
            'about' => 'Modul sozlamalarida vebhuk berilgach, har bir forma Bitrix24 ga lid sifatida yuboriladi, maydonlari turiga qarab joylashtiriladi. Bu yerdagi qator buni bitta forma uchun oʻzgartiradi: uni kontakt bilan bitim sifatida yuborish, maydonlarni oʻzingiz joylashtirish yoki Bitrix24 ga umuman yubormaslik. Har bir yuborish almashuv jurnalida bitta qator boʻlib yoziladi.',
            'steps' => [
                '«Modullar»ni oching, Bitrix24 yonidagi «Sozlamalar»ni bosing, «Kiruvchi vebhuk»ni qoʻying va «Ulanishni tekshirish»ni bosing.',
                '«Element qoʻshish»ni bosing va «Shakl»ni tanlang.',
                '«Qanday yuborish»ni tanlang va standart joylashuv mos kelmasa, «Maydonlar»ga phone = PHONE kabi qatorlar yozing.',
                'Saytda formani yuboring va uning qatorini «Almashuv jurnali»dan toping.',
            ],
            'empty' => 'Bu yer boʻsh ekan, vebhuk berilgan boʻlsa, har bir forma Bitrix24 ga lid sifatida yuboriladi. Formani boshqacha yuborish uchun qator qoʻshing.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
