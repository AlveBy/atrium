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
            'summary' => '1C, Bitrix24 ve diğer sistemlerle her veri alışverişi: ne yapıldı, nasıl sonuçlandı ve neden başarısız oldu.',
            'about' => 'Bir bağlayıcının her denemesi bir satırdır. Başarısız bir çağrı toplam beş deneme olacak şekilde yeniden denenir ve son deneme de başarısız olursa yöneticilere bir e-posta gider. Modülün ayarlarında belirlenen gün sayısından eski satırlar her gece silinir.',
            'steps' => [
                'Tek bir bağlayıcıyı görmek için “Entegrasyon”a, hataları bulmak için “Sonuç”a göre filtreleyin.',
                'Mesajın tamamını ve hatayı okumak için bir satırı açın.',
                '“Uyarı e-postaları” ve günlüğün ne kadar saklanacağını “Modüller” altındaki “Entegrasyonlar” ayarlarında belirleyin.',
            ],
            'empty' => 'Bitrix24 veya 1C gibi bir bağlayıcı başka bir sistemle veri alışverişi yaptığında satırlar burada görünür.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
