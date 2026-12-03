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
            'summary' => '1C’nin kataloğunu siteye gönderdiği her alışveriş: ne geldi, ne güncellendi, ne başarısız oldu.',
            'about' => '1C; bölümleri, ürünleri, fiyatları ve stokları CommerceML alışverişiyle gönderir ve bunlar kataloğa girer. Ürünler 1C tanımlayıcılarıyla eşleştirilir; böylece sonraki alışveriş kopya eklemek yerine onları günceller. Bir çalışmayı silmek sitede başka hiçbir şeyi değiştirmez.',
            'steps' => [
                '“Modüller” bölümünü açın, 1C’nin yanındaki “Ayarlar” düğmesine basın ve alışverişin “Kullanıcı adı” ve “Parola” değerlerini belirleyin.',
                '1C’de, orada gösterilen alışveriş adresini aynı kullanıcı adı ve parolayla girin ve katalog dışa aktarımını çalıştırın.',
                'Tüm sayılarını ve hataların ilk satırlarını görmek için bir çalışmayı açın.',
            ],
            'empty' => '1C kataloğunu siteye gönderdiğinde çalışmalar burada görünür. Önce alışverişi 1C’de ayarlayın.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];
