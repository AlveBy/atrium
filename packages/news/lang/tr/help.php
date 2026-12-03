<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'Bu sitenin haberleri, en yenisi önce; her haberin bir sayfası ve bir RSS beslemesi vardır.',
            'about' => 'Her sitenin, kendi içerik dillerinde yazılmış kendi haberleri vardır. “Başlangıç tarihi”, haberin tarihidir: site haberleri bu tarihe göre listeler ve ileri tarihli bir haber o tarihi bekler. “Takvim” görünümü haberleri güne göre gösterir.',
            'steps' => [
                'Bir haber ekleyin: bir ad ve “Başlangıç tarihi”.',
                'Liste için kısa bir önizleme metni ve sayfası için ayrıntılı metni yazın.',
                'Haberi başka bir dilde yazmak için formun üstündeki dili değiştirin.',
            ],
            'empty' => 'Eklediğiniz haberler burada görünür; en yenisi en üstte.',
        ],
    ],
];
