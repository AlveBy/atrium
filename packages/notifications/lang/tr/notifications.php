<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Bildirimler',

    'modules' => [
        'channels' => 'Kanallar',
        'rules' => 'Kurallar',
    ],
    'create' => [
        'channel' => 'Kanal ekle',
        'rule' => 'Kural ekle',
    ],
    'actions' => [
        'test' => 'Deneme mesajı gönder',
    ],

    'fields' => [
        'name' => 'Ad',
        'driver' => 'Mesajlaşma uygulaması',
        'token' => 'Token',
        'recipient' => 'Alıcılar',
        'sender' => 'Gönderen (WhatsApp)',
        'template' => 'Şablon (WhatsApp)',
        'events' => 'Olaylar',
        'channels' => 'Kanallar',
        'template_text' => 'Mesaj metni',
    ],
    'hints' => [
        'token' => 'Telegram: @BotFather’dan alınan bot tokenı. Slack: gelen webhook adresi veya aşağıda kanallar belirtilmişse bir bot tokenı (xoxb-…). WhatsApp: Cloud API erişim tokenı. Şifrelenmiş olarak saklanır ve bir daha gösterilmez; kayıtlı olanı korumak için boş bırakın.',
        'recipient' => 'Her satıra bir tane. Telegram: sohbet kimlikleri (bot grupta olmalıdır). Bot tokenı ile Slack: kanal kimlikleri. WhatsApp: ülke koduyla telefon numaraları.',
        'sender' => 'Yalnızca WhatsApp: Meta’daki işletme telefon numarasının kimliği.',
        'template' => 'Yalnızca WhatsApp: tek parametreli ({{1}}) onaylı bir şablon ve dili: atrium_alert:tr.',
        'template_text' => 'Boşsa: olayın tüm değerleri, her satıra bir tane. Aksi halde kendi metniniz; içindeki {fields.email} veya {page_url} olayın değeriyle değiştirilir.',
    ],

    'errors' => [
        'driver' => 'Bu mesajlaşma uygulaması yüklü değil.',
        'token' => 'Tokenı girin.',
        'recipient' => 'En az bir alıcı belirtin.',
        'telegram_token' => 'Telegram bot tokenı şuna benzer: 123456789:AAE….',
        'slack_webhook' => 'Kanal yoksa bir Slack gelen webhook adresi girin (https://hooks.slack.com/…).',
        'slack_token' => 'Kanallar belirtilmişse bir Slack bot tokenı girin (xoxb-…).',
        'whatsapp_sender' => 'İşletme telefon numarasının kimliğini girin: yalnızca rakam.',
        'whatsapp_recipient' => 'Numaraları ülke koduyla, yalnızca rakam olarak girin: +375291234567.',
        'whatsapp_template' => 'Şablon adını küçük harf, rakam ve _ ile girin; en_US değilse iki nokta üst üste ile dilini ekleyin.',
        'events' => 'Bilinmeyen olaylar: :events.',
        'channels' => 'Bu sitenin kanallarını seçin.',
    ],

    'message' => [
        'open' => 'Yönetim panelinde aç',
        'yes' => 'evet',
        'no' => 'hayır',
    ],

    'test' => [
        'title' => 'Deneme mesajı',
        'line' => 'Kanal ayarlandı: :site buraya yazacak.',
        'sent' => 'Deneme mesajı gönderildi.',
        'failed' => 'Deneme mesajı gönderilemedi: :error',
    ],
];
