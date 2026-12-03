<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Cada intercambio con 1C, Bitrix24 y otros sistemas: qué se hizo, cómo terminó y por qué falló.',
            'about' => 'Cada intento de un conector es una fila. Una llamada fallida se reintenta, cinco intentos en total, y si el último también falla, los administradores reciben un correo. Las filas más antiguas que los días fijados en los ajustes del módulo se borran cada noche.',
            'steps' => [
                'Filtre por «Integración» para ver un solo conector, o por «Resultado» para encontrar los fallos.',
                'Abra una fila para leer el mensaje completo y el error.',
                'Indique los «Correos de alerta» y cuánto tiempo se guarda el registro en los ajustes de «Integraciones», en «Módulos».',
            ],
            'empty' => 'Las filas aparecen aquí cuando un conector, como Bitrix24 o 1C, intercambia datos con otro sistema.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
