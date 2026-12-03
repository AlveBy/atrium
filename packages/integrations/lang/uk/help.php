<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Кожен обмін з 1C, Bitrix24 та іншими системами: що зроблено, чим закінчилося і чому не вдалося.',
            'about' => 'Кожна спроба конектора — окремий рядок. Невдалий виклик повторюється, загалом до п’яти спроб, а коли не вдалася остання, адміністратори отримують лист. Рядки, старші за термін із налаштувань модуля, видаляються щоночі.',
            'steps' => [
                'Відфільтруйте за «Інтеграція», щоб побачити один конектор, або за «Результат», щоб знайти збої.',
                'Відкрийте рядок, щоб прочитати повідомлення й помилку повністю.',
                'Задайте «E-mail для сповіщень» і термін зберігання журналу в налаштуваннях «Інтеграції» в розділі «Модулі».',
            ],
            'empty' => 'Рядки з’являються тут, коли конектор, наприклад Bitrix24 або 1C, обмінюється даними з іншою системою.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];
