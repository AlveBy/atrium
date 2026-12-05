<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Czat',
    'menu' => 'Czat',
    'visitor' => 'Odwiedzający nr :id',
    'pruned' => 'Usunięte stare rozmowy: :count.',

    'permissions' => [
        'view' => 'Czytanie rozmów czatu',
        'update' => 'Odpowiadanie w rozmowach czatu',
    ],

    'system' => [
        'joined' => ':name dołącza do rozmowy.',
        'closed' => 'Rozmowa została zamknięta.',
    ],

    'errors' => [
        'too_many' => 'Zbyt wiele wiadomości. Poczekaj minutę.',
        'blocked' => 'Nie można już pisać w tym czacie.',
        'closed' => 'Ta rozmowa jest zamknięta.',
        'full' => 'Ta rozmowa jest zbyt długa. Rozpocznij nową.',
    ],

    'events' => [
        'started' => 'Odwiedzający rozpoczął czat',
        'received' => 'Odwiedzający napisał na czacie, a nikt nie odpowiada',
        'closed' => 'Rozmowa na czacie została zamknięta',
    ],

    'settings' => [
        'description' => 'Przycisk czatu na każdej stronie tego serwisu. Operatorzy odpowiadają w sekcji „Czat” w panelu.',
        'enabled' => 'Pokazuj czat w tym serwisie',
        'enabled_hint' => 'Przycisk pojawia się na każdej stronie serwisu, nigdy w panelu.',
        'button' => 'Tekst przycisku',
        'button_hint' => 'Puste: „Czat” w języku strony.',
        'corner' => 'Narożnik',
        'corners' => [
            'right' => 'Prawy dolny',
            'left' => 'Lewy dolny',
        ],
        'greeting' => 'Powitanie',
        'greeting_hint' => 'Pierwsza linijka, którą widzi odwiedzający. Puste: krótkie powitanie w języku strony.',
        'offline_text' => 'Tekst, gdy nikogo nie ma online',
        'offline_text_hint' => 'Puste: „Nie ma nas teraz online. Zostaw adres e-mail lub numer telefonu, a odpiszemy.”',
        'ask_contact' => 'Pytaj o imię oraz e-mail lub telefon',
        'ask' => [
            'never' => 'Nigdy',
            'offline' => 'Gdy nikogo nie ma online',
            'always' => 'Zawsze, przed pierwszą wiadomością',
        ],
        'privacy' => 'Informacja o prywatności',
        'privacy_hint' => 'Wyświetlana pod polami kontaktu: co robisz z adresem, link do polityki prywatności.',
        'retention_days' => 'Przechowuj rozmowy przez (dni)',
        'retention_days_hint' => 'Rozmowy, w których nikt nie pisał dłużej, są co noc usuwane razem z wiadomościami.',
        'transport' => 'Jak docierają odpowiedzi',
        'transport_hint' => 'Odpytywanie działa na każdym hostingu: widżet pyta co kilka sekund. Reverb lub Pusher dostarczają odpowiedzi od razu przez WebSocket; jeśli serwer nie odpowiada, czat sam wraca do odpytywania.',
        'transports' => [
            'polling' => 'Odpytywanie (dowolny hosting)',
            'reverb' => 'Reverb na tym serwerze',
            'pusher' => 'Pusher lub zgodny serwer',
        ],
        'app_id' => 'ID aplikacji',
        'keys_hint' => 'Zostaw klucze puste, aby pobrać REVERB_* lub PUSHER_* z pliku .env serwera.',
        'key' => 'Klucz',
        'secret' => 'Sekret',
        'host' => 'Host',
        'host_hint' => 'Gdzie odpowiada serwer WebSocket, bez https://. Dla samego Pushera zostaw puste i wypełnij klaster.',
        'port' => 'Port',
        'scheme' => 'Połączenie',
        'cluster' => 'Klaster',
        'cluster_hint' => 'Tylko dla Pushera, na przykład eu lub mt1.',
        'check' => 'Sprawdź połączenie',
        'check_ok' => 'Serwer WebSocket przyjął klucze.',
        'check_polling' => 'Ta strona działa na odpytywaniu albo nie wszystkie klucze są wypełnione: nie ma czego sprawdzać.',
        'check_failed' => 'Serwer WebSocket nie przyjął zdarzenia (odpowiedź :status). Sprawdź klucze, host i port.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Czat',
        'title' => 'Czat',
        'greeting' => 'Cześć! W czym możemy pomóc?',
        'offline' => 'Nie ma nas teraz online. Zostaw adres e-mail lub numer telefonu, a odpiszemy.',
        'online' => 'Online: odpowiadamy w ciągu kilku minut',
        'closed' => 'Rozmowa została zamknięta. Twoja następna wiadomość rozpocznie nową.',
        'closed_notice' => 'Ta rozmowa jest zamknięta. Wyślij wiadomość ponownie, aby rozpocząć nową.',
        'blocked' => 'Nie można już pisać w tym czacie.',
        'placeholder' => 'Twoja wiadomość',
        'send' => 'Wyślij',
        'sending' => 'Wysyłanie…',
        'failed' => 'Nie wysłano. Spróbuj ponownie.',
        'name' => 'Twoje imię',
        'contact' => 'E-mail lub telefon',
        'contact_purpose' => 'Abyśmy mogli odpowiedzieć, nawet jeśli opuścisz stronę.',
        'close' => 'Zamknij czat',
        'menu' => 'Więcej',
        'forget' => 'Zapomnij o mnie: usuń tę rozmowę',
        'forget_confirm' => 'Usunąć teraz tę rozmowę i wszystkie jej wiadomości?',
        'you' => 'Ty',
        'operator' => 'Operator',
        'unread' => 'Nieprzeczytane wiadomości: :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'z Telegrama',
            'slack' => 'ze Slacka',
        ],
        'title' => 'Czat',
        'subtitle' => 'Rozmowy z odwiedzającymi ten serwis. Dopóki ten ekran jest otwarty, serwis pokazuje, że ktoś jest online.',
        'filter' => 'Pokaż',
        'filters' => [
            'waiting' => 'Oczekujące',
            'mine' => 'Moje',
            'open' => 'Wszystkie otwarte',
            'closed' => 'Zamknięte',
        ],
        'list' => 'Rozmowy',
        'conversation' => 'Rozmowa',
        'empty' => 'Nie ma tu żadnych rozmów.',
        'choose' => 'Wybierz rozmowę po lewej.',
        'unread' => 'nowe',
        'states' => [
            'waiting' => 'Czeka na człowieka',
            'operator' => 'Odpowiada :name',
            'closed' => 'Zamknięta',
        ],
        'operator' => 'Operator',
        'contact' => 'Kontakt',
        'page' => 'Strona',
        'language' => 'Język',
        'take' => 'Przejmij',
        'close' => 'Zamknij',
        'close_confirm' => 'Zamknąć tę rozmowę?',
        'block' => 'Zablokuj',
        'block_confirm' => 'Zablokować tego odwiedzającego? Jego nowe wiadomości w tej rozmowie zostaną odrzucone.',
        'reply' => 'Twoja odpowiedź',
        'send' => 'Wyślij',
        'sending' => 'Wysyłanie…',
        'failed' => 'Coś poszło nie tak. Spróbuj ponownie.',
        'seen' => 'Przeczytano',
        'read_only' => 'Możesz czytać rozmowy, ale nie możesz na nie odpowiadać.',
        'alerts' => 'Włącz dźwięk i powiadomienia',
        'alerts_on' => 'Dźwięk i powiadomienia są włączone',
        'alert_title' => 'Nowa rozmowa na czacie',
        'alert_body' => 'Odwiedzający czeka na odpowiedź.',
    ],

    'replies' => [
        'forbidden' => 'Nie możesz odpowiadać na czat tej witryny, więc odwiedzający nie dostał tej odpowiedzi.',
        'closed' => 'Ta rozmowa jest zamknięta, więc odwiedzający nie dostał tej odpowiedzi.',
    ],
];
