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
        'notifications' => 'Mensajes a Telegram, Slack y WhatsApp cuando algo ocurre en el sitio.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Adónde van los mensajes: un bot de Telegram, un canal de Slack o un número de WhatsApp, con su token y destinatarios.',
            'about' => 'Un canal es una cuenta de mensajería de este sitio y los chats, canales o números a los que escribe. El token se guarda cifrado y no se vuelve a mostrar. Un canal no envía nada por sí mismo; una regla decide qué eventos le llegan.',
            'steps' => [
                'Haga clic en «Añadir un canal», elija el servicio de mensajería y pegue el token que obtuvo de él.',
                'Escriba los destinatarios, uno por línea, y guarde.',
                'Abra el canal y haga clic en «Enviar un mensaje de prueba» para comprobar que llega.',
            ],
            'empty' => 'Los canales aparecen aquí cuando añade un bot de Telegram, un canal de Slack o un número de WhatsApp.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Qué eventos se envían y a qué canales: nuevas entradas de formularios, pedidos, incidentes de monitorización, intercambios fallidos.',
            'about' => 'Una regla espera los eventos que elija y envía cada uno a sus canales, con un enlace al registro. Actúa con los permisos de su autor, así que un evento de un módulo que el autor no puede ver no se envía. Cada envío es una línea en el registro de integraciones, donde también se lee la causa de un fallo.',
            'steps' => [
                'Añada primero un canal y luego haga clic en «Añadir una regla».',
                'Elija los eventos y los canales, y guarde.',
                'Deje vacío el texto del mensaje para enviar todos los valores del evento, o escriba el suyo con valores como {fields.email}.',
            ],
            'empty' => 'Las reglas aparecen aquí cuando elige qué eventos van a qué canales.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Sus cuentas de Telegram y Slack, vinculadas para que pueda responder al chat del sitio desde el servicio de mensajería.',
            'about' => 'Cuando un mensaje del chat llega a Telegram o Slack, su respuesta en el servicio de mensajería llega al visitante en su nombre, si su cuenta allí está vinculada aquí. El chat sigue comprobando que usted puede responder a los chats de este sitio. Al desvincular, se detiene de inmediato.',
            'steps' => [
                'Haga clic en «Obtener un código».',
                'Envíe la línea con el código al bot del sitio en Telegram, o a su aplicación en Slack, en unos minutos.',
                'Responda en el servicio de mensajería al siguiente mensaje del chat que envíe el bot: el visitante verá su respuesta.',
            ],
            'empty' => 'Sus cuentas aparecerán aquí cuando envíe un código al bot.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
