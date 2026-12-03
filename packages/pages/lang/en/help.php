<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'The site\'s own pages, such as About us, Contacts or Delivery, in a tree that makes their addresses.',
            'about' => 'A page opens at its own address after those of its parents: team below about opens at /about/team. Each site has its own tree. A page is one text, or is built from sections and blocks in the page editor.',
            'steps' => [
                'Add a page: a name, an address and a template, then write the text.',
                'Press Subpage on a page to add one below it.',
                'For a page made of blocks, save it and press Open the page editor.',
                'Use Show and Hide over the checked pages to put them on the site or take them off.',
            ],
            'empty' => 'Pages you add appear here. Start with the top ones, then add their subpages.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
