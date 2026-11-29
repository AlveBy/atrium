<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Seiten',
    'create' => 'Seite hinzufügen',
    'root' => 'Oberste Ebene',
    'actions' => [
        'subpage' => 'Unterseite',
        'show' => 'Anzeigen',
        'hide' => 'Ausblenden',
        'shown' => ':count Seite wird auf der Website angezeigt.|:count Seiten werden auf der Website angezeigt.',
        'hidden' => ':count Seite ist auf der Website ausgeblendet.|:count Seiten sind auf der Website ausgeblendet.',
    ],
    'fields' => [
        'name' => 'Name',
        'code' => 'Adresse',
        'parent' => 'Übergeordnete Seite',
        'template' => 'Vorlage',
        'content' => 'Text',
        'layout' => 'Abschnitte und Blöcke',
        'updated_at' => 'Geändert',
        'preview' => 'In Suchergebnissen und beim Teilen',
        'old_addresses' => 'Alte Adressen',
        'menu_places' => 'Platz in den Menüs',
    ],
    'tabs' => [
        'menus' => 'Menüs',
    ],
    'hints' => [
        'code' => 'Der letzte Teil der Seitenadresse. Seiten unter derselben übergeordneten Seite brauchen verschiedene.',
        'layout' => 'Eine Seite mit Abschnitten wird aus ihnen angezeigt, nicht aus dem Text. Löschen Sie alle Abschnitte, um wieder den Text anzuzeigen. Eine Landingpage-Vorlage bringt ihre eigene Überschrift mit: Wählen Sie dafür die Seitenvorlage „Volle Breite, ohne Überschrift“.',
        'old_addresses' => 'Von diesen Adressen werden Besucher und Suchmaschinen auf diese Seite geleitet. Erhält eine veröffentlichte Seite eine neue Adresse, wird die alte hier von selbst ergänzt.',
        'menu_places' => 'Wo Besucher einen Link auf diese Seite finden. Wird zusammen mit der Seite gespeichert.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Geben Sie die alte Adresse ein, zum Beispiel /alte-seite.',
            'status' => 'Wählen Sie die Art der Weiterleitung: 301, 302, 307 oder 308.',
            'home' => 'Die Startseite kann von hier aus nicht weitergeleitet werden.',
            'own' => ':source ist die Adresse dieser Seite.',
            'page' => 'Unter :source ist eine andere Seite erreichbar.',
            'taken' => ':source leitet bereits auf :target weiter. Ändern Sie das unter SEO → Weiterleitungen.',
            'loop' => 'Die Weiterleitung liefe im Kreis: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Seite',
        'children' => 'Seite mit ihren Unterseiten',
        'landing' => 'Volle Breite, ohne Überschrift',
    ],
    'errors' => [
        'code_taken' => 'Unter derselben übergeordneten Seite gibt es schon eine Seite mit dieser Adresse.',
    ],
];
