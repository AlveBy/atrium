<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

/**
 * What a channel says: a title, lines of plain text and a link to the record
 * in the admin. Each driver writes it its own way (HTML for Telegram, mrkdwn
 * for Slack, one line for a WhatsApp template).
 *
 * A message with a reference ("chat:{uuid}") takes replies: the drivers that
 * can hear them remember where it went (see Threads).
 */
final class Message
{
    /**
     * @param  list<string>  $lines
     */
    public function __construct(
        public readonly string $title,
        public readonly array $lines = [],
        public readonly ?string $link = null,
        public readonly ?string $reference = null,
    ) {}

    /**
     * @return array{title:string,lines:list<string>,link:string|null,reference:string|null}
     */
    public function toArray(): array
    {
        return ['title' => $this->title, 'lines' => $this->lines, 'link' => $this->link, 'reference' => $this->reference];
    }

    /**
     * @param  array{title:string,lines:list<string>,link:string|null,reference?:string|null}  $data
     */
    public static function fromArray(array $data): self
    {
        // A job queued before replies existed has no reference.
        return new self($data['title'], $data['lines'], $data['link'], $data['reference'] ?? null);
    }
}
