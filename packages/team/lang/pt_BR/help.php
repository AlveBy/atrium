<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'As pessoas da organização, agrupadas em departamentos, cada uma com uma página no site.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'As pessoas da organização: foto, cargo, biografia e contatos, cada uma com uma página no site.',
            'about' => 'Uma pessoa pertence a um departamento, e o código dela forma o endereço da sua página. A página da equipe no site lista as pessoas ativas sob seus departamentos, na ordem de “Ordem”. Nomes, cargos e textos são escritos em cada idioma de conteúdo.',
            'steps' => [
                'Adicione primeiro os departamentos, se as pessoas forem agrupadas.',
                'Clique em “Adicionar pessoa” e preencha o nome, o cargo e o departamento.',
                'Envie uma foto, escreva a descrição curta e a biografia, e adicione um e-mail ou um telefone.',
                'Defina “Ordem” para ordenar as pessoas dentro do departamento.',
            ],
            'empty' => 'As pessoas que você adicionar aparecem aqui e na página da equipe no site. Se for agrupá-las, comece pelos departamentos.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Departamentos que agrupam as pessoas da equipe no site, na ordem que você definir.',
            'about' => 'Na página da equipe no site, as pessoas aparecem sob o nome do seu departamento, e os departamentos seguem a ordem de “Ordem”. As pessoas sem departamento ficam por último.',
            'steps' => [
                'Clique em “Adicionar departamento” e dê um nome a ele.',
                'Defina “Ordem” para posicioná-lo entre os outros: quanto menor o número, mais acima ele fica.',
                'Abra “Equipe” e escolha o departamento de cada pessoa.',
            ],
            'empty' => 'Os departamentos que você adicionar aparecem aqui. Sem eles, a equipe é uma única lista.',
            'related' => ['team_members'],
        ],
    ],
];
