<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Chat\Chat;
use Atrium\Chat\ChatServiceProvider;
use Atrium\Chat\Http\InjectWidget;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Orchestra\Testbench\Attributes\DefineEnvironment;

/**
 * What an installed module wires: the widget, the routes, the menu entry,
 * the events of the catalogue and the nightly clean-up.
 */
final class ProviderTest extends TestCase
{
    /** @var list<Occurrence> */
    private array $heard = [];

    protected function scheduleOff($app): void
    {
        $app['config']->set('atrium-chat.schedule', false);
    }

    protected function moreMiddleware($app): void
    {
        $app['config']->set('atrium.middleware', ['web', 'throttle:120,1']);
    }

    protected function noMiddlewareSet($app): void
    {
        $atrium = $app['config']->get('atrium');
        unset($atrium['middleware']);
        $app['config']->set('atrium', $atrium);
    }

    /**
     * @return list<string>
     */
    private function scheduled(): array
    {
        $events = array_filter(app(Schedule::class)->events(), static fn ($event): bool => str_contains((string) $event->command, 'atrium:chat'));

        return array_values(array_map(static fn ($event): string => preg_replace('/^.*artisan.? /', '', (string) $event->command).' '.$event->expression.' lock '.($event->withoutOverlapping ? $event->expiresAt : 'none'), $events));
    }

    public function test_an_installed_module_is_wired(): void
    {
        $this->assertContains(InjectWidget::class, app('router')->getMiddlewareGroups()['web']);
        foreach (['atrium-chat.script', 'atrium-chat.open', 'atrium-chat.start', 'atrium-chat.messages', 'atrium-chat.post', 'atrium-chat.forget', 'admin.chat.index', 'admin.chat.feed', 'admin.chat.reply', 'admin.chat.take', 'admin.chat.close', 'admin.chat.block'] as $name) {
            $this->assertTrue(Route::has($name), $name);
        }
        $this->assertArrayHasKey('atrium:chat:prune', Artisan::all());
        $this->assertSame(['atrium:chat:prune 41 3 * * * lock 60'], $this->scheduled());
        $published = ServiceProvider::pathsToPublish(ChatServiceProvider::class, 'atrium-chat-config');
        $this->assertSame([config_path('atrium-chat.php')], array_values($published));
        $this->assertSame(realpath(__DIR__.'/../config/atrium-chat.php'), realpath((string) array_key_first($published)));
        $this->assertSame(app(Chat::class), app(Chat::class));
        $this->assertSame(10, config('atrium-chat.limits.conversations_per_hour'));
    }

    public function test_the_admin_routes_need_a_signed_in_admin(): void
    {
        $middleware = Route::getRoutes()->getByName('admin.chat.feed')?->gatherMiddleware() ?? [];

        $this->assertContains('web', $middleware);
        $this->assertContains('admin.auth', $middleware);
        $this->assertContains('atrium.inertia', $middleware);
        $this->assertSame('admin/chat/feed', Route::getRoutes()->getByName('admin.chat.feed')?->uri());
        $this->assertNotContains('web', Route::getRoutes()->getByName('atrium-chat.start')?->gatherMiddleware() ?? []);
    }

    #[DefineEnvironment('moreMiddleware')]
    public function test_the_panel_routes_take_the_panels_middleware(): void
    {
        $middleware = Route::getRoutes()->getByName('admin.chat.feed')?->gatherMiddleware() ?? [];

        $this->assertContains('web', $middleware);
        $this->assertContains('throttle:120,1', $middleware);
    }

    #[DefineEnvironment('noMiddlewareSet')]
    public function test_without_the_panels_middleware_set_it_is_the_web_group(): void
    {
        $this->assertContains('web', Route::getRoutes()->getByName('admin.chat.feed')?->gatherMiddleware() ?? []);
    }

    #[DefineEnvironment('scheduleOff')]
    public function test_the_clean_up_can_be_left_to_cron(): void
    {
        $this->assertSame([], $this->scheduled());
        $this->assertArrayHasKey('atrium:chat:prune', Artisan::all());
    }

    public function test_the_menu_shows_the_chat_to_who_may_read_it(): void
    {
        $entry = ['label' => 'atrium-chat::chat.menu', 'route' => 'admin.chat.index', 'icon' => 'chat'];

        $this->assertContains($entry, Hook::apply('atrium.admin.menu', [], $this->operator(['chat.view'])));
        $this->assertContains($entry, Hook::apply('atrium.admin.menu', [], $this->admin()));
        $this->assertContains($entry, Hook::apply('atrium.admin.menu', []));
        $this->assertNotContains($entry, Hook::apply('atrium.admin.menu', [], $this->operator(['chat.update'])));
    }

    public function test_the_events_reach_the_catalogue(): void
    {
        Hook::on('atrium.event.occurred', function (Occurrence $occurrence): void {
            $this->heard[] = $occurrence;
        });
        $events = app(Events::class)->all();

        $this->assertSame('A visitor started a chat', $events['chat.conversation.started']->labelText());
        $this->assertSame('A visitor wrote in the chat and nobody is answering', $events['chat.message.received']->labelText());
        $this->assertSame('A chat conversation was closed', $events['chat.conversation.closed']->labelText());

        $this->enable();
        [$conversation] = $this->conversation(['name' => 'Marie', 'contact' => 'marie@example.com', 'locale' => 'fr', 'page' => 'https://shop.example.com/cups?utm=x']);
        $chat = app(Chat::class);
        $chat->fromVisitor($conversation, 'Anyone?');
        $chat->close($conversation);

        $this->assertSame(['chat.conversation.started', 'chat.message.received', 'chat.conversation.closed'], array_map(static fn (Occurrence $o): string => $o->event, $this->heard));
        $this->assertSame([
            'id' => $conversation->uuid,
            'site' => $conversation->site_id,
            'page' => 'https://shop.example.com/cups',
            'locale' => 'fr',
            'name' => 'Marie',
            'contact' => 'marie@example.com',
            'message' => 'Hello, do you ship to Lyon?',
        ], $this->heard[0]->data);
        $this->assertSame(['id' => $conversation->uuid, 'name' => 'Marie', 'contact' => 'marie@example.com', 'message' => 'Anyone?'], $this->heard[1]->data);
        $this->assertSame(['id' => $conversation->uuid, 'messages' => 3], $this->heard[2]->data);
        $this->assertSame($conversation->id, $this->heard[0]->subject?->getKey());
    }
}
