<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Preguntas y respuestas para los visitantes, agrupadas por temas, con una página de preguntas frecuentes en el sitio.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Los temas por los que se agrupan las preguntas, como Envío o Pago. Cada uno tiene su propia página.',
            'about' => 'Una categoría contiene preguntas y tiene su propia página en el sitio, en la dirección de su código. La página de preguntas frecuentes muestra cada categoría activa con sus preguntas, en el orden fijado en «Orden».',
            'steps' => [
                'Añada una categoría con un nombre, como Envío.',
                'Fije el orden en que se muestran las categorías.',
                'Abra «Preguntas de la FAQ» y añada las preguntas de esta categoría.',
            ],
            'empty' => 'Aquí aparecen las categorías que añada. Cada pregunta pertenece a una, así que empiece por una categoría.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Las preguntas y sus respuestas, cada una en una categoría, que se muestran en las páginas de preguntas frecuentes del sitio.',
            'about' => 'Una pregunta se muestra en el sitio cuando ella y su categoría están activas, y en un idioma cuando la pregunta y la respuesta están escritas en él. La vista «Kanban» muestra una columna por categoría: arrastre una tarjeta para mover la pregunta.',
            'steps' => [
                'Cree primero una categoría, si no hay ninguna.',
                'Añada una pregunta: la pregunta, la respuesta y su categoría.',
                'Fije el orden de las preguntas dentro de una categoría.',
            ],
            'empty' => 'Las preguntas aparecen aquí una vez añadidas. Cada una necesita una categoría, así que cree una primero.',
            'related' => ['faq_categories'],
        ],
    ],
];
