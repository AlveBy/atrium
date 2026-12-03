<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'How each form goes to Bitrix24: as a lead or as a deal, and which field goes where.',
            'about' => 'Once a webhook is set in the module\'s settings, every form goes to Bitrix24 as a lead, its fields placed by their type. A line here changes that for one form: send it as a deal with a contact, place its fields yourself, or keep it out of Bitrix24. Every send is a line of the exchange log.',
            'steps' => [
                'Open Modules, press Settings at Bitrix24, paste the Incoming webhook and press Check connection.',
                'Press Add item and choose the Form.',
                'Choose Send as and, if the defaults do not suit you, write lines such as phone = PHONE in Fields.',
                'Send the form on the site and find its line in the Exchange log.',
            ],
            'empty' => 'With no line here, every form goes to Bitrix24 as a lead once the webhook is set. Add a line to send a form differently.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
