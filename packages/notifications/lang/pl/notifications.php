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
    ],
    'hints' => [
        'token' => 'Telegram: token bota od @BotFather. Slack: adres przychodzącego webhooka albo token bota (xoxb-…), jeśli poniżej podano kanały. WhatsApp: token dostępu Cloud API. Przechowywany w postaci zaszyfrowanej i już nie wyświetlany; zostaw puste, aby zachować zapisany.',
        'recipient' => 'Po jednym w wierszu. Telegram: identyfikatory czatów (bot musi być w grupie). Slack z tokenem bota: identyfikatory kanałów. WhatsApp: numery telefonów z numerem kierunkowym kraju.',
        'sender' => 'Tylko WhatsApp: identyfikator firmowego numeru telefonu w Meta.',
        'template' => 'Tylko WhatsApp: zatwierdzony szablon z jednym parametrem {{1}} i jego język: atrium_alert:pl.',
        'template_text' => 'Puste: wszystkie wartości zdarzenia, po jednej w wierszu. W przeciwnym razie Twój tekst, w którym {fields.email} lub {page_url} jest zastępowane wartością zdarzenia.',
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
];
