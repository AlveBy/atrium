<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Notificações',

    'modules' => [
        'channels' => 'Canais',
        'rules' => 'Regras',
    ],
    'create' => [
        'channel' => 'Adicionar um canal',
        'rule' => 'Adicionar uma regra',
    ],
    'actions' => [
        'test' => 'Enviar uma mensagem de teste',
    ],

    'fields' => [
        'name' => 'Nome',
        'driver' => 'Mensageiro',
        'token' => 'Token',
        'recipient' => 'Destinatários',
        'sender' => 'Remetente (WhatsApp)',
        'template' => 'Modelo (WhatsApp)',
        'events' => 'Eventos',
        'channels' => 'Canais',
        'template_text' => 'Texto da mensagem',
    ],
    'hints' => [
        'token' => 'Telegram: o token do bot do @BotFather. Slack: o endereço do webhook de entrada, ou um token de bot (xoxb-…) quando há canais indicados abaixo. WhatsApp: o token de acesso da Cloud API. Fica armazenado criptografado e não é exibido de novo; deixe em branco para manter o salvo.',
        'recipient' => 'Um por linha. Telegram: ids de chat (o bot precisa estar no grupo). Slack com token de bot: ids de canal. WhatsApp: números de telefone com o código do país.',
        'sender' => 'Somente WhatsApp: o id do número de telefone comercial no Meta.',
        'template' => 'Somente WhatsApp: um modelo aprovado com um parâmetro, {{1}}, e o idioma dele: atrium_alert:pt_BR.',
        'template_text' => 'Vazio: todos os valores do evento, um por linha. Caso contrário, o seu texto, em que {fields.email} ou {page_url} é substituído pelo valor do evento.',
    ],

    'errors' => [
        'driver' => 'Este mensageiro não está instalado.',
        'token' => 'Informe o token.',
        'recipient' => 'Informe pelo menos um destinatário.',
        'telegram_token' => 'Um token de bot do Telegram tem este formato: 123456789:AAE….',
        'slack_webhook' => 'Sem canais, informe o endereço de um webhook de entrada do Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Com canais indicados, informe um token de bot do Slack (xoxb-…).',
        'whatsapp_sender' => 'Informe o id do número de telefone comercial: somente dígitos.',
        'whatsapp_recipient' => 'Informe os números com o código do país, somente dígitos: +375291234567.',
        'whatsapp_template' => 'Informe o nome do modelo em letras minúsculas, dígitos e _, seguido de dois-pontos e do idioma, se não for en_US.',
        'events' => 'Eventos desconhecidos: :events.',
        'channels' => 'Escolha canais deste site.',
    ],

    'message' => [
        'open' => 'Abrir no painel de administração',
        'yes' => 'sim',
        'no' => 'não',
    ],

    'test' => [
        'title' => 'Mensagem de teste',
        'line' => 'O canal está configurado: :site vai escrever aqui.',
        'sent' => 'A mensagem de teste foi enviada.',
        'failed' => 'A mensagem de teste não foi enviada: :error',
    ],
];
