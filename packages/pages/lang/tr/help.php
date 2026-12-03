<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the pages' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/pages',

    'pages' => [
        'pages' => [
            'summary' => 'Hakkımızda, İletişim veya Teslimat gibi sitenin kendi sayfaları; adreslerini oluşturan bir ağaç içinde.',
            'about' => 'Bir sayfa, üst sayfalarının adreslerinden sonra gelen kendi adresinde açılır: about altındaki team, /about/team adresinde açılır. Her sitenin kendi ağacı vardır. Bir sayfa tek bir metindir ya da sayfa düzenleyicisinde bölümlerden ve bloklardan oluşturulur.',
            'steps' => [
                'Bir sayfa ekleyin: bir ad, bir adres ve bir şablon; ardından metni yazın.',
                'Bir sayfanın altına sayfa eklemek için o sayfada “Alt sayfa” düğmesine basın.',
                'Bloklardan oluşan bir sayfa için sayfayı kaydedin ve “Sayfa düzenleyiciyi aç” düğmesine basın.',
                'İşaretli sayfaları sitede yayımlamak veya kaldırmak için “Göster” ve “Gizle” düğmelerini kullanın.',
            ],
            'empty' => 'Eklediğiniz sayfalar burada görünür. En üsttekilerle başlayın, sonra alt sayfalarını ekleyin.',
            'related' => ['menus', 'blocks', 'seo_redirects'],
        ],
    ],
];
