<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Http\Middleware\ResolveSite;
use Atrium\Admin\Models\Site;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Message;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * The operator's screen: who sees it, what it lists, and what answering,
 * taking, closing and blocking do.
 */
final class AdminTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_the_screen_shows_the_waiting_conversations(): void
    {
        [$conversation] = $this->conversation(['name' => 'Marie', 'page' => 'https://shop.example.com/cups']);

        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/chat')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Chat/Index', false)
                ->where('canAnswer', true)
                ->where('t.reply', 'Your answer')
                ->where('feed.filter', 'waiting')
                ->where('feed.counts', ['waiting' => 1, 'mine' => 0])
                ->has('feed.conversations', 1)
                ->where('feed.conversations.0.uuid', $conversation->uuid)
                ->where('feed.conversations.0.label', 'Marie')
                ->where('feed.conversations.0.status', 'open')
                ->where('feed.conversations.0.handler', 'waiting')
                ->where('feed.conversations.0.operator', null)
                ->where('feed.conversations.0.page', 'https://shop.example.com/cups')
                ->where('feed.conversations.0.at', $conversation->last_message_at?->toIso8601String())
                ->where('feed.conversations.0.last', 'Hello, do you ship to Lyon?')
                ->where('feed.conversations.0.unread', true)
                ->where('feed.conversation', null)
                ->where('feed.messages', []));
    }

    public function test_a_reader_sees_but_does_not_answer(): void
    {
        $this->conversation();
        $reader = $this->operator(['chat.view']);

        $this->actingAs($reader, 'admin')->get('/admin/chat')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('canAnswer', false)->has('feed.conversations', 1));
        $this->actingAs($reader, 'admin')->getJson('/admin/chat/feed')->assertOk()->assertJsonPath('counts.waiting', 1);
    }

    public function test_without_the_permission_the_screen_is_closed(): void
    {
        $stranger = $this->operator(['chat.update']);

        $this->actingAs($stranger, 'admin')->get('/admin/chat')->assertForbidden();
        $this->actingAs($stranger, 'admin')->getJson('/admin/chat/feed')->assertForbidden();
        $this->actingAs($this->operator([]), 'admin')->get('/admin/chat')->assertForbidden();
    }

    public function test_a_guest_is_sent_to_the_login(): void
    {
        $this->get('/admin/chat')->assertRedirect();
        $this->getJson('/admin/chat/feed')->assertUnauthorized();
    }

    public function test_the_filters_split_the_conversations(): void
    {
        $admin = $this->admin();
        $other = $this->admin();
        $chat = app(Chat::class);
        [$waiting] = $this->conversation(['name' => 'Waiting']);
        [$mine] = $this->conversation(['name' => 'Mine']);
        $chat->take($mine, $admin);
        [$theirs] = $this->conversation(['name' => 'Theirs']);
        $chat->take($theirs, $other);
        [$closed] = $this->conversation(['name' => 'Closed']);
        $chat->close($closed);

        $labels = fn (string $filter): array => array_column($this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?filter='.$filter)->assertOk()->json('conversations'), 'label');

        $this->assertSame(['Waiting'], $labels('waiting'));
        $this->assertSame(['Waiting'], $labels('nonsense'));
        $this->assertSame(['Mine'], $labels('mine'));
        $this->assertEqualsCanonicalizing(['Waiting', 'Mine', 'Theirs'], $labels('open'));
        $this->assertSame(['Closed'], $labels('closed'));

        $feed = $this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?filter=closed')->json();
        $this->assertSame('closed', $feed['filter']);
        $this->assertSame(['waiting' => 1, 'mine' => 1], $feed['counts']);
        $this->assertSame('waiting', $this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?filter=nonsense')->json('filter'));
        $this->assertSame('waiting', $this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?filter[]=mine')->json('filter'));
        $this->assertSame('Anna', $this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?filter=mine')->json('conversations.0.operator'));
    }

    public function test_the_newest_conversation_comes_first(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');
        [$first] = $this->conversation(['name' => 'First']);
        [$second] = $this->conversation(['name' => 'Second']);
        Carbon::setTestNow('2026-12-01 09:00:00');
        [$older] = $this->conversation(['name' => 'Older']);
        Carbon::setTestNow('2026-12-01 11:00:00');

        $labels = array_column($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->json('conversations'), 'label');

        $this->assertSame(['Second', 'First', 'Older'], $labels);

        app(Chat::class)->fromVisitor($older, 'Still there?');
        $labels = array_column($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->json('conversations'), 'label');

        $this->assertSame(['Older', 'Second', 'First'], $labels);
        $this->assertSame('Still there?', $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->json('conversations.0.last'));
    }

    public function test_the_list_stops_at_fifty_and_shortens_the_last_message(): void
    {
        [$conversation] = $this->conversation(['body' => str_repeat('a', 130)]);
        $rows = [];

        foreach (range(1, 50) as $i) {
            $rows[] = [...$conversation->only(['site_id', 'status', 'handler', 'token_hash']), 'uuid' => (string) Str::uuid(), 'last_message_at' => '2020-01-01 00:00:00'];
        }

        DB::table('chat_conversations')->insert($rows);

        $feed = $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->json();

        $this->assertSame(51, $feed['counts']['waiting']);
        $this->assertCount(50, $feed['conversations']);
        $this->assertSame($conversation->uuid, $feed['conversations'][0]['uuid']);
        $this->assertSame(str_repeat('a', 120).'...', $feed['conversations'][0]['last']);
        $this->assertSame('', $feed['conversations'][1]['last']);
        $this->assertFalse($feed['conversations'][1]['unread']);
        $this->assertStringStartsWith('Visitor #', $feed['conversations'][1]['label']);
    }

    public function test_an_open_conversation_shows_its_messages_and_counts_as_read(): void
    {
        [$conversation] = $this->conversation(['name' => 'Marie', 'contact' => 'marie@example.com', 'locale' => 'fr']);
        $chat = app(Chat::class);
        $second = $chat->fromVisitor($conversation, 'And to Paris?');
        $conversation->forceFill(['visitor_read_id' => 7])->save();

        $feed = $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid)->assertOk()->json();

        $this->assertSame($conversation->uuid, $feed['conversation']['uuid']);
        $this->assertSame('Marie', $feed['conversation']['label']);
        $this->assertSame('marie@example.com', $feed['conversation']['contact']);
        $this->assertSame('fr', $feed['conversation']['locale']);
        $this->assertFalse($feed['conversation']['blocked']);
        $this->assertSame(7, $feed['conversation']['seen']);
        $this->assertSame(['Hello, do you ship to Lyon?', 'And to Paris?'], array_column($feed['messages'], 'body'));
        $this->assertSame(['visitor', 'visitor'], array_column($feed['messages'], 'author'));
        $this->assertSame(['widget', 'widget'], array_column($feed['messages'], 'source'));
        $this->assertSame($second->id, $conversation->fresh()?->operator_read_id);
        $this->assertFalse($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->json('conversations.0.unread'));

        $after = $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid.'&after='.($second->id - 1))->json('messages');
        $this->assertSame(['And to Paris?'], array_column($after, 'body'));
        $this->assertSame([], $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid.'&after='.$second->id)->json('messages'));
        $this->assertCount(2, $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid.'&after=-5')->json('messages'));
        $this->assertNull($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation[]=x')->json('conversation'));
        $this->assertNull($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation=0b0d6e9a-0000-4000-8000-000000000000')->json('conversation'));
    }

    public function test_a_long_conversation_comes_in_pages_and_reading_never_goes_back(): void
    {
        [$conversation] = $this->conversation();
        DB::table('chat_messages')->insert(array_map(static fn (int $i): array => [
            'chat_conversation_id' => $conversation->id, 'author' => 'visitor', 'body' => 'Line '.$i, 'source' => 'widget', 'created_at' => now(),
        ], range(1, 200)));
        $last = (int) Message::query()->max('id');
        $conversation->forceFill(['operator_read_id' => $last])->save();

        $messages = $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid)->json('messages');

        $this->assertCount(200, $messages);
        $this->assertSame('Hello, do you ship to Lyon?', $messages[0]['body']);
        $this->assertSame('Line 199', $messages[199]['body']);
        $this->assertSame($last, $conversation->fresh()?->operator_read_id);
    }

    public function test_a_blocked_conversation_says_so(): void
    {
        [$conversation] = $this->conversation();
        app(Chat::class)->block($conversation);

        $this->assertTrue($this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid)->json('conversation.blocked'));
    }

    public function test_an_operator_answers_and_takes_the_conversation(): void
    {
        [$conversation] = $this->conversation();
        $operator = $this->operator(['chat.view', 'chat.update']);

        $response = $this->actingAs($operator, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => 'Yes, we do.'])->assertCreated();

        $this->assertSame('operator', $response->json('message.author'));
        $this->assertSame('Anna', $response->json('message.name'));
        $this->assertSame('Yes, we do.', $response->json('message.body'));
        $this->assertSame('panel', $response->json('message.source'));
        $this->assertSame(Message::query()->latest('id')->firstOrFail()->created_at->toIso8601String(), $response->json('message.at'));
        $conversation->refresh();
        $this->assertSame($operator->id, $conversation->assigned_to);
        $this->assertSame('operator', $conversation->handler);
        $this->assertSame($response->json('message.id'), $conversation->operator_read_id);
        $this->assertSame($response->json('message.id'), $conversation->last_message_id);
        $this->assertSame(['visitor', 'system', 'operator'], $conversation->messages()->orderBy('id')->pluck('author')->all());
        $this->assertSame('Anna joined the conversation.', $conversation->messages()->where('author', 'system')->value('body'));
        $this->assertSame('panel', $conversation->messages()->where('author', 'operator')->value('source'));
    }

    public function test_an_answer_needs_a_body_an_open_conversation_and_the_permission(): void
    {
        [$conversation] = $this->conversation();
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => ''])->assertJsonValidationErrors('body');
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", [])->assertJsonValidationErrors('body');
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => ['x']])->assertJsonValidationErrors('body');
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => str_repeat('a', 4001)])->assertJsonValidationErrors('body');
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => str_repeat('a', 4000)])->assertCreated();
        $this->actingAs($this->operator(['chat.view']), 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => 'Hi'])->assertForbidden();
        $this->actingAs($admin, 'admin')->postJson('/admin/chat/0b0d6e9a-0000-4000-8000-000000000000/messages', ['body' => 'Hi'])->assertNotFound();

        app(Chat::class)->close($conversation);
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$conversation->uuid}/messages", ['body' => 'Hi'])
            ->assertStatus(409)->assertJsonPath('message', 'This conversation is closed.');
        $this->assertSame(0, $conversation->messages()->where('body', 'Hi')->count());
    }

    public function test_take_close_and_block(): void
    {
        $admin = $this->admin();
        [$taken] = $this->conversation();
        [$closed] = $this->conversation();
        [$blocked] = $this->conversation();

        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$taken->uuid}/take")->assertNoContent();
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$closed->uuid}/close")->assertNoContent();
        $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$blocked->uuid}/block")->assertNoContent();

        $this->assertSame([$admin->id, 'operator', 'open'], [$taken->fresh()?->assigned_to, $taken->fresh()?->handler, $taken->fresh()?->status]);
        $this->assertSame(['closed', null], [$closed->fresh()?->status, $closed->fresh()?->blocked_at]);
        $this->assertSame('closed', $blocked->fresh()?->status);
        $this->assertNotNull($blocked->fresh()?->blocked_at);

        foreach (['take', 'close', 'block'] as $action) {
            $this->actingAs($admin, 'admin')->postJson("/admin/chat/{$closed->uuid}/{$action}")->assertStatus(409);
        }
    }

    public function test_a_reader_cannot_take_close_or_block(): void
    {
        [$conversation] = $this->conversation();
        $reader = $this->operator(['chat.view']);

        foreach (['take', 'close', 'block'] as $action) {
            $this->actingAs($reader, 'admin')->postJson("/admin/chat/{$conversation->uuid}/{$action}")->assertForbidden();
        }

        $conversation->refresh();
        $this->assertSame(['open', 'waiting', null, null], [$conversation->status, $conversation->handler, $conversation->assigned_to, $conversation->blocked_at]);
    }

    public function test_the_screen_shows_the_site_picked_in_the_panel(): void
    {
        $admin = $this->admin();
        [$here] = $this->conversation(['name' => 'Here']);
        [$there] = $this->conversation(['name' => 'There']);
        $second = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        $there->forceFill(['site_id' => $second->id])->save();

        $first = [ResolveSite::SESSION_KEY => $here->site_id];
        $labels = fn (array $session): array => array_column($this->actingAs($admin, 'admin')->withSession($session)->getJson('/admin/chat/feed')->json('conversations'), 'label');

        $this->assertSame(['Here'], $labels([]));
        $this->assertSame(['There'], $labels([ResolveSite::SESSION_KEY => $second->id]));
        $this->assertSame(['Here'], $labels($first));
        $this->assertNull($this->actingAs($admin, 'admin')->withSession($first)->getJson('/admin/chat/feed?conversation='.$there->uuid)->json('conversation'));
        $this->actingAs($admin, 'admin')->withSession($first)->postJson("/admin/chat/{$there->uuid}/close")->assertNotFound();
        $this->actingAs($admin, 'admin')->withSession($first)->postJson("/admin/chat/{$there->uuid}/messages", ['body' => 'Hi'])->assertNotFound();
        $this->assertSame('open', $there->fresh()?->status);
    }

    public function test_an_operator_with_the_screen_open_is_online_for_its_site(): void
    {
        $chat = app(Chat::class);
        $site = Site::query()->value('id');

        $this->assertFalse($chat->online((int) $site));

        $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed')->assertOk();

        $this->assertTrue($chat->online((int) $site));
        $this->assertSame(1, DB::table('chat_presence')->count());
    }

    public function test_the_unread_mark_follows_the_last_message(): void
    {
        $admin = $this->admin();
        [$conversation] = $this->conversation();
        $this->actingAs($admin, 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid);

        $this->assertFalse($this->actingAs($admin, 'admin')->getJson('/admin/chat/feed')->json('conversations.0.unread'));

        app(Chat::class)->fromVisitor($conversation->fresh() ?? $conversation, 'Hello?');
        $this->assertTrue($this->actingAs($admin, 'admin')->getJson('/admin/chat/feed')->json('conversations.0.unread'));
    }
}
