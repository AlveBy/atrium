<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Facades\Setting;
use Atrium\Chat\Models\Conversation;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;

/**
 * The site chat end to end: a visitor writes from the widget on a page of
 * the site, the operator answers from the panel, the visitor reads the
 * answer, and the operator closes the conversation.
 */
final class ChatTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // The served app counts conversations per address in this store.
        Cache::flush();
        Setting::save('chat', ['enabled' => true, 'ask_contact' => 'never', 'greeting' => 'Hello from the shop!']);
    }

    public function test_a_visitor_and_an_operator_talk(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $operator, Browser $visitor) use ($admin): void {
            $operator->loginAs($admin, 'admin')
                ->visit('/admin/chat')
                ->waitFor('@chat-empty');
            $this->assertInPanel($operator, 'admin.chat.index');

            $visitor->visit('/')
                ->waitFor('#atrium-chat .ac-button')
                ->click('#atrium-chat .ac-button')
                ->waitFor('#atrium-chat-body')
                ->assertSeeIn('#atrium-chat [data-log]', 'Hello from the shop!')
                ->type('#atrium-chat-body', 'Do you ship to Lyon?')
                ->click('#atrium-chat .ac-send')
                ->waitForTextIn('#atrium-chat .ac-visitor', 'Do you ship to Lyon?');

            $conversation = Conversation::query()->withoutGlobalScopes()->sole();

            $operator->waitFor("@chat-item-{$conversation->uuid}", 15)
                ->assertSeeIn("@chat-item-{$conversation->uuid}", 'new')
                ->click("@chat-item-{$conversation->uuid}")
                ->waitForTextIn('@chat-messages', 'Do you ship to Lyon?')
                ->type('@chat-reply', 'Yes, we do.')
                ->click('@chat-send')
                ->waitForTextIn('@chat-messages', 'Yes, we do.')
                ->assertSeeIn('@chat-messages', 'Ada Admin joined the conversation.');

            $visitor->waitForTextIn('#atrium-chat .ac-operator:last-child', 'Yes, we do.', 15)
                ->assertSeeIn('#atrium-chat [data-log]', 'Ada Admin joined the conversation.');

            $operator->waitFor('@chat-seen', 15)
                ->click('@chat-close')
                ->acceptDialog()
                ->waitForTextIn('@chat-state', 'Closed');

            $visitor->waitForTextIn('#atrium-chat [data-state]', 'closed', 15);
        });

        $conversation = Conversation::query()->withoutGlobalScopes()->sole();
        $this->assertSame('closed', $conversation->status);
        $this->assertSame($admin->id, $conversation->assigned_to);
        $this->assertSame(['visitor', 'system', 'operator', 'system'], $conversation->messages()->orderBy('id')->pluck('author')->all());
    }
}
