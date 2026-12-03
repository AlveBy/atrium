<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Ваши магазины и офисы: адрес, телефоны, e-mail и точка на карте.',
            'about' => 'У каждого магазина своя страница на сайте с адресом, телефонами и картой. Если установлен каталог, товар показывает, в каких магазинах его можно купить, через поле «Где купить».',
            'steps' => [
                'Добавьте магазин: название, адрес и телефоны.',
                'Отметьте его место в поле «На карте».',
                'Откройте товар в каталоге и выберите этот магазин в поле «Где купить».',
            ],
            'empty' => 'Здесь будут магазины, у каждого своя страница на сайте.',
            'related' => ['catalog_products'],
        ],
    ],
];
