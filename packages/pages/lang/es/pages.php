<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Páginas',
    'create' => 'Añadir página',
    'root' => 'Nivel superior',
    'actions' => [
        'subpage' => 'Subpágina',
        'show' => 'Mostrar',
        'hide' => 'Ocultar',
        'shown' => ':count página se muestra en el sitio.|:count páginas se muestran en el sitio.',
        'hidden' => ':count página está oculta en el sitio.|:count páginas están ocultas en el sitio.',
    ],
    'fields' => [
        'name' => 'Nombre',
        'code' => 'Dirección',
        'parent' => 'Página padre',
        'template' => 'Plantilla',
        'content' => 'Texto',
        'layout' => 'Secciones y bloques',
        'updated_at' => 'Modificada',
        'preview' => 'En la búsqueda y al compartir',
        'old_addresses' => 'Direcciones antiguas',
        'menu_places' => 'Lugar en los menús',
    ],
    'tabs' => [
        'menus' => 'Menús',
    ],
    'hints' => [
        'code' => 'La última parte de la dirección de la página. Las páginas bajo el mismo padre necesitan direcciones distintas.',
        'layout' => 'Una página con secciones se muestra a partir de ellas y no del texto. Elimine todas las secciones para volver a mostrar el texto. Una plantilla de aterrizaje trae su propio título: elija para ella la plantilla de página «Ancho completo, sin título».',
        'old_addresses' => 'Desde estas direcciones se envía a los visitantes y buscadores a esta página. Cuando una página publicada cambia de dirección, la antigua se añade aquí sola.',
        'menu_places' => 'Dónde encontrarán los visitantes un enlace a esta página. Se guarda junto con la página.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Escriba la dirección antigua, por ejemplo /pagina-antigua.',
            'status' => 'Elija cómo redirigir: 301, 302, 307 o 308.',
            'home' => 'La página de inicio no se puede redirigir desde aquí.',
            'own' => ':source es la dirección de esta página.',
            'page' => 'En :source se abre otra página.',
            'taken' => ':source ya redirige a :target. Cámbielo en SEO → Redirecciones.',
            'loop' => 'La redirección entraría en un bucle: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Página',
        'children' => 'Página con sus subpáginas',
        'landing' => 'Ancho completo, sin título',
    ],
    'errors' => [
        'code_taken' => 'Otra página bajo el mismo padre ya tiene esta dirección.',
    ],
];
