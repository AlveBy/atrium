<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Chaque échange avec 1C, Bitrix24 et d’autres systèmes : ce qui a été fait, comment cela s’est terminé et pourquoi cela a échoué.',
            'about' => 'Chaque tentative d’un connecteur est une ligne. Un appel échoué est retenté, cinq tentatives en tout, et quand la dernière échoue, les administrateurs reçoivent un e-mail. Les lignes plus anciennes que le nombre de jours fixé dans les réglages du module sont supprimées chaque nuit.',
            'steps' => [
                'Filtrez par « Intégration » pour voir un seul connecteur, ou par « Résultat » pour trouver les échecs.',
                'Ouvrez une ligne pour lire le message complet et l’erreur.',
                'Réglez les « E-mails d’alerte » et la durée de conservation du journal dans les réglages de « Intégrations », sous « Modules ».',
            ],
            'empty' => 'Des lignes apparaissent ici quand un connecteur, comme Bitrix24 ou 1C, échange des données avec un autre système.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
