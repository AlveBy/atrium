<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'Власні сторінки сайту, наприклад «Про нас», «Контакти» або «Доставка», у дереві, яке задає їхні адреси.',
            'about' => 'Сторінка відкривається за своєю адресою після адрес батьківських: team під about відкривається за /about/team. Кожен сайт має своє дерево. Сторінка — це один текст або вона збирається із секцій і блоків у редакторі сторінки.',
            'steps' => [
                'Додайте сторінку: назву, адресу й шаблон, потім напишіть текст.',
                'Натисніть «Підсторінка» біля сторінки, щоб додати вкладену.',
                'Щоб зібрати сторінку з блоків, збережіть її й натисніть «Відкрити редактор сторінки».',
                'Позначте сторінки в списку й натисніть «Показати» або «Приховати», щоб вивести їх на сайт або прибрати.',
            ],
            'empty' => 'Тут будуть сторінки, які ви додасте. Почніть із верхніх, потім додайте їхні підсторінки.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
