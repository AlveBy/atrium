<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Chat\Http\VisitorController;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Atrium\Chat\Tests\Fixtures\AnsweringDriver;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Reply;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/**
 * With alveby/atrium-notifications: the bot's message about a conversation
 * carries it, and an operator's reply to that message in Telegram or Slack
 * goes to the visitor.
 */
final class MessengerReplyTest extends TestCase
{
    private AnsweringDriver $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->driver = new AnsweringDriver;
        Hook::register(Drivers::REGISTRY, 'answering', $this->driver);
    }

    public function test_the_bots_message_about_a_conversation_refers_to_it(): void
    {
        [$conversation] = $this->conversation();

        $this->assertSame('chat:'.$conversation->uuid, Hook::apply('atrium.notifications.reference', null, $this->occurrence($conversation)));
        $this->assertNull(Hook::apply('atrium.notifications.reference', null, $this->occurrence(null)));
        $this->assertSame('pages:1', Hook::apply('atrium.notifications.reference', 'pages:1', $this->occurrence($this->admin())));
    }

    public function test_an_operators_reply_goes_to_the_visitor(): void
    {
        [$conversation] = $this->conversation();
        $admin = $this->operator(['chat.view', 'chat.update']);

        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, 'Yes, we do.', $admin));

        $conversation->refresh();
        $this->assertSame($admin->id, $conversation->assigned_to, 'taken by the one who answered');
        $last = $conversation->messages()->latest('id')->firstOrFail();
        $this->assertSame([Message::OPERATOR, 'Yes, we do.', $admin->id, 'answering'], [$last->author, $last->body, $last->admin_user_id, $last->source]);
        $this->assertSame([], $this->driver->answers);
    }

    public function test_the_operator_sees_where_a_reply_came_from_and_the_visitor_does_not(): void
    {
        [$conversation, $token] = $this->conversation();
        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, 'Yes, we do.', $this->admin()));

        $panel = $this->actingAs($this->admin(), 'admin')->getJson('/admin/chat/feed?conversation='.$conversation->uuid)->json('messages');
        $this->assertSame('answering', end($panel)['source'] ?? null);

        $visitor = $this->getJson('/atrium/chat/'.$conversation->uuid.'/messages', [VisitorController::HEADER => $token])->assertOk()->json('messages');
        $this->assertSame('Yes, we do.', end($visitor)['body'] ?? null);
        $this->assertArrayNotHasKey('source', end($visitor));
    }

    public function test_a_long_reply_is_cut_to_what_the_chat_takes(): void
    {
        [$conversation] = $this->conversation();

        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, str_repeat('é', 4001), $this->admin()));

        $this->assertSame(str_repeat('é', 4000), $conversation->messages()->latest('id')->value('body'));
    }

    public function test_a_reply_about_something_else_is_not_the_chats(): void
    {
        [$conversation] = $this->conversation();
        $count = $conversation->messages()->count();

        Hook::fire(Reply::EVENT, $this->reply('shop:'.$conversation->uuid, 'Hi', $this->admin()));
        Hook::fire(Reply::EVENT, $this->reply('x chat:'.$conversation->uuid, 'Hi', $this->admin()));
        Hook::fire(Reply::EVENT, $this->reply('chat:a9d1c2e0-0000-4000-8000-000000000001', 'Hi', $this->admin()));
        Hook::fire(Reply::EVENT, new \stdClass);

        $this->assertSame($count, $conversation->messages()->count());
        $this->assertSame([], $this->driver->answers);
    }

    public function test_a_conversation_of_another_site_is_not_found(): void
    {
        [$conversation] = $this->conversation();
        $count = $conversation->messages()->count();
        app(Sites::class)->setCurrent(Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]));

        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, 'Hi', $this->admin()));

        $this->assertSame($count, Message::query()->withoutGlobalScopes()->where('chat_conversation_id', $conversation->id)->count());
        $this->assertSame([], $this->driver->answers);
    }

    public function test_who_may_not_answer_the_chat_is_told_so(): void
    {
        [$conversation] = $this->conversation();
        $count = $conversation->messages()->count();

        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, 'Hi', $this->operator(['chat.view'])));

        $this->assertSame($count, $conversation->messages()->count());
        $this->assertSame([['C1:5', __('atrium-chat::chat.replies.forbidden')]], $this->driver->answers);
    }

    public function test_a_closed_conversation_takes_no_reply(): void
    {
        [$conversation] = $this->conversation();
        $conversation->forceFill(['status' => Conversation::CLOSED])->save();
        $count = $conversation->messages()->count();

        Hook::fire(Reply::EVENT, $this->reply('chat:'.$conversation->uuid, 'Hi', $this->admin()));

        $this->assertSame($count, $conversation->messages()->count());
        $this->assertSame([['C1:5', __('atrium-chat::chat.replies.closed')]], $this->driver->answers);
    }

    private function reply(string $reference, string $text, AdminUser $admin): Reply
    {
        $channel = new Channel;
        $channel->forceFill(['driver' => 'answering']);

        return new Reply($channel, 'C1:5', $reference, $text, $admin);
    }

    private function occurrence(?Model $subject): Occurrence
    {
        return new Occurrence('0b6f5c1e-1111-4a5e-9f00-000000000001', 'chat.conversation.started', $subject, 'chat', [], null, CarbonImmutable::now());
    }
}
