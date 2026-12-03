<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Her formun Bitrix24’e nasıl gittiği: potansiyel müşteri mi, anlaşma mı, hangi alan nereye.',
            'about' => 'Modülün ayarlarında bir webhook belirlendiğinde her form Bitrix24’e potansiyel müşteri olarak gider ve alanları türlerine göre yerleştirilir. Buradaki bir satır bunu tek bir form için değiştirir: formu bir kişiyle birlikte anlaşma olarak gönderin, alanlarını kendiniz yerleştirin ya da Bitrix24’ün dışında tutun. Her gönderim, değişim günlüğünde bir satırdır.',
            'steps' => [
                '“Modüller” bölümünü açın, Bitrix24’ün yanındaki “Ayarlar” düğmesine basın, “Gelen webhook” alanına yapıştırın ve “Bağlantıyı kontrol et” düğmesine basın.',
                '“Öğe ekle” düğmesine basın ve “Form” alanını seçin.',
                '“Şu olarak gönder” seçeneğini belirleyin ve varsayılanlar size uymuyorsa “Alanlar” kısmına phone = PHONE gibi satırlar yazın.',
                'Formu sitede gönderin ve satırını “Değişim günlüğü” bölümünde bulun.',
            ],
            'empty' => 'Burada satır yoksa, webhook belirlendiğinde her form Bitrix24’e potansiyel müşteri olarak gider. Bir formu farklı göndermek için bir satır ekleyin.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];
