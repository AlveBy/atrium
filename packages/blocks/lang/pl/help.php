<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the shared snippets' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/blocks',

    'pages' => [
        'blocks' => [
            'summary' => 'Jeden tekst napisany raz – telefon, adres, baner – i pokazywany wszędzie, gdzie go wstawiono.',
            'about' => 'Zmień fragment tutaj, a od razu zmieni się wszędzie, gdzie jest pokazywany. Szablon pokazuje go po kodzie; w tekście przycisk + edytora wstawia go po nazwie. To nie są bloki edytora stron, z których buduje się stronę: fragment to jeden tekst wspólny dla wielu stron. Nieaktywny fragment nic nie pokazuje, a każda witryna ma własne fragmenty.',
            'steps' => [
                'Dodaj fragment: nazwę, krótki kod łacińskimi literami, np. phone, i tekst.',
                'W edytorze wizualnym dowolnego tekstu naciśnij +, wybierz „Wspólny fragment” i wskaż fragment.',
                'Później edytuj fragment tutaj: zmieni się każde miejsce, które go pokazuje.',
            ],
            'empty' => 'Tu pojawią się dodane fragmenty, gotowe do wstawienia w teksty i szablony.',
            'related' => ['pages'],
        ],
    ],
];
