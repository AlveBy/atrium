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
            'summary' => 'Bu sitenin ziyaretçileriyle görüşmeler, sayfalarındaki sohbet düğmesinden gelir.',
            'about' => 'Ziyaretçi sitenin herhangi bir sayfasından yazar ve görüşme burada bir kişiyi bekler. Bu ekran bir sekmede açık olduğu sürece site, birinin çevrimiçi olduğunu gösterir. Görüşmeler sitenin kendi veritabanında saklanır ve modülün ayarlarında belirtilen gün sayısından sonra silinir.',
            'steps' => [
                'Bu site için sohbeti, Modüller altında modülün ayarlarından açın.',
                'Bu ekranı açık tutun ve yeni görüşmelerden haberdar olmak için “Sesi ve bildirimleri aç” düğmesine tıklayın.',
                'Bekleyen bir görüşmeyi açın, “Üstlen” düğmesine tıklayın ve yanıtlayın.',
            ],
            'empty' => 'Bir ziyaretçi sitedeki sohbete yazar yazmaz görüşmeler burada görünür.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
