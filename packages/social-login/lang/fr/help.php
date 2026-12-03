<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'La connexion avec Google, Yandex, Apple, Telegram et d’autres services, au panneau et à l’espace personnel.',
            'about' => '« Fournisseurs » liste les services et permet de configurer chacun et d’activer son bouton. « Comptes liés » montre les services liés à votre propre compte. Personne n’est inscrit au panneau de cette façon : un compte social ne connecte qu’un administrateur déjà existant et actif.',
            'steps' => [
                'Dans « Fournisseurs », cliquez sur « Configurer » à côté d’un service et copiez ses « URL de redirection » dans l’application que vous y enregistrez.',
                'Collez le « Client ID » et le « Client secret » que le service vous a donnés.',
                'Cochez où le bouton doit apparaître, le « Panneau d’administration » ou l’« Espace personnel », puis enregistrez.',
                'Les administrateurs lient leurs comptes dans « Comptes liés », ce qui est nécessaire pour Microsoft, Entra ID, VK ID et Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
