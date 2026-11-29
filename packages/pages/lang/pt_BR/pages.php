<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Páginas',
    'create' => 'Adicionar página',
    'root' => 'Nível superior',
    'actions' => [
        'subpage' => 'Subpágina',
        'show' => 'Mostrar',
        'hide' => 'Ocultar',
        'shown' => ':count página está visível no site.|:count páginas estão visíveis no site.',
        'hidden' => ':count página está oculta no site.|:count páginas estão ocultas no site.',
    ],
    'fields' => [
        'name' => 'Nome',
        'code' => 'Endereço',
        'parent' => 'Página pai',
        'template' => 'Modelo',
        'content' => 'Texto',
        'layout' => 'Seções e blocos',
        'updated_at' => 'Alterada',
        'preview' => 'Na busca e ao compartilhar',
        'old_addresses' => 'Endereços antigos',
        'menu_places' => 'Posição nos menus',
    ],
    'tabs' => [
        'menus' => 'Menus',
    ],
    'hints' => [
        'code' => 'A última parte do endereço da página. Páginas sob o mesmo pai precisam de endereços diferentes.',
        'layout' => 'Uma página com seções é exibida a partir delas, e não do texto. Exclua todas as seções para exibir o texto novamente. Um modelo de landing page traz o próprio título: escolha para ele o modelo de página “Largura total, sem título”.',
        'old_addresses' => 'Visitantes e buscadores são enviados destes endereços para esta página. Quando uma página publicada ganha um novo endereço, o antigo é adicionado aqui automaticamente.',
        'menu_places' => 'Onde os visitantes encontram um link para esta página. Salvo junto com a página.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Digite o endereço antigo, por exemplo /pagina-antiga.',
            'status' => 'Escolha como redirecionar: 301, 302, 307 ou 308.',
            'home' => 'A página inicial não pode ser redirecionada daqui.',
            'own' => ':source é o endereço desta página.',
            'page' => 'Em :source abre outra página.',
            'taken' => ':source já redireciona para :target. Altere em SEO → Redirecionamentos.',
            'loop' => 'O redirecionamento entraria em ciclo: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Página',
        'children' => 'Página com suas subpáginas',
        'landing' => 'Largura total, sem título',
    ],
    'errors' => [
        'code_taken' => 'Outra página sob o mesmo pai já tem este endereço.',
    ],
];
