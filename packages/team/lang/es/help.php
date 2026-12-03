<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'Las personas de la organización, agrupadas en departamentos, cada una con una página en el sitio.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Las personas de la organización: foto, cargo, biografía y contactos, cada una con una página en el sitio.',
            'about' => 'Una persona pertenece a un departamento, y su código forma la dirección de su página. La página del equipo en el sitio muestra a las personas activas bajo sus departamentos, en el orden fijado en «Orden». Los nombres, cargos y textos se escriben en cada idioma de contenido.',
            'steps' => [
                'Añada primero los departamentos, si las personas se agrupan.',
                'Pulse «Añadir una persona» y rellene el nombre, el cargo y el departamento.',
                'Suba una foto, escriba la descripción breve y la biografía, y añada un correo o un teléfono.',
                'Ajuste «Orden» para ordenar a las personas dentro de su departamento.',
            ],
            'empty' => 'Las personas que añada aparecen aquí y en la página del equipo del sitio. Si las agrupa, empiece por los departamentos.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Departamentos que agrupan a las personas del equipo en el sitio, en el orden que usted fije.',
            'about' => 'En la página del equipo del sitio, las personas aparecen bajo el nombre de su departamento, y los departamentos siguen el orden fijado en «Orden». Las personas sin departamento van al final.',
            'steps' => [
                'Pulse «Añadir un departamento» y póngale un nombre.',
                'Ajuste «Orden» para situarlo entre los demás: cuanto menor el número, más arriba aparece.',
                'Abra «Equipo» y elija el departamento de cada persona.',
            ],
            'empty' => 'Aquí aparecen los departamentos que añada. Sin ellos, el equipo es una sola lista.',
            'related' => ['team_members'],
        ],
    ],
];
