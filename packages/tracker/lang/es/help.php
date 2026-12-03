<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Tareas para las personas que trabajan en el panel: proyectos, un tablero y las listas que describen una tarea.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Los proyectos contienen tareas; cada uno tiene una clave que numera sus tareas (SHOP-1, SHOP-2).',
            'about' => 'Un proyecto agrupa las tareas de un mismo trabajo. Tiene un responsable y miembros: si se indican miembros, sus tareas solo se les pueden asignar a ellos. Un proyecto archivado no admite tareas nuevas, y las antiguas se conservan.',
            'steps' => [
                'Cree un proyecto y dele una clave corta en mayúsculas, como SHOP.',
                'Elija el responsable y, si solo algunos administradores trabajan en él, los miembros.',
                'Abra «Tareas» y añada la primera tarea del proyecto.',
            ],
            'empty' => 'Aquí aparecen los proyectos que cree. Cada tarea pertenece a uno, así que empiece por un proyecto.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'El trabajo en sí: quién hace qué, para cuándo y en qué punto está. También se ve como tablero.',
            'about' => 'Una tarea vive en un proyecto y tiene un tipo, un estado, una prioridad y una persona asignada. Su pestaña «Comentarios e historial» guarda lo que se dijo y cada cambio de estado, de persona asignada y de prioridad. El botón «Mis tareas» muestra lo que se le ha asignado y no está hecho.',
            'steps' => [
                'Cree primero un proyecto, si no hay ninguno.',
                'Añada una tarea: un título, el proyecto y quién la hace.',
                'Muévala por los estados según avance el trabajo, en el formulario o en el tablero.',
            ],
            'empty' => 'Las tareas aparecen aquí una vez añadidas. Cada una necesita un proyecto, así que cree uno primero.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Las etapas por las que pasa una tarea, como «Por hacer», «En curso» y «Hecha». Las usan las tareas y el tablero.',
            'about' => 'Cada tarea está en un estado, y el tablero tiene una columna por estado. Un estado pertenece a una categoría (por hacer, en curso, hecha): un estado de la categoría «Hecha» cierra la tarea, se llame como se llame. El estado marcado como «Por defecto» es el que recibe una tarea nueva.',
            'steps' => [
                'Conserve los cuatro estados incluidos o cámbieles el nombre por las palabras de su equipo.',
                'Añada las etapas que necesite, en el orden en que avanza el trabajo, y elija la categoría de cada una.',
                'Marque como «Por defecto» aquel con el que empiezan las tareas nuevas.',
            ],
            'empty' => 'Aquí aparecen las etapas de una tarea. Las tareas y el tablero necesitan al menos un estado.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Tipos de tarea, como «Tarea», «Error», «Historia», «Épica» y «Subtarea». Se eligen en cada tarea.',
            'about' => 'Un tipo indica qué clase de trabajo es una tarea. Un tipo marcado como «Sin padre» (la épica) está arriba del todo; uno marcado como «Necesita un padre» (la subtarea) siempre pertenece a otra tarea. El tipo marcado como «Por defecto» es el que recibe una tarea nueva.',
            'steps' => [
                'Conserve los tipos incluidos o cámbieles el nombre.',
                'Añada sus propias clases de trabajo, si las incluidas no bastan.',
                'Marque el más habitual como «Por defecto».',
            ],
            'empty' => 'Aquí aparecen los tipos de tarea. Cada tarea tiene un tipo, así que conserve al menos uno.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Lo urgente que es una tarea, de «La más baja» a «La más alta», cada una con su propia flecha.',
            'about' => 'La prioridad ayuda al equipo a decidir qué hacer primero. Cada una tiene un símbolo delante de su nombre, para que nunca se distinga solo por el color. La prioridad marcada como «Por defecto» es la que recibe una tarea nueva.',
            'steps' => [
                'Conserve las cinco prioridades incluidas o cámbieles el nombre.',
                'Ordénelas de la menos urgente a la más urgente.',
                'Marque la habitual como «Por defecto».',
            ],
            'empty' => 'Aquí aparecen las prioridades. Cada tarea tiene una, así que conserve al menos una.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Por qué se cerró una tarea: hecha, no se hará, duplicada, no se puede reproducir.',
            'about' => 'Un estado dice dónde está una tarea; una resolución dice cómo terminó. Se elige a mano al cerrar una tarea, para que la lista de tareas cerradas distinga el trabajo terminado del abandonado.',
            'steps' => [
                'Conserve las resoluciones incluidas o cámbieles el nombre.',
                'Añada los finales que use su equipo.',
            ],
            'empty' => 'Aquí aparecen las formas en que puede terminar una tarea.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Todos los comentarios de todas las tareas, en una sola lista de solo lectura.',
            'about' => 'Los comentarios se escriben en una tarea, en su pestaña «Comentarios e historial», y después no se pueden cambiar. Esta lista los reúne de todas las tareas para encontrar lo que se dijo.',
            'steps' => [
                'Abra una tarea, escriba en «Comentario nuevo» y guarde la tarea.',
                'Vuelva aquí para buscar en los comentarios de todas las tareas.',
            ],
            'empty' => 'Aquí aparecen los comentarios escritos en las tareas.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
