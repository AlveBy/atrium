<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Panelde çalışan kişiler için görevler: projeler, bir pano ve bir görevi tanımlayan listeler.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Projeler görevleri içerir; her birinin görevlerini numaralandıran bir anahtarı vardır (SHOP-1, SHOP-2).',
            'about' => 'Bir proje, bir işin görevlerini bir araya getirir. Bir sorumlusu ve üyeleri vardır: üyeler listelendiğinde görevleri yalnızca onlara verilebilir. Arşivlenmiş bir projeye yeni görev eklenmez, eski görevleri ise kalır.',
            'steps' => [
                'Bir proje oluşturun ve ona SHOP gibi büyük harflerden oluşan kısa bir anahtar verin.',
                'Sorumluyu ve, üzerinde yalnızca bazı yöneticiler çalışıyorsa, üyeleri seçin.',
                '“Görevler” bölümünü açın ve projeye ilk görevi ekleyin.',
            ],
            'empty' => 'Oluşturduğunuz projeler burada görünür. Her görev bunlardan birine aittir; bu yüzden bir projeyle başlayın.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'İşin kendisi: kim neyi ne zamana kadar yapıyor ve iş ne durumda. Pano olarak da gösterilir.',
            'about' => 'Bir görev bir projede yer alır ve bir türü, durumu, önceliği ve atananı vardır. “Yorumlar ve geçmiş” sekmesi söylenenleri ve durum, atanan ve öncelikteki her değişikliği saklar. “Görevlerim” düğmesi size verilmiş ve bitmemiş olanları gösterir.',
            'steps' => [
                'Hiç proje yoksa önce bir proje oluşturun.',
                'Bir görev ekleyin: bir başlık, proje ve onu kimin yapacağı.',
                'İş ilerledikçe görevi formda veya panoda durumlar boyunca ilerletin.',
            ],
            'empty' => 'Görevler eklendikçe burada görünür. Her birinin bir projeye ihtiyacı vardır; bu yüzden önce bir proje oluşturun.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Bir görevin geçtiği aşamalar; örneğin “Yapılacak”, “Sürüyor” ve “Bitti”. Görevler ve pano bunları kullanır.',
            'about' => 'Her görev bir durumdadır ve panoda her durum için bir sütun vardır. Bir durum bir kategoriye aittir (yapılacak, sürüyor, bitti): bitti kategorisindeki bir durum, adı ne olursa olsun görevi kapatır. “Varsayılan” olarak işaretlenen durum yeni bir göreve verilir.',
            'steps' => [
                'Dört yerleşik durumu koruyun ya da ekibinizin kullandığı sözcüklerle yeniden adlandırın.',
                'İhtiyacınız olan aşamaları işin ilerleyiş sırasına göre ekleyin ve her birinin kategorisini seçin.',
                'Yeni görevlerin başladığı durumu “Varsayılan” olarak işaretleyin.',
            ],
            'empty' => 'Bir görevin aşamaları burada görünür. Görevlerin ve panonun en az bir duruma ihtiyacı vardır.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Görev türleri; örneğin “Görev”, “Hata”, “Hikâye”, “Epik” ve “Alt görev”. Her görevde seçilir.',
            'about' => 'Tür, bir görevin ne tür bir iş olduğunu söyler. “Üst görevsiz” olarak işaretlenen tür (epik) en üstte durur; “Üst görev gerekir” olarak işaretlenen tür (alt görev) her zaman başka bir göreve aittir. “Varsayılan” olarak işaretlenen tür yeni bir göreve verilir.',
            'steps' => [
                'Yerleşik türleri koruyun ya da yeniden adlandırın.',
                'Yerleşik türler yetmiyorsa kendi iş türlerinizi ekleyin.',
                'En sık kullanılanı “Varsayılan” olarak işaretleyin.',
            ],
            'empty' => 'Görev türleri burada görünür. Her görevin bir türü vardır; bu yüzden en az bir tane tutun.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Bir görevin ne kadar acil olduğu, “En düşük”ten “En yüksek”e; her birinin kendi oku vardır.',
            'about' => 'Öncelik, ekibin önce neyi yapacağına karar vermesine yardımcı olur. Her önceliğin adının önünde bir simge gösterilir; böylece hiçbir zaman yalnızca renkle ayırt edilmez. “Varsayılan” olarak işaretlenen öncelik yeni bir göreve verilir.',
            'steps' => [
                'Beş yerleşik önceliği koruyun ya da yeniden adlandırın.',
                'Onları en az acil olandan en acil olana doğru sıralayın.',
                'Olağan olanı “Varsayılan” olarak işaretleyin.',
            ],
            'empty' => 'Öncelikler burada görünür. Her görevin bir önceliği vardır; bu yüzden en az bir tane tutun.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Bir görevin neden kapatıldığı: yapıldı, yapılmayacak, yinelenen, yeniden üretilemiyor.',
            'about' => 'Durum bir görevin nerede olduğunu söyler; çözüm ise nasıl sonuçlandığını. Bir görev kapatılırken elle seçilir; böylece kapalı görevler listesinde tamamlanan iş ile bırakılan iş ayırt edilebilir.',
            'steps' => [
                'Yerleşik çözümleri koruyun ya da yeniden adlandırın.',
                'Ekibinizin kullandığı sonuçlanma biçimlerini ekleyin.',
            ],
            'empty' => 'Bir görevin sonuçlanabileceği biçimler burada görünür.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Her görevdeki her yorum, tek bir salt okunur listede.',
            'about' => 'Yorumlar bir görevin “Yorumlar ve geçmiş” sekmesinde yazılır ve sonradan değiştirilemez. Bu liste, söylenenleri bulmak için tüm görevlerdeki yorumları bir araya getirir.',
            'steps' => [
                'Bir görevi açın ve “Yeni yorum” alanına yazın, ardından görevi kaydedin.',
                'Tüm görevlerin yorumlarında arama yapmak için buraya geri gelin.',
            ],
            'empty' => 'Görevlere yazılan yorumlar burada görünür.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
