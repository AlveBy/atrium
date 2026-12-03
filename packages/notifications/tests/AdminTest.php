<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Notifications\Actions\SendTest;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Rule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;

final class AdminTest extends TestCase
{
    public function test_a_channel_is_saved_with_its_token_encrypted_and_the_token_never_comes_back(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->post('/admin/notification_channels', [
            'active' => true,
            'name' => 'Sales chat',
            'driver' => 'telegram',
            'token' => self::TOKEN,
            'recipient' => '-1001',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $channel = Channel::query()->sole();
        $raw = (string) DB::table('notification_channels')->value('token');
        $this->assertStringNotContainsString(self::TOKEN, $raw);
        $this->assertSame(self::TOKEN, Crypt::decryptString($raw));
        $this->assertSame(self::TOKEN, $channel->token);
        $this->assertArrayNotHasKey('token', $channel->toArray());

        $page = $this->actingAs($admin, 'admin')->get('/admin/notification_channels/'.$channel->id.'/edit')->assertOk();
        $page->assertInertia(fn (AssertableInertia $p) => $p->where('item.name', 'Sales chat')->missing('item.token'));
        $this->assertStringNotContainsString(self::TOKEN, (string) $page->getContent());
    }

    public function test_an_edit_is_checked_with_the_saved_values_of_the_fields_it_leaves_out(): void
    {
        $channel = $this->channel(['driver' => 'whatsapp', 'token' => 'EAAG', 'recipient' => '+375291234567', 'sender' => '106540352242922', 'template' => 'alert:ru']);

        $this->assertSame(['name' => 'Renamed'], $channel->transformAdminData(['name' => 'Renamed']));
        $this->assertSame(['name' => 'Renamed'], $channel->transformAdminData(['name' => 'Renamed', 'token' => '   ']), 'blank keeps the saved token');
    }

    public function test_a_channel_picked_twice_in_two_spellings_counts_once(): void
    {
        $channel = $this->channel();
        $data = ['events' => ['notification_channels.created'], 'channels' => [$channel->id, '0'.$channel->id]];

        $this->assertSame($data, (new Rule)->transformAdminData($data));
    }

    public function test_an_empty_token_on_edit_keeps_the_saved_one_and_a_new_one_replaces_it(): void
    {
        $admin = $this->admin();
        $channel = $this->channel();
        $form = ['active' => true, 'name' => 'Renamed', 'driver' => 'telegram', 'recipient' => '-1002'];

        $this->actingAs($admin, 'admin')->put('/admin/notification_channels/'.$channel->id, [...$form, 'token' => ''])->assertSessionHasNoErrors();
        $channel->refresh();
        $this->assertSame(['Renamed', self::TOKEN, '-1002'], [$channel->name, $channel->token, $channel->recipient]);

        $this->actingAs($admin, 'admin')->put('/admin/notification_channels/'.$channel->id, [...$form, 'token' => '987654321:BBBnewnewnewnewnewnewnew'])->assertSessionHasNoErrors();
        $this->assertSame('987654321:BBBnewnewnewnewnewnewnew', $channel->refresh()->token);
    }

    public function test_what_the_messenger_needs_is_checked_and_a_new_channel_needs_a_token(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->post('/admin/notification_channels', ['name' => 'X', 'driver' => 'telegram', 'token' => '', 'recipient' => ''])
            ->assertSessionHasErrors(['token' => 'A Telegram bot token looks like 123456789:AAE….', 'recipient' => 'Enter at least one recipient.']);
        $this->actingAs($admin, 'admin')->post('/admin/notification_channels', ['name' => 'X', 'driver' => 'fax', 'token' => self::TOKEN, 'recipient' => '1'])
            ->assertSessionHasErrors('driver');
        $this->assertSame(0, Channel::query()->count());

        // The saved token is checked against a messenger switched on edit.
        $channel = $this->channel();
        $this->actingAs($admin, 'admin')->put('/admin/notification_channels/'.$channel->id, ['name' => 'X', 'driver' => 'slack', 'token' => '', 'recipient' => ''])
            ->assertSessionHasErrors(['token' => 'Without channels, enter the address of a Slack incoming webhook (https://hooks.slack.com/…).']);
        $this->assertSame('telegram', $channel->refresh()->driver);
    }

    public function test_a_channel_whose_messenger_is_gone_cannot_be_saved_until_another_is_picked(): void
    {
        $channel = $this->channel(['driver' => 'gone']);

        $this->assertSame('gone', $channel->driver_label);
        $this->actingAs($this->admin(), 'admin')->put('/admin/notification_channels/'.$channel->id, ['name' => 'X', 'driver' => 'gone', 'recipient' => '1'])
            ->assertSessionHasErrors(['driver' => 'This messenger is not installed.']);
        $this->assertSame('Sales chat', $channel->refresh()->name);
    }

    public function test_the_lists_show_the_messenger_and_the_events_by_name(): void
    {
        $channel = $this->channel();
        $this->rule([$channel], attributes: ['events' => ['notification_channels.created', 'gone.event']]);
        $admin = $this->admin();

        $channels = $this->actingAs($admin, 'admin')->get('/admin/notification_channels')->assertOk();
        $this->assertSame(['Telegram'], collect($channels->viewData('page')['props']['items']['data'])->pluck('driver_label')->all());

        $rules = $this->actingAs($admin, 'admin')->get('/admin/notification_rules')->assertOk();
        $this->assertSame(['Channels: a record was created, gone.event'], collect($rules->viewData('page')['props']['items']['data'])->pluck('events_label')->all());
    }

    public function test_the_forms_offer_the_messengers_and_the_events_of_the_catalogue(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->get('/admin/notification_channels/create')->assertOk()
            ->assertInertia(fn (AssertableInertia $p) => $p->where('fields', fn ($fields): bool => collect($fields)->firstWhere('name', 'driver')['options'] === [
                ['value' => 'telegram', 'label' => 'Telegram'],
                ['value' => 'slack', 'label' => 'Slack'],
                ['value' => 'whatsapp', 'label' => 'WhatsApp'],
            ] && collect($fields)->firstWhere('name', 'token')['inputType'] === 'password'));

        $options = array_column(collect(Rule::getAdministrationFields())->first(fn ($field) => $field->getName() === 'events')->toArray()['options'], 'label', 'value');
        $this->assertSame('Rules: a record was created', $options['notification_rules.created']);
        $this->assertSame('Channels: a record was changed', $options['notification_channels.updated']);
    }

    public function test_a_rule_is_saved_with_its_author_events_and_channels(): void
    {
        $admin = $this->admin();
        $channel = $this->channel();

        $this->actingAs($admin, 'admin')->post('/admin/notification_rules', [
            'active' => true,
            'name' => 'Leads',
            'events' => ['notification_channels.created'],
            'channels' => [$channel->id],
            'template' => 'New: {name}',
        ])->assertSessionHasNoErrors();

        $rule = Rule::query()->sole();
        $this->assertSame([$admin->id, ['notification_channels.created'], [$channel->id], 'New: {name}'], [$rule->created_by, $rule->events, $rule->channels->pluck('id')->all(), $rule->template]);
        $this->assertTrue($rule->author->is($admin));

        // Edited by someone else, it keeps speaking with its author's rights.
        $this->actingAs($this->admin(), 'admin')->put('/admin/notification_rules/'.$rule->id, ['name' => 'Leads 2', 'events' => ['notification_channels.created'], 'channels' => [$channel->id]])->assertSessionHasNoErrors();
        $this->assertSame($admin->id, $rule->refresh()->created_by);
    }

    public function test_a_rule_without_a_signed_in_author_has_none(): void
    {
        $rule = Rule::query()->create(['name' => 'Console', 'events' => []]);

        $this->assertNull($rule->created_by);
    }

    public function test_a_rule_refuses_unknown_events_and_channels_of_another_site(): void
    {
        $admin = $this->admin();
        $mine = $this->channel();
        $other = Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]);
        $theirs = $this->channel(['site_id' => $other->id]);
        $this->assertSame($other->id, $theirs->site_id);
        $this->assertNotSame($other->id, $mine->site_id);

        $this->actingAs($admin, 'admin')->post('/admin/notification_rules', ['name' => 'X', 'events' => ['notification_channels.created', 'made.up', 'also.made.up'], 'channels' => [$mine->id]])
            ->assertSessionHasErrors(['events' => 'Unknown events: made.up, also.made.up.']);
        $this->actingAs($admin, 'admin')->post('/admin/notification_rules', ['name' => 'X', 'events' => ['notification_channels.created'], 'channels' => [$mine->id, $theirs->id]])
            ->assertSessionHasErrors(['channels' => 'Pick channels of this site.']);
        $this->actingAs($admin, 'admin')->post('/admin/notification_rules', ['name' => 'X', 'events' => ['notification_channels.created'], 'channels' => [$mine->id, (string) $mine->id]])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, Rule::query()->count());
    }

    public function test_the_test_button_sends_at_once_and_says_so(): void
    {
        $this->fakeTelegram();
        $channel = $this->channel(['active' => false]);

        $this->actingAs($this->admin(), 'admin')->post('/admin/notification_channels/'.$channel->id.'/actions/send-test')
            ->assertSessionHas('success', 'The test message is sent.');

        Http::assertSent(fn ($request): bool => $request['text'] === "<b>Test message</b>\nThe channel is set up: Demo site will write here.");
    }

    public function test_the_test_button_shows_why_it_failed_without_the_token(): void
    {
        Http::fake(fn () => throw new ConnectionException('Could not resolve https://api.telegram.org/bot'.self::TOKEN.'/sendMessage'));
        $channel = $this->channel();

        $this->actingAs($this->admin(), 'admin')->post('/admin/notification_channels/'.$channel->id.'/actions/send-test')
            ->assertSessionHas('error', 'The test message was not sent: Could not resolve https://api.telegram.org/bot***/sendMessage');
    }

    public function test_the_test_button_answers_nothing_for_another_record(): void
    {
        $result = SendTest::make('send-test')->handle(Rule::query()->create(['name' => 'X', 'events' => []]));

        $this->assertFalse($result->isSuccessful());
        $this->assertSame(__('atrium::actions.failed'), $result->message());
    }

    public function test_another_module_adds_its_messenger(): void
    {
        app(Hooks::class)->register(Drivers::REGISTRY, 'pager', new Fixtures\PagerDriver);

        $this->assertSame('Pager', $this->channel(['driver' => 'pager'])->driver_label);
    }

    public function test_a_channel_is_made_on_the_current_site(): void
    {
        $this->assertSame(app(Sites::class)->current()->id, $this->channel()->site_id);
    }
}
