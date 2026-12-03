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
            'summary' => 'Mağazalarınız ve ofisleriniz: adres, telefonlar, e-posta ve haritada bir nokta.',
            'about' => 'Her mağazanın sitede adresi, telefonları ve haritasıyla kendi sayfası vardır. Katalog kuruluysa bir ürün, “Nereden alınır” alanında satın alınabileceği mağazaları belirtir.',
            'steps' => [
                'Bir mağaza ekleyin: adı, adresi ve telefonları.',
                'Yeri “Haritada” alanında işaretleyin.',
                'Katalogda bir ürün açın ve “Nereden alınır” alanında bu mağazayı seçin.',
            ],
            'empty' => 'Eklediğiniz mağazalar burada görünür; her birinin sitede kendi sayfası vardır.',
            'related' => ['catalog_products'],
        ],
    ],
];
