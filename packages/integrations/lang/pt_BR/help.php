<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Cada troca com o 1C, o Bitrix24 e outros sistemas: o que foi feito, como terminou e por que falhou.',
            'about' => 'Cada tentativa de um conector é uma linha. Uma chamada que falha é repetida, cinco tentativas ao todo, e quando a última falha os administradores recebem um e-mail. As linhas mais antigas que o número de dias definido nas configurações do módulo são excluídas toda noite.',
            'steps' => [
                'Filtre por “Integração” para ver um conector, ou por “Resultado” para encontrar as falhas.',
                'Abra uma linha para ler a mensagem inteira e o erro.',
                'Defina os “E-mails de alerta” e por quanto tempo o registro é guardado nas configurações de “Integrações”, em “Módulos”.',
            ],
            'empty' => 'As linhas aparecem aqui quando um conector, como o Bitrix24 ou o 1C, troca dados com outro sistema.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
