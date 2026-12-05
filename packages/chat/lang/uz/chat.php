<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Tashrif buyuruvchi №:id',
    'pruned' => 'O‘chirilgan eski suhbatlar: :count.',

    'permissions' => [
        'view' => 'Chat suhbatlarini o‘qish',
        'update' => 'Chatda javob berish',
    ],

    'system' => [
        'joined' => ':name suhbatga qo‘shildi.',
        'closed' => 'Suhbat yopildi.',
    ],

    'errors' => [
        'too_many' => 'Xabarlar juda ko‘p. Bir daqiqa kuting.',
        'blocked' => 'Bu chatga endi yozib bo‘lmaydi.',
        'closed' => 'Bu suhbat yopilgan.',
        'full' => 'Suhbat juda uzayib ketdi. Yangisini boshlang.',
    ],

    'events' => [
        'started' => 'Tashrif buyuruvchi chatda suhbat boshladi',
        'received' => 'Tashrif buyuruvchi chatga yozdi, lekin javob beradigan hech kim yo‘q',
        'closed' => 'Chatdagi suhbat yopildi',
    ],

    'settings' => [
        'description' => 'Ushbu saytning har bir sahifasida chat tugmasi bor. Operatorlar paneldagi «Chat» bo‘limida javob beradi.',
        'enabled' => 'Ushbu saytda chatni ko‘rsatish',
        'enabled_hint' => 'Tugma saytning barcha sahifalarida paydo bo‘ladi, lekin panelda ko‘rinmaydi.',
        'button' => 'Tugma matni',
        'button_hint' => 'Bo‘sh bo‘lsa — sahifa tilidagi «Chat».',
        'corner' => 'Burchak',
        'corners' => [
            'right' => 'Pastda o‘ngda',
            'left' => 'Pastda chapda',
        ],
        'greeting' => 'Salomlashish',
        'greeting_hint' => 'Tashrif buyuruvchi ko‘radigan birinchi qator. Bo‘sh bo‘lsa — sahifa tilidagi qisqa salom.',
        'offline_text' => 'Hech kim onlayn bo‘lmagandagi matn',
        'offline_text_hint' => 'Bo‘sh bo‘lsa — «Hozir biz onlayn emasmiz. Pochtangiz yoki telefoningizni qoldiring, biz javob beramiz».',
        'ask_contact' => 'Ism va pochta yoki telefonni so‘rash',
        'ask' => [
            'never' => 'Hech qachon',
            'offline' => 'Hech kim onlayn bo‘lmaganda',
            'always' => 'Doim, birinchi xabargacha',
        ],
        'privacy' => 'Shaxsiy ma‘lumotlar haqida matn',
        'privacy_hint' => 'Aloqa maydonlari ostida ko‘rsatiladi: manzil bilan nima qilishingiz, maxfiylik siyosatiga havola.',
        'retention_days' => 'Suhbatlarni saqlash, kun',
        'retention_days_hint' => 'Uzoq vaqt hech kim yozmagan suhbatlar xabarlari bilan birga har kecha o‘chiriladi.',
        'transport' => 'Javoblar qanday keladi',
        'transport_hint' => 'So‘rov (polling) istalgan xostingda ishlaydi: vidjet har bir necha soniyada so‘raydi. Reverb yoki Pusher WebSocket orqali darhol yetkazadi; server javob bermasa, chat o‘zi so‘rovga qaytadi.',
        'transports' => [
            'polling' => 'So‘rov (istalgan xosting)',
            'reverb' => 'Shu serverdagi Reverb',
            'pusher' => 'Pusher yoki mos keladigan server',
        ],
        'app_id' => 'Ilova ID si',
        'keys_hint' => 'Kalitlarni serverning .env faylidan REVERB_* yoki PUSHER_* sifatida olish uchun bo‘sh qoldiring.',
        'key' => 'Kalit',
        'secret' => 'Maxfiy kalit',
        'host' => 'Xost',
        'host_hint' => 'WebSocket-server qayerda javob beradi, https:// siz. Pusher uchun bo‘sh qoldirib, klasterni kiriting.',
        'port' => 'Port',
        'scheme' => 'Ulanish',
        'cluster' => 'Klaster',
        'cluster_hint' => 'Faqat Pusher uchun, masalan eu yoki mt1.',
        'check' => 'Ulanishni tekshirish',
        'check_ok' => 'WebSocket-server kalitlarni qabul qildi.',
        'check_polling' => 'Bu sayt so‘rov bilan ishlaydi yoki hamma kalit to‘ldirilmagan: tekshiradigan narsa yo‘q.',
        'check_failed' => 'WebSocket-server hodisani qabul qilmadi (javob :status). Kalitlarni, xost va portni tekshiring.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Assalomu alaykum! Sizga qanday yordam bera olamiz?',
        'offline' => 'Hozir biz onlayn emasmiz. Pochtangiz yoki telefoningizni qoldiring, biz javob beramiz.',
        'online' => 'Aloqadamiz: bir necha daqiqada javob beramiz',
        'closed' => 'Suhbat yopildi. Keyingi xabaringiz yangisini boshlaydi.',
        'closed_notice' => 'Bu suhbat yopilgan. Yangisini boshlash uchun xabaringizni qayta yuboring.',
        'blocked' => 'Bu chatga endi yozib bo‘lmaydi.',
        'placeholder' => 'Xabaringiz',
        'send' => 'Yuborish',
        'sending' => 'Yuborilmoqda…',
        'failed' => 'Yuborilmadi. Qayta urinib ko‘ring.',
        'name' => 'Ismingiz',
        'contact' => 'Pochta yoki telefon',
        'contact_purpose' => 'Saytdan chiqib ketsangiz ham, biz javob bera olishimiz uchun.',
        'close' => 'Chatni yopish',
        'menu' => 'Yana',
        'forget' => 'Meni unuting — bu suhbatni o‘chirish',
        'forget_confirm' => 'Bu suhbat va barcha xabarlar hozir o‘chirilsinmi?',
        'you' => 'Siz',
        'operator' => 'Operator',
        'unread' => 'O‘qilmagan xabarlar: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'Telegram orqali',
            'slack' => 'Slack orqali',
        ],
        'title' => 'Chat',
        'subtitle' => 'Ushbu sayt tashrif buyuruvchilari bilan suhbatlar. Bu ekran ochiq turganda, sayt siz onlayn ekaningizni ko‘rsatadi.',
        'filter' => 'Ko‘rsatish',
        'filters' => [
            'waiting' => 'Javob kutmoqda',
            'mine' => 'Meniki',
            'open' => 'Barcha ochiq',
            'closed' => 'Yopilgan',
        ],
        'list' => 'Suhbatlar',
        'conversation' => 'Suhbat',
        'empty' => 'Bu yerda suhbatlar yo‘q.',
        'choose' => 'Chapdan suhbatni tanlang.',
        'unread' => 'yangi',
        'states' => [
            'waiting' => 'Odamni kutmoqda',
            'operator' => 'Javob beryapti: :name',
            'closed' => 'Yopilgan',
        ],
        'operator' => 'Operator',
        'contact' => 'Aloqa',
        'page' => 'Sahifa',
        'language' => 'Til',
        'take' => 'Olish',
        'close' => 'Yopish',
        'close_confirm' => 'Bu suhbat yopilsinmi?',
        'block' => 'Bloklash',
        'block_confirm' => 'Tashrif buyuruvchi bloklansinmi? Uning bu suhbatdagi yangi xabarlari qabul qilinmaydi.',
        'reply' => 'Javobingiz',
        'send' => 'Yuborish',
        'sending' => 'Yuborilmoqda…',
        'failed' => 'Nimadir noto‘g‘ri ketdi. Qayta urinib ko‘ring.',
        'seen' => 'O‘qildi',
        'read_only' => 'Siz suhbatlarni o‘qishingiz mumkin, lekin javob bera olmaysiz.',
        'alerts' => 'Ovoz va bildirishnomalarni yoqish',
        'alerts_on' => 'Ovoz va bildirishnomalar yoqilgan',
        'alert_title' => 'Chatdagi yangi suhbat',
        'alert_body' => 'Tashrif buyuruvchi javob kutmoqda.',
    ],

    'replies' => [
        'forbidden' => 'Siz bu saytning chatiga javob bera olmaysiz, shuning uchun tashrif buyuruvchi bu javobni olmadi.',
        'closed' => 'Bu suhbat yopilgan, shuning uchun tashrif buyuruvchi bu javobni olmadi.',
    ],
];
