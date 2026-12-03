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
            'summary' => '1C сайтқа өз каталогын жіберген әр алмасу: не келді, не жаңартылды, не сәтсіз болды.',
            'about' => '1C бөлімдерді, тауарларды, бағаларды және қалдықтарды CommerceML алмасуы арқылы жібереді, олар каталогқа түседі. Тауарлар 1C идентификаторы бойынша салыстырылады, сондықтан келесі алмасу көшірме жасамай, оларды жаңартады. Іске қосуды жою сайтта басқа ештеңені өзгертпейді.',
            'steps' => [
                '«Модульдер» бөлімін ашып, 1C жанындағы «Баптаулар» батырмасын басыңыз және алмасудың «Логин» мен «Құпиясөз» өрістерін толтырыңыз.',
                '1C-де сол жерде көрсетілген алмасу мекенжайын сол логин мен құпиясөзбен көрсетіп, каталогты жүктеп шығаруды іске қосыңыз.',
                'Барлық сандарын және қателердің алғашқы жолдарын көру үшін іске қосуды ашыңыз.',
            ],
            'empty' => '1C каталогты сайтқа жібергенде іске қосулар осында пайда болады. Алдымен 1C-де алмасуды баптаңыз.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
