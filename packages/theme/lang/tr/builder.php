<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Metin',
        'picture' => 'Resim',
        'gallery' => 'Galeri',
        'button' => 'Düğme',
        'map' => 'Harita',
        'list' => 'Liste',
        'card' => 'Kart',
        'filter' => 'Filtre',
    ],
    'fields' => [
        'html' => 'Metin',
        'image' => 'Resim',
        'alt' => 'Ekran okuyucular için açıklama',
        'caption' => 'Resim yazısı',
        'link' => 'Bağlantı',
        'images' => 'Resimler',
        'label' => 'Düğme metni',
        'style' => 'Görünüm',
        'new_tab' => 'Yeni sekmede aç',
        'point' => 'Yer (enlem, boylam)',
        'zoom' => 'Yakınlaştırma',
        'address' => 'Adres',
    ],
    'styles' => [
        'primary' => 'Dolu',
        'secondary' => 'Çerçeveli',
    ],
    'image' => 'Resim :number',
    'map' => [
        'invalid_point' => 'Yeri enlem ve boylam olarak yazın, örneğin 48.8584, 2.2945.',
        'open' => 'Haritayı aç',
        'title' => 'Harita',
    ],
    'data' => [
        'source' => 'Modül',
        'record' => 'Kayıt',
        'per_page' => 'Sayfadaki kayıt sayısı',
        'pages' => 'Sayfalara böl',
        'filtered' => 'Bu sayfadaki filtre bloğunu uygula',
        'sort' => 'Sıralama alanı',
        'module_order' => 'Modülün sırası',
        'title' => 'Başlık',
        'direction' => 'Yön',
        'asc' => 'Artan',
        'desc' => 'Azalan',
        'show' => 'Kartta göster',
        'picture' => 'Görsel',
        'date' => 'Tarih',
        'text' => 'Özet metin',
        'only' => 'Yalnızca şunları göster',
        'from' => ':field, en az',
        'to' => ':field, en çok',
        'yes' => 'Evet',
        'no' => 'Hayır',
        'any' => 'Fark etmez',
        'facets' => 'Filtreleme alanları',
        'empty' => 'Burada henüz bir şey yok.',
        'nothing_found' => 'Filtreye uyan bir şey yok.',
        'apply' => 'Uygula',
        'reset' => 'Sıfırla',
        'range_from' => 'En az',
        'range_to' => 'En çok',
    ],
    'condition' => [
        'group' => 'Görünürlük',
        'label' => 'Yalnızca şu durumda göster',
        'hint' => 'Sonucu evet veya hayır olan bir formül, örneğin Language = "tr" veya PARAM("promo") = "1". Alan boşsa blok her zaman gösterilir. Bu bir koruma değildir: sırları böyle gizlemeyin.',
        'problem' => ':label: :message',
        'broken' => 'Ziyaretçiler bu bloğu görmüyor: koşulunda bir hata var.',
    ],
];
