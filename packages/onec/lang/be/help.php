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
            'summary' => 'Кожны абмен, у якім 1C даслала свой каталог на сайт: што прыйшло, што абнавілася, што не атрымалася.',
            'about' => '1C дасылае раздзелы, тавары, цэны і рэшткі па абмене CommerceML, і ўсё гэта трапляе ў каталог. Тавары супастаўляюцца па ідэнтыфікатары 1C, таму наступны абмен абнаўляе іх, а не стварае копіі. Выдаленне запуску больш нічога на сайце не мяняе.',
            'steps' => [
                'Адкрыйце «Модулі», націсніце «Налады» ў 1C і задайце «Лагін» і «Пароль» абмену.',
                'У 1C укажыце паказаны там адрас абмену з тым жа лагінам і паролем і запусціце выгрузку каталога.',
                'Адкрыйце запуск, каб убачыць усе яго лічбы і першыя радкі памылак.',
            ],
            'empty' => 'Запускі з’явяцца тут, калі 1C дашле каталог на сайт. Спачатку наладзьце абмен у 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
