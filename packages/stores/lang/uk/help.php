<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Ваші магазини й офіси: адреса, телефони, e-mail і точка на мапі.',
            'about' => 'Кожен магазин має свою сторінку на сайті з адресою, телефонами й мапою. Якщо встановлено каталог, товар показує магазини, де його можна купити, у полі «Де купити».',
            'steps' => [
                'Додайте магазин: назву, адресу й телефони.',
                'Позначте місце в полі «На мапі».',
                'Відкрийте товар у каталозі й виберіть цей магазин у «Де купити».',
            ],
            'empty' => 'Тут будуть магазини, які ви додасте, кожен зі своєю сторінкою на сайті.',
            'related' => ['catalog_products'],
        ],
    ],
];
