<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in Spanish, written for Spain; the placeholders are explained in content/en.php.
return [
    'brand' => 'Cimbra y Viga Construcciones, S.L.',
    'company' => 'cimbraviga',

    'catalogue' => [
        'label' => 'Web de empresa',
        'description' => 'Una empresa de ingeniería y construcción: servicios, obras terminadas con fotos, el equipo, noticias, oficinas en el mapa, una calculadora de costes y un formulario de solicitud.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Oficinas',
        'atrium-gallery::gallery.modules.albums' => 'Obras',
        'atrium-gallery::gallery.site.title' => 'Obras',
    ],

    'home' => [
        'name' => 'Inicio',
        'hero' => '<h1>Proyectamos y construimos en :city</h1><p>:brand proyecta, construye y reforma viviendas, colegios y espacios de trabajo: un solo equipo desde el primer boceto hasta la entrega de llaves, con un precio cerrado y un plazo que puede exigirnos.</p>',
        'picture' => 'Dibujo de un edificio en construcción junto a una grúa torre amarilla',
        'estimate' => 'Pedir presupuesto',
        'services' => 'Nuestros servicios',
        'what' => '<h2>Qué hacemos</h2><p>La mayoría de nuestros clientes necesitan dos o tres de estos servicios a la vez. Usted tendrá un único jefe de proyecto para todos ellos.</p>',
        'more' => 'Leer más',
        'projects' => '<h2>Obras terminadas</h2><p>Fotos de nuestro trabajo, desde la cimentación hasta el día de la inauguración.</p>',
        'calculator' => '<h2>¿Cuánto costará?</h2><p>Una primera cifra en un minuto. El precio por metro cuadrado incluye materiales y mano de obra; el presupuesto exacto llega después de una visita gratuita a la obra.</p>',
        'area' => 'Superficie construida, m²',
        'work' => 'Tipo de obra',
        'works' => "Reforma ligera = :rate_light\nReforma integral = :rate_full\nObra nueva = :rate_new",
        'result' => 'Coste aproximado',
        'team' => '<h2>Las personas con las que trabajará</h2>',
        'news' => '<h2>Noticias</h2>',
        'offices' => '<h2>Visítenos</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Cuéntenos su proyecto</h2><p>Un ingeniero le llamará en el plazo de un día laborable.</p>',
    ],

    'services' => ['Servicios', '<p>Cinco equipos bajo un mismo techo. Partimos de lo que usted necesita y asignamos a las personas adecuadas desde el primer día.</p>'],

    'kinds' => [
        'design' => ['Proyecto y licencias', 'Estudios previos, proyecto arquitectónico y de estructuras, y la tramitación de licencias, a cargo de nuestros propios técnicos.'],
        'construction' => ['Obra nueva', 'Viviendas, colegios y edificios comerciales de hasta cinco plantas, con precio y plazo cerrados.'],
        'renovation' => ['Reformas e interiorismo', 'Oficinas, locales y viviendas reformados mientras usted sigue trabajando o viviendo cerca.'],
        'engineering' => ['Instalaciones', 'Climatización, ventilación, fontanería y electricidad: proyectadas, instaladas y mantenidas.'],
        'survey' => ['Inspecciones técnicas', 'El estado de un edificio antes de comprarlo, rehabilitarlo o ampliarlo, en un informe por escrito.'],
    ],

    'about' => ['Quiénes somos', '<p>:founder y :partner fundaron :brand en :founded: una ingeniera y un constructor cansados de planos que no se podían construir y de edificios que no se parecían a sus planos.</p><p>Hoy somos cuarenta personas que proyectan y construyen bajo un mismo techo. Cada obra tiene un responsable que contesta al teléfono, un precio cerrado antes de empezar y un reportaje fotográfico cada semana.</p>'],

    'contacts' => ['Contacto', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Dirección',
        'engineers' => 'Ingenieros y jefes de obra',
    ],

    'people' => [
        'founder' => ['Directora general, ingeniera de estructuras', 'Veinte años de viviendas, colegios y puentes.', '<p>:founder_first fundó la empresa y todavía revisa cada cálculo de estructuras antes de que salga de la oficina. Imparte clases de estructuras de madera en la escuela técnica.</p>'],
        'director' => ['Director de obra', 'Ha entregado más de cien edificios.', '<p>:partner_first dirige las obras. Empezó como carpintero y conoce por su nombre cada oficio de una obra.</p>'],
        'architect' => ['Arquitecta principal', 'Luz, madera y edificios que envejecen bien.'],
        'engineer' => ['Ingeniero de instalaciones', 'Bombas de calor, ventilación y facturas de energía bajas.'],
        'site' => ['Jefe de obra', 'Mantiene la obra segura, ordenada y dentro de plazo.'],
        'estimator' => ['Técnica de presupuestos', 'Convierte los planos en precios con los que puede contar.'],
    ],

    'projects' => [
        'library' => ['Ampliación de una biblioteca', 'Una sala de lectura de madera añadida a una biblioteca de los años sesenta, con una pared de vidrio hacia el parque.', ['La nueva sala de lectura vista desde el parque', 'El interior de la sala de lectura', 'El montaje de la estructura de madera']],
        'house' => ['Vivienda unifamiliar de madera', 'Una casa de dos plantas para una familia de cinco, construida en siete meses.', ['La casa vista desde el jardín', 'El salón bajo la cubierta', 'La estructura entre andamios']],
        'school' => ['Pabellón deportivo de un colegio', 'Cubierta, pavimento y ventilación nuevos para el pabellón de un colegio, en un solo verano.', ['El pabellón reformado desde el patio', 'El nuevo pavimento y las ventanas', 'La cubierta en reparación']],
        'workshop' => ['Taller y oficinas', 'Un taller con luz natural bajo una cubierta en diente de sierra y un edificio de oficinas de tres plantas.', ['El taller y el edificio de oficinas', 'El interior del taller', 'El edificio de oficinas en construcción']],
    ],

    'news' => [
        'library' => ['Abre la ampliación de la biblioteca', 'La nueva sala de lectura ha abierto a los lectores en plazo y dentro del presupuesto.', '<p>Tras once meses de obra, la biblioteca estrena una sala de lectura con cuarenta puestos y una pared de vidrio hacia el parque. Los lectores siguieron usando el edificio antiguo durante todo ese tiempo.</p>'],
        'heat-pumps' => ['Bomba de calor: qué revisar antes de cambiarse', 'El aislamiento, los radiadores y la potencia eléctrica contratada deciden si una bomba de calor sale a cuenta.', '<p>Una bomba de calor rinde mejor en una casa bien aislada, con radiadores grandes o suelo radiante. Antes de comprarla, pida un cálculo de pérdidas térmicas: lo hacemos dentro de una inspección técnica del edificio.</p>'],
        'safety' => ['Un año sin accidentes con baja', 'Nuestras obras llevan 365 días sin un solo accidente que haya obligado a alguien a coger la baja.', '<p>Charlas de seguridad cada mañana, obras ordenadas y el derecho de cualquiera a parar el trabajo si ve un peligro: ese es todo el secreto. Gracias a cada una de nuestras cuadrillas.</p>'],
        'apprentices' => ['Plazas de aprendiz para carpinteros y electricistas', 'Cuatro plazas para el próximo curso, remuneradas desde el primer día.', '<p>Buscamos cuatro aprendices: dos carpinteros y dos electricistas. Trabajarán en nuestras obras con un tutor y estudiarán un día a la semana en el centro de formación profesional.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'De lunes a viernes, de 8.00 a 17.00',

    'form' => [
        'name' => 'Solicitud de presupuesto',
        'button' => 'Pedir presupuesto',
        'success' => 'Gracias. Un ingeniero le llamará en el plazo de un día laborable.',
        'fields' => [
            'name' => 'Su nombre',
            'phone' => 'Teléfono',
            'email' => 'Correo electrónico',
            'service' => 'Servicio',
            'area' => 'Superficie construida, m²',
            'message' => 'En pocas palabras, ¿qué tiene pensado?',
            'consent' => 'Acepto que mis datos se utilicen para responder a esta solicitud',
        ],
    ],

    'faq' => [
        'name' => 'Precios y forma de trabajar',
        'code' => 'como-trabajamos',
        'questions' => [
            ['¿La visita a la obra es gratuita?', 'Sí. Un ingeniero va a la obra, toma medidas y escucha lo que usted necesita; en una semana recibe un presupuesto por escrito.'],
            ['¿Cuánto cuesta un proyecto?', 'El proyecto de una vivienda cuesta desde :fee_design. Una inspección técnica del edificio con informe por escrito cuesta :fee_survey.'],
            ['¿El precio es cerrado?', 'Sí. El precio del contrato solo cambia si usted cambia la obra, y cada modificación se acuerda por escrito antes de hacerla.'],
            ['¿Ofrecen garantía?', 'Cinco años en estructuras y dos años en acabados e instalaciones, por escrito.'],
        ],
    ],

    'reviews' => [
        [':name, directora de una biblioteca pública', 'La biblioteca no cerró ni un día, y la sala de lectura estuvo lista la semana que nos prometieron.'],
        [':name, propietario de un taller de muebles', 'Un solo responsable para el proyecto, las licencias y la obra. Nunca tuvimos que ir detrás de nadie.'],
        [':name y familia', 'Nuestra casa estuvo terminada en siete meses, por el precio del contrato.'],
    ],

    'legal' => [
        'aviso-legal' => ['Aviso legal', '<p><strong>Texto de ejemplo para un sitio de demostración; no constituye asesoramiento jurídico.</strong> Encargue un aviso legal adaptado a su propia empresa.</p><h2>Datos identificativos</h2><p>En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), le informamos de que este sitio web pertenece a :brand, sociedad limitada con domicilio en :address.</p><p>Teléfono: :phone<br>Correo electrónico: :email</p><p>NIF: B00000000 (ficticio). Inscrita en el Registro Mercantil de Valencia, tomo 0000, folio 00, hoja V-00000 (datos ficticios).</p><h2>Actividad</h2><p>Empresa contratista de obras de edificación, inscrita en el Registro de Empresas Acreditadas del sector de la construcción (REA) con el número 00000000 (ficticio), conforme a la Ley 32/2006, de 18 de octubre, reguladora de la subcontratación en el sector de la construcción. Las obras se ejecutan de acuerdo con la Ley 38/1999, de 5 de noviembre, de Ordenación de la Edificación, y el Código Técnico de la Edificación.</p><h2>Contenidos</h2><p>Los precios de la calculadora y las cifras de este sitio son orientativos y no constituyen una oferta: solo el presupuesto firmado tras la visita a la obra obliga a las partes.</p>'],
        'politica-de-privacidad' => ['Política de privacidad', '<p><strong>Texto de ejemplo para un sitio de demostración; no constituye asesoramiento jurídico.</strong> Encargue una política de privacidad adaptada a su propia empresa.</p><h2>Responsable del tratamiento</h2><p>:brand, :address. Para cualquier cuestión sobre sus datos: :email.</p><h2>Qué datos tratamos y para qué</h2><p>Cuando nos envía la solicitud de presupuesto, recibimos su nombre, su teléfono, su correo electrónico y lo que nos cuente sobre su proyecto. Los utilizamos únicamente para atender su solicitud y preparar el presupuesto, con base en la aplicación de medidas precontractuales a petición suya (art. 6.1.b del RGPD). Si no llegamos a firmar un contrato, los suprimimos cuando ya no son necesarios; si lo firmamos, los conservamos durante los plazos que exige la ley.</p><h2>Sus derechos</h2><p>Puede ejercer sus derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a :email, conforme al RGPD y a la Ley Orgánica 3/2018, de 5 de diciembre, de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD). Si considera que no hemos atendido debidamente su solicitud, puede presentar una reclamación ante la Agencia Española de Protección de Datos (AEPD).</p><h2>Mapas</h2><p>Los mapas de este sitio se cargan desde OpenStreetMap cuando se desplaza hasta ellos; en ese momento su navegador comunica su dirección IP a los servidores de OpenStreetMap.</p><h2>Cookies</h2><p>Este sitio solo utiliza las cookies técnicas imprescindibles para su funcionamiento.</p>'],
    ],
];
