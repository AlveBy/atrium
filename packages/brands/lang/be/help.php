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
            'summary' => 'Спіс брэндаў з лагатыпам, колерам і сайтам; брэнд выбіраюць у тавараў каталога.',
            'about' => 'Уласных старонак на сайце ў брэндаў няма. Тавар каталога спасылаецца на брэнд праз поле «Брэнд», а ў спісе тавараў брэнд відаць асобнай калонкай. Запішыце брэнд тут адзін раз, і кожны тавар выбера яго са спіса.',
            'steps' => [
                'Дадайце брэнд: назву, лагатып і сайт.',
                'Адкрыйце тавар у каталогу і выберыце брэнд у полі «Брэнд».',
            ],
            'empty' => 'Тут будуць брэнды, якія вы дадасце, гатовыя для выбару ў тавару.',
            'related' => ['catalog_products'],
        ],
    ],
];
