<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Jobs;

use Atrium\Admin\Scopes\SiteScope;
use Atrium\Integrations\Jobs\IntegrationJob;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use RuntimeException;

/**
 * One message to one channel, with the retries and the exchange log of the
 * integrations (Integrations → Exchange log, integration "notifications").
 */
final class SendNotification extends IntegrationJob
{
    public const INTEGRATION = 'notifications';

    private ?Channel $channel = null;

    /**
     * @param  array{title:string,lines:list<string>,link:string|null,reference?:string|null}  $message
     * @param  bool  $evenIfOff  the "Send a test message" button: a switched off channel is tried too
     */
    public function __construct(
        public readonly int $channelId,
        public readonly string $driver,
        public readonly array $message,
        public readonly string $about,
        public readonly bool $evenIfOff = false,
    ) {}

    protected function integration(): string
    {
        return self::INTEGRATION;
    }

    protected function action(): string
    {
        return $this->driver;
    }

    protected function subject(): string
    {
        return 'Channel '.$this->channelId.': '.$this->about;
    }

    protected function secrets(): array
    {
        $token = (string) $this->channel()?->token;

        return $token === '' ? [] : [$token];
    }

    protected function perform(): string
    {
        $channel = $this->channel();

        if ($channel === null) {
            return 'Not sent: the channel was deleted';
        }

        if (! $channel->active && ! $this->evenIfOff) {
            return 'Not sent: the channel is switched off';
        }

        $driver = app(Drivers::class)->find($channel->driver)
            ?? throw new RuntimeException('No messenger "'.$channel->driver.'" is installed');

        return $driver->send($channel, Message::fromArray($this->message));
    }

    private function channel(): ?Channel
    {
        return $this->channel ??= Channel::query()->withoutGlobalScope(SiteScope::class)->find($this->channelId);
    }
}
