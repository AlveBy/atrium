<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Mensagens para Telegram, Slack e WhatsApp quando algo acontece no site.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Para onde vão as mensagens: um bot do Telegram, um canal do Slack ou um número do WhatsApp, com seu token e destinatários.',
            'about' => 'Um canal é uma conta de mensageiro deste site e os chats, canais ou números para os quais ele escreve. O token é guardado criptografado e nunca mais é exibido. Um canal não envia nada sozinho; uma regra decide quais eventos vão para ele.',
            'steps' => [
                'Clique em “Adicionar um canal”, escolha o mensageiro e cole o token que recebeu dele.',
                'Liste os destinatários, um por linha, e salve.',
                'Abra o canal e clique em “Enviar uma mensagem de teste” para ver se ela chega.',
            ],
            'empty' => 'Os canais aparecem aqui quando você adiciona um bot do Telegram, um canal do Slack ou um número do WhatsApp.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Quais eventos são enviados e para quais canais: novos envios de formulários, pedidos, incidentes do monitoramento, trocas com falha.',
            'about' => 'Uma regra espera os eventos escolhidos e envia cada um para seus canais, com um link para o registro. Ela age com as permissões do seu autor, então um evento de um módulo que o autor não pode ver não é enviado. Cada envio é uma linha no registro de integrações, onde também se lê a causa de uma falha.',
            'steps' => [
                'Adicione primeiro um canal e depois clique em “Adicionar uma regra”.',
                'Escolha os eventos e os canais e salve.',
                'Deixe o texto da mensagem vazio para enviar todos os valores do evento, ou escreva o seu com valores como {fields.email}.',
            ],
            'empty' => 'As regras aparecem aqui quando você escolhe quais eventos vão para quais canais.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Suas contas do Telegram e do Slack, vinculadas para você responder ao chat do site pelo mensageiro.',
            'about' => 'Quando uma mensagem do chat chega ao Telegram ou ao Slack, a sua resposta no mensageiro vai para o visitante em seu nome, se a sua conta lá estiver vinculada aqui. O chat continua verificando se você pode responder aos chats deste site. Ao desvincular, isso para na hora.',
            'steps' => [
                'Clique em “Obter um código”.',
                'Envie a linha com o código ao bot do site no Telegram, ou ao app dele no Slack, em poucos minutos.',
                'Responda no mensageiro à próxima mensagem do chat enviada pelo bot: o visitante vê a sua resposta.',
            ],
            'empty' => 'Suas contas aparecem aqui assim que você enviar um código ao bot.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
