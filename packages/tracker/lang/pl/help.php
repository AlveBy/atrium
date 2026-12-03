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
        'tracker' => 'Zadania dla osób pracujących w panelu: projekty, tablica i listy opisujące zadanie.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Projekty zawierają zadania; każdy ma klucz, który numeruje jego zadania (SHOP-1, SHOP-2).',
            'about' => 'Projekt grupuje zadania jednej pracy. Ma kierownika i członków: gdy członkowie są podani, jego zadania można przypisywać tylko im. Zarchiwizowany projekt nie przyjmuje nowych zadań, a stare zostają.',
            'steps' => [
                'Utwórz projekt i nadaj mu krótki klucz z wielkich liter, na przykład SHOP.',
                'Wybierz kierownika oraz, jeśli pracują nad nim tylko niektórzy administratorzy, członków.',
                'Otwórz „Zadania” i dodaj pierwsze zadanie do projektu.',
            ],
            'empty' => 'Tutaj pojawią się utworzone projekty. Każde zadanie należy do jednego z nich, więc zacznij od projektu.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'Sama praca: kto co robi, do kiedy i na jakim jest etapie. Widoczna także jako tablica.',
            'about' => 'Zadanie należy do projektu i ma typ, status, priorytet i osobę przypisaną. Jego zakładka „Komentarze i historia” przechowuje to, co powiedziano, i każdą zmianę statusu, osoby przypisanej i priorytetu. Przycisk „Moje zadania” pokazuje to, co jest przypisane do Ciebie i nie jest jeszcze zrobione.',
            'steps' => [
                'Najpierw utwórz projekt, jeśli jeszcze żadnego nie ma.',
                'Dodaj zadanie: tytuł, projekt i osobę, która je wykona.',
                'Przesuwaj je przez statusy w miarę postępu pracy, w formularzu lub na tablicy.',
            ],
            'empty' => 'Zadania pojawią się tutaj po dodaniu. Każde wymaga projektu, więc najpierw utwórz projekt.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Etapy, przez które przechodzi zadanie, na przykład „Do zrobienia”, „W toku” i „Gotowe”. Używane przez zadania i tablicę.',
            'about' => 'Każde zadanie ma jeden status, a tablica ma kolumnę dla każdego z nich. Status należy do kategorii (do zrobienia, w toku, gotowe): status z kategorii „gotowe” zamyka zadanie, niezależnie od swojej nazwy. Status oznaczony jako „Domyślny” dostaje nowe zadanie.',
            'steps' => [
                'Zachowaj cztery wbudowane statusy albo zmień ich nazwy na słowa Twojego zespołu.',
                'Dodaj potrzebne etapy, w kolejności, w jakiej idzie praca, i wybierz kategorię każdego z nich.',
                'Oznacz jako „Domyślny” ten, od którego zaczynają się nowe zadania.',
            ],
            'empty' => 'Tutaj pojawiają się etapy zadania. Zadania i tablica potrzebują co najmniej jednego statusu.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Rodzaje zadań, takie jak „Zadanie”, „Błąd”, „Historia”, „Epik” i „Podzadanie”. Wybierane w każdym zadaniu.',
            'about' => 'Typ mówi, jakim rodzajem pracy jest zadanie. Typ oznaczony „Bez zadania nadrzędnego” (epik) stoi na samej górze; typ oznaczony „Wymaga zadania nadrzędnego” (podzadanie) zawsze należy do innego zadania. Typ oznaczony jako „Domyślny” dostaje nowe zadanie.',
            'steps' => [
                'Zachowaj wbudowane typy albo zmień ich nazwy.',
                'Dodaj własne rodzaje pracy, jeśli wbudowane nie wystarczą.',
                'Oznacz najczęstszy jako „Domyślny”.',
            ],
            'empty' => 'Tutaj pojawiają się rodzaje zadań. Każde zadanie ma typ, więc zachowaj co najmniej jeden.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Jak pilne jest zadanie, od „Najniższy” do „Najwyższy”, każdy priorytet z własną strzałką.',
            'about' => 'Priorytet pomaga zespołowi zdecydować, co zrobić najpierw. Każdy ma symbol pokazywany przed nazwą, więc nigdy nie rozpoznaje się go tylko po kolorze. Priorytet oznaczony jako „Domyślny” dostaje nowe zadanie.',
            'steps' => [
                'Zachowaj pięć wbudowanych priorytetów albo zmień ich nazwy.',
                'Uporządkuj je od najmniej do najbardziej pilnego.',
                'Oznacz zwykle używany jako „Domyślny”.',
            ],
            'empty' => 'Tutaj pojawiają się priorytety. Każde zadanie ma jeden, więc zachowaj co najmniej jeden.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Dlaczego zadanie zostało zamknięte: wykonane, nie będzie zrobione, duplikat, nie do odtworzenia.',
            'about' => 'Status mówi, gdzie jest zadanie; rozwiązanie mówi, jak się skończyło. Wybiera się je ręcznie przy zamykaniu zadania, dzięki czemu lista zamkniętych zadań odróżnia skończoną pracę od porzuconej.',
            'steps' => [
                'Zachowaj wbudowane rozwiązania albo zmień ich nazwy.',
                'Dodaj zakończenia, których używa Twój zespół.',
            ],
            'empty' => 'Tutaj pojawiają się sposoby, w jakie może zakończyć się zadanie.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Wszystkie komentarze do wszystkich zadań, na jednej liście tylko do odczytu.',
            'about' => 'Komentarze pisze się w zadaniu, na jego zakładce „Komentarze i historia”, i nie można ich potem zmienić. Ta lista zbiera je ze wszystkich zadań, aby można było znaleźć, co zostało powiedziane.',
            'steps' => [
                'Otwórz zadanie i napisz w „Nowy komentarz”, a potem zapisz zadanie.',
                'Wróć tutaj, aby przeszukać komentarze wszystkich zadań.',
            ],
            'empty' => 'Tutaj pojawiają się komentarze napisane w zadaniach.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
