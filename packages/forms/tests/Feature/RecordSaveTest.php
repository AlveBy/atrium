<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Extensions\Event;
use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Forms\Mail\SubmissionMail;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Targets\NotSaved;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\Fixtures\Region;
use Atrium\Forms\Tests\ModulesTestCase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

/**
 * A form with a module: what a visitor sends becomes a record of it as well,
 * checked the way the module checks, and never published by the visitor. The
 * submission is kept whatever happens to the record, unless the visitor can
 * put it right.
 */
final class RecordSaveTest extends ModulesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        config(['atrium-forms.per_minute' => 100]);
    }

    public function test_a_submission_becomes_a_record_with_every_kind_of_value(): void
    {
        [$city, $branch, $region] = $this->places();
        $this->everyKind()->update(['recipients' => 'sales@example.com']);

        $this->from('/contacts')->post('/forms/request', $this->request_([
            'name' => 'Ann Lee', 'message' => "Two\nlines", 'count' => '12.5', 'day' => '2026-03-05', 'visit' => '2026-04-06',
            'rush' => '1', 'news' => '1', 'kind' => 'delivery', 'gift' => 'bulk',
            'city' => (string) $city->id, 'branch' => (string) $branch->id, 'region' => (string) $region->id,
        ]))->assertSessionHasNoErrors()->assertSessionHas('atrium-forms.sent', 'request');

        $inquiry = Inquiry::query()->sole();
        $this->assertSame('Ann Lee', $inquiry->title);
        $this->assertSame("Two\nlines", $inquiry->details);
        $this->assertSame('12.50', $inquiry->amount);
        $this->assertSame('2026-03-05', $inquiry->due_on->format('Y-m-d'));
        $this->assertSame('2026-04-06 00:00:00', $inquiry->due_at->format('Y-m-d H:i:s'));
        $this->assertTrue($inquiry->urgent);
        $this->assertTrue($inquiry->subscribed);
        $this->assertSame('delivery', $inquiry->kind);
        $this->assertSame('new', $inquiry->stage);
        $this->assertSame(['bulk'], $inquiry->tags);
        $this->assertSame($city->id, (int) $inquiry->city_id);
        $this->assertSame([$branch->id], $inquiry->branchCities()->pluck('cities.id')->all());
        $this->assertSame($region->id, (int) $inquiry->region_id);
        // Never published by a visitor, in the module's own order.
        $this->assertFalse($inquiry->active);
        $this->assertSame(500, (int) $inquiry->sort);
        $this->assertMatchesRegularExpression('/^ann-lee-[a-z0-9]{6}$/', (string) $inquiry->slug);

        $submission = FormSubmission::query()->sole();
        $this->assertEquals(['module' => 'inquiries', 'id' => $inquiry->id], $submission->record);
        $this->assertSame("Inquiries #{$inquiry->id}", $submission->record_label);
        $values = array_column($submission->data, 'value', 'name');
        // A chosen record is read by its name, an option by its label.
        $this->assertSame(['Berlin', 'Hamburg', 'North', 'Delivery', 'Bulk', true], [$values['city'], $values['branch'], $values['region'], $values['kind'], $values['gift'], $values['rush']]);
        Mail::assertSent(SubmissionMail::class);
    }

    public function test_what_the_visitor_leaves_empty_takes_the_module_s_default(): void
    {
        $this->everyKind();

        $this->post('/forms/request', $this->request_(['name' => 'Bo', 'message' => '', 'kind' => '']))->assertSessionHasNoErrors();

        $inquiry = Inquiry::query()->sole();
        $this->assertSame(
            ['Bo', null, null, null, null, false, false, null, 'new', null, null, null],
            [$inquiry->title, $inquiry->details, $inquiry->amount, $inquiry->due_on, $inquiry->due_at, $inquiry->urgent, $inquiry->subscribed, $inquiry->kind, $inquiry->stage, $inquiry->tags, $inquiry->city_id, $inquiry->region_id],
        );
    }

    public function test_a_checkbox_no_form_field_fills_takes_its_default_and_nothing_publishes(): void
    {
        $this->formWith(
            [['name' => 'name', 'type' => 'text'], ['name' => 'rush', 'type' => 'checkbox'], ['name' => 'count', 'type' => 'number']],
            ['title' => 'name', 'active' => 'rush', 'sort' => 'count'],
        );

        $this->post('/forms/request', $this->request_(['name' => 'Bo', 'rush' => '1', 'count' => '1']))->assertSessionHasNoErrors();

        $inquiry = Inquiry::query()->sole();
        $this->assertSame([false, true, false, 500], [$inquiry->urgent, $inquiry->subscribed, $inquiry->active, (int) $inquiry->sort]);
    }

    public function test_a_value_goes_into_a_text_as_the_visitor_read_it(): void
    {
        [$city] = $this->places();
        $this->formWith(
            [
                ['name' => 'mail', 'type' => 'email'],
                ['name' => 'city', 'type' => 'select', 'source' => 'cities'],
            ],
            ['title' => 'mail', 'details' => 'city'],
        );

        $this->post('/forms/request', $this->request_(['mail' => 'ann@example.com', 'city' => (string) $city->id]))->assertSessionHasNoErrors();

        $this->assertSame(['ann@example.com', 'Berlin'], [Inquiry::query()->sole()->title, Inquiry::query()->sole()->details]);
    }

    public function test_a_chosen_record_goes_into_a_line_of_text_by_its_name(): void
    {
        [$city] = $this->places();
        $this->formWith([['name' => 'city', 'type' => 'select', 'source' => 'cities']], ['title' => 'city']);

        $this->post('/forms/request', $this->request_(['city' => (string) $city->id]))->assertSessionHasNoErrors();

        $this->assertSame('Berlin', Inquiry::query()->sole()->title);
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function addresses(): array
    {
        return [
            'a long text is cut' => [str_repeat('a', 250), '/^a{200}-[a-z0-9]{6}$/'],
            'nothing an address can hold' => ['!!!', '/^[a-z0-9]{6}$/'],
        ];
    }

    #[DataProvider('addresses')]
    public function test_the_address_is_made_from_its_field(string $text, string $pattern): void
    {
        $this->addField(static fn (Field $field): Field => $field->getName() === 'slug' ? $field->from('details') : $field);
        $this->formWith([['name' => 'name', 'type' => 'text'], ['name' => 'message', 'type' => 'textarea']], ['title' => 'name', 'details' => 'message']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo', 'message' => $text]))->assertSessionHasNoErrors();

        $this->assertMatchesRegularExpression($pattern, (string) Inquiry::query()->sole()->slug);
    }

    public function test_an_address_stays_as_the_module_gives_it_and_none_is_made_from_nothing(): void
    {
        $this->addField(static fn (Field $field): Field => $field->getName() === 'slug' ? $field->default('fixed') : $field);
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();
        $this->assertSame('fixed', Inquiry::query()->sole()->slug);
    }

    public function test_no_address_without_the_text_it_is_made_from(): void
    {
        $this->addField(static fn (Field $field): Field => $field->getName() === 'slug' ? $field->from('details') : $field);
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();
        $this->assertNull(Inquiry::query()->sole()->slug);
    }

    public function test_what_the_module_refuses_goes_back_to_the_field_that_fills_it(): void
    {
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->from('/contacts')
            ->post('/forms/request', $this->request_(['name' => str_repeat('x', 41)]))
            ->assertRedirect(url('/contacts').'#form-request')
            ->assertSessionHasErrorsIn('form-request', ['fields.name'])
            ->assertSessionHasInput('fields.name', str_repeat('x', 41));

        $this->postJson('/forms/request', $this->request_(['name' => str_repeat('x', 41)]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fields.name');

        $this->assertSame([0, 0], [Inquiry::query()->count(), FormSubmission::query()->count()]);
        Mail::assertNothingSent();
    }

    public function test_every_complaint_about_one_form_field_is_told_at_it(): void
    {
        Inquiry::$extraRules = ['title' => ['max:40', 'regex:/z/'], 'details' => ['max:10'], 'tags' => ['array'], 'tags.*' => ['in:gift']];
        $this->formWith(
            [['name' => 'name', 'type' => 'text'], ['name' => 'gift', 'type' => 'select', 'source' => '@target']],
            ['title' => 'name', 'details' => 'name', 'tags' => 'gift'],
        );

        $response = $this->postJson('/forms/request', $this->request_(['name' => str_repeat('x', 41), 'gift' => 'bulk']))->assertUnprocessable();

        $this->assertSame(['fields.name', 'fields.gift'], array_keys($response->json('errors')));
        $this->assertSame(
            [
                __('validation.max.string', ['attribute' => 'title', 'max' => 40]),
                __('validation.regex', ['attribute' => 'title']),
                __('validation.max.string', ['attribute' => 'details', 'max' => 10]),
            ],
            $response->json('errors')['fields.name'],
        );
    }

    /**
     * @return array<string,array{array<string,string>}>
     */
    public static function nothingForTheTitle(): array
    {
        return [
            'no form field fills it' => [['details' => 'name']],
            'the form field is gone' => [['title' => 'gone', 'details' => 'name']],
        ];
    }

    /**
     * @param  array<string,string>  $target
     */
    #[DataProvider('nothingForTheTitle')]
    public function test_a_record_the_visitor_cannot_save_leaves_the_submission(array $target): void
    {
        Exceptions::fake();
        Inquiry::$extraRules = ['title' => ['required'], 'stage' => ['in:done']];
        $this->formWith([['name' => 'name', 'type' => 'text']], $target, attributes: ['recipients' => 'sales@example.com']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors()->assertSessionHas('atrium-forms.sent', 'request');

        $this->assertSame(0, Inquiry::query()->count());
        $submission = FormSubmission::query()->sole();
        $this->assertSame('inquiries', $submission->record['module']);
        $this->assertArrayNotHasKey('id', $submission->record);
        // Every reason, for the staff.
        $this->assertSame(
            __('validation.required', ['attribute' => 'title']).' '.__('validation.in', ['attribute' => 'stage']),
            $submission->record['error'],
        );
        $this->assertSame("Inquiries: not saved. {$submission->record['error']}", $submission->record_label);
        Exceptions::assertReported(NotSaved::class);
        Mail::assertSent(SubmissionMail::class);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function gone(): array
    {
        return ['a module that is gone' => ['ghosts'], 'a module nobody creates records of' => ['archives']];
    }

    #[DataProvider('gone')]
    public function test_a_module_that_takes_no_records_leaves_the_submission(string $module): void
    {
        Exceptions::fake();
        $this->formWith([['name' => 'name', 'type' => 'text']], ['name' => 'name'], $module);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $this->assertEquals(
            ['module' => $module, 'error' => __('atrium-forms::forms.record.module_missing', ['module' => $module])],
            FormSubmission::query()->sole()->record,
        );
        Exceptions::assertReported(NotSaved::class);
    }

    public function test_a_form_without_a_module_makes_no_record(): void
    {
        $this->formWith([['name' => 'name', 'type' => 'text']]);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $submission = FormSubmission::query()->sole();
        $this->assertNull($submission->record);
        $this->assertSame('', $submission->record_label);
        $this->assertSame(0, Inquiry::query()->count());
    }

    public function test_a_save_that_fails_leaves_the_submission_without_a_record(): void
    {
        Exceptions::fake();
        Inquiry::saving(static fn () => throw new RuntimeException('The disk is full.'));
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $this->assertEquals(['module' => 'inquiries', 'error' => __('atrium-forms::forms.record.failed')], FormSubmission::query()->sole()->record);
        $this->assertSame(0, Inquiry::query()->count());
        Exceptions::assertReported(static fn (RuntimeException $e): bool => $e->getMessage() === 'The disk is full.');
        Exceptions::assertReported(static fn (NotSaved $e): bool => $e->getPrevious()?->getMessage() === 'The disk is full.');
    }

    public function test_a_listener_that_fails_after_the_save_does_not_take_the_record_back(): void
    {
        Exceptions::fake();
        Hook::on('atrium.record.saved', static fn () => throw new RuntimeException('The mail server is down.'));
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $this->assertEquals(['module' => 'inquiries', 'id' => Inquiry::query()->sole()->id], FormSubmission::query()->sole()->record);
        Exceptions::assertReported(static fn (RuntimeException $e): bool => $e->getMessage() === 'The mail server is down.');
        Exceptions::assertNotReported(NotSaved::class);
    }

    public function test_a_failure_that_took_the_record_back_says_so(): void
    {
        Exceptions::fake();
        Inquiry::query()->create(['title' => 'Another']);
        Hook::on('atrium.record.saved', static function (Inquiry $inquiry): void {
            $inquiry->delete();

            throw new RuntimeException('Undone.');
        });
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $this->assertEquals(['module' => 'inquiries', 'error' => __('atrium-forms::forms.record.failed')], FormSubmission::query()->sole()->record);
    }

    public function test_the_catalogue_tells_of_the_record_and_of_the_submission(): void
    {
        /** @var array<string,Occurrence> $heard */
        $heard = [];
        Hook::on('atrium.event.occurred', static function (Occurrence $occurrence) use (&$heard): void {
            $heard[$occurrence->event] = $occurrence;
        });
        $this->formWith([['name' => 'name', 'type' => 'text'], ['name' => 'rush', 'type' => 'checkbox']], ['title' => 'name']);

        $this->from(url('/contacts'))->post('/forms/request', $this->request_(['name' => 'Bo', 'rush' => '1']))->assertSessionHasNoErrors();

        $inquiry = Inquiry::query()->sole();
        $submission = FormSubmission::query()->sole();
        $this->assertSame(['inquiries.created', 'forms.submitted'], array_values(array_intersect(array_keys($heard), ['inquiries.created', 'forms.submitted'])));
        $this->assertTrue($heard['inquiries.created']->subject->is($inquiry));
        $sent = $heard['forms.submitted'];
        $this->assertTrue($sent->subject->is($submission));
        $this->assertSame('form_submissions', $sent->module);
        $this->assertSame([
            'id' => $submission->id,
            'form' => 'request',
            'form_name' => 'Request',
            'fields' => ['name' => 'Bo', 'rush' => true],
            'record' => ['module' => 'inquiries', 'id' => $inquiry->id],
            'locale' => 'en',
            'page_url' => url('/contacts'),
        ], $sent->data);
        $event = $this->app->make(Events::class)->all()['forms.submitted'];
        $this->assertInstanceOf(Event::class, $event);
        $this->assertSame('Form submitted', $event->labelText());
    }

    public function test_a_submission_whose_form_is_gone_is_told_without_its_code(): void
    {
        $submission = new FormSubmission;
        $submission->forceFill(['form_name' => 'Old request', 'data' => [], 'locale' => 'en']);
        $submission->setRelation('form', null);

        $payload = $this->app->make(Events::class)->all()['forms.submitted']->data([$submission]);

        $this->assertNull($payload['form']);
        $this->assertSame('Old request', $payload['form_name']);
    }

    public function test_a_listener_of_the_submission_that_fails_changes_nothing_for_the_visitor(): void
    {
        Exceptions::fake();
        Hook::on('atrium.forms.submitted', static fn () => throw new RuntimeException('No webhook.'));
        $this->formWith([['name' => 'name', 'type' => 'text']]);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors()->assertSessionHas('atrium-forms.sent', 'request');

        $this->assertSame(1, FormSubmission::query()->count());
        Exceptions::assertReported(static fn (RuntimeException $e): bool => $e->getMessage() === 'No webhook.');
    }

    public function test_nothing_is_told_of_what_a_visitor_has_to_put_right(): void
    {
        $heard = 0;
        Hook::on('atrium.forms.submitted', static function () use (&$heard): void {
            $heard++;
        });
        $this->formWith([['name' => 'name', 'type' => 'text', 'required' => true]], ['title' => 'name']);

        $this->post('/forms/request', $this->request_(['name' => '']))->assertSessionHasErrorsIn('form-request', ['fields.name']);

        $this->assertSame(0, $heard);
    }

    /**
     * Changes fields of the inquiry's form, as another package could.
     *
     * @param  callable(Field):Field  $change
     */
    private function addField(callable $change): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === Inquiry::class ? array_map($change, $fields) : $fields);
    }

    /**
     * @return array{City,City,Region}
     */
    private function places(): array
    {
        return [
            City::query()->create(['name' => ['en' => 'Berlin']]),
            City::query()->create(['name' => ['en' => 'Hamburg']]),
            Region::query()->create(['name' => 'North']),
        ];
    }

    /**
     * A field of the form for every kind of the module's.
     */
    private function everyKind(): Form
    {
        return $this->formWith(
            [
                ['name' => 'name', 'type' => 'text', 'required' => true],
                ['name' => 'message', 'type' => 'textarea'],
                ['name' => 'count', 'type' => 'number'],
                ['name' => 'day', 'type' => 'date'],
                ['name' => 'visit', 'type' => 'date'],
                ['name' => 'rush', 'type' => 'checkbox'],
                ['name' => 'news', 'type' => 'checkbox'],
                ['name' => 'kind', 'type' => 'select', 'source' => '@target'],
                ['name' => 'gift', 'type' => 'radio', 'source' => '@target'],
                ['name' => 'city', 'type' => 'select', 'source' => 'cities'],
                ['name' => 'branch', 'type' => 'radio', 'source' => 'cities'],
                ['name' => 'region', 'type' => 'select', 'source' => 'regions'],
            ],
            [
                'title' => 'name', 'details' => 'message', 'amount' => 'count', 'due_on' => 'day', 'due_at' => 'visit',
                'urgent' => 'rush', 'subscribed' => 'news', 'kind' => 'kind', 'tags' => 'gift',
                'city_id' => 'city', 'branch_cities' => 'branch', 'region_id' => 'region',
            ],
        );
    }
}
