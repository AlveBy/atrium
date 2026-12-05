<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Powiadomienia',

    'modules' => [
        'channels' => 'Kanały',
        'rules' => 'Reguły',
    ],
    'create' => [
        'channel' => 'Dodaj kanał',
        'rule' => 'Dodaj regułę',
    ],
    'actions' => [
        'test' => 'Wyślij wiadomość testową',
        'connect' => 'Połącz odpowiedzi',
    ],

    'fields' => [
        'name' => 'Nazwa',
        'driver' => 'Komunikator',
        'token' => 'Token',
        'recipient' => 'Odbiorcy',
        'sender' => 'Nadawca (WhatsApp)',
        'template' => 'Szablon (WhatsApp)',
        'events' => 'Zdarzenia',
        'channels' => 'Kanały',
        'template_text' => 'Treść wiadomości',
        'reply_secret' => 'Signing secret (odpowiedzi ze Slacka)',
    ],
    'hints' => [
        'token' => 'Telegram: token bota od @BotFather. Slack: adres przychodzącego webhooka albo token bota (xoxb-…), jeśli poniżej podano kanały. WhatsApp: token dostępu Cloud API. Przechowywany w postaci zaszyfrowanej i już nie wyświetlany; zostaw puste, aby zachować zapisany.',
        'recipient' => 'Po jednym w wierszu. Telegram: identyfikatory czatów (bot musi być w grupie). Slack z tokenem bota: identyfikatory kanałów. WhatsApp: numery telefonów z numerem kierunkowym kraju.',
        'sender' => 'Tylko WhatsApp: identyfikator firmowego numeru telefonu w Meta.',
        'template' => 'Tylko WhatsApp: zatwierdzony szablon z jednym parametrem {{1}} i jego język: atrium_alert:pl.',
        'template_text' => 'Puste: wszystkie wartości zdarzenia, po jednej w wierszu. W przeciwnym razie Twój tekst, w którym {fields.email} lub {page_url} jest zastępowane wartością zdarzenia.',
        'reply_secret' => 'Tylko Slack, dla odpowiedzi: Signing Secret z Basic Information Twojej aplikacji Slack. Telegram niczego tu nie potrzebuje: skonfiguruje to „Połącz odpowiedzi”. Przechowywany w postaci zaszyfrowanej; zostaw puste, aby zachować zapisany.',
    ],

    'errors' => [
        'driver' => 'Ten komunikator nie jest zainstalowany.',
        'token' => 'Podaj token.',
        'recipient' => 'Podaj co najmniej jednego odbiorcę.',
        'telegram_token' => 'Token bota Telegram wygląda tak: 123456789:AAE….',
        'slack_webhook' => 'Bez kanałów podaj adres przychodzącego webhooka Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Jeśli podano kanały, podaj token bota Slack (xoxb-…).',
        'whatsapp_sender' => 'Podaj identyfikator firmowego numeru telefonu: same cyfry.',
        'whatsapp_recipient' => 'Podaj numery z numerem kierunkowym kraju, same cyfry: +375291234567.',
        'whatsapp_template' => 'Podaj nazwę szablonu małymi literami, cyframi i _, a po dwukropku jego język, jeśli to nie en_US.',
        'events' => 'Nieznane zdarzenia: :events.',
        'channels' => 'Wybierz kanały tej witryny.',
    ],

    'message' => [
        'open' => 'Otwórz w panelu administracyjnym',
        'yes' => 'tak',
        'no' => 'nie',
    ],

    'test' => [
        'title' => 'Wiadomość testowa',
        'line' => 'Kanał jest skonfigurowany: będzie tu pisać :site.',
        'sent' => 'Wiadomość testowa została wysłana.',
        'failed' => 'Wiadomość testowa nie została wysłana: :error',
    ],

    'replies' => [
        'none' => 'Ten komunikator nie odsyła odpowiedzi.',
        'failed' => 'Odpowiedzi nie są połączone: :error',
        'telegram_connected' => 'Odpowiedzi są połączone: odpowiadaj na wiadomości bota w Telegramie, a wrócą tutaj.',
        'slack_webhook' => 'Do odpowiedzi potrzebny jest token bota i kanały, a nie przychodzący webhook.',
        'slack_secret' => 'Najpierw wpisz Signing Secret swojej aplikacji Slack i zapisz kanał.',
        'slack_connect' => 'W aplikacji Slack otwórz Event Subscriptions, włącz je, wpisz :url jako Request URL i zasubskrybuj bota na message.channels, message.groups i message.im.',
        'linked' => 'Powiązano z :name w panelu. Twoje odpowiedzi na wiadomości bota liczą się teraz jako odpowiedzi tej osoby.',
        'bad_code' => 'Ten kod jest błędny lub za stary. Pobierz nowy w panelu, w Powiadomienia → Moje komunikatory.',
        'link_first' => 'Najpierw powiąż konto: pobierz kod w panelu, w Powiadomienia → Moje komunikatory, i wyślij tutaj /link CODE.',
    ],

    'permissions' => [
        'reply' => 'Odpowiadanie z komunikatora',
    ],

    'messengers' => [
        'title' => 'Moje komunikatory',
        'hint' => 'Powiąż swoje konto Telegram lub Slack, a to, co odpowiesz tam botowi, będzie liczyć się jako Twoje: odpowiedź na wiadomość z czatu dotrze do odwiedzającego.',
        'linked_title' => 'Powiązane konta',
        'none' => 'Żaden komunikator nie jest jeszcze powiązany.',
        'who' => 'Użytkownik :id',
        'unlink' => 'Odłącz',
        'link_title' => 'Powiąż konto',
        'step_code' => 'Kliknij „Pobierz kod”. Działa jeden raz i przez kilka minut.',
        'step_telegram' => 'Telegram: wyślij wiersz z kodem do bota witryny, w prywatnym czacie albo w grupie, w której pisze.',
        'step_slack' => 'Slack: wyślij ten sam wiersz do aplikacji witryny w wiadomości bezpośredniej.',
        'code_label' => 'Wyślij ten wiersz do bota w ciągu :minutes min:',
        'get_code' => 'Pobierz kod',
    ],
];
