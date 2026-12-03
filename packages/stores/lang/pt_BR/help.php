<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Suas lojas e escritórios: endereço, telefones, e-mail e um ponto no mapa.',
            'about' => 'Cada loja tem uma página própria no site, com endereço, telefones e mapa. Com o catálogo instalado, um produto indica no campo “Onde comprar” as lojas em que pode ser comprado.',
            'steps' => [
                'Adicione uma loja: nome, endereço e telefones.',
                'Marque o local no campo “No mapa”.',
                'Abra um produto no catálogo e escolha esta loja em “Onde comprar”.',
            ],
            'empty' => 'As lojas que você adicionar aparecem aqui, cada uma com sua página no site.',
            'related' => ['catalog_products'],
        ],
    ],
];
