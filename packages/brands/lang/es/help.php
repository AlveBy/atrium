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
            'summary' => 'Una lista de marcas con su logotipo, color y sitio web, que se eligen en los productos del catálogo.',
            'about' => 'Las marcas no tienen páginas propias en el sitio. Un producto del catálogo enlaza con una marca en su campo «Marca», y la lista de productos muestra la marca en una columna. Escriba la marca una vez aquí y cada producto la elegirá de la lista.',
            'steps' => [
                'Añada una marca: su nombre, logotipo y sitio web.',
                'Abra un producto del catálogo y elija la marca en el campo «Marca».',
            ],
            'empty' => 'Aquí aparecen las marcas que añada, listas para elegirlas en un producto.',
            'related' => ['catalog_products'],
        ],
    ],
];
