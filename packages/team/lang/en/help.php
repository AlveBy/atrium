<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'The people of the organisation, grouped in departments, each with a page on the site.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'The people of the organisation: photo, position, biography and contacts, each with a page on the site.',
            'about' => 'A person belongs to a department, and their code makes the address of their page. The site\'s team page lists the active people under their departments, in the order of Sort. Names, positions and texts are written in each content language.',
            'steps' => [
                'Add the departments first, if the people are grouped.',
                'Press Add a person and fill in the name, the position and the department.',
                'Upload a photo, write the short description and the biography, and add an email or a phone.',
                'Set Sort to order the people within their department.',
            ],
            'empty' => 'People you add appear here and on the site\'s team page. If you group them, start with the departments.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Departments that group the people of the team on the site, in the order you set.',
            'about' => 'On the site\'s team page, people are listed under the name of their department, and the departments follow the order of Sort. People without a department come last.',
            'steps' => [
                'Press Add a department and give it a name.',
                'Set Sort to place it among the others: the smaller the number, the higher it stands.',
                'Open Team and choose the department of each person.',
            ],
            'empty' => 'Departments you add appear here. Without them the team is one list.',
            'related' => ['team_members'],
        ],
    ],
];
