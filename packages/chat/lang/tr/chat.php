<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Sohbet',
    'menu' => 'Sohbet',
    'visitor' => 'Ziyaretçi no. :id',
    'pruned' => 'Silinen eski görüşmeler: :count.',

    'permissions' => [
        'view' => 'Sohbet görüşmelerini okuma',
        'update' => 'Sohbet görüşmelerini yanıtlama',
    ],

    'system' => [
        'joined' => ':name görüşmeye katıldı.',
        'closed' => 'Görüşme kapatıldı.',
    ],

    'errors' => [
        'too_many' => 'Çok fazla mesaj. Lütfen bir dakika bekleyin.',
        'blocked' => 'Artık bu sohbete yazamazsınız.',
        'closed' => 'Bu görüşme kapalı.',
        'full' => 'Bu görüşme çok uzadı. Lütfen yenisini başlatın.',
    ],

    'events' => [
        'started' => 'Bir ziyaretçi sohbet başlattı',
        'received' => 'Bir ziyaretçi sohbete yazdı ve kimse yanıtlamıyor',
        'closed' => 'Bir sohbet görüşmesi kapatıldı',
    ],

    'settings' => [
        'description' => 'Bu sitenin her sayfasında bir sohbet düğmesi. Operatörler panelde “Sohbet” bölümünden yanıt verir.',
        'enabled' => 'Sohbeti bu sitede göster',
        'enabled_hint' => 'Düğme sitenin her sayfasında görünür, panelde hiçbir zaman görünmez.',
        'button' => 'Düğme metni',
        'button_hint' => 'Boş: sayfanın dilinde “Sohbet”.',
        'corner' => 'Köşe',
        'corners' => [
            'right' => 'Sağ alt',
            'left' => 'Sol alt',
        ],
        'greeting' => 'Karşılama',
        'greeting_hint' => 'Ziyaretçinin gördüğü ilk satır. Boş: sayfanın dilinde kısa bir karşılama.',
        'offline_text' => 'Kimse çevrimiçi değilken gösterilen metin',
        'offline_text_hint' => 'Boş: “Şu anda çevrimdışıyız. E-posta adresinizi veya telefonunuzu bırakın, size dönelim.”',
        'ask_contact' => 'Ad ile e-posta veya telefon sor',
        'ask' => [
            'never' => 'Hiçbir zaman',
            'offline' => 'Kimse çevrimiçi değilken',
            'always' => 'Her zaman, ilk mesajdan önce',
        ],
        'privacy' => 'Gizlilik notu',
        'privacy_hint' => 'İletişim alanlarının altında gösterilir: adresle ne yaptığınız ve gizlilik politikanıza bir bağlantı.',
        'retention_days' => 'Görüşmeleri şu kadar sakla (gün)',
        'retention_days_hint' => 'Uzun süredir kimsenin yazmadığı görüşmeler, mesajlarıyla birlikte her gece silinir.',
        'transport' => 'Yanıtlar nasıl ulaşır',
        'transport_hint' => 'Yoklama her barındırmada çalışır: widget birkaç saniyede bir sorar. Reverb veya Pusher yanıtları bir WebSocket üzerinden hemen iletir; sunucu yanıt vermezse sohbet kendiliğinden yoklamaya döner.',
        'transports' => [
            'polling' => 'Yoklama (her barındırma)',
            'reverb' => 'Bu sunucuda Reverb',
            'pusher' => 'Pusher veya uyumlu bir sunucu',
        ],
        'app_id' => 'Uygulama kimliği',
        'keys_hint' => 'Anahtarları sunucunun .env dosyasından REVERB_* veya PUSHER_* olarak almak için boş bırakın.',
        'key' => 'Anahtar',
        'secret' => 'Gizli anahtar',
        'host' => 'Sunucu',
        'host_hint' => 'WebSocket sunucusunun yanıt verdiği adres, https:// olmadan. Pusher’ın kendisi için boş bırakın ve kümeyi doldurun.',
        'port' => 'Port',
        'scheme' => 'Bağlantı',
        'cluster' => 'Küme',
        'cluster_hint' => 'Yalnızca Pusher için, örneğin eu veya mt1.',
        'check' => 'Bağlantıyı denetle',
        'check_ok' => 'WebSocket sunucusu anahtarları kabul etti.',
        'check_polling' => 'Bu site yoklama kullanıyor ya da tüm anahtarlar doldurulmamış: denetlenecek bir şey yok.',
        'check_failed' => 'WebSocket sunucusu olayı kabul etmedi (yanıt :status). Anahtarları, sunucuyu ve portu kontrol edin.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Sohbet',
        'title' => 'Sohbet',
        'greeting' => 'Merhaba! Size nasıl yardımcı olabiliriz?',
        'offline' => 'Şu anda çevrimdışıyız. E-posta adresinizi veya telefonunuzu bırakın, size dönelim.',
        'online' => 'Çevrimiçi: birkaç dakika içinde yanıtlıyoruz',
        'closed' => 'Görüşme kapatıldı. Bir sonraki mesajınız yeni bir görüşme başlatır.',
        'closed_notice' => 'Bu görüşme kapalı. Yeni bir görüşme başlatmak için mesajınızı yeniden gönderin.',
        'blocked' => 'Artık bu sohbete yazamazsınız.',
        'placeholder' => 'Mesajınız',
        'send' => 'Gönder',
        'sending' => 'Gönderiliyor…',
        'failed' => 'Gönderilemedi. Lütfen tekrar deneyin.',
        'name' => 'Adınız',
        'contact' => 'E-posta veya telefon',
        'contact_purpose' => 'Siteden ayrılsanız bile size yanıt verebilmemiz için.',
        'close' => 'Sohbeti kapat',
        'menu' => 'Daha fazla',
        'forget' => 'Beni unut: bu görüşmeyi sil',
        'forget_confirm' => 'Bu görüşme ve tüm mesajları şimdi silinsin mi?',
        'you' => 'Siz',
        'operator' => 'Operatör',
        'unread' => 'Okunmamış mesajlar: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'Telegram\'dan',
            'slack' => 'Slack\'ten',
        ],
        'title' => 'Sohbet',
        'subtitle' => 'Bu sitenin ziyaretçileriyle görüşmeler. Bu ekran açık olduğu sürece site, birinin çevrimiçi olduğunu gösterir.',
        'filter' => 'Göster',
        'filters' => [
            'waiting' => 'Bekleyenler',
            'mine' => 'Benimkiler',
            'open' => 'Tüm açık olanlar',
            'closed' => 'Kapalı',
        ],
        'list' => 'Görüşmeler',
        'conversation' => 'Görüşme',
        'empty' => 'Burada görüşme yok.',
        'choose' => 'Soldan bir görüşme seçin.',
        'unread' => 'yeni',
        'states' => [
            'waiting' => 'Bir kişi bekliyor',
            'operator' => ':name yanıtlıyor',
            'closed' => 'Kapalı',
        ],
        'operator' => 'Operatör',
        'contact' => 'İletişim',
        'page' => 'Sayfa',
        'language' => 'Dil',
        'take' => 'Üstlen',
        'close' => 'Kapat',
        'close_confirm' => 'Bu görüşme kapatılsın mı?',
        'block' => 'Engelle',
        'block_confirm' => 'Bu ziyaretçi engellensin mi? Bu görüşmedeki yeni mesajları reddedilir.',
        'reply' => 'Yanıtınız',
        'send' => 'Gönder',
        'sending' => 'Gönderiliyor…',
        'failed' => 'Bir şeyler ters gitti. Lütfen tekrar deneyin.',
        'seen' => 'Görüldü',
        'read_only' => 'Görüşmeleri okuyabilirsiniz ama yanıtlayamazsınız.',
        'alerts' => 'Sesi ve bildirimleri aç',
        'alerts_on' => 'Ses ve bildirimler açık',
        'alert_title' => 'Yeni sohbet görüşmesi',
        'alert_body' => 'Bir ziyaretçi yanıt bekliyor.',
    ],

    'replies' => [
        'forbidden' => 'Bu sitenin sohbetini yanıtlama yetkiniz yok, bu yüzden ziyaretçi bu yanıtı almadı.',
        'closed' => 'Bu görüşme kapalı, bu yüzden ziyaretçi bu yanıtı almadı.',
    ],
];
