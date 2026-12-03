<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Extensions\Event;
use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Site;
use Atrium\Integrations\Models\ExchangeLog;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Jobs\SendNotification;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Routing\Router;
use Atrium\Notifications\Tests\Fixtures\PagerDriver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use ReflectionProperty;

/**
 * Which channels hear an event, and how the message leaves.
 */
final class RoutingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        PagerDriver::$sent = [];
        app(Hooks::class)->register(Drivers::REGISTRY, 'pager', PagerDriver::class);
    }

    private function pager(array $attributes = []): Channel
    {
        return $this->channel(['driver' => 'pager', ...$attributes]);
    }

    private function fire(Occurrence $occurrence): void
    {
        app(Hooks::class)->fire('atrium.event.occurred', $occurrence);
    }

    /** @return list<int> the channels paged, in order */
    private function paged(): array
    {
        return array_column(PagerDriver::$sent, 'channel');
    }

    public function test_a_saved_record_reaches_the_channels_of_the_rule_with_a_link_to_it(): void
    {
        $this->fakeTelegram();
        $channel = $this->channel();
        $this->rule([$channel]);

        $this->actingAs($this->admin(), 'admin')->put('/admin/notification_channels/'.$channel->id, ['name' => 'Renamed', 'driver' => 'telegram', 'recipient' => '-1001'])
            ->assertSessionHasNoErrors();

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => $request['chat_id'] === '-1001'
            && str_starts_with($request['text'], "<b>Channels: a record was changed</b>\n")
            && str_contains($request['text'], 'href="http://localhost/admin/notification_channels/'.$channel->id.'/edit"'));
        $log = ExchangeLog::query()->sole();
        $this->assertSame(['notifications', 'telegram', 'ok', 'Sent to -1001'], [$log->integration, $log->action, $log->status, $log->message]);
        $this->assertStringStartsWith('Channel '.$channel->id.': notification_channels.updated ', (string) $log->subject);
    }

    public function test_only_active_rules_waiting_for_the_event_send_to_active_channels(): void
    {
        $on = $this->pager();
        $off = $this->pager(['active' => false]);
        $this->rule([$on, $off]);
        $this->rule([$on], attributes: ['events' => ['notification_rules.created']]);
        $this->rule([$on], attributes: ['active' => false]);

        $this->fire($this->occurrence());

        $this->assertSame([$on->id], $this->paged());
        $this->assertSame('Ann', explode(': ', PagerDriver::$sent[0]['message']->lines[0])[1]);
    }

    public function test_a_rule_waiting_for_another_event_does_not_stop_the_next(): void
    {
        $this->rule([$this->pager()], attributes: ['events' => ['notification_rules.created']]);
        $this->rule([$listening = $this->pager()]);

        $this->fire($occurrence = $this->occurrence());

        $this->assertSame([$listening->id], $this->paged());
        $this->assertSame('Channel '.$listening->id.': notification_channels.updated '.$occurrence->id, ExchangeLog::query()->sole()->subject);
    }

    public function test_the_authors_of_the_rules_are_read_together(): void
    {
        $author = $this->admin();
        $this->rule([$a = $this->pager()], $author);
        $this->rule([$b = $this->pager()], $author);
        Model::preventLazyLoading();

        try {
            $this->fire($this->occurrence());
        } finally {
            Model::preventLazyLoading(false);
        }

        $this->assertSame([$a->id, $b->id], $this->paged());
    }

    public function test_a_channel_in_two_rules_hears_once_with_the_first_rules_text(): void
    {
        $a = $this->pager();
        $b = $this->pager();
        $this->rule([$a], attributes: ['template' => 'First {name}']);
        $this->rule([$b, $a], attributes: ['template' => 'Second {name}']);

        $this->fire($this->occurrence());

        $this->assertSame([$a->id, $b->id], $this->paged());
        $this->assertSame(['First Ann'], PagerDriver::$sent[0]['message']->lines);
        $this->assertSame(['Second Ann'], PagerDriver::$sent[1]['message']->lines);
    }

    public function test_a_rule_speaks_with_its_authors_rights(): void
    {
        $channel = $this->pager();
        $this->rule([$channel], $this->reader(['notification_channels.view']), ['name' => 'may']);
        $this->rule([$this->pager()], $this->reader(['notification_rules.view']), ['name' => 'may not']);
        $this->rule([$this->pager()], $this->admin(active: false), ['name' => 'switched off']);
        $gone = $this->admin();
        $this->rule([$this->pager()], $gone, ['name' => 'author deleted']);
        $gone->delete();

        $this->fire($this->occurrence());

        $this->assertSame([$channel->id], $this->paged());
    }

    public function test_an_event_outside_the_modules_is_for_superadministrators_only(): void
    {
        $super = $this->pager();
        $this->rule([$super]);
        $this->rule([$this->pager()], $this->reader(['notification_channels.view']));

        $this->fire($this->occurrence(module: null));

        $this->assertSame([$super->id], $this->paged());
    }

    public function test_an_event_of_a_site_reaches_that_sites_rules_and_one_of_no_site_every_rule(): void
    {
        $here = $this->pager();
        $this->rule([$here]);
        $shop = Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]);
        $there = $this->pager(['site_id' => $shop->id]);
        $rule = $this->rule([$there]);
        $rule->forceFill(['site_id' => $shop->id])->save();

        $this->fire($this->occurrence(subject: $there));
        $this->assertSame([$there->id], $this->paged(), 'only the shop');

        PagerDriver::$sent = [];
        $this->fire($this->occurrence(subject: $here));
        $this->assertSame([$here->id], $this->paged(), 'only this site');

        PagerDriver::$sent = [];
        $this->fire($this->occurrence());
        $this->assertSame([$here->id, $there->id], $this->paged(), 'about no site: everyone');
    }

    public function test_a_failed_message_is_not_announced_through_the_channels_again(): void
    {
        $channel = $this->pager();
        $this->rule([$channel], attributes: ['events' => ['integrations.exchange.failed']]);
        $failed = fn (string $integration): Occurrence => $this->occurrence('integrations.exchange.failed', module: null, data: ['integration' => $integration]);

        $this->fire($failed('notifications'));
        $this->assertSame([], $this->paged());

        $this->fire($failed('bitrix24'));
        $this->assertSame([$channel->id], $this->paged());

        PagerDriver::$sent = [];
        $this->fire($this->occurrence('notification_channels.updated', data: ['integration' => 'notifications']));
        $this->assertSame([], $this->paged(), 'the rule waits for the failure only');
    }

    public function test_with_a_queue_set_the_message_goes_to_that_queue(): void
    {
        config(['atrium-notifications.queue' => 'database']);
        Queue::fake();
        $this->rule([$this->pager()]);

        $this->fire($this->occurrence());

        $this->assertSame([], $this->paged());
        Queue::connection('database')->assertPushed(SendNotification::class, fn (SendNotification $job): bool => $job->connection === 'database' && $job->driver === 'pager');
    }

    public function test_an_empty_queue_setting_sends_at_once_in_the_console(): void
    {
        config(['atrium-notifications.queue' => '']);
        $this->rule([$this->pager()]);

        $this->fire($this->occurrence());

        $this->assertCount(1, $this->paged());
    }

    public function test_on_a_page_the_message_leaves_after_the_answer(): void
    {
        $this->rule([$this->pager()]);
        $console = new ReflectionProperty($this->app, 'isRunningInConsole');
        $console->setValue($this->app, false);

        try {
            $this->fire($this->occurrence());
            $this->assertSame([], $this->paged(), 'not while the visitor waits');

            $this->app->terminate();
            $this->assertCount(1, $this->paged());
        } finally {
            $console->setValue($this->app, true);
        }
    }

    public function test_a_messenger_that_fails_is_logged_with_the_token_hidden_and_stops_nothing(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['description' => 'Unauthorized '.self::TOKEN], 401)]);
        $this->rule([$this->channel(), $pager = $this->pager()]);
        Exceptions::fake();

        $this->fire($this->occurrence());

        Exceptions::assertNothingReported();

        $this->assertSame([$pager->id], $this->paged(), 'the next channel still hears');
        $log = ExchangeLog::query()->where('action', 'telegram')->sole();
        $this->assertSame('failed', $log->status);
        $this->assertStringContainsString('Unauthorized ***', (string) $log->error);
        $this->assertStringNotContainsString(self::TOKEN, (string) $log->error);
    }

    public function test_an_error_while_routing_breaks_nothing(): void
    {
        $this->rule([$this->pager()]);
        $this->app->bind(Router::class, fn () => throw new \RuntimeException('database is gone'));

        $this->fire($this->occurrence());

        $this->assertSame([], $this->paged());
    }

    public function test_an_event_declared_by_a_module_arrives_with_its_payload(): void
    {
        app(Hooks::class)->register('atrium.events', 'tests.pinged', Event::make('tests.pinged')->label('Pinged')->payload(static fn (string $who): array => ['who' => $who]));
        app(Events::class)->listen();
        $this->rule([$this->pager()], attributes: ['events' => ['tests.pinged']]);

        app(Hooks::class)->fire('tests.pinged', 'Ann');

        $this->assertSame('Pinged', PagerDriver::$sent[0]['message']->title);
        $this->assertSame(['who: Ann'], PagerDriver::$sent[0]['message']->lines);
        $this->assertNull(PagerDriver::$sent[0]['message']->link);
    }
}
