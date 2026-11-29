<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The names and the texts of the landing templates (resources/landing). The
 * texts go into the pages that start from a template, in every content
 * language that has them.
 */

return [
    'product' => [
        'name' => 'Ürün veya hizmet',
        'description' => 'Görselli bir başlık, üç avantaj, işleyiş ve size yazmak için bir düğme.',
        'hero' => '<h1>Ürününüz tek ve net bir cümleyle</h1><p>Kimin için olduğunu ve onlar için neyin değiştiğini söyleyin. İki kısa cümle yeter.</p>',
        'hero_button' => 'İletişime geçin',
        'hero_alt' => 'Ürününüz bir ekranda',
        'benefit_1' => '<h2>Zaman kazandırır</h2><p>Bugün saatler alan işi ve sizinle ne kadar sürdüğünü yazın.</p>',
        'benefit_2' => '<h2>Başlaması kolay</h2><p>İlk adımı ve sonucun ne zaman görüleceğini anlatın.</p>',
        'benefit_3' => '<h2>Destek yanınızda</h2><p>Soruları kimin, ne zaman ve nasıl yanıtladığını belirtin.</p>',
        'steps' => '<h2>Nasıl çalışır</h2><ol><li>Neye ihtiyacınız olduğunu söylersiniz.</li><li>Her şeyi sizinle birlikte kurarız.</li><li>Kullanır ve sonucu görürsünüz.</li></ol>',
        'steps_alt' => 'İlk mesajdan sonuca üç adım',
        'closing' => '<h2>Denemek ister misiniz?</h2><p>Bize yazın: bir iş günü içinde yanıtlarız.</p>',
        'closing_button' => 'Bize yazın',
    ],
    'event' => [
        'name' => 'Etkinlik',
        'description' => 'Tarih ve yer, program, konuşmacılar, harita ve kayıt düğmesi.',
        'hero' => '<h1>Etkinliğinizin adı</h1><p><strong>12 Haziran, 10:00 · Şehir, mekân</strong></p><p>Neden gelmeye değeceğini ve kimlere yönelik olduğunu iki cümleyle anlatın.</p>',
        'hero_button' => 'Kaydol',
        'hero_alt' => 'Aydınlatılmış sahnede izleyiciler önünde bir konuşmacı',
        'programme' => '<h2>Program</h2><ul><li><strong>10:00</strong> — Kapı açılışı ve kahve</li><li><strong>10:30</strong> — Açılış konuşması</li><li><strong>12:00</strong> — Atölyeler</li><li><strong>16:00</strong> — Sorular ve sohbet</li></ul>',
        'speakers' => '<h2>Konuşmacılar</h2>',
        'speaker_1' => '<h3>Birinci konuşmacı</h3><p>Konuşmanın konusu ve dinleyicilerin ne kazanacağı.</p>',
        'speaker_2' => '<h3>İkinci konuşmacı</h3><p>Konuşmanın konusu ve dinleyicilerin ne kazanacağı.</p>',
        'speaker_3' => '<h3>Üçüncü konuşmacı</h3><p>Konuşmanın konusu ve dinleyicilerin ne kazanacağı.</p>',
        'speaker_alt' => 'Bir konuşmacının portresi',
        'venue' => '<h2>Bize nasıl ulaşılır</h2><p>Hangi girişin kullanılacağını, nereye park edileceğini ve en yakın durağı yazın.</p>',
        'address' => 'Sokak ve kapı numarası, şehir',
    ],
    'business' => [
        'name' => 'Şirket kartviziti',
        'description' => 'Kim olduğunuz, ne yaptığınız, iş örnekleri, çalışma saatleri ve harita.',
        'hero' => '<h1>Şirket adı</h1><p>Ne yaptığınız ve nerede, tek cümleyle.</p>',
        'call' => 'Bizi arayın',
        'write' => 'Bize yazın',
        'hero_alt' => 'Dükkânınızın veya ofisinizin cephesi',
        'service_1' => '<h2>Birinci hizmet</h2><p>Neleri kapsadığı ve kime yardımcı olduğu.</p>',
        'service_2' => '<h2>İkinci hizmet</h2><p>Neleri kapsadığı ve kime yardımcı olduğu.</p>',
        'service_3' => '<h2>Üçüncü hizmet</h2><p>Neleri kapsadığı ve kime yardımcı olduğu.</p>',
        'work' => '<h2>Çalışmalarımız</h2>',
        'contacts' => '<h2>İletişim</h2><p>Pazartesi–Cuma, 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => 'Sokak ve kapı numarası, şehir',
    ],
    'lead' => [
        'name' => 'Talep formu',
        'description' => 'Formun yanında bir teklif ve sonrasında olacaklar. Yayımlamadan önce formunuzu seçin.',
        'offer' => '<h1>Ücretsiz danışmanlık alın</h1><p>İşinizi anlatın, nereden başlamanız gerektiğini önerelim.</p><ul><li>Bir iş günü içinde yanıt</li><li>Satın alma zorunluluğu yok</li><li>İşe başlamadan net fiyat</li></ul>',
        'offer_alt' => 'Gönderilen bir mesaj',
        'form_title' => '<h2>Talep bırakın</h2><p>Formu doldurun, size dönelim.</p>',
        'step_1' => '<h2>1. Siz yazarsınız</h2><p>İşinizle ilgili birkaç satır yeterli.</p>',
        'step_2' => '<h2>2. Biz ararız</h2><p>Gerekenleri sorar ve bir saat belirleriz.</p>',
        'step_3' => '<h2>3. Plan alırsınız</h2><p>Adımlar, tarihler ve fiyatla birlikte.</p>',
    ],
];
