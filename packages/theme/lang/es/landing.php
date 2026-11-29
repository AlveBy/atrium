<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The names and the texts of the landing templates (resources/landing). The
 * texts go into the pages that start from a template, in every content
 * language that has them.
 */

return [
    'product' => [
        'name' => 'Producto o servicio',
        'description' => 'Un título con imagen, tres ventajas, cómo funciona y un botón para escribirle.',
        'hero' => '<h1>Su producto en una frase clara</h1><p>Diga para quién es y qué cambia para esas personas. Bastan dos frases cortas.</p>',
        'hero_button' => 'Contactar',
        'hero_alt' => 'Su producto en una pantalla',
        'benefit_1' => '<h2>Ahorra tiempo</h2><p>Nombre la tarea que hoy lleva horas y cuánto tarda con ustedes.</p>',
        'benefit_2' => '<h2>Fácil de empezar</h2><p>Describa el primer paso y cuándo se ve un resultado.</p>',
        'benefit_3' => '<h2>Ayuda cercana</h2><p>Cuente quién responde las preguntas, cuándo y cómo.</p>',
        'steps' => '<h2>Cómo funciona</h2><ol><li>Usted nos dice qué necesita.</li><li>Lo preparamos todo con usted.</li><li>Lo usa y ve el resultado.</li></ol>',
        'steps_alt' => 'Tres pasos desde el primer mensaje hasta el resultado',
        'closing' => '<h2>¿Quiere probarlo?</h2><p>Escríbanos: respondemos en un día laborable.</p>',
        'closing_button' => 'Escríbanos',
    ],
    'event' => [
        'name' => 'Evento',
        'description' => 'Fecha y lugar, programa, ponentes, un mapa y un botón de inscripción.',
        'hero' => '<h1>El nombre de su evento</h1><p><strong>12 de junio, 10:00 · Ciudad, sede</strong></p><p>Explique en dos frases por qué vale la pena venir y a quién interesa.</p>',
        'hero_button' => 'Inscribirse',
        'hero_alt' => 'Una persona en un escenario iluminado ante el público',
        'programme' => '<h2>Programa</h2><ul><li><strong>10:00</strong> — Apertura y café</li><li><strong>10:30</strong> — Charla inaugural</li><li><strong>12:00</strong> — Talleres</li><li><strong>16:00</strong> — Preguntas y conversación</li></ul>',
        'speakers' => '<h2>Ponentes</h2>',
        'speaker_1' => '<h3>Primera ponencia</h3><p>El tema de la charla y lo que se lleva el público.</p>',
        'speaker_2' => '<h3>Segunda ponencia</h3><p>El tema de la charla y lo que se lleva el público.</p>',
        'speaker_3' => '<h3>Tercera ponencia</h3><p>El tema de la charla y lo que se lleva el público.</p>',
        'speaker_alt' => 'Retrato de quien presenta una ponencia',
        'venue' => '<h2>Cómo llegar</h2><p>Indique qué entrada usar, dónde aparcar y cuál es la parada más cercana.</p>',
        'address' => 'Calle y número, ciudad',
    ],
    'business' => [
        'name' => 'Tarjeta de empresa',
        'description' => 'Quiénes son, qué hacen, ejemplos de trabajos, horario y un mapa.',
        'hero' => '<h1>Nombre de la empresa</h1><p>Qué hacen y dónde, en una frase.</p>',
        'call' => 'Llamar',
        'write' => 'Escríbanos',
        'hero_alt' => 'La fachada de su tienda u oficina',
        'service_1' => '<h2>Primer servicio</h2><p>Qué incluye y a quién ayuda.</p>',
        'service_2' => '<h2>Segundo servicio</h2><p>Qué incluye y a quién ayuda.</p>',
        'service_3' => '<h2>Tercer servicio</h2><p>Qué incluye y a quién ayuda.</p>',
        'work' => '<h2>Nuestros trabajos</h2>',
        'contacts' => '<h2>Contacto</h2><p>De lunes a viernes, 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => 'Calle y número, ciudad',
    ],
    'lead' => [
        'name' => 'Formulario de solicitud',
        'description' => 'Una oferta junto a un formulario y qué pasa después. Elija su formulario antes de publicar.',
        'offer' => '<h1>Pida una consulta gratuita</h1><p>Cuéntenos su tarea y le propondremos por dónde empezar.</p><ul><li>Respuesta en un día laborable</li><li>Sin compromiso de compra</li><li>Un precio claro antes de empezar</li></ul>',
        'offer_alt' => 'Un mensaje que se envía',
        'form_title' => '<h2>Deje su solicitud</h2><p>Rellene el formulario y nos pondremos en contacto.</p>',
        'step_1' => '<h2>1. Usted escribe</h2><p>Bastan unas líneas sobre su tarea.</p>',
        'step_2' => '<h2>2. Le llamamos</h2><p>Preguntamos lo necesario y acordamos una hora.</p>',
        'step_3' => '<h2>3. Recibe un plan</h2><p>Con los pasos, las fechas y el precio.</p>',
    ],
];
