<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Notificaciones',

    'modules' => [
        'channels' => 'Canales',
        'rules' => 'Reglas',
    ],
    'create' => [
        'channel' => 'Añadir un canal',
        'rule' => 'Añadir una regla',
    ],
    'actions' => [
        'test' => 'Enviar un mensaje de prueba',
    ],

    'fields' => [
        'name' => 'Nombre',
        'driver' => 'Aplicación de mensajería',
        'token' => 'Token',
        'recipient' => 'Destinatarios',
        'sender' => 'Remitente (WhatsApp)',
        'template' => 'Plantilla (WhatsApp)',
        'events' => 'Eventos',
        'channels' => 'Canales',
        'template_text' => 'Texto del mensaje',
    ],
    'hints' => [
        'token' => 'Telegram: el token del bot de @BotFather. Slack: la dirección del webhook entrante o un token de bot (xoxb-…) si abajo se indican canales. WhatsApp: el token de acceso de la Cloud API. Se guarda cifrado y no se vuelve a mostrar; déjalo vacío para conservar el guardado.',
        'recipient' => 'Uno por línea. Telegram: ids de chat (el bot debe estar en el grupo). Slack con token de bot: ids de canal. WhatsApp: números de teléfono con prefijo del país.',
        'sender' => 'Solo WhatsApp: el id del número de teléfono de empresa en Meta.',
        'template' => 'Solo WhatsApp: una plantilla aprobada con un parámetro, {{1}}, y su idioma: atrium_alert:es.',
        'template_text' => 'Vacío: todos los valores del evento, uno por línea. Si no, tu texto, donde {fields.email} o {page_url} se sustituye por el valor del evento.',
    ],

    'errors' => [
        'driver' => 'Esta aplicación de mensajería no está instalada.',
        'token' => 'Introduce el token.',
        'recipient' => 'Indica al menos un destinatario.',
        'telegram_token' => 'Un token de bot de Telegram tiene este aspecto: 123456789:AAE….',
        'slack_webhook' => 'Sin canales, introduce la dirección de un webhook entrante de Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Si se indican canales, introduce un token de bot de Slack (xoxb-…).',
        'whatsapp_sender' => 'Introduce el id del número de teléfono de empresa: solo dígitos.',
        'whatsapp_recipient' => 'Introduce los números con prefijo del país, solo dígitos: +375291234567.',
        'whatsapp_template' => 'Introduce el nombre de la plantilla en minúsculas, dígitos y _, seguido de dos puntos y su idioma si no es en_US.',
        'events' => 'Eventos desconocidos: :events.',
        'channels' => 'Elige canales de este sitio.',
    ],

    'message' => [
        'open' => 'Abrir en el panel de administración',
        'yes' => 'sí',
        'no' => 'no',
    ],

    'test' => [
        'title' => 'Mensaje de prueba',
        'line' => 'El canal está configurado: :site escribirá aquí.',
        'sent' => 'El mensaje de prueba se ha enviado.',
        'failed' => 'El mensaje de prueba no se ha enviado: :error',
    ],
];
