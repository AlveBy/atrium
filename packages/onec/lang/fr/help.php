<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Chaque échange au cours duquel 1C a envoyé son catalogue au site : ce qui est arrivé, ce qui a été mis à jour, ce qui a échoué.',
            'about' => '1C envoie les rubriques, les produits, les prix et les stocks par l’échange CommerceML, et ils entrent dans le catalogue. Les produits sont reconnus par leur identifiant 1C, si bien que l’échange suivant les met à jour au lieu d’ajouter des copies. Supprimer une exécution ne change rien d’autre sur le site.',
            'steps' => [
                'Ouvrez « Modules », cliquez sur « Réglages » pour 1C et définissez l’« Identifiant » et le « Mot de passe » de l’échange.',
                'Dans 1C, indiquez l’adresse d’échange affichée là, avec le même identifiant et le même mot de passe, et lancez l’export du catalogue.',
                'Ouvrez une exécution pour voir tous ses chiffres et les premières lignes des erreurs.',
            ],
            'empty' => 'Les exécutions apparaissent ici quand 1C envoie son catalogue au site. Configurez d’abord l’échange dans 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
