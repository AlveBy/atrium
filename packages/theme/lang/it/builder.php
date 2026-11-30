<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Testo',
        'picture' => 'Immagine',
        'gallery' => 'Galleria',
        'button' => 'Pulsante',
        'map' => 'Mappa',
        'list' => 'Elenco',
        'card' => 'Scheda',
        'filter' => 'Filtro',
    ],
    'fields' => [
        'html' => 'Testo',
        'image' => 'Immagine',
        'alt' => 'Descrizione per i lettori di schermo',
        'caption' => 'Didascalia',
        'link' => 'Link',
        'images' => 'Immagini',
        'label' => 'Testo del pulsante',
        'style' => 'Aspetto',
        'new_tab' => 'Apri in una nuova scheda',
        'point' => 'Luogo (latitudine, longitudine)',
        'zoom' => 'Zoom',
        'address' => 'Indirizzo',
    ],
    'styles' => [
        'primary' => 'Pieno',
        'secondary' => 'Con bordo',
    ],
    'image' => 'Immagine :number',
    'map' => [
        'invalid_point' => 'Scrivi il luogo come latitudine e longitudine, per esempio 48.8584, 2.2945.',
        'open' => 'Apri la mappa',
        'title' => 'Mappa',
    ],
    'data' => [
        'source' => 'Modulo',
        'record' => 'Record',
        'per_page' => 'Record per pagina',
        'pages' => 'Dividi in pagine',
        'filtered' => 'Segui il blocco filtro di questa pagina',
        'sort' => 'Ordina per',
        'module_order' => 'L’ordine del modulo',
        'title' => 'Titolo',
        'direction' => 'Verso',
        'asc' => 'Crescente',
        'desc' => 'Decrescente',
        'show' => 'Mostra nella scheda',
        'picture' => 'Immagine',
        'date' => 'Data',
        'text' => 'Testo di anteprima',
        'only' => 'Mostra solo',
        'from' => ':field da',
        'to' => ':field fino a',
        'yes' => 'Sì',
        'no' => 'No',
        'any' => 'Indifferente',
        'facets' => 'Filtra per',
        'empty' => 'Qui non c’è ancora nulla.',
        'nothing_found' => 'Nessun risultato con questo filtro.',
        'apply' => 'Applica',
        'reset' => 'Azzera',
        'range_from' => 'Da',
        'range_to' => 'A',
    ],
    'condition' => [
        'group' => 'Visibilità',
        'label' => 'Mostra solo quando',
        'hint' => 'Una formula che dà sì o no, per esempio Language = "it" o PARAM("promo") = "1". Se il campo è vuoto, il blocco è sempre mostrato. Non è una protezione: non nascondere segreti in questo modo.',
        'problem' => ':label: :message',
        'broken' => 'I visitatori non vedono questo blocco: la sua condizione contiene un errore.',
    ],
];
