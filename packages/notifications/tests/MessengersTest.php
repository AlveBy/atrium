<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Notifications\Models\Identity;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * "My messengers": an administrator takes a code and sees and unlinks
 * their own Telegram and Slack accounts, nobody else's.
 */
final class MessengersTest extends TestCase
{
    private const ENTRY = ['label' => 'atrium-notifications::notifications.messengers.title', 'route' => 'admin.notifications.messengers', 'icon' => 'chat'];

    public function test_the_page_lists_the_administrators_own_accounts(): void
    {
        $admin = $this->admin();
        $mine = Identity::query()->create(['admin_user_id' => $admin->id, 'driver' => 'telegram', 'external_id' => '42']);
        $gone = Identity::query()->create(['admin_user_id' => $admin->id, 'driver' => 'icq', 'external_id' => '7']);
        Identity::query()->create(['admin_user_id' => $this->admin()->id, 'driver' => 'slack', 'external_id' => 'U1']);

        $this->actingAs($admin, 'admin')->get('/admin/notifications/messengers')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Notifications/Messengers')
                ->where('t.title', __('atrium-notifications::notifications.messengers.title'))
                ->where('code', null)
                ->where('minutes', 10)
                ->where('linked', [
                    ['id' => $mine->id, 'driver' => 'telegram', 'label' => 'Telegram', 'who' => '42', 'unlink_url' => 'http://localhost/admin/notifications/messengers/'.$mine->id],
                    ['id' => $gone->id, 'driver' => 'icq', 'label' => 'icq', 'who' => '7', 'unlink_url' => 'http://localhost/admin/notifications/messengers/'.$gone->id],
                ]));
    }

    public function test_a_code_is_shown_once_after_it_is_asked_for(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->post('/admin/notifications/messengers/code')
            ->assertRedirect('/admin/notifications/messengers')
            ->assertSessionHas('atrium-notifications.code', fn (mixed $code): bool => is_string($code) && preg_match('/^[A-Z0-9]{8}$/', $code) === 1);

        $code = session('atrium-notifications.code');
        $this->get('/admin/notifications/messengers')->assertInertia(fn (Assert $page) => $page->where('code', $code));
        $this->get('/admin/notifications/messengers')->assertInertia(fn (Assert $page) => $page->where('code', null));
    }

    public function test_an_administrator_unlinks_their_own_account_only(): void
    {
        $admin = $this->admin();
        $mine = Identity::query()->create(['admin_user_id' => $admin->id, 'driver' => 'telegram', 'external_id' => '42']);
        $theirs = Identity::query()->create(['admin_user_id' => $this->admin()->id, 'driver' => 'telegram', 'external_id' => '43']);

        $this->actingAs($admin, 'admin')->delete('/admin/notifications/messengers/'.$theirs->id)->assertNotFound();
        $this->actingAs($admin, 'admin')->delete('/admin/notifications/messengers/'.$mine->id)->assertRedirect('/admin/notifications/messengers');

        $this->assertSame([$theirs->id], Identity::query()->pluck('id')->all());
    }

    public function test_only_who_may_reply_links_messengers(): void
    {
        $reader = $this->reader(['notification_channels.view']);
        $replier = $this->reader(['notifications.reply']);
        $theirs = Identity::query()->create(['admin_user_id' => $reader->id, 'driver' => 'telegram', 'external_id' => '42']);

        $this->actingAs($reader, 'admin')->get('/admin/notifications/messengers')->assertForbidden();
        $this->actingAs($reader, 'admin')->post('/admin/notifications/messengers/code')->assertForbidden();
        $this->actingAs($reader, 'admin')->delete('/admin/notifications/messengers/'.$theirs->id)->assertForbidden();
        $this->actingAs($replier, 'admin')->get('/admin/notifications/messengers')->assertOk();
        $this->assertSame(1, Identity::query()->count());
    }

    public function test_a_guest_is_sent_to_sign_in(): void
    {
        $this->get('/admin/notifications/messengers')->assertRedirect();
        $this->post('/admin/notifications/messengers/code')->assertRedirect();
        $this->assertNull(session('atrium-notifications.code'));
    }

    public function test_the_menu_shows_the_page_to_who_may_reply(): void
    {
        $has = fn (mixed $menu): bool => str_contains((string) json_encode($menu), 'admin.notifications.messengers');

        $this->actingAs($this->admin(), 'admin')->get('/admin/notifications/messengers')
            ->assertInertia(fn (Assert $page) => $page->where('menu', $has));
        $this->actingAs($this->reader(['notifications.reply', 'notification_channels.view']), 'admin')->get('/admin/notification_channels')
            ->assertInertia(fn (Assert $page) => $page->where('menu', $has));
        $this->actingAs($this->reader(['notification_channels.view']), 'admin')->get('/admin/notification_channels')
            ->assertInertia(fn (Assert $page) => $page->where('menu', fn (mixed $menu): bool => ! $has($menu)));
    }

    public function test_the_entry_goes_at_the_end_of_the_modules_group_or_else_of_the_menu(): void
    {
        $other = ['label' => 'Pages', 'route' => 'admin.pages.index'];

        $this->assertSame(
            [$other, ['key' => 'notifications', 'children' => [['route' => 'admin.notification_channels.index'], self::ENTRY]], $other],
            Hook::apply('atrium.admin.menu', [$other, ['key' => 'notifications', 'children' => [['route' => 'admin.notification_channels.index']]], $other], null),
        );
        $this->assertSame([['key' => 'notifications', 'children' => [self::ENTRY]]], Hook::apply('atrium.admin.menu', [['key' => 'notifications']], null));
        $this->assertSame([$other, ['key' => 'pages'], self::ENTRY], Hook::apply('atrium.admin.menu', [$other, ['key' => 'pages']], null));
    }
}
