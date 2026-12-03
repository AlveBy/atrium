<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'A list of brands with their logo, colour and website, chosen on the products of the catalog.',
            'about' => 'Brands have no pages of their own on the site. A product of the catalog links to one in its Brand field, and the list of products shows the brand in a column. Write the brand once here, and every product picks it from the list.',
            'steps' => [
                'Add a brand: its name, logo and website.',
                'Open a product in the catalog and choose the brand in the Brand field.',
            ],
            'empty' => 'Brands you add appear here, ready to be chosen on a product.',
            'related' => ['catalog_products'],
        ],
    ],
];
