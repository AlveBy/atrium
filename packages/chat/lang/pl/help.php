<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Rozmowy z odwiedzającymi ten serwis, z przycisku czatu na jego stronach.',
            'about' => 'Odwiedzający pisze z dowolnej strony serwisu, a rozmowa czeka tutaj na człowieka. Dopóki ten ekran jest otwarty w karcie, serwis pokazuje, że ktoś jest online. Rozmowy są przechowywane w bazie danych samego serwisu i usuwane po liczbie dni ustawionej w ustawieniach modułu.',
            'steps' => [
                'Włącz czat dla tego serwisu w ustawieniach modułu, w sekcji „Moduły”.',
                'Zostaw ten ekran otwarty i kliknij „Włącz dźwięk i powiadomienia”, aby wiedzieć o nowych rozmowach.',
                'Otwórz oczekującą rozmowę, kliknij „Przejmij” i odpowiedz.',
            ],
            'empty' => 'Rozmowy pojawią się tutaj, gdy tylko odwiedzający napisze na czacie w serwisie.',
            'related' => ['modules', 'roles'],
        ],
    ],
];
