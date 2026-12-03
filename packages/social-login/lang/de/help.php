<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Anmeldung mit Google, Yandex, Apple, Telegram und anderen Diensten, im Admin-Bereich und im persönlichen Konto.',
            'about' => '„Anbieter“ listet die Dienste auf und lässt Sie jeden einrichten und seine Schaltfläche einschalten. „Verknüpfte Konten“ zeigt die Dienste, die mit Ihrem eigenen Konto verknüpft sind. Auf diesem Weg wird niemand im Admin-Bereich registriert: Ein Social-Konto meldet nur einen bereits vorhandenen, aktiven Administrator an.',
            'steps' => [
                'Klicken Sie unter „Anbieter“ neben einem Dienst auf „Einrichten“ und kopieren Sie seine „Weiterleitungs-URLs“ in die App, die Sie dort registrieren.',
                'Fügen Sie die „Client ID“ und das „Client Secret“ ein, die Ihnen der Dienst gegeben hat.',
                'Haken Sie an, wo die Schaltfläche erscheinen soll („Administrationsbereich“ oder „Persönliches Konto“), und speichern Sie.',
                'Administratoren verknüpfen ihre Konten unter „Verknüpfte Konten“; das ist für Microsoft, Entra ID, VK ID und Telegram nötig.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
