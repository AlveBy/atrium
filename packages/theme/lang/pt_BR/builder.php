<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Texto',
        'picture' => 'Imagem',
        'gallery' => 'Galeria',
        'button' => 'Botão',
        'map' => 'Mapa',
        'list' => 'Lista',
        'card' => 'Cartão',
        'filter' => 'Filtro',
    ],
    'fields' => [
        'html' => 'Texto',
        'image' => 'Imagem',
        'alt' => 'Descrição para leitores de tela',
        'caption' => 'Legenda',
        'link' => 'Link',
        'images' => 'Imagens',
        'label' => 'Texto do botão',
        'style' => 'Aparência',
        'new_tab' => 'Abrir em nova aba',
        'point' => 'Local (latitude, longitude)',
        'zoom' => 'Zoom',
        'address' => 'Endereço',
    ],
    'styles' => [
        'primary' => 'Preenchido',
        'secondary' => 'Contornado',
    ],
    'image' => 'Imagem :number',
    'map' => [
        'invalid_point' => 'Escreva o local como latitude e longitude, por exemplo 48.8584, 2.2945.',
        'open' => 'Abrir o mapa',
        'title' => 'Mapa',
    ],
    'data' => [
        'source' => 'Módulo',
        'record' => 'Registro',
        'per_page' => 'Registros por página',
        'pages' => 'Dividir em páginas',
        'filtered' => 'Seguir o bloco de filtro desta página',
        'sort' => 'Ordenar por',
        'module_order' => 'A ordem do módulo',
        'title' => 'Título',
        'direction' => 'Direção',
        'asc' => 'Crescente',
        'desc' => 'Decrescente',
        'show' => 'Mostrar no cartão',
        'picture' => 'Imagem',
        'date' => 'Data',
        'text' => 'Texto de prévia',
        'only' => 'Mostrar somente',
        'from' => ':field a partir de',
        'to' => ':field até',
        'yes' => 'Sim',
        'no' => 'Não',
        'any' => 'Tanto faz',
        'facets' => 'Filtrar por',
        'empty' => 'Ainda não há nada aqui.',
        'nothing_found' => 'Nada corresponde ao filtro.',
        'apply' => 'Aplicar',
        'reset' => 'Limpar',
        'range_from' => 'De',
        'range_to' => 'Até',
    ],
    'condition' => [
        'group' => 'Visibilidade',
        'label' => 'Mostrar somente quando',
        'hint' => 'Uma fórmula que resulta em sim ou não, por exemplo Language = "pt" ou PARAM("promo") = "1". Se ficar vazio, o bloco aparece sempre. Isto não protege nada: não esconda segredos assim.',
        'problem' => ':label: :message',
        'broken' => 'Os visitantes não veem este bloco: a condição dele tem um erro.',
    ],
];
