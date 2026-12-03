<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Cada troca em que o 1C enviou o catálogo ao site: o que chegou, o que foi atualizado, o que falhou.',
            'about' => 'O 1C envia seções, produtos, preços e estoque pela troca CommerceML, e eles entram no catálogo. Os produtos são reconhecidos pelo identificador do 1C, então a troca seguinte os atualiza em vez de criar cópias. Excluir uma execução não muda mais nada no site.',
            'steps' => [
                'Abra “Módulos”, clique em “Configurações” no 1C e defina o “Login” e a “Senha” da troca.',
                'No 1C, informe o endereço de troca mostrado ali com o mesmo login e a mesma senha, e rode a exportação do catálogo.',
                'Abra uma execução para ver todos os números dela e as primeiras linhas dos erros.',
            ],
            'empty' => 'As execuções aparecem aqui quando o 1C envia o catálogo ao site. Configure primeiro a troca no 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
