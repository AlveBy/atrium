<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Unterhaltungen mit Besuchern dieser Website, über den Chat-Button auf ihren Seiten.',
            'about' => 'Ein Besucher schreibt von einer beliebigen Seite der Website, und die Unterhaltung wartet hier auf eine Person. Solange dieser Bildschirm in einem Tab geöffnet ist, zeigt die Website an, dass jemand online ist. Die Unterhaltungen werden in der eigenen Datenbank der Website gespeichert und nach der in den Einstellungen des Moduls festgelegten Anzahl von Tagen gelöscht.',
            'steps' => [
                'Schalten Sie den Chat für diese Website in den Einstellungen des Moduls unter Module ein.',
                'Lassen Sie diesen Bildschirm geöffnet und klicken Sie auf „Ton und Benachrichtigungen einschalten“, um von neuen Unterhaltungen zu erfahren.',
                'Öffnen Sie eine wartende Unterhaltung, klicken Sie auf „Übernehmen“ und antworten Sie.',
            ],
            'empty' => 'Unterhaltungen erscheinen hier, sobald ein Besucher auf der Website im Chat schreibt.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
