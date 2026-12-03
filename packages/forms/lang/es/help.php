<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Formularios que los visitantes rellenan en el sitio, y lo que envían.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Formularios del sitio: sus campos, a qué direcciones se envían los envíos y un módulo en el que pueden escribir.',
            'about' => 'Un formulario se crea aquí una vez y se coloca en cualquier página mediante su código. Lo que envían los visitantes a través de él se guarda en «Envíos» y se manda por correo a las direcciones de «Enviar los envíos a». Con «Escribir también en un módulo», cada envío se convierte además en un registro sin publicar de ese módulo.',
            'steps' => [
                'Pulse «Añadir elemento» y dé al formulario un nombre y un código, como contact.',
                'Añada campos en «Campos»: elija un tipo y luego su etiqueta y si es obligatorio.',
                'Rellene «Enviar los envíos a» con las direcciones que deben recibir cada envío.',
                'Coloque el formulario en una página: con «Insertar formulario o fragmento» en el editor de texto, o con el fragmento de «En el sitio».',
            ],
            'empty' => 'Aquí aparecen los formularios que cree. Un formulario se muestra en el sitio en cuanto se coloca en una página.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Lo que los visitantes enviaron a través de los formularios del sitio, lo más reciente primero. Solo lectura.',
            'about' => 'Un envío guarda los campos con sus etiquetas tal como estaban al enviarse, la página de la que vino, el idioma, la dirección IP y el navegador. Cuando el formulario escribe en un módulo, «Registro» indica el registro creado, o por qué no hay ninguno.',
            'steps' => [
                'Abra un envío para leer todo lo que se envió.',
                'Busque por el nombre del formulario para ver los envíos de un solo formulario.',
                'Para recibir los envíos por correo, rellene «Enviar los envíos a» en el formulario.',
            ],
            'empty' => 'Los envíos aparecen aquí cuando los visitantes envían un formulario en el sitio.',
            'related' => ['forms'],
        ],
    ],
];
