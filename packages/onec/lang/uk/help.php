<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Кожен обмін, у якому 1C надіслала свій каталог на сайт: що прийшло, що оновилося, що не вдалося.',
            'about' => '1C надсилає розділи, товари, ціни й залишки через обмін CommerceML, і все це потрапляє в каталог. Товари зіставляються за ідентифікатором 1C, тож наступний обмін оновлює їх, а не створює копії. Видалення запуску більше нічого на сайті не змінює.',
            'steps' => [
                'Відкрийте «Модулі», натисніть «Налаштування» в 1C і задайте «Логін» і «Пароль» обміну.',
                'В 1C вкажіть показану там адресу обміну з тим самим логіном і паролем і запустіть вивантаження каталогу.',
                'Відкрийте запуск, щоб побачити всі його числа й перші рядки помилок.',
            ],
            'empty' => 'Запуски з’являться тут, коли 1C надішле каталог на сайт. Спершу налаштуйте обмін в 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
