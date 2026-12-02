<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in Turkish, written for Turkey;
// the placeholders are explained in content/en.php.
return [
    'brand' => 'Yıldırım Aydın İnşaat Mühendislik Ltd. Şti.',
    'company' => 'yildirimaydin-insaat',

    'catalogue' => [
        'label' => 'Şirket sitesi',
        'description' => 'Bir mühendislik ve inşaat şirketi: hizmetler, fotoğraflarıyla tamamlanan projeler, ekip, haberler, haritada ofisler, maliyet hesaplayıcı ve teklif formu.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Ofisler',
        'atrium-gallery::gallery.modules.albums' => 'Projeler',
        'atrium-gallery::gallery.site.title' => 'Projeler',
    ],

    'home' => [
        'name' => 'Ana sayfa',
        'hero' => '<h1>:city ve çevresinde tasarlıyor, inşa ediyoruz</h1><p>:brand konutlar, okullar ve iş yerleri tasarlar, inşa eder ve yeniler: ilk eskizden anahtar teslimine kadar tek ekip, sabit fiyat ve sözünü tuttuğumuz bir iş takvimi.</p>',
        'picture' => 'Sarı bir kule vincin yanında yükselen bir bina çizimi',
        'estimate' => 'Teklif isteyin',
        'services' => 'Hizmetlerimiz',
        'what' => '<h2>Neler yapıyoruz</h2><p>Çoğu müşterinin bunlardan ikisine ya da üçüne aynı anda ihtiyacı olur. Hepsi için tek bir proje yöneticiniz olur.</p>',
        'more' => 'Devamını okuyun',
        'projects' => '<h2>Tamamlanan projeler</h2><p>Temelden açılış gününe kadar işlerimizin fotoğrafları.</p>',
        'calculator' => '<h2>Maliyeti ne olur?</h2><p>Bir dakikada ilk rakam. Metrekare fiyatına malzeme ve işçilik dahildir; kesin teklif, yerinde yapılacak ücretsiz keşfin ardından gelir.</p>',
        'area' => 'Kullanım alanı, m²',
        'work' => 'İşin türü',
        'works' => "Hafif tadilat = :rate_light\nKapsamlı tadilat = :rate_full\nYeni bina = :rate_new",
        'result' => 'Yaklaşık maliyet',
        'team' => '<h2>Birlikte çalışacağınız kişiler</h2>',
        'news' => '<h2>Haberler</h2>',
        'offices' => '<h2>Bizi ziyaret edin</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Projenizi anlatın</h2><p>Bir mühendisimiz bir iş günü içinde sizi geri arar.</p>',
    ],

    'services' => ['Hizmetler', '<p>Tek çatı altında beş ekip. İhtiyacınızdan yola çıkar, ilk günden doğru kişileri işin başına koyarız.</p>'],

    'kinds' => [
        'design' => ['Proje ve ruhsat', 'Zemin etüdü, mimari ve statik proje ile ruhsat işlemleri; hepsi kendi mühendislerimizce hazırlanır.'],
        'construction' => ['Yeni yapı', 'Beş kata kadar konutlar, okullar ve ticari binalar; sabit fiyat ve takvimle.'],
        'renovation' => ['Tadilat ve iç mekân uygulaması', 'Ofisler, mağazalar ve evler; siz yakınında çalışmaya ya da yaşamaya devam ederken yenilenir.'],
        'engineering' => ['Mekanik ve elektrik tesisat', 'Isıtma, havalandırma, sıhhi tesisat ve elektrik sistemleri: projelendirme, montaj ve bakım.'],
        'survey' => ['Bina ekspertizi ve incelemeler', 'Satın almadan, yeniden yapmadan ya da büyütmeden önce binanın durumu, yazılı bir raporla.'],
    ],

    'about' => ['Hakkımızda', '<p>:brand, :founded yılında :founder ve :partner tarafından kuruldu: uygulanamayan çizimlerden ve çizimine uymayan binalardan bıkmış bir mühendis ile bir usta.</p><p>Bugün tek çatı altında kırk kişi tasarlıyor ve inşa ediyor. Her projenin telefona bizzat bakan tek bir yöneticisi, iş başlamadan belirlenen sabit bir fiyatı ve haftalık fotoğraflı bir raporu var.</p>'],

    'contacts' => ['İletişim', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Yönetim',
        'engineers' => 'Mühendisler ve şantiye şefleri',
    ],

    'people' => [
        'founder' => ['Genel müdür, inşaat mühendisi', 'Yirmi yıllık konut, okul ve köprü deneyimi.', '<p>Şirketi :founder_first kurdu ve ofisten çıkan her statik hesabı hâlâ kendisi kontrol ediyor. Meslek yüksekokulunda ahşap yapılar dersi veriyor.</p>'],
        'director' => ['Yapım direktörü', 'Yüzden fazla binayı teslim etti.', '<p>Şantiyeleri :partner_first yönetiyor. Mesleğe marangoz olarak başladı ve bir binadaki her iş kolunu adıyla bilir.</p>'],
        'architect' => ['Baş mimar', 'Işık, ahşap ve yıllar geçtikçe güzelleşen binalar.'],
        'engineer' => ['Mekanik tesisat mühendisi', 'Isı pompaları, havalandırma ve düşük enerji faturaları.'],
        'site' => ['Şantiye şefi', 'Şantiyeyi güvenli, düzenli ve takvimde tutar.'],
        'estimator' => ['Keşif ve metraj uzmanı', 'Çizimleri güvenebileceğiniz fiyatlara dönüştürür.'],
    ],

    'projects' => [
        'library' => ['Kütüphane ek binası', '1960’lardan kalma bir kütüphaneye eklenen, parka bakan cam duvarlı ahşap okuma salonu.', ['Yeni okuma salonu, parktan', 'Okuma salonunun içi', 'Ahşap taşıyıcı sistem yükselirken']],
        'house' => ['Ahşap aile evi', 'Beş kişilik bir aile için yedi ayda yapılan iki katlı ev.', ['Evin bahçeden görünüşü', 'Çatı altındaki oturma odası', 'İskele içindeki taşıyıcı sistem']],
        'school' => ['Okul spor salonu', 'Bir okul spor salonuna tek bir yaz içinde yeni çatı, zemin ve havalandırma.', ['Yenilenen salon, okul bahçesinden', 'Yeni zemin ve pencereler', 'Onarım sırasında çatı']],
        'workshop' => ['Atölye ve ofisler', 'Testere dişi çatısından gün ışığı alan bir atölye ve üç katlı bir ofis bloğu.', ['Atölye ve ofis bloğu', 'Atölyenin içi', 'İnşaat hâlindeki ofis bloğu']],
    ],

    'news' => [
        'library' => ['Kütüphane ek binası açıldı', 'Yeni okuma salonu zamanında ve bütçesinde okurlara açıldı.', '<p>On bir aylık çalışmanın ardından kütüphanenin parka bakan cam duvarlı, kırk kişilik yeni bir okuma salonu var. Okurlar çalışmalar boyunca eski binayı kullanmaya devam etti.</p>'],
        'heat-pumps' => ['Isı pompası: geçmeden önce neleri kontrol etmeli', 'Isı pompasının kendini amorti edip etmeyeceğini yalıtım, radyatörler ve elektrik bağlantısı belirler.', '<p>Isı pompası, iyi yalıtılmış, büyük radyatörlü ya da yerden ısıtmalı bir evde en iyi sonucu verir. Satın almadan önce ısı kaybı hesabı isteyin: bunu bina ekspertizinin bir parçası olarak yapıyoruz.</p>'],
        'safety' => ['İş günü kaybına yol açan kaza olmadan bir yıl', 'Şantiyelerimizde 365 gündür kimseyi işten alıkoyan bir kaza yaşanmadı.', '<p>Her sabah iş güvenliği brifingi, düzenli şantiyeler ve tehlike gören herkesin işi durdurma hakkı: bütün sır bu. Bütün ekiplerimize teşekkürler.</p>'],
        'apprentices' => ['Marangoz ve elektrikçi çırakları arıyoruz', 'Gelecek eğitim yılı için dört kontenjan, ilk günden ücretli.', '<p>Dört çırak alıyoruz: iki marangoz ve iki elektrikçi. Bir usta yanında şantiyelerimizde çalışacak, haftada bir gün mesleki eğitim merkezinde derse gidecekler.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Pazartesi–Cuma, 08.00–17.00',

    'form' => [
        'name' => 'Teklif talebi',
        'button' => 'Teklif isteyin',
        'success' => 'Teşekkürler. Bir mühendisimiz bir iş günü içinde sizi arayacak.',
        'fields' => [
            'name' => 'Adınız soyadınız',
            'phone' => 'Telefon',
            'email' => 'E-posta',
            'service' => 'Hizmet',
            'area' => 'Kullanım alanı, m²',
            'message' => 'Kısaca, ne yapmayı planlıyorsunuz?',
            'consent' => 'Bilgilerimin bu talebe yanıt vermek için kullanılmasını kabul ediyorum',
        ],
    ],

    'faq' => [
        'name' => 'Fiyatlar ve çalışma şeklimiz',
        'code' => 'nasil-calisiyoruz',
        'questions' => [
            ['Keşif ücretsiz mi?', 'Evet. Bir mühendisimiz yerinde ölçü alır ve ihtiyaçlarınızı dinler; bir hafta içinde yazılı teklifinizi alırsınız.'],
            ['Bir proje ne kadar tutar?', 'Bir konut projesi :fee_design tutarından başlar. Yazılı raporlu bina ekspertizinin ücreti :fee_survey tutarındadır.'],
            ['Fiyat sabit mi?', 'Evet. Sözleşmedeki fiyat yalnızca siz işi değiştirirseniz değişir ve her değişiklik yapılmadan önce yazılı olarak kararlaştırılır.'],
            ['Garanti veriyor musunuz?', 'Evet, yazılı olarak: taşıyıcı sistemde beş yıl, ince işler ve tesisatta iki yıl.'],
        ],
    ],

    'reviews' => [
        [':name, halk kütüphanesi müdürü', 'Kütüphane çalışmalar boyunca açık kaldı, okuma salonu da söz verdikleri hafta hazırdı.'],
        [':name, mobilya atölyesi sahibi', 'Proje, ruhsat ve yapım için tek bir yönetici. Hiç kimsenin peşinden koşmak zorunda kalmadık.'],
        [':name ve ailesi', 'Evimiz yedi ayda, sözleşmedeki fiyata tamamlandı.'],
    ],

    'legal' => [
        'kvkk-aydinlatma-metni' => ['KVKK Aydınlatma Metni', '<p><strong>Bu metin bir demo site için hazırlanmış örnek bir metindir, hukuki tavsiye değildir.</strong> İşletmeniz için kendi aydınlatma metninizi hazırlatın.</p><h2>Veri sorumlusu</h2><p>6698 sayılı Kişisel Verilerin Korunması Kanunu (“KVKK”) kapsamında veri sorumlusu: :brand, :address. E-posta: :email.</p><h2>İşlenen kişisel veriler</h2><p>Teklif talep formunu doldurduğunuzda adınız soyadınız, telefon numaranız, e-posta adresiniz ve projenizle ilgili bize ilettiğiniz bilgiler.</p><h2>İşleme amacı ve hukuki sebebi</h2><p>Bu veriler talebinizi değerlendirmek, sizinle iletişime geçmek, teklif hazırlamak ve gerektiğinde bir yapım sözleşmesi kurmak amacıyla işlenir. Hukuki sebep, KVKK’nın 5. maddesinin 2. fıkrasının (c) bendinde yer alan “bir sözleşmenin kurulması veya ifasıyla doğrudan doğruya ilgili olması” hâlidir.</p><h2>Toplama yöntemi</h2><p>Kişisel verileriniz, internet sitemizdeki form aracılığıyla elektronik ortamda toplanır.</p><h2>Aktarım</h2><p>Verileriniz üçüncü kişilere satılmaz; yalnızca talep edilmesi hâlinde kanunen yetkili kamu kurum ve kuruluşlarıyla paylaşılır.</p><h2>Haritalar</h2><p>Sitedeki haritalar, sayfada onlara geldiğinizde OpenStreetMap sunucularından yüklenir; bu sırada tarayıcınız IP adresinizi bu sunuculara iletir.</p><h2>Saklama süresi</h2><p>Verileriniz talebiniz için gerekli olduğu süre boyunca saklanır; bu süre sona erdiğinde silinir, yok edilir veya anonim hâle getirilir.</p><h2>Haklarınız</h2><p>KVKK’nın 11. maddesi uyarınca kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse buna ilişkin bilgi talep etme, eksik veya yanlış işlenmişse düzeltilmesini, kanundaki şartlar çerçevesinde silinmesini veya yok edilmesini isteme ve zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz. Başvurularınızı :email adresine iletebilirsiniz; en geç otuz gün içinde yanıt veririz. Başvurunuz reddedilir veya yanıtı yetersiz bulursanız Kişisel Verileri Koruma Kurulu’na şikâyette bulunabilirsiniz.</p><h2>Çerezler</h2><p>Bu site yalnızca çalışması için zorunlu olan çerezleri kullanır.</p>'],
    ],
];
