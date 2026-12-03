<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Cada intercambio en el que 1C envió su catálogo al sitio: qué llegó, qué se actualizó, qué falló.',
            'about' => '1C envía secciones, productos, precios y existencias mediante el intercambio CommerceML, y todo ello entra en el catálogo. Los productos se identifican por su identificador de 1C, así que el siguiente intercambio los actualiza en lugar de añadir copias. Eliminar una ejecución no cambia nada más en el sitio.',
            'steps' => [
                'Abra «Módulos», pulse «Ajustes» en 1C e indique el «Usuario» y la «Contraseña» del intercambio.',
                'En 1C, indique la dirección de intercambio que se muestra allí, con el mismo usuario y contraseña, y ejecute la exportación del catálogo.',
                'Abra una ejecución para ver todas sus cifras y las primeras líneas de los errores.',
            ],
            'empty' => 'Las ejecuciones aparecen aquí cuando 1C envía su catálogo al sitio. Configure primero el intercambio en 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
