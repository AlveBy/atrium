<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Texto',
        'picture' => 'Imagen',
        'gallery' => 'Galería',
        'button' => 'Botón',
        'map' => 'Mapa',
        'list' => 'Lista',
        'card' => 'Tarjeta',
        'filter' => 'Filtro',
    ],
    'fields' => [
        'html' => 'Texto',
        'image' => 'Imagen',
        'alt' => 'Descripción para lectores de pantalla',
        'caption' => 'Pie de imagen',
        'link' => 'Enlace',
        'images' => 'Imágenes',
        'label' => 'Texto del botón',
        'style' => 'Aspecto',
        'new_tab' => 'Abrir en una pestaña nueva',
        'point' => 'Lugar (latitud, longitud)',
        'zoom' => 'Zoom',
        'address' => 'Dirección',
    ],
    'styles' => [
        'primary' => 'Relleno',
        'secondary' => 'Con borde',
    ],
    'image' => 'Imagen :number',
    'map' => [
        'invalid_point' => 'Escriba el lugar como latitud y longitud, por ejemplo 48.8584, 2.2945.',
        'open' => 'Abrir el mapa',
        'title' => 'Mapa',
    ],
    'data' => [
        'source' => 'Módulo',
        'record' => 'Registro',
        'per_page' => 'Registros por página',
        'pages' => 'Dividir en páginas',
        'filtered' => 'Seguir el bloque de filtro de esta página',
        'sort' => 'Ordenar por',
        'module_order' => 'El orden del módulo',
        'title' => 'Título',
        'direction' => 'Dirección',
        'asc' => 'Ascendente',
        'desc' => 'Descendente',
        'show' => 'Mostrar en la tarjeta',
        'picture' => 'Imagen',
        'date' => 'Fecha',
        'text' => 'Texto breve',
        'only' => 'Mostrar solo',
        'from' => ':field desde',
        'to' => ':field hasta',
        'yes' => 'Sí',
        'no' => 'No',
        'any' => 'Cualquiera',
        'facets' => 'Filtrar por',
        'empty' => 'Aún no hay nada aquí.',
        'nothing_found' => 'Nada coincide con el filtro.',
        'apply' => 'Aplicar',
        'reset' => 'Restablecer',
        'range_from' => 'Desde',
        'range_to' => 'Hasta',
    ],
    'condition' => [
        'group' => 'Visibilidad',
        'label' => 'Mostrar solo si',
        'hint' => 'Una fórmula que da sí o no, por ejemplo Language = "es" o PARAM("promo") = "1". Si se deja vacía, el bloque se muestra siempre. Esto no protege nada: no oculte secretos así.',
        'problem' => ':label: :message',
        'broken' => 'Los visitantes no ven este bloque: su condición tiene un error.',
    ],
];
