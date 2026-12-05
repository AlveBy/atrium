<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Notifications\Message;
use Atrium\Notifications\Routing\Messages;
use Atrium\Notifications\Tests\Fixtures\Plain;
use Atrium\Notifications\Tests\Fixtures\Unlisted;
use Illuminate\Database\Eloquent\Model;

final class MessagesTest extends TestCase
{
    /**
     * @param  array<mixed>  $data
     */
    private function make(array $data, ?string $template = null, string $event = 'notification_channels.updated', ?Model $subject = null): Message
    {
        return app(Messages::class)->for($this->occurrence($event, $subject, data: $data), $template);
    }

    public function test_every_value_becomes_a_line_and_empty_ones_are_left_out(): void
    {
        $message = $this->make([
            'id' => 12,
            'form_name' => 'Callback',
            'fields' => ['name' => 'Ann', 'services' => ['Visa', 'Tour'], 'empty' => '', 'agree' => true, 'news' => false, 'nothing' => null],
            'page_url' => ' https://site.test/ ',
            'object' => new \stdClass,
            'list' => [],
        ]);

        $this->assertSame('Channels: a record was changed', $message->title);
        $this->assertSame(['id: 12', 'form_name: Callback', 'name: Ann', 'services: Visa, Tour', 'agree: yes', 'news: no', 'page_url: https://site.test/'], $message->lines);
        $this->assertNull($message->link, 'no record, no link');
    }

    public function test_a_long_value_and_a_long_list_are_cut(): void
    {
        config(['atrium-notifications.value_length' => 5, 'atrium-notifications.lines' => 2]);

        $this->assertSame(['a: 12345…', 'b: 12345'], $this->make(['a' => '1234567', 'b' => '12345', 'c' => 'x'])->lines);
    }

    public function test_a_list_reads_its_items_as_values(): void
    {
        $this->assertSame(['answers: yes, 2.5, no'], $this->make(['answers' => [true, 2.5, false]])->lines);
    }

    public function test_the_rules_text_is_filled_with_the_values_of_the_event(): void
    {
        $message = $this->make(
            ['fields' => ['email' => 'ann@example.com', 'tags' => ['a', 'b']], 'url' => 'https://x.test'],
            "  New lead {fields.email} ({fields.tags})\r\n\r\nfrom {url} {missing}\n{event}  ",
        );

        $this->assertSame(['New lead ann@example.com (a, b)', 'from https://x.test', 'notification_channels.updated'], $message->lines);
    }

    public function test_a_blank_text_means_every_value(): void
    {
        $this->assertSame(['name: Ann'], $this->make(['name' => 'Ann'], " \n ")->lines);
    }

    public function test_an_event_out_of_the_catalogue_is_titled_by_its_key(): void
    {
        $this->assertSame('made.up', $this->make([], event: 'made.up')->title);
    }

    public function test_a_record_of_the_panel_is_linked_and_another_model_is_not(): void
    {
        $channel = $this->channel();

        $this->assertSame('http://localhost/admin/notification_channels/'.$channel->id.'/edit', $this->make([], subject: $channel)->link);
        $this->assertNull($this->make([], subject: (new Plain)->forceFill(['id' => 7]))->link, 'not a module of the panel');
        $this->assertNull($this->make([], subject: (new Unlisted)->forceFill(['id' => 7]))->link, 'a module without screens');
    }

    public function test_a_message_survives_the_queue(): void
    {
        $message = new Message('T', ['a', 'b'], 'https://x.test', 'chat:abc');

        $this->assertEquals($message, Message::fromArray($message->toArray()));
        $this->assertSame(['title' => 'T', 'lines' => ['a', 'b'], 'link' => 'https://x.test', 'reference' => 'chat:abc'], $message->toArray());
    }

    public function test_a_message_queued_before_replies_takes_none(): void
    {
        $this->assertNull(Message::fromArray(['title' => 'T', 'lines' => [], 'link' => null])->reference);
    }
}
