<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the gallery's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/gallery',

    'pages' => [
        'gallery_albums' => [
            'summary' => 'Albums of photos and videos, each with a page on the site and a viewer.',
            'about' => 'An album holds photos and videos: a video is a link to YouTube, VK Video or Rutube, or an mp4 or webm file. Each site has its own albums. The Gallery block of the page editor shows an album on any page.',
            'steps' => [
                'Add an album: a name and, if you like, a cover and a description.',
                'On the Photos and videos tab, press Add photos or drop the files onto it.',
                'Paste a video link and press Add the link, or upload a video file.',
                'Drag the pictures into order, write their captions and save.',
            ],
            'empty' => 'Albums you add appear here, with their cover and number of items.',
            'related' => ['pages'],
        ],
    ],
];
