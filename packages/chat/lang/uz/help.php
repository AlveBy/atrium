<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Ushbu sayt tashrif buyuruvchilari bilan suhbatlar — uning sahifalaridagi chat tugmasidan.',
            'about' => 'Tashrif buyuruvchi saytning istalgan sahifasidan yozadi, suhbat esa shu yerda odamni kutadi. Bu ekran varaqda ochiq turganda, sayt siz onlayn ekaningizni ko‘rsatadi. Suhbatlar saytning o‘z ma‘lumotlar bazasida saqlanadi va modul sozlamalarida ko‘rsatilgan kundan keyin o‘chiriladi.',
            'steps' => [
                'Ushbu sayt uchun chatni modul sozlamalarida, «Modullar» bo‘limida yoqing.',
                'Bu ekranni ochiq tuting va yangi suhbatlardan xabardor bo‘lish uchun «Ovoz va bildirishnomalarni yoqish» tugmasini bosing.',
                'Kutayotgan suhbatni oching, «Olish» tugmasini bosing va javob bering.',
            ],
            'empty' => 'Tashrif buyuruvchi saytdagi chatga yozishi bilan suhbatlar shu yerda paydo bo‘ladi.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
