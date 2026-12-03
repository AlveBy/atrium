<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'Новости этого сайта, свежие сверху, со страницей у каждой новости и RSS-лентой.',
            'about' => 'У каждого сайта свои новости, на его языках содержимого. «Начало активности» служит датой новости: по ней сайт выстраивает список, а новость с датой в будущем появится только в этот день. Вид «Календарь» показывает новости по дням.',
            'steps' => [
                'Добавьте новость: название и «Начало активности».',
                'Напишите короткое описание для анонса в списке и детальное описание для её страницы.',
                'Переключите язык над формой, чтобы написать новость на другом языке.',
            ],
            'empty' => 'Здесь будут новости, свежие сверху.',
        ],
    ],
];
