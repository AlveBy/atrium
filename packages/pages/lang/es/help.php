<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'Las páginas propias del sitio, como Quiénes somos, Contacto o Envíos, en un árbol que forma sus direcciones.',
            'about' => 'Una página se abre en su propia dirección, a continuación de las de sus páginas superiores: team debajo de about se abre en /about/team. Cada sitio tiene su propio árbol. Una página es un solo texto, o se construye con secciones y bloques en el editor de páginas.',
            'steps' => [
                'Añada una página: un nombre, una dirección y una plantilla, y luego escriba el texto.',
                'Pulse «Subpágina» en una página para añadir otra debajo.',
                'Para una página hecha de bloques, guárdela y pulse «Abrir el editor de página».',
                'Use «Mostrar» y «Ocultar» sobre las páginas marcadas para publicarlas en el sitio o retirarlas.',
            ],
            'empty' => 'Aquí aparecen las páginas que añada. Empiece por las superiores y luego añada sus subpáginas.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
