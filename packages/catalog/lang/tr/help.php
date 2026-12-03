<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the catalog's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/catalog',

    'groups' => [
        'catalog' => 'Sitenin sattığı mallar: fiyatları ve resimleriyle ürünler, bir bölüm ağacında sıralanmış.',
    ],

    'pages' => [
        'catalog_products' => [
            'summary' => 'Katalogdaki ürünler: fiyat, ürün kodu, resimler, metinler ve özellikler.',
            'about' => 'Bir ürün tek bir katalog bölümüne aittir ve sitede kendi sayfası vardır. “Markalar” ve “Mağazalar” modülleri kuruluysa formunda bir “Marka” alanı ve bir “Nereden alınır” listesi de bulunur. Bir tedarikçinin fiyat listesi “İçe aktarma” ile yüklenebilir.',
            'steps' => [
                'Önce katalog bölümlerini oluşturun.',
                'Bir ürün ekleyin: “Genel” sekmesinde bir ad, bir fiyat ve bir ürün kodu.',
                '“Önizleme” ve “Ayrıntılar” sekmelerinde bir resim ve bir metin ekleyin.',
                '“Bölümler” sekmesinde bölümünü seçin ve kaydedin.',
            ],
            'empty' => 'Ürünler elle eklendiğinde veya “İçe aktarma” ile bir dosyadan yüklendiğinde burada görünür.',
            'related' => ['catalog_sections', 'brands', 'stores'],
        ],
        'catalog_sections' => [
            'summary' => 'Ürünlerin sıralandığı bölüm ağacı; örneğin Bilgisayarlar ve Dizüstü bilgisayarlar.',
            'about' => 'Bir bölüm, gerektiği kadar derinde, başka bir bölümün içinde yer alabilir. Her birinin sitede ürünlerini listeleyen kendi sayfası vardır ve kodu adresin bir parçası olur. Bir ürün kendi formunda bir bölüme konur.',
            'steps' => [
                '“Üst bölüm” alanını boş bırakarak en üst bölümleri oluşturun.',
                'Altlarındaki bölümleri ekleyin ve her birinin üst bölümünü seçin.',
                'Listelenecekleri sıralamayı belirleyin.',
            ],
            'empty' => 'Oluşturduğunuz bölümler burada görünür. Ürünler bunlara yerleştirilir; bu yüzden bölümlerle başlayın.',
            'related' => ['catalog_products'],
        ],
    ],
];
