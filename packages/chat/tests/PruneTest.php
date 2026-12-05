<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Models\Site;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Illuminate\Support\Carbon;

/**
 * Each site keeps its conversations as long as its setting says, then
 * they go with their messages.
 */
final class PruneTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_old_conversations_go_and_recent_ones_stay(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');
        [$old] = $this->conversation();
        Carbon::setTestNow('2026-06-02 12:00:01');
        [$recent] = $this->conversation();
        Carbon::setTestNow('2026-11-29 12:00:00');
        $closed = [];
        Hook::on(Chat::CLOSED, static function (Conversation $conversation) use (&$closed): void {
            $closed[] = $conversation->uuid;
        });

        $this->artisan('atrium:chat:prune')->expectsOutput('Old conversations deleted: 1.')->assertSuccessful();

        $this->assertNull(Conversation::query()->find($old->id));
        $this->assertSame(0, Message::query()->where('chat_conversation_id', $old->id)->count());
        $this->assertNotNull(Conversation::query()->find($recent->id));
        $this->assertSame(1, Message::query()->where('chat_conversation_id', $recent->id)->count());
        $this->assertSame([$old->uuid], $closed);
    }

    public function test_a_closed_conversation_is_not_closed_twice(): void
    {
        Carbon::setTestNow('2026-01-01 12:00:00');
        [$old] = $this->conversation();
        app(Chat::class)->close($old);
        Carbon::setTestNow('2026-12-01 12:00:00');
        $closed = 0;
        Hook::on(Chat::CLOSED, static function () use (&$closed): void {
            $closed++;
        });

        $this->artisan('atrium:chat:prune')->expectsOutput('Old conversations deleted: 1.')->assertSuccessful();

        $this->assertSame(0, $closed);
        $this->assertSame(0, Conversation::query()->count());
    }

    public function test_each_site_keeps_them_its_own_time(): void
    {
        Carbon::setTestNow('2026-11-20 12:00:00');
        [$main] = $this->conversation();
        [$second] = $this->conversation();
        $other = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        $second->forceFill(['site_id' => $other->id])->save();
        Setting::save('chat', ['retention_days' => 7], $other);
        Carbon::setTestNow('2026-11-29 12:00:00');

        $this->artisan('atrium:chat:prune')->expectsOutput('Old conversations deleted: 1.')->assertSuccessful();

        $this->assertTrue(Conversation::query()->withoutGlobalScopes()->whereKey($main->id)->exists());
        $this->assertFalse(Conversation::query()->withoutGlobalScopes()->whereKey($second->id)->exists());
    }

    public function test_zero_days_still_keeps_a_day(): void
    {
        Carbon::setTestNow('2026-11-29 12:00:00');
        [$today] = $this->conversation();
        Setting::save('chat', ['retention_days' => 0]);
        Carbon::setTestNow('2026-11-30 11:59:00');

        $this->artisan('atrium:chat:prune')->expectsOutput('Old conversations deleted: 0.')->assertSuccessful();
        $this->assertNotNull(Conversation::query()->find($today->id));

        Carbon::setTestNow('2026-11-30 12:00:01');
        $this->artisan('atrium:chat:prune')->expectsOutput('Old conversations deleted: 1.')->assertSuccessful();
    }
}
