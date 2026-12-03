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
        'forms' => 'Formulare, die Besucher auf der Website ausfüllen, und was sie damit senden.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Formulare für die Website: ihre Felder, wohin Einsendungen gemailt werden und ein Modul, in das sie schreiben können.',
            'about' => 'Ein Formular wird hier einmal gebaut und über seinen Code auf jede beliebige Seite gesetzt. Was Besucher darüber senden, wird unter „Einsendungen“ gespeichert und an die Adressen unter „Einsendungen senden an“ gemailt. Mit „Auch in ein Modul schreiben“ wird jede Einsendung zusätzlich ein unveröffentlichter Eintrag dieses Moduls.',
            'steps' => [
                'Klicken Sie auf „Eintrag hinzufügen“ und geben Sie dem Formular einen Namen und einen Code, etwa contact.',
                'Fügen Sie unter „Felder“ Felder hinzu: Wählen Sie einen Typ, dann seine Beschriftung und ob es ein Pflichtfeld ist.',
                'Tragen Sie unter „Einsendungen senden an“ die Adressen ein, die jede Einsendung erhalten sollen.',
                'Setzen Sie das Formular auf eine Seite: mit „Formular oder Textbaustein einfügen“ im Texteditor oder mit dem Code-Schnipsel unter „Auf der Website“.',
            ],
            'empty' => 'Hier erscheinen die Formulare, die Sie anlegen. Ein Formular erscheint auf der Website, sobald es auf eine Seite gesetzt ist.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Was Besucher über die Formulare der Website gesendet haben, das Neueste zuerst. Nur lesbar.',
            'about' => 'Eine Einsendung bewahrt die Felder mit ihren Beschriftungen so, wie sie beim Absenden waren, dazu die Seite, von der sie kam, die Sprache, die IP-Adresse und den Browser. Schreibt das Formular in ein Modul, nennt „Datensatz“ den angelegten Eintrag oder sagt, warum es keinen gibt.',
            'steps' => [
                'Öffnen Sie eine Einsendung, um alles zu lesen, was gesendet wurde.',
                'Suchen Sie nach dem Namen des Formulars, um die Einsendungen eines Formulars zu sehen.',
                'Um Einsendungen per E-Mail zu erhalten, füllen Sie im Formular „Einsendungen senden an“ aus.',
            ],
            'empty' => 'Einsendungen erscheinen hier, wenn Besucher ein Formular auf der Website absenden.',
            'related' => ['forms'],
        ],
    ],
];
