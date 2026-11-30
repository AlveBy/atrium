<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Texte',
        'picture' => 'Image',
        'gallery' => 'Galerie',
        'button' => 'Bouton',
        'map' => 'Carte',
        'list' => 'Liste',
        'card' => 'Carte',
        'filter' => 'Filtre',
    ],
    'fields' => [
        'html' => 'Texte',
        'image' => 'Image',
        'alt' => 'Description pour les lecteurs d’écran',
        'caption' => 'Légende',
        'link' => 'Lien',
        'images' => 'Images',
        'label' => 'Texte du bouton',
        'style' => 'Apparence',
        'new_tab' => 'Ouvrir dans un nouvel onglet',
        'point' => 'Lieu (latitude, longitude)',
        'zoom' => 'Zoom',
        'address' => 'Adresse',
    ],
    'styles' => [
        'primary' => 'Plein',
        'secondary' => 'Contour',
    ],
    'image' => 'Image :number',
    'map' => [
        'invalid_point' => 'Indiquez le lieu par sa latitude et sa longitude, par exemple 48.8584, 2.2945.',
        'open' => 'Ouvrir la carte',
        'title' => 'Carte',
    ],
    'data' => [
        'source' => 'Module',
        'record' => 'Enregistrement',
        'per_page' => 'Enregistrements par page',
        'pages' => 'Répartir en pages',
        'filtered' => 'Suivre le bloc de filtre de cette page',
        'sort' => 'Trier par',
        'module_order' => 'L’ordre du module',
        'title' => 'Titre',
        'direction' => 'Sens',
        'asc' => 'Croissant',
        'desc' => 'Décroissant',
        'show' => 'Afficher sur la carte',
        'picture' => 'Image',
        'date' => 'Date',
        'text' => 'Texte d’aperçu',
        'only' => 'Afficher seulement',
        'from' => ':field à partir de',
        'to' => ':field jusqu’à',
        'yes' => 'Oui',
        'no' => 'Non',
        'any' => 'Peu importe',
        'facets' => 'Filtrer par',
        'empty' => 'Il n’y a encore rien ici.',
        'nothing_found' => 'Rien ne correspond au filtre.',
        'apply' => 'Appliquer',
        'reset' => 'Réinitialiser',
        'range_from' => 'De',
        'range_to' => 'À',
    ],
    'condition' => [
        'group' => 'Visibilité',
        'label' => 'Afficher seulement si',
        'hint' => 'Une formule qui répond oui ou non, par exemple Language = "fr" ou PARAM("promo") = "1". Si le champ est vide, le bloc est toujours affiché. Ce n’est pas une protection : ne cachez pas de secrets ainsi.',
        'problem' => ':label : :message',
        'broken' => 'Les visiteurs ne voient pas ce bloc : sa condition contient une erreur.',
    ],
];
