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
            'summary' => 'Әр форма Bitrix24-ке қалай жіберіледі: лид не мәміле ретінде және қай өріс қайда түседі.',
            'about' => 'Модуль баптауларында вебхук берілгенде, әр форма Bitrix24-ке лид ретінде жіберіледі, өрістері түріне қарай орналасады. Мұндағы жол мұны бір форма үшін өзгертеді: оны контактісі бар мәміле ретінде жіберу, өрістерді өзіңіз орналастыру немесе Bitrix24-ке мүлде жібермеу. Әр жіберу алмасу журналында бір жол болып жазылады.',
            'steps' => [
                '«Модульдер» бөлімін ашып, Bitrix24 жанындағы «Баптаулар» батырмасын басыңыз, «Кіріс вебхугі» өрісіне қойып, «Байланысты тексеру» батырмасын басыңыз.',
                '«Элемент қосу» батырмасын басып, «Пішін» таңдаңыз.',
                '«Қалай жіберу» таңдаңыз және әдепкі орналасу сәйкес келмесе, «Өрістер» ішіне phone = PHONE сияқты жолдар жазыңыз.',
                'Сайтта форманы жіберіп, оның жолын «Алмасу журналы» ішінен табыңыз.',
            ],
            'empty' => 'Мұнда бос тұрғанда, вебхук берілсе, әр форма Bitrix24-ке лид ретінде жіберіледі. Форманы басқаша жіберу үшін жол қосыңыз.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
