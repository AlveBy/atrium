<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Panele ve kişisel hesaba Google, Yandex, Apple, Telegram ve diğer hizmetlerle giriş.',
            'about' => '“Sağlayıcılar” hizmetleri listeler ve her birini ayarlayıp düğmesini açmanızı sağlar. “Bağlı hesaplar” kendi hesabınıza bağlı hizmetleri gösterir. Bu yolla panele kimse kaydolmaz: sosyal hesap yalnızca mevcut ve etkin bir yöneticiyi içeri alır.',
            'steps' => [
                '“Sağlayıcılar” bölümünde bir hizmetin yanındaki “Ayarla” düğmesine tıklayın ve “Yönlendirme URL’leri” değerlerini orada kaydettiğiniz uygulamaya kopyalayın.',
                'Hizmetin size verdiği “Client ID” ve “Client secret” değerlerini yapıştırın.',
                'Düğmenin nerede görüneceğini, yönetim panelinde mi yoksa kişisel hesapta mı, işaretleyin ve kaydedin.',
                'Yöneticiler hesaplarını “Bağlı hesaplar” bölümünde bağlar; bu, Microsoft, Entra ID, VK ID ve Telegram için gereklidir.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];
