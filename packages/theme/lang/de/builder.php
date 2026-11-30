<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Text',
        'picture' => 'Bild',
        'gallery' => 'Galerie',
        'button' => 'Schaltfläche',
        'map' => 'Karte',
        'list' => 'Liste',
        'card' => 'Karte',
        'filter' => 'Filter',
    ],
    'fields' => [
        'html' => 'Text',
        'image' => 'Bild',
        'alt' => 'Beschreibung für Screenreader',
        'caption' => 'Bildunterschrift',
        'link' => 'Link',
        'images' => 'Bilder',
        'label' => 'Text der Schaltfläche',
        'style' => 'Aussehen',
        'new_tab' => 'In neuem Tab öffnen',
        'point' => 'Ort (Breitengrad, Längengrad)',
        'zoom' => 'Zoom',
        'address' => 'Adresse',
    ],
    'styles' => [
        'primary' => 'Ausgefüllt',
        'secondary' => 'Umrandet',
    ],
    'image' => 'Bild :number',
    'map' => [
        'invalid_point' => 'Geben Sie den Ort als Breiten- und Längengrad an, zum Beispiel 48.8584, 2.2945.',
        'open' => 'Karte öffnen',
        'title' => 'Karte',
    ],
    'data' => [
        'source' => 'Modul',
        'record' => 'Datensatz',
        'per_page' => 'Datensätze pro Seite',
        'pages' => 'Auf Seiten verteilen',
        'filtered' => 'Dem Filterblock dieser Seite folgen',
        'sort' => 'Sortieren nach',
        'module_order' => 'Reihenfolge des Moduls',
        'title' => 'Titel',
        'direction' => 'Richtung',
        'asc' => 'Aufsteigend',
        'desc' => 'Absteigend',
        'show' => 'Auf der Karte zeigen',
        'picture' => 'Bild',
        'date' => 'Datum',
        'text' => 'Vorschautext',
        'only' => 'Nur anzeigen',
        'from' => ':field von',
        'to' => ':field bis',
        'yes' => 'Ja',
        'no' => 'Nein',
        'any' => 'Egal',
        'facets' => 'Filtern nach',
        'empty' => 'Hier gibt es noch nichts.',
        'nothing_found' => 'Zum Filter passt nichts.',
        'apply' => 'Anwenden',
        'reset' => 'Zurücksetzen',
        'range_from' => 'Von',
        'range_to' => 'Bis',
    ],
    'condition' => [
        'group' => 'Sichtbarkeit',
        'label' => 'Nur anzeigen, wenn',
        'hint' => 'Eine Formel, die Ja oder Nein ergibt, zum Beispiel Language = "de" oder PARAM("promo") = "1". Bleibt das Feld leer, wird der Block immer angezeigt. Das ist kein Schutz: Verstecken Sie so keine Geheimnisse.',
        'problem' => ':label: :message',
        'broken' => 'Besucher sehen diesen Block nicht: Seine Bedingung enthält einen Fehler.',
    ],
];
