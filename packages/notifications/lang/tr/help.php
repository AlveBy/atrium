<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Sitede bir şey olduğunda Telegram, Slack ve WhatsApp’a mesajlar.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Mesajların gittiği yer — bir Telegram botu, bir Slack kanalı ya da bir WhatsApp numarası, belirteci ve alıcılarıyla.',
            'about' => 'Kanal, bu sitenin bir mesajlaşma hesabı ve yazdığı sohbetler, kanallar ya da numaralardır. Belirteç şifrelenerek saklanır ve bir daha gösterilmez. Kanal kendi başına hiçbir şey göndermez; ona hangi olayların gideceğine bir kural karar verir.',
            'steps' => [
                '“Kanal ekle”ye tıklayın, mesajlaşma uygulamasını seçin ve oradan aldığınız belirteci yapıştırın.',
                'Alıcıları her satıra bir tane yazın ve kaydedin.',
                'Kanalı açın ve ulaştığını görmek için “Deneme mesajı gönder”e tıklayın.',
            ],
            'empty' => 'Bir Telegram botu, Slack kanalı ya da WhatsApp numarası eklediğinizde kanallar burada görünür.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Hangi olayların hangi kanallara gönderileceği — yeni form gönderimleri, siparişler, izleme olayları, başarısız aktarımlar.',
            'about' => 'Kural seçtiğiniz olayları bekler ve her birini kayda bağlantıyla kanallarına gönderir. Yazarının haklarıyla çalışır, bu yüzden yazarın göremediği bir modülün olayı gönderilmez. Her gönderim entegrasyon günlüğünde bir satırdır; bir hatanın nedeni de orada okunur.',
            'steps' => [
                'Önce bir kanal ekleyin, sonra “Kural ekle”ye tıklayın.',
                'Olayları ve kanalları seçip kaydedin.',
                'Olayın tüm değerlerini göndermek için mesaj metnini boş bırakın ya da {fields.email} gibi değerlerle kendi metninizi yazın.',
            ],
            'empty' => 'Hangi olayların hangi kanallara gideceğini seçtiğinizde kurallar burada görünür.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Telegram ve Slack hesaplarınız, site sohbetini mesajlaşma uygulamasından yanıtlayabilmeniz için bağlanır.',
            'about' => 'Bir sohbet mesajı Telegram’a veya Slack’e ulaştığında, oradaki hesabınız burada bağlıysa, mesajlaşma uygulamasındaki yanıtınız ziyaretçiye sizin adınıza gider. Sohbet yine de bu sitenin sohbetlerini yanıtlama yetkiniz olup olmadığını denetler. Bağlantıyı kaldırmak bunu hemen durdurur.',
            'steps' => [
                '“Kod al” düğmesine tıklayın.',
                'Kodlu satırı birkaç dakika içinde sitenin Telegram’daki botuna ya da Slack’teki uygulamasına gönderin.',
                'Botun sohbetten gelen bir sonraki mesajını mesajlaşma uygulamasında yanıtlayın: ziyaretçi yanıtınızı görür.',
            ],
            'empty' => 'Bota bir kod gönderdiğinizde hesaplarınız burada görünür.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
