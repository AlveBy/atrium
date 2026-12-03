<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Os produtos que o site vende: com preços e imagens, organizados em uma árvore de seções.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Os produtos do catálogo: preço, código do artigo, imagens, textos e especificações.',
            'about' => 'Um produto pertence a uma seção do catálogo e tem uma página própria no site. Com os módulos Marcas e Lojas instalados, o formulário dele também tem o campo “Marca” e a lista “Onde comprar”. Uma tabela de preços de um fornecedor pode ser carregada com “Importação”.',
            'steps' => [
                'Crie primeiro as seções do catálogo.',
                'Adicione um produto: nome, preço e código do artigo na aba “Geral”.',
                'Adicione uma imagem e um texto nas abas “Prévia” e “Detalhes”.',
                'Escolha a seção dele na aba “Seções” e salve.',
            ],
            'empty' => 'Os produtos aparecem aqui depois de adicionados à mão ou carregados de um arquivo com “Importação”.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'A árvore de seções em que os produtos são organizados, como Computadores e Notebooks.',
            'about' => 'Uma seção pode ficar dentro de outra, com quantos níveis forem necessários. Cada uma tem uma página própria no site que lista seus produtos, e o código dela vira parte do endereço. Um produto é colocado em uma seção no próprio formulário dele.',
            'steps' => [
                'Crie as seções principais, deixando “Seção pai” vazio.',
                'Adicione as seções abaixo delas e escolha a seção pai de cada uma.',
                'Defina a ordem em que elas aparecem.',
            ],
            'empty' => 'As seções que você criar aparecem aqui. Os produtos são organizados nelas, então comece pelas seções.',
            'related' => ['catalog_products'],
        ],
    ],
];
