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
            'summary' => 'Inicio de sesión con Google, Yandex, Apple, Telegram y otros servicios, en el panel y en la cuenta personal.',
            'about' => '«Proveedores» enumera los servicios y permite configurar cada uno y activar su botón. «Cuentas vinculadas» muestra los servicios vinculados a su propia cuenta. Nadie queda registrado en el panel de esta forma: una cuenta social solo inicia la sesión de un administrador que ya existe y está activo.',
            'steps' => [
                'En «Proveedores», pulse «Configurar» junto a un servicio y copie sus «URL de redirección» en la aplicación que registre allí.',
                'Pegue el «Client ID» y el «Client secret» que le dio el servicio.',
                'Marque dónde debe aparecer el botón, en el «Panel de administración» o en la «Cuenta personal», y guarde.',
                'Los administradores vinculan sus cuentas en «Cuentas vinculadas», lo que es necesario para Microsoft, Entra ID, VK ID y Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
