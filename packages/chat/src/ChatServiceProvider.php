<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat;

use Atrium\Admin\Extensions\Event;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Modules;
use Atrium\Chat\Admin\ChatController;
use Atrium\Chat\Admin\Menu;
use Atrium\Chat\Console\PruneCommand;
use Atrium\Chat\Http\InjectWidget;
use Atrium\Chat\Models\Conversation;
use Atrium\Chat\Models\Message;
use Atrium\Notifications\Reply;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * The migration, the settings and the permissions come from the manifest
 * in composer.json once `atrium:module:install alveby/atrium-chat` has run;
 * this wires the rest: the widget on the site's pages, its endpoints, the
 * operator's screen, the events and the nightly clean-up.
 */
final class ChatServiceProvider extends ServiceProvider
{
    public const MODULE = 'alveby/atrium-chat';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atrium-chat.php', 'atrium-chat');
        $this->app->singleton(Chat::class);
        $this->app->singleton(Realtime::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'atrium-chat');

        $this->publishes([
            __DIR__.'/../config/atrium-chat.php' => config_path('atrium-chat.php'),
        ], 'atrium-chat-config');

        // Required but not installed: no tables to talk into.
        if (! $this->app->make(Modules::class)->isInstalled(self::MODULE)) {
            return;
        }

        $this->app->make(HttpKernel::class)->appendMiddlewareToGroup('web', InjectWidget::class);
        // Once the response has gone: new lines are committed by then, and
        // no one waits for the WebSocket server.
        $this->app->terminating(fn () => $this->app->make(Realtime::class)->flush());

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        Route::prefix((string) config('atrium.prefix', 'admin'))
            ->middleware([...config('atrium.middleware', ['web']), 'atrium.inertia', 'admin.auth', 'admin.can'])
            ->group(__DIR__.'/../routes/admin.php');

        Hook::filter('atrium.admin.menu', static function (array $items, ?AdminUser $user = null): array {
            return $user !== null && ! $user->hasAdminPermission(ChatController::VIEW) ? $items : Menu::add($items);
        });

        $this->registerEvents();
        $this->registerReplies();
        $this->registerConsole();
    }

    /**
     * With the notifications module, a reply in Telegram or Slack to the
     * bot's message about a conversation comes back into it.
     */
    private function registerReplies(): void
    {
        Hook::filter('atrium.notifications.reference', static function (mixed $reference, Occurrence $occurrence): mixed {
            return $occurrence->subject instanceof Conversation ? MessengerReply::reference($occurrence->subject) : $reference;
        });

        Hook::on('atrium.notifications.replied', function (object $reply): void {
            if ($reply instanceof Reply) {
                $this->app->make(MessengerReply::class)->take($reply);
            }
        });
    }

    /**
     * With the notifications module, a rule such as «a conversation
     * started → the support chat in Telegram» is the whole setup of alerts.
     */
    private function registerEvents(): void
    {
        Hook::register('atrium.events', 'chat.conversation.started', Event::make(Chat::STARTED)
            ->label('atrium-chat::chat.events.started')
            ->subject(Conversation::class)
            ->payload(static fn (Conversation $conversation, Message $message): array => [
                'id' => $conversation->uuid,
                'site' => $conversation->site_id,
                'page' => $conversation->page_url,
                'locale' => $conversation->locale,
                'name' => $conversation->visitorLabel(),
                'contact' => $conversation->visitor_contact,
                'message' => $message->body,
            ]));

        Hook::register('atrium.events', 'chat.message.received', Event::make(Chat::RECEIVED)
            ->label('atrium-chat::chat.events.received')
            ->subject(Conversation::class)
            ->payload(static fn (Conversation $conversation, Message $message): array => [
                'id' => $conversation->uuid,
                'name' => $conversation->visitorLabel(),
                'contact' => $conversation->visitor_contact,
                'message' => $message->body,
            ]));

        Hook::register('atrium.events', 'chat.conversation.closed', Event::make(Chat::CLOSED)
            ->label('atrium-chat::chat.events.closed')
            ->subject(Conversation::class)
            ->payload(static fn (Conversation $conversation, int $messages): array => [
                'id' => $conversation->uuid,
                'messages' => $messages,
            ]));
    }

    private function registerConsole(): void
    {
        $this->commands([PruneCommand::class]);

        if (! config('atrium-chat.schedule', true)) {
            return;
        }

        $this->callAfterResolving(Schedule::class, static function (Schedule $schedule): void {
            $schedule->command('atrium:chat:prune')->dailyAt('03:41')->withoutOverlapping(60);
        });
    }
}
