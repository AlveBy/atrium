<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Los artículos que vende el sitio: productos con precios e imágenes, ordenados en un árbol de secciones.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Los productos del catálogo: precio, referencia, imágenes, textos y características.',
            'about' => 'Un producto pertenece a una sección del catálogo y tiene su propia página en el sitio. Con los módulos «Marcas» y «Tiendas» instalados, su formulario tiene además un campo «Marca» y una lista «Dónde comprar». La lista de precios de un proveedor se puede cargar con «Importación».',
            'steps' => [
                'Cree primero las secciones del catálogo.',
                'Añada un producto: nombre, precio y referencia en la pestaña «General».',
                'Añada una imagen y un texto en las pestañas «Vista previa» y «Detalle».',
                'Elija su sección en la pestaña «Secciones» y guarde.',
            ],
            'empty' => 'Los productos aparecen aquí una vez añadidos a mano o cargados desde un archivo con «Importación».',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'El árbol de secciones en el que se ordenan los productos, como Ordenadores y Portátiles.',
            'about' => 'Una sección puede estar dentro de otra, con tantos niveles como haga falta. Cada una tiene su propia página en el sitio con sus productos, y su código forma parte de la dirección. Un producto se coloca en una sección desde su propio formulario.',
            'steps' => [
                'Cree las secciones superiores dejando vacío el campo «Sección superior».',
                'Añada las secciones que van debajo y elija la superior de cada una.',
                'Fije el orden en que se muestran.',
            ],
            'empty' => 'Aquí aparecen las secciones que cree. Los productos se ordenan en ellas, así que empiece por las secciones.',
            'related' => ['catalog_products'],
        ],
    ],
];
