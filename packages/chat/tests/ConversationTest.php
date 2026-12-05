<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\Site;
use Atrium\Chat\Chat;
use Atrium\Chat\Http\VisitorController;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

/**
 * The widget after the first message: news by polling, more messages and
 * "Forget me", each behind the conversation's token.
 */
final class ConversationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->enable(['ask_contact' => 'never']);
    }

    public function test_a_poll_brings_the_messages_after_an_id_and_marks_them_read(): void
    {
        [$conversation, $token] = $this->conversation();
        $first = (int) $conversation->last_message_id;
        $answer = app(Chat::class)->fromOperator($conversation, $this->admin(), 'Yes, we do.');

        $response = $this->getJson("/atrium/chat/{$conversation->uuid}/messages?after={$first}", [VisitorController::HEADER => $token]);

        $response->assertOk()->assertJsonPath('state.handler', 'operator');
        $this->assertSame(['system', 'operator'], array_column($response->json('messages'), 'author'));
        $this->assertSame('Anna', $response->json('messages.1.name'));
        $this->assertSame('Yes, we do.', $response->json('messages.1.body'));
        $this->assertSame($answer->id, $conversation->fresh()?->visitor_read_id);
    }

    public function test_everything_comes_from_the_start_and_a_negative_id_counts_as_none(): void
    {
        [$conversation, $token] = $this->conversation();

        $response = $this->getJson("/atrium/chat/{$conversation->uuid}/messages?after=-5", [VisitorController::HEADER => $token]);

        $this->assertSame(['Hello, do you ship to Lyon?'], array_column($response->json('messages'), 'body'));
    }

    public function test_nothing_new_is_answered_from_the_cache_without_a_query(): void
    {
        [$conversation, $token] = $this->conversation();
        $queries = 0;
        DB::listen(static function () use (&$queries): void {
            $queries++;
        });

        $this->getJson("/atrium/chat/{$conversation->uuid}/messages?after={$conversation->last_message_id}", [VisitorController::HEADER => $token])
            ->assertNoContent();

        $this->assertSame(0, $queries);
    }

    public function test_a_forgotten_cache_asks_the_database_and_learns_again(): void
    {
        [$conversation, $token] = $this->conversation();
        Cache::flush();
        $url = "/atrium/chat/{$conversation->uuid}/messages?after={$conversation->last_message_id}";

        $this->getJson($url, [VisitorController::HEADER => $token])->assertNoContent();
        $queries = 0;
        DB::listen(static function () use (&$queries): void {
            $queries++;
        });
        $this->getJson($url, [VisitorController::HEADER => $token])->assertNoContent();

        $this->assertSame(0, $queries);
    }

    public function test_an_older_id_is_not_nothing_new(): void
    {
        [$conversation, $token] = $this->conversation();
        $after = (int) $conversation->last_message_id - 1;

        $this->getJson("/atrium/chat/{$conversation->uuid}/messages?after={$after}", [VisitorController::HEADER => $token])->assertOk();
    }

    public function test_a_long_conversation_comes_a_page_at_a_time(): void
    {
        [$conversation, $token] = $this->conversation();
        foreach (range(1, VisitorController::PAGE) as $n) {
            $conversation->messages()->create(['author' => 'visitor', 'body' => "Line {$n}", 'source' => 'widget', 'created_at' => now()]);
        }

        $messages = $this->getJson("/atrium/chat/{$conversation->uuid}/messages", [VisitorController::HEADER => $token])->json('messages');

        $this->assertCount(VisitorController::PAGE, $messages);
        $this->assertSame('Hello, do you ship to Lyon?', $messages[0]['body']);
    }

    public function test_the_token_is_the_key(): void
    {
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/messages";

        $this->getJson($url)->assertUnauthorized();
        $this->getJson($url, [VisitorController::HEADER => ''])->assertUnauthorized();
        $this->postJson($url, ['body' => 'Hi'], [VisitorController::HEADER => ''])->assertUnauthorized();
        $this->getJson($url, [VisitorController::HEADER => 'not-the-token'])->assertNotFound();
        $this->postJson($url, ['body' => 'Hi'], [VisitorController::HEADER => 'not-the-token'])->assertNotFound();
        $this->deleteJson("/atrium/chat/{$conversation->uuid}", [], [VisitorController::HEADER => 'not-the-token'])->assertNotFound();
        $this->getJson('/atrium/chat/'.Conversation::query()->newModelInstance()->newUniqueId().'/messages', [VisitorController::HEADER => $token])->assertNotFound();
        $this->getJson('/atrium/chat/not-a-uuid/messages', [VisitorController::HEADER => $token])->assertNotFound();

        $this->assertNotNull($conversation->fresh());
    }

    public function test_a_conversation_of_another_site_is_not_found_here(): void
    {
        $other = Site::query()->create(['name' => 'Second', 'code' => 'second', 'domains' => ['second.example.com'], 'active' => true]);
        [$conversation, $token] = $this->conversation();
        $conversation->forceFill(['site_id' => $other->id])->save();
        Cache::flush();

        $this->getJson("/atrium/chat/{$conversation->uuid}/messages", [VisitorController::HEADER => $token])->assertNotFound();
        $this->getJson("http://second.example.com/atrium/chat/{$conversation->uuid}/messages", [VisitorController::HEADER => $token])->assertOk();
    }

    public function test_a_visitor_writes_more(): void
    {
        [$conversation, $token] = $this->conversation();

        $response = $this->postJson("/atrium/chat/{$conversation->uuid}/messages", ['body' => 'And to Nice?'], [VisitorController::HEADER => $token]);

        $response->assertCreated()
            ->assertJsonPath('message.body', 'And to Nice?')
            ->assertJsonPath('message.author', 'visitor')
            ->assertJsonPath('state.status', 'open');
        $this->assertSame((int) $response->json('message.id'), $conversation->fresh()?->last_message_id);
    }

    public function test_a_message_is_checked(): void
    {
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/messages";

        $this->postJson($url, ['body' => ''], [VisitorController::HEADER => $token])->assertJsonValidationErrors('body');
        $this->postJson($url, [], [VisitorController::HEADER => $token])->assertJsonValidationErrors('body');
        $this->postJson($url, ['body' => str_repeat('a', 4001)], [VisitorController::HEADER => $token])->assertJsonValidationErrors('body');
        $this->postJson($url, ['body' => str_repeat('a', 4000)], [VisitorController::HEADER => $token])->assertCreated();
    }

    public function test_a_blocked_conversation_takes_nothing(): void
    {
        [$conversation, $token] = $this->conversation();
        app(Chat::class)->block($conversation);

        $this->postJson("/atrium/chat/{$conversation->uuid}/messages", ['body' => 'Hi'], [VisitorController::HEADER => $token])
            ->assertForbidden()->assertJsonPath('message', 'You can no longer write in this chat.');
        $this->getJson("/atrium/chat/{$conversation->uuid}/messages", [VisitorController::HEADER => $token])
            ->assertJsonPath('state.blocked', true);
    }

    public function test_a_closed_conversation_takes_nothing(): void
    {
        [$conversation, $token] = $this->conversation();
        app(Chat::class)->close($conversation);

        $this->postJson("/atrium/chat/{$conversation->uuid}/messages", ['body' => 'Hi'], [VisitorController::HEADER => $token])
            ->assertStatus(409)->assertJsonPath('message', 'This conversation is closed.');
    }

    public function test_messages_are_limited_per_minute(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        config(['atrium-chat.limits.messages_per_minute' => 1]);
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/messages";

        $this->postJson($url, ['body' => ''], [VisitorController::HEADER => $token])->assertUnprocessable();
        $this->postJson($url, ['body' => 'One'], [VisitorController::HEADER => $token])->assertCreated();
        $this->postJson($url, ['body' => 'Two'], [VisitorController::HEADER => $token])->assertTooManyRequests();
        $this->assertSame(1, RateLimiter::attempts('atrium-chat:post:'.$conversation->uuid));
        $this->travel(59)->seconds();
        $this->postJson($url, ['body' => 'Still'], [VisitorController::HEADER => $token])->assertTooManyRequests();
        $this->travel(1)->seconds();
        $this->postJson($url, ['body' => 'Three'], [VisitorController::HEADER => $token])->assertCreated();
    }

    public function test_a_conversation_has_a_length(): void
    {
        config(['atrium-chat.limits.messages_per_conversation' => 2]);
        [$conversation, $token] = $this->conversation();
        $url = "/atrium/chat/{$conversation->uuid}/messages";

        $this->postJson($url, ['body' => 'Two'], [VisitorController::HEADER => $token])->assertCreated();
        $this->postJson($url, ['body' => 'Three'], [VisitorController::HEADER => $token])
            ->assertStatus(409)->assertJsonPath('message', 'This conversation is too long. Please start a new one.');
    }

    public function test_the_team_hears_of_a_message_nobody_is_answering(): void
    {
        [$conversation, $token] = $this->conversation();
        $heard = [];
        Hook::on(Chat::RECEIVED, static function (Conversation $conversation, Message $message) use (&$heard): void {
            $heard[] = $message->body;
        });
        $url = "/atrium/chat/{$conversation->uuid}/messages";

        // Waiting for a person, and an operator online: still heard.
        $operator = $this->admin();
        app(Chat::class)->seen($operator, $conversation->site_id);
        $this->postJson($url, ['body' => 'Waiting'], [VisitorController::HEADER => $token]);

        // Taken by an operator who is online: not heard.
        app(Chat::class)->take($conversation, $operator);
        $this->postJson($url, ['body' => 'Taken'], [VisitorController::HEADER => $token]);

        // Taken, and the operator has gone: heard.
        $this->travel(Chat::ONLINE_SECONDS + 16)->seconds();
        $this->postJson($url, ['body' => 'Gone'], [VisitorController::HEADER => $token]);

        $this->assertSame(['Waiting', 'Gone'], $heard);
    }

    public function test_forget_me_deletes_the_conversation_at_once(): void
    {
        [$conversation, $token] = $this->conversation();
        [$other] = $this->conversation();

        $this->deleteJson("/atrium/chat/{$conversation->uuid}", [], [VisitorController::HEADER => $token])->assertNoContent();

        $this->assertNull($conversation->fresh());
        $this->assertSame(0, Message::query()->where('chat_conversation_id', $conversation->id)->count());
        $this->assertNotNull($other->fresh());
        // The cache forgot it too: a poll does not get "nothing new".
        $this->getJson("/atrium/chat/{$conversation->uuid}/messages?after=999", [VisitorController::HEADER => $token])->assertNotFound();
    }

    public function test_opening_the_panel_says_who_is_online_and_brings_the_captcha(): void
    {
        $this->getJson('/atrium/chat/open')->assertExactJson(['online' => false, 'captcha' => null]);

        app(Chat::class)->seen($this->admin(), 1);
        config(['atrium.captcha.driver' => 'image']);
        $response = $this->getJson('/atrium/chat/open');

        $this->assertTrue($response->json('online'));
        $this->assertStringContainsString('name="captcha"', (string) $response->json('captcha'));
    }

    public function test_opening_a_site_without_the_chat_finds_nothing(): void
    {
        $this->enable(['enabled' => false]);

        $this->getJson('/atrium/chat/open')->assertNotFound();
    }

    public function test_the_endpoints_set_no_cookie(): void
    {
        $response = $this->postJson('/atrium/chat', ['body' => 'Hi']);

        $this->assertSame([], $response->headers->getCookies());
    }
}
