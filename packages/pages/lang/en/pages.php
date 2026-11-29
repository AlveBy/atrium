<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Pages',
    'create' => 'Add page',
    'root' => 'Top level',
    'actions' => [
        'subpage' => 'Subpage',
        'show' => 'Show',
        'hide' => 'Hide',
        'shown' => ':count page is shown on the site.|:count pages are shown on the site.',
        'hidden' => ':count page is hidden from the site.|:count pages are hidden from the site.',
    ],
    'fields' => [
        'name' => 'Name',
        'code' => 'Address',
        'parent' => 'Parent page',
        'template' => 'Template',
        'content' => 'Text',
        'layout' => 'Sections and blocks',
        'updated_at' => 'Updated',
        'preview' => 'In search results and when shared',
        'old_addresses' => 'Old addresses',
        'menu_places' => 'Place in the menus',
    ],
    'tabs' => [
        'menus' => 'Menus',
    ],
    'hints' => [
        'code' => 'The last part of the page address. Pages under one parent need different ones.',
        'layout' => 'A page with sections is shown from them instead of the text. Delete every section to show the text again. A landing template brings its own heading: pick the page template “Full width, no heading” for it.',
        'old_addresses' => 'Visitors and search engines are sent from these addresses to this page. When a published page gets a new address, the old one is added here by itself.',
        'menu_places' => 'Where visitors find a link to this page. Saved together with the page.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Type the old address, for example /old-page.',
            'status' => 'Choose how to redirect: 301, 302, 307 or 308.',
            'home' => 'The home page cannot be redirected from here.',
            'own' => ':source is the address of this page.',
            'page' => 'Another page is open at :source.',
            'taken' => ':source already redirects to :target. Change it in SEO → Redirects.',
            'loop' => 'The redirect would go in a circle: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Page',
        'children' => 'Page with its subpages',
        'landing' => 'Full width, no heading',
    ],
    'errors' => [
        'code_taken' => 'Another page under the same parent already has this address.',
    ],
];
