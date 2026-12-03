<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'Las noticias de este sitio, las más recientes primero, con una página para cada una y un canal RSS.',
            'about' => 'Cada sitio tiene sus propias noticias, escritas en sus idiomas de contenido. La fecha «Activo desde» es la fecha de la noticia: el sitio ordena las noticias por ella, y una noticia con fecha futura espera hasta ese día. La vista «Calendario» muestra las noticias por días.',
            'steps' => [
                'Añada una noticia: un nombre y la fecha «Activo desde».',
                'Escriba un texto de vista previa breve para la lista y el texto de detalle para su página.',
                'Cambie el idioma encima del formulario para escribir la noticia en otro idioma.',
            ],
            'empty' => 'Aquí aparecen las noticias que añada, la más reciente arriba.',
        ],
    ],
];
