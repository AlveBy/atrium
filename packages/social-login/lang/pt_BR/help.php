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
            'summary' => 'Login com Google, Yandex, Apple, Telegram e outros serviços, no painel e na conta pessoal.',
            'about' => '“Provedores” lista os serviços e permite configurar cada um e ativar o botão dele. “Contas vinculadas” mostra os serviços vinculados à sua própria conta. Ninguém é cadastrado no painel dessa forma: uma conta social só dá acesso a um administrador que já existe e está ativo.',
            'steps' => [
                'Em “Provedores”, clique em “Configurar” ao lado de um serviço e copie as “URLs de redirecionamento” para o app que você registrar lá.',
                'Cole o “Client ID” e o “Client secret” que o serviço forneceu.',
                'Marque onde o botão deve aparecer, no painel administrativo ou na conta pessoal, e salve.',
                'Os administradores vinculam suas contas em “Contas vinculadas”, o que é necessário para Microsoft, Entra ID, VK ID e Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
