<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Forms that visitors fill in on the site, and what they send.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Forms for the site: their fields, where submissions are mailed, and a module they can write into.',
            'about' => 'A form is built here once and put on any page by its code. What visitors send through it is kept in Submissions and mailed to the addresses in Send submissions to. With Also write into a module, each submission also becomes an unpublished record of that module.',
            'steps' => [
                'Press Add item and give the form a name and a code, such as contact.',
                'Add fields under Fields: pick a type, then set its label and whether it is required.',
                'Fill in Send submissions to with the addresses that should get each submission.',
                'Put the form on a page: with Insert a form or a snippet in the text editor, or the snippet under On a site.',
            ],
            'empty' => 'Forms you create appear here. A form shows on the site once it is put on a page.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'What visitors sent through the site\'s forms, newest first. Read-only.',
            'about' => 'A submission keeps the fields with their labels as they were when it was sent, the page it came from, the language, the IP address and the browser. When the form writes into a module, Record names the record that was made, or says why there is none.',
            'steps' => [
                'Open a submission to read everything that was sent.',
                'Search by the form\'s name to see the submissions of one form.',
                'To get submissions by mail, fill in Send submissions to on the form.',
            ],
            'empty' => 'Submissions appear here when visitors send a form on the site.',
            'related' => ['forms'],
        ],
    ],
];
