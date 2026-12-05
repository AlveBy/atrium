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
        'connect' => 'Conectar respuestas',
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
        'reply_secret' => 'Signing secret (respuestas de Slack)',
    ],
    'hints' => [
        'token' => 'Telegram: el token del bot de @BotFather. Slack: la dirección del webhook entrante o un token de bot (xoxb-…) si abajo se indican canales. WhatsApp: el token de acceso de la Cloud API. Se guarda cifrado y no se vuelve a mostrar; déjalo vacío para conservar el guardado.',
        'recipient' => 'Uno por línea. Telegram: ids de chat (el bot debe estar en el grupo). Slack con token de bot: ids de canal. WhatsApp: números de teléfono con prefijo del país.',
        'sender' => 'Solo WhatsApp: el id del número de teléfono de empresa en Meta.',
        'template' => 'Solo WhatsApp: una plantilla aprobada con un parámetro, {{1}}, y su idioma: atrium_alert:es.',
        'template_text' => 'Vacío: todos los valores del evento, uno por línea. Si no, tu texto, donde {fields.email} o {page_url} se sustituye por el valor del evento.',
        'reply_secret' => 'Solo Slack, para las respuestas: el Signing Secret de Basic Information de tu aplicación de Slack. Telegram no necesita nada aquí: «Conectar respuestas» lo configura. Se guarda cifrado; déjalo vacío para conservar el guardado.',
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

    'replies' => [
        'none' => 'Esta aplicación de mensajería no envía respuestas de vuelta.',
        'failed' => 'Las respuestas no están conectadas: :error',
        'telegram_connected' => 'Las respuestas están conectadas: responde a los mensajes del bot en Telegram y llegarán aquí.',
        'slack_webhook' => 'Las respuestas necesitan un token de bot y canales, no un webhook entrante.',
        'slack_secret' => 'Primero introduce el Signing Secret de tu aplicación de Slack y guarda el canal.',
        'slack_connect' => 'En tu aplicación de Slack, abre Event Subscriptions, actívalas, introduce :url como Request URL y suscribe el bot a message.channels, message.groups y message.im.',
        'linked' => 'Vinculado con :name en el panel. Tus respuestas a los mensajes del bot ahora cuentan como suyas.',
        'bad_code' => 'Este código es incorrecto o ha caducado. Obtén uno nuevo en el panel, en Notificaciones → Mis aplicaciones de mensajería.',
        'link_first' => 'Vincula primero tu cuenta: obtén un código en el panel, en Notificaciones → Mis aplicaciones de mensajería, y envía /link CODE aquí.',
    ],

    'permissions' => [
        'reply' => 'Responder desde una aplicación de mensajería',
    ],

    'messengers' => [
        'title' => 'Mis aplicaciones de mensajería',
        'hint' => 'Vincula tu cuenta de Telegram o Slack, y lo que respondas allí al bot cuenta como tuyo: la respuesta a un mensaje del chat llega al visitante.',
        'linked_title' => 'Cuentas vinculadas',
        'none' => 'Aún no hay ninguna aplicación de mensajería vinculada.',
        'who' => 'Usuario :id',
        'unlink' => 'Desvincular',
        'link_title' => 'Vincular una cuenta',
        'step_code' => 'Haz clic en «Obtener un código». Sirve una sola vez y durante unos minutos.',
        'step_telegram' => 'Telegram: envía la línea con el código al bot del sitio, en un chat privado o en el grupo donde escribe.',
        'step_slack' => 'Slack: envía la misma línea a la aplicación del sitio en un mensaje directo.',
        'code_label' => 'Envía esta línea al bot en un plazo de :minutes minutos:',
        'get_code' => 'Obtener un código',
    ],
];
