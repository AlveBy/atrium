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
    'pruned' => 'Conversaciones antiguas eliminadas: :count.',

    'permissions' => [
        'view' => 'Leer las conversaciones del chat',
        'update' => 'Responder a las conversaciones del chat',
    ],

    'system' => [
        'joined' => ':name se ha unido a la conversación.',
        'closed' => 'La conversación está cerrada.',
    ],

    'errors' => [
        'too_many' => 'Demasiados mensajes. Espera un minuto.',
        'blocked' => 'Ya no puedes escribir en este chat.',
        'closed' => 'Esta conversación está cerrada.',
        'full' => 'Esta conversación es demasiado larga. Inicia una nueva.',
    ],

    'events' => [
        'started' => 'Un visitante inició un chat',
        'received' => 'Un visitante escribió en el chat y nadie responde',
        'closed' => 'Se cerró una conversación del chat',
    ],

    'settings' => [
        'description' => 'Un botón de chat en todas las páginas de este sitio. Los operadores responden en “Chat”, dentro del panel.',
        'enabled' => 'Mostrar el chat en este sitio',
        'enabled_hint' => 'El botón aparece en todas las páginas del sitio, nunca en el panel.',
        'button' => 'Texto del botón',
        'button_hint' => 'Vacío: “Chat” en el idioma de la página.',
        'corner' => 'Esquina',
        'corners' => [
            'right' => 'Abajo a la derecha',
            'left' => 'Abajo a la izquierda',
        ],
        'greeting' => 'Saludo',
        'greeting_hint' => 'La primera línea que ve el visitante. Vacío: un saludo breve en el idioma de la página.',
        'offline_text' => 'Texto cuando nadie está en línea',
        'offline_text_hint' => 'Vacío: “No estamos disponibles. Deja tu correo o teléfono y te responderemos.”',
        'ask_contact' => 'Pedir nombre y correo electrónico o teléfono',
        'ask' => [
            'never' => 'Nunca',
            'offline' => 'Cuando nadie está en línea',
            'always' => 'Siempre, antes del primer mensaje',
        ],
        'privacy' => 'Aviso de privacidad',
        'privacy_hint' => 'Se muestra bajo los campos de contacto: qué se hace con la dirección y un enlace a la política de privacidad.',
        'retention_days' => 'Conservar las conversaciones durante (días)',
        'retention_days_hint' => 'Las conversaciones en las que nadie ha escrito durante más tiempo se eliminan cada noche junto con sus mensajes.',
        'transport' => 'Cómo llegan las respuestas',
        'transport_hint' => 'El sondeo funciona en cualquier alojamiento: el widget pregunta cada pocos segundos. Reverb o Pusher entregan al instante mediante un WebSocket; si el servidor no responde, el chat vuelve solo al sondeo.',
        'transports' => [
            'polling' => 'Sondeo (cualquier alojamiento)',
            'reverb' => 'Reverb en este servidor',
            'pusher' => 'Pusher o un servidor compatible',
        ],
        'app_id' => 'ID de la aplicación',
        'keys_hint' => 'Deja las claves vacías para tomar REVERB_* o PUSHER_* del .env del servidor.',
        'key' => 'Clave',
        'secret' => 'Secreto',
        'host' => 'Host',
        'host_hint' => 'Dónde responde el servidor WebSocket, sin https://. Para el propio Pusher déjalo vacío y rellena el clúster.',
        'port' => 'Puerto',
        'scheme' => 'Conexión',
        'cluster' => 'Clúster',
        'cluster_hint' => 'Solo para Pusher, por ejemplo eu o mt1.',
        'check' => 'Comprobar la conexión',
        'check_ok' => 'El servidor WebSocket ha aceptado las claves.',
        'check_polling' => 'Este sitio usa sondeo o no están rellenas todas las claves: no hay nada que comprobar.',
        'check_failed' => 'El servidor WebSocket no ha aceptado el evento (respuesta :status). Revisa las claves, el host y el puerto.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => '¡Hola! ¿En qué podemos ayudarte?',
        'offline' => 'No estamos disponibles. Deja tu correo o teléfono y te responderemos.',
        'online' => 'En línea: respondemos en pocos minutos',
        'closed' => 'La conversación está cerrada. Tu próximo mensaje iniciará una nueva.',
        'closed_notice' => 'Esta conversación está cerrada. Vuelve a enviar tu mensaje para iniciar una nueva.',
        'blocked' => 'Ya no puedes escribir en este chat.',
        'placeholder' => 'Tu mensaje',
        'send' => 'Enviar',
        'sending' => 'Enviando…',
        'failed' => 'No se envió. Inténtalo de nuevo.',
        'name' => 'Tu nombre',
        'contact' => 'Correo electrónico o teléfono',
        'contact_purpose' => 'Para poder responderte aunque salgas del sitio.',
        'close' => 'Cerrar el chat',
        'menu' => 'Más',
        'forget' => 'Olvídame: eliminar esta conversación',
        'forget_confirm' => '¿Eliminar ahora esta conversación y todos sus mensajes?',
        'you' => 'Tú',
        'operator' => 'Operador',
        'unread' => 'Mensajes sin leer: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'desde Telegram',
            'slack' => 'desde Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Conversaciones con los visitantes de este sitio. Mientras esta pantalla esté abierta, el sitio indica que hay alguien en línea.',
        'filter' => 'Mostrar',
        'filters' => [
            'waiting' => 'En espera',
            'mine' => 'Mías',
            'open' => 'Todas las abiertas',
            'closed' => 'Cerradas',
        ],
        'list' => 'Conversaciones',
        'conversation' => 'Conversación',
        'empty' => 'Aquí no hay conversaciones.',
        'choose' => 'Elige una conversación a la izquierda.',
        'unread' => 'nuevo',
        'states' => [
            'waiting' => 'Espera a una persona',
            'operator' => 'Responde :name',
            'closed' => 'Cerrada',
        ],
        'operator' => 'Operador',
        'contact' => 'Contacto',
        'page' => 'Página',
        'language' => 'Idioma',
        'take' => 'Atender',
        'close' => 'Cerrar',
        'close_confirm' => '¿Cerrar esta conversación?',
        'block' => 'Bloquear',
        'block_confirm' => '¿Bloquear a este visitante? Se rechazarán sus nuevos mensajes en esta conversación.',
        'reply' => 'Tu respuesta',
        'send' => 'Enviar',
        'sending' => 'Enviando…',
        'failed' => 'Algo salió mal. Inténtalo de nuevo.',
        'seen' => 'Visto',
        'read_only' => 'Puedes leer las conversaciones, pero no responderlas.',
        'alerts' => 'Activar el sonido y las notificaciones',
        'alerts_on' => 'El sonido y las notificaciones están activados',
        'alert_title' => 'Nueva conversación de chat',
        'alert_body' => 'Un visitante espera una respuesta.',
    ],

    'replies' => [
        'forbidden' => 'No puedes responder al chat de este sitio, así que el visitante no recibió esta respuesta.',
        'closed' => 'Esta conversación está cerrada, así que el visitante no recibió esta respuesta.',
    ],
];
