<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'The goods the site sells: products with prices and pictures, sorted into a tree of sections.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'The products of the catalog: price, article number, pictures, texts and specifications.',
            'about' => 'A product belongs to one catalog section and has a page of its own on the site. With the Brands and Stores modules installed, its form also has a Brand field and a Where to buy list. A price list from a supplier can be loaded with Import.',
            'steps' => [
                'Create the catalog sections first.',
                'Add a product: a name, a price and an article number on the General tab.',
                'Add a picture and a text on the Preview and Details tabs.',
                'Choose its section on the Sections tab and save.',
            ],
            'empty' => 'Products appear here once added by hand or loaded from a file with Import.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'The tree of sections the products are sorted into, such as Computers and Laptops.',
            'about' => 'A section may sit inside another one, as deep as needed. Each has its own page on the site that lists its products, and its code becomes part of the address. A product is put into a section on its own form.',
            'steps' => [
                'Create the top sections, leaving Parent section empty.',
                'Add the sections below them and choose the parent of each.',
                'Set the sort order in which they are listed.',
            ],
            'empty' => 'Sections you create appear here. Products are sorted into them, so start with the sections.',
            'related' => ['catalog_products'],
        ],
    ],
];
