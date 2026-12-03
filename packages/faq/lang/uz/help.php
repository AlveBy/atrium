<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Tashrif buyuruvchilar uchun mavzular boʻyicha guruhlangan savol va javoblar, saytda FAQ sahifasi bilan.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Savollar guruhlanadigan mavzular, masalan «Yetkazib berish» yoki «Toʻlov». Har birining oʻz sahifasi bor.',
            'about' => 'Boʻlimda savollar turadi va uning saytda kodi boʻyicha manzilga ega oʻz sahifasi bor. FAQ sahifasi barcha faol boʻlimlarni savollari bilan saralash belgilagan tartibda koʻrsatadi.',
            'steps' => [
                'Nomi bilan boʻlim qoʻshing, masalan «Yetkazib berish».',
                'Boʻlimlarning roʻyxatdagi tartibini belgilaydigan saralashni qoʻying.',
                '«FAQ savollari»ni oching va shu boʻlimning savollarini qoʻshing.',
            ],
            'empty' => 'Siz qoʻshgan boʻlimlar shu yerda koʻrinadi. Har bir savol ulardan biriga tegishli, shuning uchun boʻlimdan boshlang.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Savollar va ularning javoblari, har biri bitta boʻlimda, saytning FAQ sahifalarida koʻrsatiladi.',
            'about' => 'Savol oʻzi ham, boʻlimi ham faol boʻlganda saytda koʻrinadi, muayyan tilda esa — shu tilda savol ham, javob ham yozilganda. «Kanban» koʻrinishi har bir boʻlim uchun ustun koʻrsatadi: savolni koʻchirish uchun kartochkani torting.',
            'steps' => [
                'Agar boʻlim hali yoʻq boʻlsa, avval uni yarating.',
                'Savol qoʻshing: savolning oʻzi, javob va boʻlimi.',
                'Boʻlim ichidagi savollarning saralashini qoʻying.',
            ],
            'empty' => 'Siz qoʻshgan savollar shu yerda koʻrinadi. Har biriga boʻlim kerak, shuning uchun avval boʻlim yarating.',
            'related' => ['faq_categories'],
        ],
    ],
];
