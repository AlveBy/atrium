<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'Справочник брендов с логотипом, цветом и сайтом. Бренд выбирают у товаров каталога.',
            'about' => 'Своих страниц на сайте у брендов нет. Товар каталога ссылается на бренд через поле «Бренд», а в списке товаров бренд виден отдельной колонкой. Бренд заводится здесь один раз, и дальше его выбирают из списка.',
            'steps' => [
                'Добавьте бренд: название, логотип и сайт.',
                'Откройте товар в каталоге и выберите бренд в поле «Бренд».',
            ],
            'empty' => 'Здесь будут бренды, которые можно выбрать у товара.',
            'related' => ['catalog_products'],
        ],
    ],
];
