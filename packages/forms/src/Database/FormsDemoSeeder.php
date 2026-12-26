<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Database;

use Atrium\Admin\Modules\DemoSeeder;
use Atrium\Forms\Models\Form;

/**
 * The example form of the demo shop, on the current site (the default one
 * when installing): a request for a call, in English, German and Russian.
 * The Pages demo puts it on its Contacts page.
 */
final class FormsDemoSeeder extends DemoSeeder
{
    public function run(): bool
    {
        if (Form::query()->withoutGlobalScopes()->exists()) {
            return false;
        }

        $form = Form::query()->create([
            'name' => 'Request a call',
            'code' => 'callback',
            'button_label' => ['en' => 'Request a call', 'de' => 'Rückruf anfordern', 'ru' => 'Заказать звонок'],
            'success_message' => [
                'en' => 'Thank you! We will call you back.',
                'de' => 'Danke! Wir rufen Sie zurück.',
                'ru' => 'Спасибо! Мы вам перезвоним.',
            ],
        ]);

        $fields = [
            [
                'name' => 'name', 'type' => 'text', 'required' => true, 'width' => 6,
                'label' => ['en' => 'Your name', 'de' => 'Ihr Name', 'ru' => 'Ваше имя'],
            ],
            [
                'name' => 'phone', 'type' => 'tel', 'required' => true, 'width' => 6,
                'label' => ['en' => 'Phone', 'de' => 'Telefon', 'ru' => 'Телефон'],
            ],
            [
                'name' => 'email', 'type' => 'email', 'width' => 7,
                'label' => ['en' => 'E-mail', 'de' => 'E-Mail', 'ru' => 'Электронная почта'],
            ],
            [
                'name' => 'topic', 'type' => 'select', 'width' => 5,
                'label' => ['en' => 'Topic', 'de' => 'Thema', 'ru' => 'Тема'],
                'options' => [
                    'en' => "An order\nDelivery\nRepair and warranty",
                    'de' => "Eine Bestellung\nLieferung\nReparatur und Garantie",
                    'ru' => "Заказ\nДоставка\nРемонт и гарантия",
                ],
            ],
            [
                'name' => 'time', 'type' => 'radio',
                'label' => ['en' => 'When should we call?', 'de' => 'Wann sollen wir anrufen?', 'ru' => 'Когда вам позвонить?'],
                'options' => [
                    'en' => "In the morning\nIn the afternoon\nIn the evening",
                    'de' => "Vormittags\nNachmittags\nAbends",
                    'ru' => "Утром\nДнём\nВечером",
                ],
            ],
            [
                'name' => 'message', 'type' => 'textarea',
                'label' => ['en' => 'Message', 'de' => 'Nachricht', 'ru' => 'Сообщение'],
                'hint' => [
                    'en' => 'Tell us what it is about, if you like.',
                    'de' => 'Wenn Sie möchten, schreiben Sie kurz, worum es geht.',
                    'ru' => 'Если хотите, напишите, о чём речь.',
                ],
            ],
        ];

        foreach ($fields as $index => $field) {
            $form->fields()->create([...$field, 'sort' => ($index + 1) * 10]);
        }

        return true;
    }
}
