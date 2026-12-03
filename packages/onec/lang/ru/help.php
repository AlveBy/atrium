<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Каждый обмен, в котором 1С прислала каталог на сайт: что пришло, что обновилось, что не вышло.',
            'about' => '1С присылает разделы, товары, цены и остатки по обмену CommerceML, и всё это попадает в каталог. Товары сопоставляются по идентификатору 1С, поэтому следующий обмен обновляет их, а не создаёт копии. Удаление запуска больше ничего на сайте не меняет.',
            'steps' => [
                'Откройте «Модули», нажмите «Настройки» у 1С и задайте «Логин» и «Пароль» обмена.',
                'В 1С укажите показанный там адрес обмена, тот же логин и пароль и запустите выгрузку каталога.',
                'Откройте запуск, чтобы увидеть все его числа и первые строки ошибок.',
            ],
            'empty' => 'Запуски появятся здесь, когда 1С пришлёт каталог на сайт. Сначала настройте обмен в 1С.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
