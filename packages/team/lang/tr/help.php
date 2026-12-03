<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'Kuruluşun çalışanları, departmanlara göre gruplanmış; her birinin sitede bir sayfası vardır.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Kuruluşun çalışanları: fotoğraf, pozisyon, biyografi ve iletişim bilgileri; her birinin sitede bir sayfası vardır.',
            'about' => 'Bir kişi bir departmana aittir ve kodu sayfasının adresini oluşturur. Sitenin ekip sayfası etkin kişileri departmanlarının altında, “Sıralama” düzeninde listeler. Adlar, pozisyonlar ve metinler her içerik dilinde yazılır.',
            'steps' => [
                'Kişiler gruplanacaksa önce departmanları ekleyin.',
                '“Kişi ekle” düğmesine basın ve adı, pozisyonu ve departmanı doldurun.',
                'Bir fotoğraf yükleyin, kısa açıklamayı ve biyografiyi yazın ve bir e-posta veya telefon ekleyin.',
                'Kişileri departmanları içinde sıralamak için “Sıralama” değerini belirleyin.',
            ],
            'empty' => 'Eklediğiniz kişiler burada ve sitenin ekip sayfasında görünür. Onları gruplayacaksanız departmanlarla başlayın.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Sitede ekibin kişilerini gruplayan departmanlar, belirlediğiniz sırayla.',
            'about' => 'Sitenin ekip sayfasında kişiler departmanlarının adı altında listelenir ve departmanlar “Sıralama” düzenini izler. Departmanı olmayan kişiler en sonda gelir.',
            'steps' => [
                '“Departman ekle” düğmesine basın ve ona bir ad verin.',
                'Diğerleri arasındaki yerini belirlemek için “Sıralama” değerini girin: sayı ne kadar küçükse o kadar yukarıda durur.',
                '“Ekip” bölümünü açın ve her kişinin departmanını seçin.',
            ],
            'empty' => 'Eklediğiniz departmanlar burada görünür. Departman olmadan ekip tek bir listedir.',
            'related' => ['team_members'],
        ],
    ],
];
