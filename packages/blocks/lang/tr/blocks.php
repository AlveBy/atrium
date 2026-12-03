<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'blocks' => 'Ortak parçalar',
    ],
    'create' => [
        'block' => 'Parça ekle',
    ],
    'fields' => [
        'name' => 'Ad',
        'content' => 'İçerik',
        'updated' => 'Değiştirildi',
        'code_hint' => 'Kısa, Latin harfleriyle. Şablon parçayı @block(\'kod\') ile, metin ise düzenleyicideki + düğmesiyle gösterir.',
    ],
    'embed' => 'Ortak parça',
    'builder' => [
        'label' => 'Ortak parça',
    ],
];
