<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the theme's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/themes',

    'pages' => [
        'designs' => [
            'summary' => 'Temas que mudam a aparência do site, e modelos de site que adicionam conteúdo pronto a ele.',
            'about' => 'Um tema define a aparência do site escolhido no cabeçalho. Um modelo de site adiciona páginas, menus, formulários e registros de outros módulos, junto com o tema que o acompanha. Nada do que o site já tem é sobrescrito, e toda instalação pode ser desfeita. Só superadmins abrem esta tela.',
            'steps' => [
                'Escolha o site no cabeçalho: tudo aqui se refere a esse site.',
                'Clique em “Ver e instalar” em um tema ou modelo para ver o que ele mudaria.',
                'Clique em “Instalar” e depois veja o site.',
                'Para voltar atrás, clique em “Desfazer” ao lado dele em “Instalado neste site”.',
            ],
            'empty' => 'O que você instalar daqui aparece em “Instalado neste site”, cada um com “Desfazer”.',
            'related' => ['pages', 'menus'],
        ],
    ],
];
