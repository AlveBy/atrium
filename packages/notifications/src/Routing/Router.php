<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Routing;

use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Scopes\SiteScope;
use Atrium\Notifications\Jobs\SendNotification;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Hears `atrium.event.occurred` and hands the message to every channel of
 * the rules that wait for the event: those of the event's site, or of every
 * site when the event belongs to none (an address that went down is about
 * the whole installation). A channel in two rules hears once.
 */
final class Router
{
    public function __construct(private readonly Messages $messages) {}

    public function route(Occurrence $occurrence): void
    {
        // A channel that cannot send would tell about itself again and again.
        if ($occurrence->event === 'integrations.exchange.failed' && ($occurrence->data['integration'] ?? null) === SendNotification::INTEGRATION) {
            return;
        }

        $rules = Rule::query()->withoutGlobalScope(SiteScope::class)
            ->where('active', true)
            ->when($occurrence->site() !== null, static fn (Builder $query) => $query->where('site_id', $occurrence->site()))
            ->with(['author', 'channels' => static fn ($query) => $query->withoutGlobalScope(SiteScope::class)->where('active', true)])
            ->orderBy('id')
            ->get();

        $heard = [];

        foreach ($rules as $rule) {
            if (! in_array($occurrence->event, (array) $rule->events, true) || ! $rule->allows($occurrence)) {
                continue;
            }

            $message = $this->messages->for($occurrence, $rule->template);

            foreach ($rule->channels as $channel) {
                if (in_array($channel->id, $heard, true)) {
                    continue;
                }

                $heard[] = $channel->id;
                $this->send(new SendNotification($channel->id, $channel->driver, $message->toArray(), $occurrence->event.' '.$occurrence->id));
            }
        }
    }

    /**
     * To the queue when one is set; otherwise right after the page has been
     * answered (or at once in the console), where a failure is logged and
     * stops nothing else.
     */
    private function send(SendNotification $job): void
    {
        $connection = config('atrium-notifications.queue');

        if (is_string($connection) && $connection !== '') {
            dispatch($job->onConnection($connection));

            return;
        }

        // Not reported: the exchange log has the error, with the token hidden.
        $run = static fn () => rescue(static fn () => dispatch_sync($job), report: false);

        if (app()->runningInConsole()) {
            $run();

            return;
        }

        app()->terminating($run);
    }
}
