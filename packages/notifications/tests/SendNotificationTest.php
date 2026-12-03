<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Site;
use Atrium\Integrations\Models\ExchangeLog;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Jobs\SendNotification;
use Atrium\Notifications\Message;
use Atrium\Notifications\Tests\Fixtures\PagerDriver;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class SendNotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        PagerDriver::$sent = [];
        app(Hooks::class)->register(Drivers::REGISTRY, 'pager', PagerDriver::class);
    }

    private function job(int $channel, bool $evenIfOff = false): SendNotification
    {
        return new SendNotification($channel, 'pager', (new Message('T', ['a']))->toArray(), 'tests.pinged 1', $evenIfOff);
    }

    public function test_a_message_is_sent_to_a_channel_of_any_site_and_logged(): void
    {
        $shop = Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]);
        $channel = $this->channel(['driver' => 'pager', 'site_id' => $shop->id]);

        dispatch_sync($this->job($channel->id));

        $this->assertSame([$channel->id], array_column(PagerDriver::$sent, 'channel'));
        $this->assertEquals(new Message('T', ['a']), PagerDriver::$sent[0]['message']);
        $log = ExchangeLog::query()->sole();
        $this->assertSame(['notifications', 'pager', 'ok', 'Paged', 'Channel '.$channel->id.': tests.pinged 1'], [$log->integration, $log->action, $log->status, $log->message, $log->subject]);
    }

    public function test_a_deleted_or_switched_off_channel_hears_nothing_unless_tested(): void
    {
        $off = $this->channel(['driver' => 'pager', 'active' => false]);

        dispatch_sync($this->job($off->id));
        dispatch_sync($this->job(999));
        $this->assertSame([], PagerDriver::$sent);
        $this->assertSame(['Not sent: the channel is switched off', 'Not sent: the channel was deleted'], ExchangeLog::query()->orderBy('id')->pluck('message')->all());

        dispatch_sync($this->job($off->id, evenIfOff: true));
        $this->assertSame([$off->id], array_column(PagerDriver::$sent, 'channel'));

        dispatch_sync(new SendNotification($off->id, 'pager', (new Message('T'))->toArray(), 'tests.pinged 2'));
        $this->assertCount(1, PagerDriver::$sent, 'off unless said otherwise');
    }

    public function test_the_channel_is_read_once_per_message(): void
    {
        $channel = $this->channel(['driver' => 'pager']);
        DB::enableQueryLog();

        dispatch_sync($this->job($channel->id));

        $reads = array_filter(DB::getQueryLog(), static fn (array $query): bool => str_starts_with(strtolower($query['query']), 'select') && str_contains($query['query'], 'notification_channels'));
        $this->assertCount(1, $reads);
    }

    public function test_a_channel_whose_messenger_is_gone_fails(): void
    {
        $channel = $this->channel(['driver' => 'gone']);

        try {
            dispatch_sync($this->job($channel->id));
            $this->fail('No messenger, no message.');
        } catch (RuntimeException $e) {
            $this->assertSame('No messenger "gone" is installed', $e->getMessage());
        }

        $this->assertSame('failed', ExchangeLog::query()->sole()->status);
    }

    public function test_the_token_is_a_secret_only_when_there_is_one(): void
    {
        $secrets = new \ReflectionMethod(SendNotification::class, 'secrets');

        $this->assertSame([self::TOKEN], $secrets->invoke($this->job($this->channel()->id)));
        $this->assertSame([], $secrets->invoke($this->job($this->channel(['token' => null])->id)));
        $this->assertSame([], $secrets->invoke($this->job(999)));
    }
}
