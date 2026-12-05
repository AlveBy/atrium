<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Visitante n.º :id',
    'pruned' => 'Conversas antigas excluídas: :count.',

    'permissions' => [
        'view' => 'Ler as conversas do chat',
        'update' => 'Responder às conversas do chat',
    ],

    'system' => [
        'joined' => ':name entrou na conversa.',
        'closed' => 'A conversa foi encerrada.',
    ],

    'errors' => [
        'too_many' => 'Mensagens demais. Aguarde um minuto.',
        'blocked' => 'Você não pode mais escrever neste chat.',
        'closed' => 'Esta conversa está encerrada.',
        'full' => 'Esta conversa ficou longa demais. Comece uma nova.',
    ],

    'events' => [
        'started' => 'Um visitante iniciou um chat',
        'received' => 'Um visitante escreveu no chat e ninguém está respondendo',
        'closed' => 'Uma conversa do chat foi encerrada',
    ],

    'settings' => [
        'description' => 'Um botão de chat em todas as páginas deste site. Os operadores respondem em “Chat”, no painel.',
        'enabled' => 'Mostrar o chat neste site',
        'enabled_hint' => 'O botão aparece em todas as páginas do site, nunca no painel.',
        'button' => 'Texto do botão',
        'button_hint' => 'Vazio: “Chat” no idioma da página.',
        'corner' => 'Canto',
        'corners' => [
            'right' => 'Embaixo à direita',
            'left' => 'Embaixo à esquerda',
        ],
        'greeting' => 'Saudação',
        'greeting_hint' => 'A primeira linha que o visitante vê. Vazio: uma saudação curta no idioma da página.',
        'offline_text' => 'Texto quando ninguém está online',
        'offline_text_hint' => 'Vazio: “Estamos offline. Deixe seu e-mail ou telefone e responderemos.”',
        'ask_contact' => 'Pedir nome e e-mail ou telefone',
        'ask' => [
            'never' => 'Nunca',
            'offline' => 'Quando ninguém está online',
            'always' => 'Sempre, antes da primeira mensagem',
        ],
        'privacy' => 'Aviso de privacidade',
        'privacy_hint' => 'Exibido abaixo dos campos de contato: o que você faz com o endereço e um link para a política de privacidade.',
        'retention_days' => 'Manter as conversas por (dias)',
        'retention_days_hint' => 'As conversas em que ninguém escreve há mais tempo são excluídas toda noite, junto com as mensagens.',
        'transport' => 'Como as respostas chegam',
        'transport_hint' => 'O polling funciona em qualquer hospedagem: o widget pergunta a cada poucos segundos. Reverb ou Pusher entregam na hora por meio de um WebSocket; se o servidor cair, o chat volta sozinho ao polling.',
        'transports' => [
            'polling' => 'Polling (qualquer hospedagem)',
            'reverb' => 'Reverb neste servidor',
            'pusher' => 'Pusher ou um servidor compatível',
        ],
        'app_id' => 'ID do aplicativo',
        'keys_hint' => 'Deixe as chaves vazias para usar REVERB_* ou PUSHER_* do .env do servidor.',
        'key' => 'Chave',
        'secret' => 'Secret',
        'host' => 'Host',
        'host_hint' => 'Onde o servidor WebSocket responde, sem https://. Para o próprio Pusher, deixe vazio e preencha o cluster.',
        'port' => 'Porta',
        'scheme' => 'Conexão',
        'cluster' => 'Cluster',
        'cluster_hint' => 'Somente para o Pusher, por exemplo eu ou mt1.',
        'check' => 'Verificar a conexão',
        'check_ok' => 'O servidor WebSocket aceitou as chaves.',
        'check_polling' => 'Este site usa polling ou nem todas as chaves foram preenchidas: não há nada para verificar.',
        'check_failed' => 'O servidor WebSocket não aceitou o evento (resposta :status). Verifique as chaves, o host e a porta.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Olá! Como podemos ajudar você?',
        'offline' => 'Estamos offline. Deixe seu e-mail ou telefone e responderemos.',
        'online' => 'Online: respondemos em poucos minutos',
        'closed' => 'A conversa foi encerrada. Sua próxima mensagem iniciará uma nova.',
        'closed_notice' => 'Esta conversa está encerrada. Envie sua mensagem novamente para iniciar uma nova.',
        'blocked' => 'Você não pode mais escrever neste chat.',
        'placeholder' => 'Sua mensagem',
        'send' => 'Enviar',
        'sending' => 'Enviando…',
        'failed' => 'Não enviada. Tente novamente.',
        'name' => 'Seu nome',
        'contact' => 'E-mail ou telefone',
        'contact_purpose' => 'Para que possamos responder a você mesmo que saia do site.',
        'close' => 'Fechar o chat',
        'menu' => 'Mais',
        'forget' => 'Esqueça-me: excluir esta conversa',
        'forget_confirm' => 'Excluir agora esta conversa e todas as mensagens?',
        'you' => 'Você',
        'operator' => 'Operador',
        'unread' => 'Mensagens não lidas: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'pelo Telegram',
            'slack' => 'pelo Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Conversas com os visitantes deste site. Enquanto esta tela estiver aberta, o site mostra que há alguém online.',
        'filter' => 'Mostrar',
        'filters' => [
            'waiting' => 'Aguardando',
            'mine' => 'Minhas',
            'open' => 'Todas as abertas',
            'closed' => 'Encerradas',
        ],
        'list' => 'Conversas',
        'conversation' => 'Conversa',
        'empty' => 'Nenhuma conversa aqui.',
        'choose' => 'Escolha uma conversa à esquerda.',
        'unread' => 'nova',
        'states' => [
            'waiting' => 'Aguardando uma pessoa',
            'operator' => 'Atendida por :name',
            'closed' => 'Encerrada',
        ],
        'operator' => 'Operador',
        'contact' => 'Contato',
        'page' => 'Página',
        'language' => 'Idioma',
        'take' => 'Assumir',
        'close' => 'Encerrar',
        'close_confirm' => 'Encerrar esta conversa?',
        'block' => 'Bloquear',
        'block_confirm' => 'Bloquear este visitante? As novas mensagens dele nesta conversa serão recusadas.',
        'reply' => 'Sua resposta',
        'send' => 'Enviar',
        'sending' => 'Enviando…',
        'failed' => 'Algo deu errado. Tente novamente.',
        'seen' => 'Visto',
        'read_only' => 'Você pode ler as conversas, mas não responder.',
        'alerts' => 'Ativar som e notificações',
        'alerts_on' => 'Som e notificações ativados',
        'alert_title' => 'Nova conversa no chat',
        'alert_body' => 'Um visitante está aguardando uma resposta.',
    ],

    'replies' => [
        'forbidden' => 'Você não pode responder ao chat deste site, então o visitante não recebeu esta resposta.',
        'closed' => 'Esta conversa está encerrada, então o visitante não recebeu esta resposta.',
    ],
];
