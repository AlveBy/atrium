<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => '1C, Bitrix24 және басқа жүйелермен әр алмасу: не істелді, немен аяқталды және неге сәтсіз болды.',
            'about' => 'Коннектордың әр әрекеті — жеке жол. Сәтсіз шақыру қайталанады, барлығы бес әрекетке дейін, ал соңғысы сәтсіз болса, әкімшілер хат алады. Модуль баптауларындағы мерзімнен ескі жолдар әр түні жойылады.',
            'steps' => [
                'Бір коннекторды көру үшін «Интеграция» бойынша, ақауларды табу үшін «Нәтиже» бойынша сүзіңіз.',
                'Хабарлама мен қатені толық оқу үшін жолды ашыңыз.',
                '«Ескерту e-mail мекенжайлары» мен журналдың сақталу мерзімін «Модульдер» бөліміндегі «Интеграциялар» баптауларында қойыңыз.',
            ],
            'empty' => 'Коннектор, мысалы Bitrix24 не 1C, басқа жүйемен деректер алмасқанда жолдар осында пайда болады.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
