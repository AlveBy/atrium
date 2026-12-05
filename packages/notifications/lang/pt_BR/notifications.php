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
        'connect' => 'Conectar respostas',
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
        'reply_secret' => 'Signing secret (respostas do Slack)',
    ],
    'hints' => [
        'token' => 'Telegram: o token do bot do @BotFather. Slack: o endereço do webhook de entrada, ou um token de bot (xoxb-…) quando há canais indicados abaixo. WhatsApp: o token de acesso da Cloud API. Fica armazenado criptografado e não é exibido de novo; deixe em branco para manter o salvo.',
        'recipient' => 'Um por linha. Telegram: ids de chat (o bot precisa estar no grupo). Slack com token de bot: ids de canal. WhatsApp: números de telefone com o código do país.',
        'sender' => 'Somente WhatsApp: o id do número de telefone comercial no Meta.',
        'template' => 'Somente WhatsApp: um modelo aprovado com um parâmetro, {{1}}, e o idioma dele: atrium_alert:pt_BR.',
        'template_text' => 'Vazio: todos os valores do evento, um por linha. Caso contrário, o seu texto, em que {fields.email} ou {page_url} é substituído pelo valor do evento.',
        'reply_secret' => 'Só Slack, para respostas: o Signing Secret de Basic Information do seu app do Slack. O Telegram não precisa de nada aqui: “Conectar respostas” configura tudo. Fica armazenado criptografado; deixe vazio para manter o salvo.',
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

    'replies' => [
        'none' => 'Este mensageiro não envia respostas de volta.',
        'failed' => 'As respostas não estão conectadas: :error',
        'telegram_connected' => 'As respostas estão conectadas: responda às mensagens do bot no Telegram e elas voltam para cá.',
        'slack_webhook' => 'As respostas precisam de um token de bot e de canais, não de um webhook de entrada.',
        'slack_secret' => 'Primeiro informe o Signing Secret do seu app do Slack e salve o canal.',
        'slack_connect' => 'No seu app do Slack, abra Event Subscriptions, ative-as, informe :url como Request URL e inscreva o bot em message.channels, message.groups e message.im.',
        'linked' => 'Vinculado a :name no painel. Suas respostas às mensagens do bot agora contam como respostas dessa pessoa.',
        'bad_code' => 'Este código está errado ou expirou. Obtenha um novo no painel, em Notificações → Meus mensageiros.',
        'link_first' => 'Vincule primeiro a sua conta: obtenha um código no painel, em Notificações → Meus mensageiros, e envie /link CODE aqui.',
    ],

    'permissions' => [
        'reply' => 'Responder a partir de um mensageiro',
    ],

    'messengers' => [
        'title' => 'Meus mensageiros',
        'hint' => 'Vincule sua conta do Telegram ou do Slack, e o que você responder ao bot lá vale como seu: a resposta a uma mensagem do chat chega ao visitante.',
        'linked_title' => 'Contas vinculadas',
        'none' => 'Nenhum mensageiro foi vinculado ainda.',
        'who' => 'Usuário :id',
        'unlink' => 'Desvincular',
        'link_title' => 'Vincular uma conta',
        'step_code' => 'Clique em “Obter um código”. Ele vale uma única vez e por alguns minutos.',
        'step_telegram' => 'Telegram: envie a linha com o código ao bot do site, em um chat privado ou no grupo em que ele escreve.',
        'step_slack' => 'Slack: envie a mesma linha ao app do site em uma mensagem direta.',
        'code_label' => 'Envie esta linha ao bot em até :minutes minutos:',
        'get_code' => 'Obter um código',
    ],
];
