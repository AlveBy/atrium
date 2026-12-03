<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Die Waren, die die Website verkauft: Produkte mit Preisen und Bildern, in einen Baum von Bereichen sortiert.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Die Produkte des Katalogs: Preis, Artikelnummer, Bilder, Texte und technische Daten.',
            'about' => 'Ein Produkt gehört zu einem Katalogbereich und hat eine eigene Seite auf der Website. Sind die Module „Marken“ und „Filialen“ installiert, hat sein Formular außerdem ein Feld „Marke“ und eine Liste „Erhältlich in“. Eine Preisliste eines Lieferanten lässt sich über „Import“ laden.',
            'steps' => [
                'Legen Sie zuerst die Katalogbereiche an.',
                'Fügen Sie ein Produkt hinzu: Name, Preis und Artikelnummer auf dem Reiter „Allgemein“.',
                'Fügen Sie auf den Reitern „Vorschau“ und „Details“ ein Bild und einen Text hinzu.',
                'Wählen Sie auf dem Reiter „Bereiche“ seinen Bereich und speichern Sie.',
            ],
            'empty' => 'Produkte erscheinen hier, sobald sie von Hand hinzugefügt oder über „Import“ aus einer Datei geladen wurden.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'Der Baum der Bereiche, in die die Produkte sortiert sind, etwa Computer und Laptops.',
            'about' => 'Ein Bereich kann in einem anderen liegen, beliebig tief. Jeder hat eine eigene Seite auf der Website, die seine Produkte auflistet, und sein Code wird Teil der Adresse. Ein Produkt wird in seinem eigenen Formular einem Bereich zugeordnet.',
            'steps' => [
                'Legen Sie die obersten Bereiche an und lassen Sie „Übergeordneter Bereich“ leer.',
                'Fügen Sie die Bereiche darunter hinzu und wählen Sie jeweils den übergeordneten.',
                'Legen Sie die Reihenfolge fest, in der sie aufgelistet werden.',
            ],
            'empty' => 'Hier erscheinen die Bereiche, die Sie anlegen. Die Produkte werden in sie sortiert, beginnen Sie also mit den Bereichen.',
            'related' => ['catalog_products'],
        ],
    ],
];
