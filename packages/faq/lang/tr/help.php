<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Ziyaretçiler için konulara göre gruplanmış sorular ve yanıtlar; sitede bir SSS sayfasıyla.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Soruların gruplandığı konular; örneğin Teslimat veya Ödeme. Her birinin kendi sayfası vardır.',
            'about' => 'Bir kategori soruları içerir ve sitede kodunun adresinde kendi sayfası vardır. SSS sayfası, her etkin kategoriyi sorularıyla birlikte “Sıralama” ile belirlenen düzende listeler.',
            'steps' => [
                'Teslimat gibi bir adla bir kategori ekleyin.',
                'Kategorilerin listeleneceği sıralamayı belirleyin.',
                '“SSS soruları” bölümünü açın ve bu kategorinin sorularını ekleyin.',
            ],
            'empty' => 'Eklediğiniz kategoriler burada görünür. Her soru bir kategoriye aittir; bu yüzden bir kategoriyle başlayın.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'Sorular ve yanıtları; her biri bir kategoride, sitenin SSS sayfalarında gösterilir.',
            'about' => 'Bir soru, kendisi ve kategorisi etkin olduğunda sitede gösterilir; bir dilde ise hem soru hem yanıt o dilde yazıldığında. “Kanban” görünümünde her kategori için bir sütun vardır: soruyu taşımak için kartı sürükleyin.',
            'steps' => [
                'Hiç kategori yoksa önce bir kategori oluşturun.',
                'Bir soru ekleyin: soru, yanıt ve kategorisi.',
                'Bir kategori içindeki soruların sıralamasını belirleyin.',
            ],
            'empty' => 'Sorular eklendikçe burada görünür. Her birinin bir kategoriye ihtiyacı vardır; bu yüzden önce bir kategori oluşturun.',
            'related' => ['faq_categories'],
        ],
    ],
];
