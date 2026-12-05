<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Conversas com os visitantes deste site, a partir do botão de chat nas páginas dele.',
            'about' => 'Um visitante escreve de qualquer página do site, e a conversa aguarda aqui por uma pessoa. Enquanto esta tela estiver aberta em uma aba, o site mostra que há alguém online. As conversas ficam guardadas no banco de dados do próprio site e são excluídas após o número de dias definido nas configurações do módulo.',
            'steps' => [
                'Ative o chat deste site nas configurações do módulo, em Módulos.',
                'Deixe esta tela aberta e clique em “Ativar som e notificações” para saber de novas conversas.',
                'Abra uma conversa em espera, clique em “Assumir” e responda.',
            ],
            'empty' => 'As conversas aparecem aqui assim que um visitante escreve no chat do site.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
