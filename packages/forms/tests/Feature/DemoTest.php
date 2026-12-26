<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Module;
use Atrium\Admin\Modules\Modules;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Tests\TestCase;
use Inertia\Testing\AssertableInertia;

/**
 * The example form of `atrium:install --demo`.
 */
final class DemoTest extends TestCase
{
    public function test_the_demo_adds_the_form_that_asks_for_a_call_once(): void
    {
        $this->assertTrue(app(Modules::class)->seedDemo($this->module()));

        $form = Form::query()->sole();

        $this->assertSame(['Request a call', 'callback', true], [$form->name, $form->code, $form->active]);
        $this->assertEquals(['en' => 'Request a call', 'de' => 'Rückruf anfordern', 'ru' => 'Заказать звонок'], $form->getTranslations('button_label'));
        $this->assertEquals([
            'en' => 'Thank you! We will call you back.',
            'de' => 'Danke! Wir rufen Sie zurück.',
            'ru' => 'Спасибо! Мы вам перезвоним.',
        ], $form->getTranslations('success_message'));

        $this->assertFalse(app(Modules::class)->seedDemo($this->module()));
        $this->assertSame([1, 6], [Form::query()->count(), FormField::query()->count()]);
    }

    public function test_its_fields_stand_two_or_one_in_a_row(): void
    {
        app(Modules::class)->seedDemo($this->module());

        $this->assertSame([
            ['name', 'text', true, 6, 10],
            ['phone', 'tel', true, 6, 20],
            ['email', 'email', false, 7, 30],
            ['topic', 'select', false, 5, 40],
            ['time', 'radio', false, 12, 50],
            ['message', 'textarea', false, 12, 60],
        ], Form::query()->sole()->fields->map(fn (FormField $field): array => [$field->name, $field->type, $field->required, $field->width, $field->sort])->all());
    }

    public function test_its_texts_are_in_the_languages_of_the_demo(): void
    {
        app(Modules::class)->seedDemo($this->module());

        $fields = Form::query()->sole()->fields->keyBy('name');
        $labels = [
            'name' => ['Your name', 'Ihr Name', 'Ваше имя'],
            'phone' => ['Phone', 'Telefon', 'Телефон'],
            'email' => ['E-mail', 'E-Mail', 'Электронная почта'],
            'topic' => ['Topic', 'Thema', 'Тема'],
            'time' => ['When should we call?', 'Wann sollen wir anrufen?', 'Когда вам позвонить?'],
            'message' => ['Message', 'Nachricht', 'Сообщение'],
        ];

        foreach ($labels as $name => $label) {
            $this->assertEquals(array_combine(['en', 'de', 'ru'], $label), $fields[$name]->getTranslations('label'), $name);
        }

        $this->assertSame(['An order', 'Delivery', 'Repair and warranty'], $fields['topic']->optionList('en'));
        $this->assertSame(['Eine Bestellung', 'Lieferung', 'Reparatur und Garantie'], $fields['topic']->optionList('de'));
        $this->assertSame(['Заказ', 'Доставка', 'Ремонт и гарантия'], $fields['topic']->optionList('ru'));
        $this->assertSame(['In the morning', 'In the afternoon', 'In the evening'], $fields['time']->optionList('en'));
        $this->assertSame(['Vormittags', 'Nachmittags', 'Abends'], $fields['time']->optionList('de'));
        $this->assertSame(['Утром', 'Днём', 'Вечером'], $fields['time']->optionList('ru'));
        $this->assertEquals([
            'en' => 'Tell us what it is about, if you like.',
            'de' => 'Wenn Sie möchten, schreiben Sie kurz, worum es geht.',
            'ru' => 'Если хотите, напишите, о чём речь.',
        ], $fields['message']->getTranslations('hint'));
    }

    public function test_the_form_opens_in_the_editor(): void
    {
        app(Modules::class)->seedDemo($this->module());

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/forms/'.Form::query()->value('id').'/builder/builder')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('tree.builder.0.name', 'name')->where('tree.builder.5.name', 'message')->where('tree.button_label.de', 'Rückruf anfordern'));
    }

    public function test_a_visitor_is_shown_it_and_must_give_a_name_and_a_phone(): void
    {
        app(Modules::class)->seedDemo($this->module());

        $this->get('/forms/callback')->assertOk()->assertSee('Your name')->assertSee('When should we call?');

        $this->postJson('/forms/callback', $this->sent(['name' => '', 'phone' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fields.name', 'fields.phone'])
            ->assertJsonMissingValidationErrors(['fields.email', 'fields.topic', 'fields.time', 'fields.message']);
        $this->assertSame(0, FormSubmission::query()->count());

        $this->postJson('/forms/callback', $this->sent(['name' => 'Ann', 'phone' => '+1 555 0100', 'time' => 'In the evening']))
            ->assertOk()
            ->assertJson(['message' => 'Thank you! We will call you back.']);
        $this->assertSame(1, FormSubmission::query()->count());
    }

    public function test_it_asks_in_russian_on_the_russian_pages(): void
    {
        Language::query()->create(['code' => 'ru', 'name' => 'Русский']);
        app(Modules::class)->seedDemo($this->module());

        $this->get('/ru/forms/callback')->assertOk()->assertSee('Ваше имя')->assertSee('Заказать звонок')->assertDontSee('Your name');
    }

    public function test_a_site_with_a_form_of_its_own_gets_none(): void
    {
        $other = Site::query()->create(['name' => 'Outlet', 'code' => 'outlet', 'languages' => ['en'], 'default_language' => 'en']);
        $this->contactForm(['site_id' => $other->id]);

        $this->assertFalse(app(Modules::class)->seedDemo($this->module()));
        $this->assertSame(['contact'], Form::query()->withoutGlobalScopes()->pluck('code')->all());
    }

    private function module(): Module
    {
        $module = app(Modules::class)->find('alveby/atrium-forms');

        $this->assertNotNull($module);

        return $module;
    }

    /**
     * What a person sends the demo form a few seconds after it opened.
     *
     * @param  array<string,string>  $fields
     * @return array<string,mixed>
     */
    private function sent(array $fields): array
    {
        return [...$this->submission(), '_form' => 'callback', 'fields' => $fields];
    }
}
