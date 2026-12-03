<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Cómo llega cada formulario a Bitrix24: como lead o como negociación, y qué campo va adónde.',
            'about' => 'En cuanto se indica un webhook en los ajustes del módulo, cada formulario llega a Bitrix24 como lead, con sus campos colocados según su tipo. Una fila aquí cambia eso para un formulario: enviarlo como negociación con un contacto, colocar usted mismo sus campos o dejarlo fuera de Bitrix24. Cada envío es una fila del registro de intercambio.',
            'steps' => [
                'Abra «Módulos», pulse «Ajustes» en Bitrix24, pegue el «Webhook entrante» y pulse «Comprobar la conexión».',
                'Pulse «Añadir elemento» y elija el «Formulario».',
                'Elija «Enviar como» y, si la colocación por defecto no le sirve, escriba en «Campos» líneas como phone = PHONE.',
                'Envíe el formulario en el sitio y busque su fila en el «Registro de intercambio».',
            ],
            'empty' => 'Sin ninguna fila aquí, cada formulario llega a Bitrix24 como lead en cuanto se indica el webhook. Añada una fila para enviar un formulario de otra manera.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
