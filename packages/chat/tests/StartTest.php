<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Chat\Chat;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The widget's first message: it makes the conversation and gives the
 * browser its token, behind the limits and checks of a public form.
 */
final class StartTest extends TestCase
{
    public function test_the_first_message_makes_a_conversation_and_a_token(): void
    {
        $this->enable(['ask_contact' => 'never']);
        $fired = [];
        Hook::on(Chat::STARTED, static function (Conversation $conversation, Message $message) use (&$fired): void {
            $fired[] = [$conversation->uuid, $message->body];
        });

        $response = $this->postJson('/atrium/chat', [
            'body' => 'Do you ship to Lyon?',
            'name' => '  Ann  ',
            'contact' => 'ann@example.com',
            'locale' => 'fr',
            'page' => 'https://shop.example.com/catalog/mugs?utm_source=mail#top',
        ]);

        $response->assertCreated()
            ->assertJsonPath('messages.0.author', 'visitor')
            ->assertJsonPath('messages.0.body', 'Do you ship to Lyon?')
            ->assertJsonPath('messages.0.name', null)
            ->assertJsonPath('state', ['status' => 'open', 'handler' => 'waiting', 'blocked' => false, 'online' => false]);

        $token = (string) $response->json('token');
        $this->assertSame(40, strlen($token));
        $conversation = Conversation::query()->sole();
        $this->assertSame($response->json('conversation'), $conversation->uuid);
        // Only the hash is kept.
        $this->assertSame(hash('sha256', $token), $conversation->token_hash);
        $this->assertSame('Ann', $conversation->visitor_name);
        $this->assertSame('ann@example.com', $conversation->visitor_contact);
        $this->assertSame('fr', $conversation->locale);
        $this->assertSame('https://shop.example.com/catalog/mugs', $conversation->page_url);
        $this->assertSame(Conversation::OPEN, $conversation->status);
        $this->assertSame(Conversation::WAITING, $conversation->handler);
        $this->assertSame($conversation->messages()->sole()->id, $conversation->last_message_id);
        $this->assertNotNull($conversation->last_message_at);
        $this->assertSame([[$conversation->uuid, 'Do you ship to Lyon?']], $fired);
        $this->assertSame('widget', Message::query()->sole()->source);
        $this->assertArrayNotHasKey('token_hash', $conversation->toArray());
    }

    public function test_empty_and_long_details_are_cleaned(): void
    {
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => 'Hi', 'name' => '   ', 'contact' => '', 'locale' => '', 'page' => ''])->assertCreated();

        $conversation = Conversation::query()->sole();
        $this->assertNull($conversation->visitor_name);
        $this->assertNull($conversation->visitor_contact);
        $this->assertNull($conversation->locale);
        $this->assertNull($conversation->page_url);
    }

    public function test_a_long_page_address_is_cut_to_its_column(): void
    {
        [$conversation] = $this->conversation(['page' => 'https://example.com/'.str_repeat('a', 600), 'name' => str_repeat('b', 120)]);

        $this->assertSame(500, strlen((string) $conversation->page_url));
        $this->assertSame(100, mb_strlen((string) $conversation->visitor_name));
    }

    /**
     * @return array<string,array{0:string,1:string|null}>
     */
    public static function pages(): array
    {
        return [
            'https' => ['https://example.com/a', 'https://example.com/a'],
            'http, upper case' => ['HTTP://example.com/a', 'HTTP://example.com/a'],
            'a fragment only' => ['https://example.com/a#b', 'https://example.com/a'],
            'a query only' => ['https://example.com/a?b=c', 'https://example.com/a'],
            'script' => ['javascript:alert(1)', null],
            'relative' => ['/catalog', null],
            'scheme later in the text' => ['see https://example.com', null],
        ];
    }

    #[DataProvider('pages')]
    public function test_only_a_web_address_is_kept_as_the_page(string $page, ?string $kept): void
    {
        [$conversation] = $this->conversation(['page' => $page]);

        $this->assertSame($kept, $conversation->page_url);
    }

    public function test_a_site_without_the_chat_takes_no_conversation(): void
    {
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertNotFound();
        $this->enable(['enabled' => false]);
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertNotFound();

        $this->assertSame(0, Conversation::query()->count());
    }

    /**
     * @return array<string,array{0:array<string,mixed>,1:string|null}>
     */
    public static function inputs(): array
    {
        return [
            'no text' => [['body' => ''], 'body'],
            'the longest text' => [['body' => str_repeat('a', 4000)], null],
            'too long a text' => [['body' => str_repeat('a', 4001)], 'body'],
            'the longest name' => [['name' => str_repeat('a', 100)], null],
            'too long a name' => [['name' => str_repeat('a', 101)], 'name'],
            'an e-mail' => [['contact' => 'ann@example.com'], null],
            'a phone' => [['contact' => '+33 (6) 12-34-56-78'], null],
            'a short phone' => [['contact' => '12345'], 'contact'],
            'words' => [['contact' => 'call me'], 'contact'],
            'an e-mail without a domain' => [['contact' => 'ann@example'], 'contact'],
            'too long an address' => [['contact' => str_repeat('a', 180).'@example.com'], 'contact'],
            'too long a language' => [['locale' => str_repeat('a', 13)], 'locale'],
            'too long a page' => [['page' => 'https://example.com/'.str_repeat('a', 2000)], 'page'],
            'the honeypot' => [['website' => 'https://spam.example'], 'website'],
        ];
    }

    /**
     * @param  array<string,mixed>  $input
     */
    #[DataProvider('inputs')]
    public function test_each_field_takes_what_is_right_and_refuses_the_rest(array $input, ?string $error): void
    {
        $this->enable(['ask_contact' => 'never']);

        $response = $this->postJson('/atrium/chat', ['body' => 'Hi', ...$input]);

        if ($error === null) {
            $response->assertCreated();
        } else {
            $response->assertUnprocessable()->assertJsonValidationErrors($error);
            $this->assertSame(0, Conversation::query()->count());
        }
    }

    public function test_the_contact_is_asked_always_when_offline_or_never(): void
    {
        $this->enable(['ask_contact' => 'always']);
        $this->operatorOnline();
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertJsonValidationErrors('contact');

        $this->enable(['ask_contact' => 'never']);
        $this->travel(10)->minutes();
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertCreated();
    }

    public function test_by_default_the_contact_is_asked_only_while_nobody_is_online(): void
    {
        $this->enable();
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertJsonValidationErrors('contact');

        $this->operatorOnline();
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertCreated();
    }

    public function test_the_sites_captcha_guards_the_first_message(): void
    {
        config(['atrium.captcha.driver' => 'image']);
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertJsonValidationErrors('captcha');
        $this->assertSame(0, Conversation::query()->count());
    }

    public function test_one_address_starts_one_conversation_a_minute(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertCreated();
        $this->assertSame(1, RateLimiter::attempts('atrium-chat:start:m:127.0.0.1'));
        $this->assertSame(1, RateLimiter::attempts('atrium-chat:start:h:127.0.0.1'));
        $this->postJson('/atrium/chat', ['body' => 'Hi again'])->assertTooManyRequests()
            ->assertJsonPath('message', 'Too many messages. Please wait a minute.');
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->postJson('/atrium/chat', ['body' => 'Hi'])->assertCreated();

        $this->travel(59)->seconds();
        $this->postJson('/atrium/chat', ['body' => 'Hi still'])->assertTooManyRequests();
        $this->travel(1)->seconds();
        $this->postJson('/atrium/chat', ['body' => 'Hi later'])->assertCreated();
    }

    public function test_and_ten_an_hour(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        config(['atrium-chat.limits.conversations_per_minute' => 100, 'atrium-chat.limits.conversations_per_hour' => 2]);
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => 'One'])->assertCreated();
        $this->postJson('/atrium/chat', ['body' => 'Two'])->assertCreated();
        $this->postJson('/atrium/chat', ['body' => 'Three'])->assertTooManyRequests();

        $this->travel(3599)->seconds();
        $this->postJson('/atrium/chat', ['body' => 'Still'])->assertTooManyRequests();
        $this->travel(1)->seconds();
        $this->postJson('/atrium/chat', ['body' => 'Later'])->assertCreated();
    }

    public function test_a_refused_message_does_not_count_against_the_limit(): void
    {
        $this->enable(['ask_contact' => 'never']);

        $this->postJson('/atrium/chat', ['body' => ''])->assertUnprocessable();
        $this->postJson('/atrium/chat', [])->assertJsonValidationErrors('body');
        $this->postJson('/atrium/chat', ['body' => 'Hi'])->assertCreated();
    }

    private function operatorOnline(): void
    {
        app(Chat::class)->seen(AdminUser::query()->find($this->admin()->id), 1);
    }
}
