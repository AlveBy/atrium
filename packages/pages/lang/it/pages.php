<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Pagine',
    'create' => 'Aggiungi pagina',
    'root' => 'Livello superiore',
    'actions' => [
        'subpage' => 'Sottopagina',
        'show' => 'Mostra',
        'hide' => 'Nascondi',
        'shown' => ':count pagina è visibile sul sito.|:count pagine sono visibili sul sito.',
        'hidden' => ':count pagina è nascosta dal sito.|:count pagine sono nascoste dal sito.',
    ],
    'fields' => [
        'name' => 'Nome',
        'code' => 'Indirizzo',
        'parent' => 'Pagina padre',
        'template' => 'Modello',
        'content' => 'Testo',
        'layout' => 'Sezioni e blocchi',
        'updated_at' => 'Modificata',
        'preview' => 'Nella ricerca e quando viene condivisa',
        'old_addresses' => 'Vecchi indirizzi',
        'menu_places' => 'Posizione nei menu',
    ],
    'tabs' => [
        'menus' => 'Menu',
    ],
    'hints' => [
        'code' => 'L\'ultima parte dell\'indirizzo della pagina. Le pagine sotto lo stesso padre devono averne di diversi.',
        'layout' => 'Una pagina con sezioni viene mostrata a partire da esse e non dal testo. Elimina tutte le sezioni per mostrare di nuovo il testo. Un modello di landing page ha un titolo proprio: scegli per esso il modello di pagina «Larghezza piena, senza titolo».',
        'old_addresses' => 'Da questi indirizzi visitatori e motori di ricerca vengono mandati a questa pagina. Quando una pagina pubblicata cambia indirizzo, quello vecchio si aggiunge qui da solo.',
        'menu_places' => 'Dove i visitatori trovano un link a questa pagina. Si salva insieme alla pagina.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Scrivi il vecchio indirizzo, per esempio /vecchia-pagina.',
            'status' => 'Scegli come reindirizzare: 301, 302, 307 o 308.',
            'home' => 'La pagina iniziale non può essere reindirizzata da qui.',
            'own' => ':source è l’indirizzo di questa pagina.',
            'page' => 'A :source si apre un’altra pagina.',
            'taken' => ':source reindirizza già a :target. Modificalo in SEO → Reindirizzamenti.',
            'loop' => 'Il reindirizzamento girerebbe in tondo: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Pagina',
        'children' => 'Pagina con le sue sottopagine',
        'landing' => 'Larghezza piena, senza titolo',
    ],
    'errors' => [
        'code_taken' => 'Un\'altra pagina sotto lo stesso padre ha già questo indirizzo.',
    ],
];
