<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'Довідник брендів із логотипом, кольором і сайтом; бренд вибирають у товарів каталогу.',
            'about' => 'Власних сторінок на сайті в брендів немає. Товар каталогу посилається на бренд через поле «Бренд», а в списку товарів бренд видно окремою колонкою. Запишіть бренд тут один раз, і кожен товар вибере його зі списку.',
            'steps' => [
                'Додайте бренд: назву, логотип і сайт.',
                'Відкрийте товар у каталозі й виберіть бренд у полі «Бренд».',
            ],
            'empty' => 'Тут будуть бренди, які ви додасте, готові до вибору в товарі.',
            'related' => ['catalog_products'],
        ],
    ],
];
