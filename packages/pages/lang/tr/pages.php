<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Sayfalar',
    'create' => 'Sayfa ekle',
    'root' => 'Üst düzey',
    'actions' => [
        'subpage' => 'Alt sayfa',
        'show' => 'Göster',
        'hide' => 'Gizle',
        'shown' => ':count sayfa sitede gösteriliyor.',
        'hidden' => ':count sayfa siteden gizlendi.',
    ],
    'fields' => [
        'name' => 'Ad',
        'code' => 'Adres',
        'parent' => 'Üst sayfa',
        'template' => 'Şablon',
        'content' => 'Metin',
        'layout' => 'Bölümler ve bloklar',
        'updated_at' => 'Güncellendi',
        'preview' => 'Aramada ve paylaşıldığında',
        'old_addresses' => 'Eski adresler',
        'menu_places' => 'Menülerdeki yeri',
    ],
    'tabs' => [
        'menus' => 'Menüler',
    ],
    'hints' => [
        'code' => 'Sayfa adresinin son kısmı. Aynı üst sayfanın altındaki sayfaların adresleri farklı olmalıdır.',
        'layout' => 'Bölümleri olan sayfa metinden değil, bölümlerden gösterilir. Metni yeniden göstermek için tüm bölümleri silin. Açılış sayfası şablonu kendi başlığıyla gelir: bunun için “Tam genişlik, başlıksız” sayfa şablonunu seçin.',
        'old_addresses' => 'Ziyaretçiler ve arama motorları bu adreslerden bu sayfaya yönlendirilir. Yayındaki bir sayfanın adresi değişince eskisi buraya kendiliğinden eklenir.',
        'menu_places' => 'Ziyaretçilerin bu sayfaya bağlantı bulacağı yer. Sayfayla birlikte kaydedilir.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Eski adresi yazın, örneğin /eski-sayfa.',
            'status' => 'Yönlendirme biçimini seçin: 301, 302, 307 veya 308.',
            'home' => 'Ana sayfa buradan yönlendirilemez.',
            'own' => ':source bu sayfanın kendi adresidir.',
            'page' => ':source adresinde başka bir sayfa açılıyor.',
            'taken' => ':source zaten :target adresine yönleniyor. SEO → Yönlendirmeler bölümünden değiştirin.',
            'loop' => 'Yönlendirme döngüye girerdi: :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Sayfa',
        'children' => 'Alt sayfalarıyla birlikte sayfa',
        'landing' => 'Tam genişlik, başlıksız',
    ],
    'errors' => [
        'code_taken' => 'Aynı üst sayfanın altında bu adrese sahip başka bir sayfa zaten var.',
    ],
];
