<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Sayt sotadigan narsalar: narxi va rasmlari bor, boʻlimlar daraxti boʻyicha joylashtirilgan mahsulotlar.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Katalog mahsulotlari: narxi, artikuli, rasmlari, matnlari va xususiyatlari.',
            'about' => 'Mahsulot katalogning bitta boʻlimida turadi va saytda oʻz sahifasiga ega. «Brendlar» va «Doʻkonlar» modullari oʻrnatilgan boʻlsa, uning formasida «Brend» maydoni va «Qayerdan sotib olish mumkin» roʻyxati paydo boʻladi. Yetkazib beruvchining narxlar roʻyxatini «Import» orqali yuklash mumkin.',
            'steps' => [
                'Avval katalog boʻlimlarini yarating.',
                'Mahsulot qoʻshing: «Asosiy» yorligʻida nomi, narxi va artikuli.',
                '«Eʼlon» va «Batafsil» yorliqlarida rasm va matn qoʻshing.',
                '«Boʻlimlar» yorligʻida uning boʻlimini tanlang va saqlang.',
            ],
            'empty' => 'Qoʻlda qoʻshilgan yoki «Import» orqali fayldan yuklangan mahsulotlar shu yerda koʻrinadi.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'Mahsulotlar joylashtirilgan boʻlimlar daraxti, masalan «Kompyuterlar» va «Noutbuklar».',
            'about' => 'Boʻlim boshqa boʻlim ichida istalgan chuqurlikda joylashishi mumkin. Har bir boʻlimning saytda oʻz mahsulotlari roʻyxati bilan sahifasi bor, kodi esa manzilning bir qismiga aylanadi. Mahsulotning boʻlimi mahsulotning oʻz formasida tanlanadi.',
            'steps' => [
                '«Yuqori boʻlim» maydonini boʻsh qoldirib, yuqori darajadagi boʻlimlarni yarating.',
                'Ularning ostiga boʻlimlar qoʻshing va har biri uchun yuqori boʻlimni tanlang.',
                'Roʻyxatdagi tartibini belgilaydigan saralashni qoʻying.',
            ],
            'empty' => 'Siz yaratgan boʻlimlar shu yerda koʻrinadi. Mahsulotlar ularga joylashtiriladi, shuning uchun boʻlimlardan boshlang.',
            'related' => ['catalog_products'],
        ],
    ],
];
