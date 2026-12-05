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
        'connect' => 'Yanıtları bağla',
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
        'reply_secret' => 'Signing secret (Slack yanıtları)',
    ],
    'hints' => [
        'token' => 'Telegram: @BotFather’dan alınan bot tokenı. Slack: gelen webhook adresi veya aşağıda kanallar belirtilmişse bir bot tokenı (xoxb-…). WhatsApp: Cloud API erişim tokenı. Şifrelenmiş olarak saklanır ve bir daha gösterilmez; kayıtlı olanı korumak için boş bırakın.',
        'recipient' => 'Her satıra bir tane. Telegram: sohbet kimlikleri (bot grupta olmalıdır). Bot tokenı ile Slack: kanal kimlikleri. WhatsApp: ülke koduyla telefon numaraları.',
        'sender' => 'Yalnızca WhatsApp: Meta’daki işletme telefon numarasının kimliği.',
        'template' => 'Yalnızca WhatsApp: tek parametreli ({{1}}) onaylı bir şablon ve dili: atrium_alert:tr.',
        'template_text' => 'Boşsa: olayın tüm değerleri, her satıra bir tane. Aksi halde kendi metniniz; içindeki {fields.email} veya {page_url} olayın değeriyle değiştirilir.',
        'reply_secret' => 'Yalnızca Slack, yanıtlar için: Slack uygulamanızın Basic Information bölümündeki Signing Secret. Telegram için burada hiçbir şey gerekmez: bunu “Yanıtları bağla” ayarlar. Şifrelenmiş olarak saklanır; kayıtlı olanı korumak için boş bırakın.',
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

    'replies' => [
        'none' => 'Bu mesajlaşma uygulaması yanıtları geri göndermez.',
        'failed' => 'Yanıtlar bağlanamadı: :error',
        'telegram_connected' => 'Yanıtlar bağlandı: Telegram’da botun mesajlarını yanıtlayın, yanıtlar buraya gelir.',
        'slack_webhook' => 'Yanıtlar için gelen webhook değil, bir bot tokenı ve kanallar gerekir.',
        'slack_secret' => 'Önce Slack uygulamanızın Signing Secret değerini girin ve kanalı kaydedin.',
        'slack_connect' => 'Slack uygulamanızda Event Subscriptions bölümünü açıp etkinleştirin, Request URL olarak :url girin ve botu message.channels, message.groups ve message.im olaylarına abone edin.',
        'linked' => 'Yönetim panelinde :name hesabına bağlandı. Botun mesajlarına verdiğiniz yanıtlar artık onun yanıtı sayılır.',
        'bad_code' => 'Bu kod yanlış veya süresi dolmuş. Yönetim panelinde Bildirimler → Mesajlaşma uygulamalarım bölümünden yeni bir kod alın.',
        'link_first' => 'Önce hesabınızı bağlayın: yönetim panelinde Bildirimler → Mesajlaşma uygulamalarım bölümünden bir kod alın ve buraya /link CODE gönderin.',
    ],

    'permissions' => [
        'reply' => 'Mesajlaşma uygulamasından yanıtla',
    ],

    'messengers' => [
        'title' => 'Mesajlaşma uygulamalarım',
        'hint' => 'Telegram veya Slack hesabınızı bağlayın; orada bota verdiğiniz yanıt sizin yanıtınız sayılır: sohbet mesajına verilen yanıt ziyaretçiye ulaşır.',
        'linked_title' => 'Bağlı hesaplar',
        'none' => 'Henüz bağlı bir mesajlaşma uygulaması yok.',
        'who' => 'Kullanıcı :id',
        'unlink' => 'Bağlantıyı kaldır',
        'link_title' => 'Hesap bağla',
        'step_code' => '“Kod al” düğmesine tıklayın. Kod bir kez ve birkaç dakika geçerlidir.',
        'step_telegram' => 'Telegram: kodlu satırı sitenin botuna özel sohbette ya da botun yazdığı grupta gönderin.',
        'step_slack' => 'Slack: aynı satırı sitenin uygulamasına doğrudan mesajla gönderin.',
        'code_label' => 'Bu satırı :minutes dakika içinde bota gönderin:',
        'get_code' => 'Kod al',
    ],
];
