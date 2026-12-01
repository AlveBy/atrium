<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'types' => [
        'text' => 'Text',
        'picture' => 'Picture',
        'gallery' => 'Gallery',
        'button' => 'Button',
        'map' => 'Map',
        'list' => 'List',
        'card' => 'Card',
        'filter' => 'Filter',
    ],
    'fields' => [
        'html' => 'Text',
        'image' => 'Picture',
        'alt' => 'Description for screen readers',
        'caption' => 'Caption',
        'link' => 'Link',
        'images' => 'Pictures',
        'label' => 'Button text',
        'style' => 'Look',
        'new_tab' => 'Open in a new tab',
        'point' => 'Place (latitude, longitude)',
        'zoom' => 'Zoom',
        'address' => 'Address',
    ],
    'styles' => [
        'primary' => 'Filled',
        'secondary' => 'Outlined',
    ],
    'image' => 'Picture :number',
    'map' => [
        'invalid_point' => 'Write the place as latitude and longitude, for example 48.8584, 2.2945.',
        'open' => 'Open the map',
        'title' => 'Map',
        'source' => 'Places from a module',
        'source_hint' => 'Every record of the module that has a point is put on the map. Empty: one place, written below.',
        'provider' => 'Map provider',
        'provider_hint' => 'Empty: the provider of the site, set on the “Maps” screen.',
        'limit' => 'Records at most',
    ],
    'data' => [
        'source' => 'Module',
        'record' => 'Record',
        'per_page' => 'Records per page',
        'pages' => 'Split into pages',
        'filtered' => 'Follow the filter block on this page',
        'sort' => 'Order by',
        'module_order' => 'The order of the module',
        'title' => 'Title',
        'direction' => 'Direction',
        'asc' => 'Ascending',
        'desc' => 'Descending',
        'show' => 'Show on a card',
        'picture' => 'Picture',
        'date' => 'Date',
        'text' => 'Preview text',
        'only' => 'Show only',
        'from' => ':field, from',
        'to' => ':field, to',
        'yes' => 'Yes',
        'no' => 'No',
        'any' => 'Any',
        'facets' => 'Filter by',
        'empty' => 'Nothing here yet.',
        'nothing_found' => 'Nothing matches the filter.',
        'apply' => 'Apply',
        'reset' => 'Reset',
        'range_from' => 'From',
        'range_to' => 'To',
    ],
];
