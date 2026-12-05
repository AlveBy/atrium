<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Models\Site;
use Atrium\Chat\Chat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The service under the endpoints: what it keeps of a visitor, and what
 * it remembers in the cache and for how long.
 */
final class ChatTest extends TestCase
{
    public function test_the_details_are_trimmed_and_cut_by_letters(): void
    {
        [$conversation] = $this->conversation([
            'name' => '  '.str_repeat('é', 150).'  ',
            'contact' => str_repeat('ж', 200),
            'locale' => ' pt_BR-x-very-long ',
        ]);

        $this->assertSame(str_repeat('é', 100), $conversation->visitor_name);
        $this->assertSame(str_repeat('ж', 191), $conversation->visitor_contact);
        $this->assertSame('pt_BR-x-very', $conversation->locale);

        [$short] = $this->conversation(['name' => ' Marie ', 'contact' => ' +33 6 12 34 56 78 ', 'locale' => ' fr ']);

        $this->assertSame(['Marie', '+33 6 12 34 56 78', 'fr'], [$short->visitor_name, $short->visitor_contact, $short->locale]);
    }

    public function test_the_token_is_kept_as_its_sha256(): void
    {
        [$conversation, $token] = $this->conversation();

        $this->assertSame(hash('sha256', $token), Chat::hash($token));
        $this->assertSame(Chat::hash($token), $conversation->token_hash);
        $this->assertSame(40, strlen($token));
    }

    public function test_the_last_message_of_a_conversation_is_remembered_for_a_day(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        $chat = app(Chat::class);
        [$conversation, $token] = $this->conversation();

        $this->assertSame(['hash' => $conversation->token_hash, 'last' => $conversation->last_message_id], Cache::get('atrium-chat:'.$conversation->uuid));
        $this->assertTrue($chat->nothingNew($conversation->uuid, $token, (int) $conversation->last_message_id));
        $this->assertNull($chat->nothingNew($conversation->uuid, 'another-token', (int) $conversation->last_message_id));
        $this->assertNull($chat->nothingNew('0b0d6e9a-0000-4000-8000-000000000000', $token, 0));

        $this->travel(1)->day();
        $this->assertNull($chat->nothingNew($conversation->uuid, $token, (int) $conversation->last_message_id));
    }

    public function test_who_is_online_is_counted_once_in_fifteen_seconds(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        $chat = app(Chat::class);
        $site = (int) Site::query()->value('id');
        $chat->seen($this->admin(), $site);

        $this->assertTrue($chat->online($site));
        $this->assertTrue(Cache::get('atrium-chat:online:'.$site));

        DB::table('chat_presence')->delete();
        $this->travel(14)->seconds();
        $this->assertTrue($chat->online($site));
        $this->travel(1)->seconds();
        $this->assertFalse($chat->online($site));
    }

    public function test_an_operator_coming_back_is_online_at_once(): void
    {
        $chat = app(Chat::class);
        $site = (int) Site::query()->value('id');

        $this->assertFalse($chat->online($site));

        $chat->seen($this->admin(), $site);
        $this->assertTrue($chat->online($site));
    }

    public function test_an_operator_away_two_minutes_is_offline(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));
        $chat = app(Chat::class);
        $site = (int) Site::query()->value('id');
        $chat->seen($this->admin(), $site);

        $this->travel(Chat::ONLINE_SECONDS)->seconds();
        Cache::forget('atrium-chat:online:'.$site);
        $this->assertTrue($chat->online($site));

        $this->travel(1)->seconds();
        Cache::forget('atrium-chat:online:'.$site);
        $this->assertFalse($chat->online($site));
    }

    public function test_a_label_names_the_visitor_or_numbers_them(): void
    {
        [$named] = $this->conversation(['name' => 'Marie']);
        [$anonymous] = $this->conversation();

        $this->assertSame('Marie', $named->visitorLabel());
        $this->assertSame('Visitor #'.$anonymous->id, $anonymous->visitorLabel());
    }
}
