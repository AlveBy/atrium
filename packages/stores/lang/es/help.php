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
            'summary' => 'Sus tiendas y oficinas: dirección, teléfonos, correo y un punto en el mapa.',
            'about' => 'Cada tienda tiene su propia página en el sitio, con su dirección, sus teléfonos y su mapa. Con el catálogo instalado, un producto indica en su campo «Dónde comprar» las tiendas en las que se puede adquirir.',
            'steps' => [
                'Añada una tienda: su nombre, dirección y teléfonos.',
                'Marque el lugar en el campo «En el mapa».',
                'Abra un producto del catálogo y elija esta tienda en «Dónde comprar».',
            ],
            'empty' => 'Aquí aparecen las tiendas que añada, cada una con su propia página en el sitio.',
            'related' => ['catalog_products'],
        ],
    ],
];
