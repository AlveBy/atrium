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
            'summary' => 'Conversaciones con los visitantes de este sitio, desde el botón de chat de sus páginas.',
            'about' => 'Un visitante escribe desde cualquier página del sitio y la conversación espera aquí a una persona. Mientras esta pantalla esté abierta en una pestaña, el sitio indica que hay alguien en línea. Las conversaciones se guardan en la base de datos del propio sitio y se eliminan pasado el número de días indicado en los ajustes del módulo.',
            'steps' => [
                'Activa el chat para este sitio en los ajustes del módulo, en Módulos.',
                'Mantén esta pantalla abierta y haz clic en “Activar el sonido y las notificaciones” para enterarte de las nuevas conversaciones.',
                'Abre una conversación en espera, haz clic en “Atender” y responde.',
            ],
            'empty' => 'Las conversaciones aparecen aquí en cuanto un visitante escribe en el chat del sitio.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
