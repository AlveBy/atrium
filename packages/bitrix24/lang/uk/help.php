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
            'summary' => 'Як кожна форма потрапляє в Bitrix24: лідом чи угодою, і яке поле куди.',
            'about' => 'Коли в налаштуваннях модуля задано вебхук, кожна форма надсилається в Bitrix24 лідом, а її поля розкладаються за типом. Рядок тут змінює це для однієї форми: надсилати її угодою з контактом, розкласти поля самому або взагалі не надсилати в Bitrix24. Кожне надсилання — рядок у журналі обміну.',
            'steps' => [
                'Відкрийте «Модулі», натисніть «Налаштування» в Bitrix24, вставте «Вхідний вебхук» і натисніть «Перевірити з’єднання».',
                'Натисніть «Додати елемент» і виберіть «Форма».',
                'Виберіть «Надіслати як» і, якщо розкладка за замовчуванням не підходить, впишіть у «Поля» рядки на кшталт phone = PHONE.',
                'Надішліть форму на сайті й знайдіть її рядок у «Журналі обміну».',
            ],
            'empty' => 'Поки тут порожньо, кожна форма надсилається в Bitrix24 лідом, якщо задано вебхук. Додайте рядок, щоб надсилати форму інакше.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
