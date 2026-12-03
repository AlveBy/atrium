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
            'summary' => 'As páginas próprias do site, como Quem somos, Contato ou Entrega, em uma árvore que forma os seus endereços.',
            'about' => 'Uma página abre no seu próprio endereço, depois dos endereços das páginas pai: team abaixo de about abre em /about/team. Cada site tem sua própria árvore. Uma página é um único texto, ou é montada com seções e blocos no editor de página.',
            'steps' => [
                'Adicione uma página: um nome, um endereço e um modelo, e depois escreva o texto.',
                'Clique em “Subpágina” em uma página para adicionar uma abaixo dela.',
                'Para uma página feita de blocos, salve-a e clique em “Abrir o editor de página”.',
                'Use “Mostrar” e “Ocultar” nas páginas marcadas para colocá-las no site ou tirá-las.',
            ],
            'empty' => 'As páginas que você adicionar aparecem aqui. Comece pelas principais e depois adicione as subpáginas.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
