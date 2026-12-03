<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Comment chaque formulaire part vers Bitrix24 : en lead ou en affaire, et quel champ va où.',
            'about' => 'Dès qu’un webhook est indiqué dans les réglages du module, chaque formulaire part vers Bitrix24 en lead, ses champs placés selon leur type. Une ligne ici change cela pour un formulaire : l’envoyer en affaire avec un contact, placer ses champs vous-même ou le tenir à l’écart de Bitrix24. Chaque envoi est une ligne du journal des échanges.',
            'steps' => [
                'Ouvrez « Modules », cliquez sur « Réglages » pour Bitrix24, collez le « Webhook entrant » et cliquez sur « Vérifier la connexion ».',
                'Cliquez sur « Ajouter un élément » et choisissez le « Formulaire ».',
                'Choisissez « Envoyer comme » et, si la répartition par défaut ne vous convient pas, écrivez dans « Champs » des lignes comme phone = PHONE.',
                'Envoyez le formulaire sur le site et retrouvez sa ligne dans le « Journal des échanges ».',
            ],
            'empty' => 'Sans ligne ici, chaque formulaire part vers Bitrix24 en lead dès que le webhook est indiqué. Ajoutez une ligne pour envoyer un formulaire autrement.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
