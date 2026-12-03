<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the brands' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/brands',

    'pages' => [
        'brands' => [
            'summary' => 'Uma lista de marcas com logotipo, cor e site, escolhidas nos produtos do catálogo.',
            'about' => 'As marcas não têm páginas próprias no site. Um produto do catálogo aponta para uma delas no campo “Marca”, e a lista de produtos mostra a marca em uma coluna. Escreva a marca uma vez aqui, e cada produto a escolhe na lista.',
            'steps' => [
                'Adicione uma marca: nome, logotipo e site.',
                'Abra um produto no catálogo e escolha a marca no campo “Marca”.',
            ],
            'empty' => 'As marcas que você adicionar aparecem aqui, prontas para serem escolhidas em um produto.',
            'related' => ['catalog_products'],
        ],
    ],
];
