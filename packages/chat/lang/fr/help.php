<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Conversations avec les visiteurs de ce site, depuis le bouton de chat de ses pages.',
            'about' => 'Un visiteur écrit depuis n’importe quelle page du site, et la conversation attend ici une personne. Tant que cet écran est ouvert dans un onglet, le site indique que quelqu’un est en ligne. Les conversations sont conservées dans la base de données du site et supprimées après le nombre de jours défini dans les réglages du module.',
            'steps' => [
                'Activez le chat pour ce site dans les réglages du module, sous Modules.',
                'Gardez cet écran ouvert et cliquez sur « Activer le son et les notifications » pour être averti des nouvelles conversations.',
                'Ouvrez une conversation en attente, cliquez sur « Prendre » et répondez.',
            ],
            'empty' => 'Les conversations apparaissent ici dès qu’un visiteur écrit dans le chat du site.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
