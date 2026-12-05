<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Facades\Setting;
use Atrium\Chat\Chat;
use Atrium\Notifications\Models\Identity;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;

/**
 * Answering the site chat from a messenger, as an administrator sees it:
 * "My messengers" gives the code to send to the bot and unlinks an
 * account, and the chat marks an answer written in Telegram.
 */
final class MessengersTest extends AdminTestCase
{
    public function test_an_administrator_takes_a_code_and_unlinks_an_account(): void
    {
        $admin = $this->admin();
        $identity = Identity::query()->create(['admin_user_id' => $admin->id, 'driver' => 'telegram', 'external_id' => '424242']);

        $this->browse(function (Browser $browser) use ($admin, $identity): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/notifications/messengers')
                ->waitFor('@msg-page');
            $this->assertInPanel($browser, 'admin.notifications.messengers');

            $browser->assertSeeIn("@msg-linked-{$identity->id}", 'Telegram')
                ->assertSeeIn("@msg-linked-{$identity->id}", 'User 424242')
                ->assertMissing('@msg-code')
                ->click('@msg-get-code')
                ->waitFor('@msg-code')
                ->assertSee('Send this line to the bot within 10 minutes:');
            $this->assertMatchesRegularExpression('/^\/link [A-Z0-9]{8}$/', trim($browser->text('@msg-code')));

            $browser->click("@msg-unlink-{$identity->id}")
                ->waitFor('@msg-none')
                ->assertMissing("@msg-linked-{$identity->id}");
        });

        $this->assertSame(0, Identity::query()->count());
    }

    public function test_the_chat_marks_an_answer_written_in_telegram(): void
    {
        Cache::flush();
        Setting::save('chat', ['enabled' => true, 'ask_contact' => 'never']);
        $admin = $this->admin();
        [$conversation] = app(Chat::class)->start(['body' => 'Do you ship to Lyon?']);
        $answer = app(Chat::class)->fromOperator($conversation, $admin, 'Yes, we do.', 'telegram');

        $this->browse(function (Browser $browser) use ($admin, $conversation, $answer): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/chat?filter=open')
                ->waitFor("@chat-item-{$conversation->uuid}")
                ->click("@chat-item-{$conversation->uuid}")
                ->waitForTextIn('@chat-messages', 'Yes, we do.')
                ->assertSeeIn("@chat-via-{$answer->id}", 'from Telegram');
        });
    }
}
