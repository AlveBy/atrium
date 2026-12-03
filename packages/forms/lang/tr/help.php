<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Ziyaretçilerin sitede doldurduğu formlar ve gönderdikleri.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Site için formlar: alanları, gönderimlerin e-postayla gideceği adresler ve yazabilecekleri bir modül.',
            'about' => 'Bir form burada bir kez oluşturulur ve koduyla herhangi bir sayfaya konur. Ziyaretçilerin onunla gönderdikleri “Gönderimler” bölümünde saklanır ve “Gönderimlerin gideceği adresler” alanındaki adreslere e-postayla gönderilir. “Bir modüle de yaz” seçeneğiyle her gönderim aynı zamanda o modülün yayımlanmamış bir kaydı olur.',
            'steps' => [
                '“Öğe ekle” düğmesine basın ve forma bir ad ve contact gibi bir kod verin.',
                '“Alanlar” altında alan ekleyin: bir tür seçin, ardından etiketini ve zorunlu olup olmadığını belirleyin.',
                '“Gönderimlerin gideceği adresler” alanına her gönderimi alması gereken adresleri yazın.',
                'Formu bir sayfaya koyun: metin düzenleyicideki “Form veya parça ekle” ile ya da “Sitede” altındaki kod parçacığıyla.',
            ],
            'empty' => 'Oluşturduğunuz formlar burada görünür. Bir form, bir sayfaya konduğunda sitede görünür.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Ziyaretçilerin sitenin formlarıyla gönderdikleri, en yenisi önce. Salt okunur.',
            'about' => 'Bir gönderim, alanları gönderildiği andaki etiketleriyle, geldiği sayfayı, dili, IP adresini ve tarayıcıyı saklar. Form bir modüle yazıyorsa “Kayıt”, oluşturulan kaydı adlandırır ya da neden oluşturulmadığını söyler.',
            'steps' => [
                'Gönderilen her şeyi okumak için bir gönderimi açın.',
                'Bir formun gönderimlerini görmek için formun adıyla arayın.',
                'Gönderimleri e-postayla almak için formda “Gönderimlerin gideceği adresler” alanını doldurun.',
            ],
            'empty' => 'Ziyaretçiler sitede bir form gönderdiğinde gönderimler burada görünür.',
            'related' => ['forms'],
        ],
    ],
];
