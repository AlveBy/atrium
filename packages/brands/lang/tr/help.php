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
            'summary' => 'Logosu, rengi ve web sitesiyle birlikte markaların listesi; katalogdaki ürünlerde seçilir.',
            'about' => 'Markaların sitede kendi sayfaları yoktur. Katalogdaki bir ürün “Marka” alanında bir markaya bağlanır ve ürün listesi markayı bir sütunda gösterir. Markayı burada bir kez yazın; her ürün onu listeden seçer.',
            'steps' => [
                'Bir marka ekleyin: adı, logosu ve web sitesi.',
                'Katalogda bir ürün açın ve “Marka” alanında markayı seçin.',
            ],
            'empty' => 'Eklediğiniz markalar burada görünür ve bir üründe seçilmeye hazırdır.',
            'related' => ['catalog_products'],
        ],
    ],
];
