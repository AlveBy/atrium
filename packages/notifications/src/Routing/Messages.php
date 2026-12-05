<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Routing;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Notifications\Message;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Turns an event into a message: its name in the catalogue as the title,
 * then either the rule's own text with {placeholders} filled in, or every
 * value of the event, one per line.
 */
final class Messages
{
    /** The filter a module answers with the reference of its occurrence. */
    public const REFERENCE = 'atrium.notifications.reference';

    public function __construct(private readonly Events $events) {}

    public function for(Occurrence $occurrence, ?string $template = null): Message
    {
        $event = $this->events->all()[$occurrence->event] ?? null;
        $template = trim((string) $template);

        return new Message(
            $event?->labelText() ?? $occurrence->event,
            $template === '' ? $this->lines($occurrence->data) : $this->fill($template, $occurrence),
            $this->link($occurrence),
            $this->reference($occurrence),
        );
    }

    /**
     * What a reply to the message would be about: a module that takes
     * replies says it for its own events ("chat:{uuid}"), null otherwise.
     */
    private function reference(Occurrence $occurrence): ?string
    {
        $reference = Hook::apply(self::REFERENCE, null, $occurrence);

        return is_string($reference) && $reference !== '' ? $reference : null;
    }

    /**
     * "name: value" for every value, a list joined by commas, a group opened
     * up; empty values are left out.
     *
     * @param  array<mixed>  $data
     * @return list<string>
     */
    private function lines(array $data): array
    {
        $lines = [];

        foreach ($data as $name => $value) {
            if (is_array($value) && ! array_is_list($value)) {
                array_push($lines, ...$this->lines($value));

                continue;
            }

            $text = $this->text($value);

            if ($text !== '') {
                $lines[] = $name.': '.$text;
            }
        }

        return array_slice($lines, 0, config()->integer('atrium-notifications.lines'));
    }

    /**
     * The rule's text: {path} is a value of the event (`{fields.email}`), an
     * unknown one is left empty; {event} is the event's key.
     *
     * @return list<string>
     */
    private function fill(string $template, Occurrence $occurrence): array
    {
        $values = [...$occurrence->data, 'event' => $occurrence->event];
        $text = preg_replace_callback('/\{([\w.-]+)\}/u', fn (array $match): string => $this->text(data_get($values, $match[1])), $template) ?? '';

        return array_values(array_filter(array_map('rtrim', explode("\n", $text)), static fn (string $line): bool => $line !== ''));
    }

    private function text(mixed $value): string
    {
        $text = match (true) {
            is_bool($value) => __($value ? 'atrium-notifications::notifications.message.yes' : 'atrium-notifications::notifications.message.no'),
            is_array($value) => implode(', ', array_map(fn (mixed $item): string => $this->text($item), $value)),
            is_scalar($value) => (string) $value,
            default => '',
        };

        return Str::limit(trim($text), config()->integer('atrium-notifications.value_length'), '…');
    }

    /**
     * Where the record opens in the admin, when the event is about one.
     */
    private function link(Occurrence $occurrence): ?string
    {
        $subject = $occurrence->subject;

        if (! $subject instanceof Administrable || ! Route::has($name = $subject::getAdminRouteName().'.edit')) {
            return null;
        }

        return route($name, $subject->getKey());
    }
}
