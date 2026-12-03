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
            'summary' => 'Temas que cambian el aspecto del sitio y plantillas de sitio que le añaden contenido listo.',
            'about' => 'Un tema define el aspecto del sitio elegido en la cabecera. Una plantilla de sitio añade páginas, menús, formularios y registros de otros módulos, con el tema que la acompaña. No se sobrescribe nada de lo que el sitio ya tiene, y cada instalación se puede deshacer. Solo los superadmins abren esta pantalla.',
            'steps' => [
                'Elija el sitio en la cabecera: todo lo de aquí se refiere a ese sitio.',
                'Pulse «Ver e instalar» en un tema o una plantilla para ver qué cambiaría.',
                'Pulse «Instalar» y luego mire el sitio.',
                'Para deshacerlo, pulse «Deshacer» junto a él en «Instalado en este sitio».',
            ],
            'empty' => 'Lo que instale desde aquí aparece en «Instalado en este sitio», cada cosa con «Deshacer».',
            'related' => ['pages', 'menus'],
        ],
    ],
];
