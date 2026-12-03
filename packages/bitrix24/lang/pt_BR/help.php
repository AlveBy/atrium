<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Como cada formulário vai para o Bitrix24: como lead ou como negócio, e qual campo vai para onde.',
            'about' => 'Depois que o webhook é definido nas configurações do módulo, todo formulário vai para o Bitrix24 como lead, com os campos distribuídos conforme o tipo. Uma linha aqui muda isso para um formulário: enviá-lo como negócio com um contato, distribuir os campos você mesmo ou não enviá-lo ao Bitrix24. Cada envio é uma linha do registro de trocas.',
            'steps' => [
                'Abra “Módulos”, clique em “Configurações” no Bitrix24, cole o “Webhook de entrada” e clique em “Verificar a conexão”.',
                'Clique em “Adicionar item” e escolha o “Formulário”.',
                'Escolha “Enviar como” e, se o padrão não servir, escreva em “Campos” linhas como phone = PHONE.',
                'Envie o formulário no site e encontre a linha dele no “Registro de trocas”.',
            ],
            'empty' => 'Sem nenhuma linha aqui, todo formulário vai para o Bitrix24 como lead assim que o webhook é definido. Adicione uma linha para enviar um formulário de outro jeito.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
