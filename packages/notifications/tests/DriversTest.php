<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Drivers\Slack;
use Atrium\Notifications\Drivers\Telegram;
use Atrium\Notifications\Drivers\WhatsApp;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class DriversTest extends TestCase
{
    private function message(?string $link = 'https://site.test/admin/x/1/edit'): Message
    {
        return new Message('Form <sent>', ['name: Ann & Bob', 'phone: 123'], $link);
    }

    public function test_the_three_messengers_are_offered_in_order_and_a_foreign_entry_is_left_out(): void
    {
        app(Hooks::class)->register(Drivers::REGISTRY, 'broken', 'stdClass', 40);
        app(Hooks::class)->register(Drivers::REGISTRY, 'object', app(Slack::class), 50);

        $drivers = app(Drivers::class);

        $this->assertSame(['telegram', 'slack', 'whatsapp', 'object'], array_keys($drivers->all()));
        $this->assertInstanceOf(Telegram::class, $drivers->find('telegram'));
        $this->assertNull($drivers->find('broken'));
        $this->assertNull($drivers->find(null));
        $this->assertSame(['Telegram', 'Slack', 'WhatsApp'], [$drivers->find('telegram')->label(), $drivers->find('slack')->label(), $drivers->find('whatsapp')->label()]);
    }

    public function test_telegram_wants_a_bot_token_and_a_chat(): void
    {
        $telegram = app(Telegram::class);

        $this->assertSame([], $telegram->check(['token' => self::TOKEN, 'recipient' => '-1001']));
        $this->assertSame(['token', 'recipient'], array_keys($telegram->check(['token' => 'nope', 'recipient' => ' , '])));
        $this->assertSame(['token', 'recipient'], array_keys($telegram->check([])));
        $this->assertSame(['token'], array_keys($telegram->check(['token' => 'x'.self::TOKEN, 'recipient' => '1'])), 'the whole token, from its start');
        $this->assertSame(['token'], array_keys($telegram->check(['token' => self::TOKEN.'!', 'recipient' => '1'])), 'to its end');
        $this->assertSame(['token'], array_keys($telegram->check(['token' => '123:AAEshort', 'recipient' => '1'])));
        $this->assertSame('A Telegram bot token looks like 123456789:AAE….', $telegram->check(['recipient' => '1'])['token']);
        $this->assertSame('Enter at least one recipient.', $telegram->check(['token' => self::TOKEN])['recipient']);
    }

    public function test_telegram_sends_html_to_every_chat(): void
    {
        $this->fakeTelegram();
        $channel = $this->channel(['recipient' => "-1001\n@sales"]);

        $done = app(Telegram::class)->send($channel, $this->message());

        $this->assertSame('Sent to -1001, @sales', $done);
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.telegram.org/bot'.self::TOKEN.'/sendMessage'
            && $request['chat_id'] === '@sales'
            && $request['parse_mode'] === 'HTML'
            && $request['disable_web_page_preview'] === true
            && $request['text'] === "<b>Form &lt;sent&gt;</b>\nname: Ann &amp; Bob\nphone: 123\n\n<a href=\"https://site.test/admin/x/1/edit\">Open in the admin</a>");
    }

    public function test_telegram_stops_at_the_first_chat_that_refuses(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => false, 'description' => 'chat not found'], 400)]);

        try {
            app(Telegram::class)->send($this->channel(['recipient' => '1, 2']), $this->message());
            $this->fail('A refused message is an error.');
        } catch (RequestException $e) {
            $this->assertStringContainsString('chat not found', $e->getMessage());
        }

        Http::assertSentCount(1);
    }

    public function test_a_long_telegram_message_keeps_the_lines_that_fit_and_its_link(): void
    {
        $lines = array_fill(0, 30, str_repeat('a', 200));
        $text = app(Telegram::class)->text(new Message('Title', $lines, null));

        $this->assertSame(18, substr_count($text, str_repeat('a', 200)), '18 lines of 201 characters fit in 3800 after the title');
        $this->assertStringEndsWith("\n…", $text);
        $this->assertLessThanOrEqual(3800, mb_strlen($text));
        $this->assertSame('<b>Title</b>', app(Telegram::class)->text(new Message('Title')), 'no lines, no link');

        $exact = app(Telegram::class)->text(new Message('T', [str_repeat('b', 3800 - 9)]));
        $this->assertSame(3800, mb_strlen($exact), 'a line that ends exactly at the limit is kept');
        $this->assertStringEndsNotWith('…', $exact);

        $cyrillic = app(Telegram::class)->text(new Message('Т', [str_repeat('я', 3800 - 9)]));
        $this->assertSame(3800, mb_strlen($cyrillic), 'counted in characters, not in bytes');
        $this->assertStringEndsNotWith('…', $cyrillic);

        $this->assertSame("<b>T</b>\n…", app(Telegram::class)->text(new Message('T', [str_repeat('a', 3900), 'b'])), 'nothing after the cut');
    }

    public function test_slack_wants_a_webhook_alone_or_a_bot_token_with_channels(): void
    {
        $slack = app(Slack::class);

        $this->assertSame([], $slack->check(['token' => 'https://hooks.slack.com/services/T/B/x']));
        $this->assertSame([], $slack->check(['token' => 'xoxb-1-2', 'recipient' => 'C01']));
        $this->assertSame('Without channels, enter the address of a Slack incoming webhook (https://hooks.slack.com/…).', $slack->check(['token' => 'xoxb-1-2'])['token']);
        $this->assertArrayHasKey('token', $slack->check(['token' => 'http://hooks.slack.com/services/T']), 'not over plain http');
        $this->assertArrayHasKey('token', $slack->check(['token' => 'https://']), 'an address, not a prefix');
        $this->assertArrayHasKey('token', $slack->check([]));
        $this->assertSame('With channels listed, enter a Slack bot token (xoxb-…).', $slack->check(['token' => 'https://hooks.slack.com/services/T', 'recipient' => 'C01'])['token']);
        $this->assertArrayHasKey('token', $slack->check(['recipient' => 'C01']));
        $this->assertArrayHasKey('token', $slack->check(['token' => 12345]), 'read as text');
    }

    public function test_slack_posts_to_the_webhook(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);
        $channel = $this->channel(['driver' => 'slack', 'token' => 'https://hooks.slack.com/services/T/B/x', 'recipient' => null]);

        $this->assertSame('Sent to the webhook', app(Slack::class)->send($channel, $this->message()));

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://hooks.slack.com/services/T/B/x'
            && $request['text'] === "*Form &lt;sent&gt;*\nname: Ann &amp; Bob\nphone: 123\n\n<https://site.test/admin/x/1/edit|Open in the admin>");
    }

    public function test_slack_with_a_bot_writes_to_every_channel_and_reads_a_refusal_from_the_answer(): void
    {
        Http::fake(['slack.com/api/*' => Http::sequence()->push(['ok' => true])->push(['ok' => false, 'error' => 'channel_not_found'])->push(['ok' => false])]);
        $channel = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1-2', 'recipient' => 'C01, C02']);

        try {
            app(Slack::class)->send($channel, $this->message(null));
            $this->fail('ok: false is a refusal.');
        } catch (RuntimeException $e) {
            $this->assertSame('Slack refused the message to C02: channel_not_found', $e->getMessage());
        }

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://slack.com/api/chat.postMessage'
            && $request->hasHeader('Authorization', 'Bearer xoxb-1-2')
            && $request['channel'] === 'C01'
            && $request['text'] === "*Form &lt;sent&gt;*\nname: Ann &amp; Bob\nphone: 123");

        $this->expectExceptionMessage('Slack refused the message to C01: unknown error');
        app(Slack::class)->send($this->channel(['driver' => 'slack', 'token' => 'xoxb-1-2', 'recipient' => 'C01']), $this->message());
    }

    public function test_slack_with_a_bot_says_where_it_wrote(): void
    {
        Http::fake(['slack.com/api/*' => Http::response(['ok' => true])]);

        $this->assertSame('Sent to C01, C02', app(Slack::class)->send($this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01 C02']), $this->message()));
        Http::assertSentCount(2);
    }

    public function test_slack_fails_on_an_error_status(): void
    {
        Http::fake(['hooks.slack.com/*' => Http::response('no_service', 404)]);

        $this->expectException(RequestException::class);
        app(Slack::class)->send($this->channel(['driver' => 'slack', 'token' => 'https://hooks.slack.com/services/T', 'recipient' => '']), $this->message());
    }

    public function test_whatsapp_wants_a_token_a_number_id_phones_and_a_template(): void
    {
        $whatsapp = app(WhatsApp::class);
        $good = ['token' => 'EAAG', 'sender' => '106540352242922', 'recipient' => '+375291234567, 491701234567', 'template' => 'atrium_alert:ru'];

        $this->assertSame([], $whatsapp->check($good));
        $this->assertSame([], $whatsapp->check([...$good, 'template' => 'atrium_alert']));
        $this->assertSame(['token', 'sender', 'recipient', 'template'], array_keys($whatsapp->check([])));
        $this->assertSame('Enter the token.', $whatsapp->check([...$good, 'token' => '  '])['token']);
        $this->assertSame('Enter the id of the business phone number: digits only.', $whatsapp->check([...$good, 'sender' => '10a65'])['sender']);
        $this->assertArrayHasKey('sender', $whatsapp->check([...$good, 'sender' => '1234']));
        $this->assertArrayHasKey('sender', $whatsapp->check([...$good, 'sender' => 'x12345']));
        $this->assertArrayHasKey('sender', $whatsapp->check([...$good, 'sender' => '12345x']));
        $this->assertSame('Enter phone numbers with the country code, digits only: +375291234567.', $whatsapp->check([...$good, 'recipient' => '+375291234567, 12'])['recipient']);
        $this->assertArrayHasKey('recipient', $whatsapp->check([...$good, 'recipient' => 'x375291234567']));
        $this->assertArrayHasKey('recipient', $whatsapp->check([...$good, 'recipient' => '375291234567x']));
        $this->assertArrayHasKey('recipient', $whatsapp->check([...$good, 'recipient' => '']));
        $this->assertSame('Enter the template name in small letters, digits and _, with its language after a colon if it is not en_US.', $whatsapp->check([...$good, 'template' => 'Alert'])['template']);
        $this->assertArrayHasKey('template', $whatsapp->check([...$good, 'template' => 'alert:r']));
        $this->assertArrayHasKey('template', $whatsapp->check([...$good, 'template' => 'x alert']));
        $this->assertArrayHasKey('template', $whatsapp->check([...$good, 'template' => 'alert:ru ']));
    }

    public function test_whatsapp_sends_the_template_to_every_phone(): void
    {
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $channel = $this->channel(['driver' => 'whatsapp', 'token' => 'EAAG', 'sender' => '106540352242922', 'recipient' => '+375291234567 491701234567', 'template' => 'atrium_alert:ru']);

        $this->assertSame('Sent to 375291234567, 491701234567', app(WhatsApp::class)->send($channel, $this->message()));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://graph.facebook.com/v21.0/106540352242922/messages'
            && $request->hasHeader('Authorization', 'Bearer EAAG')
            && $request->data() === [
                'messaging_product' => 'whatsapp',
                'to' => '375291234567',
                'type' => 'template',
                'template' => [
                    'name' => 'atrium_alert',
                    'language' => ['code' => 'ru'],
                    'components' => [['type' => 'body', 'parameters' => [['type' => 'text', 'text' => 'Form <sent> · name: Ann & Bob · phone: 123 https://site.test/admin/x/1/edit']]]],
                ],
            ]);
    }

    public function test_whatsapp_falls_back_to_english_and_fails_on_a_refusal(): void
    {
        Http::fake(['graph.facebook.com/*' => Http::response(['error' => ['message' => 'Template name does not exist']], 404)]);

        try {
            app(WhatsApp::class)->send($this->channel(['driver' => 'whatsapp', 'token' => 'EAAG', 'sender' => '106540352242922', 'recipient' => '375291234567, 491701234567', 'template' => 'atrium_alert']), $this->message());
            $this->fail('A refused message is an error.');
        } catch (RequestException $e) {
            $this->assertStringContainsString('Template name does not exist', $e->getMessage());
        }

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => $request['template']['language']['code'] === 'en_US');
    }

    public function test_the_whatsapp_text_is_one_line_within_the_limit_with_the_link_kept(): void
    {
        $whatsapp = app(WhatsApp::class);

        $this->assertSame('Title · a b · c', $whatsapp->text(new Message('Title', ["a\n\t   b", ' c '])));

        $link = 'https://site.test/admin/forms/1/edit';
        $long = $whatsapp->text(new Message('T', [str_repeat('x', 2000)], $link));
        $this->assertSame(1000, mb_strlen($long));
        $this->assertStringStartsWith('T · xxx', $long);
        $this->assertStringEndsWith('… '.$link, $long);

        $cyrillic = 'https://сайт.test/admin/forms/1/edit';
        $this->assertSame(1000, mb_strlen($whatsapp->text(new Message('T', [str_repeat('x', 2000)], $cyrillic))), 'the link is counted in characters');

        $fits = $whatsapp->text(new Message('T', [str_repeat('y', 1000 - 4)]));
        $this->assertSame(1000, mb_strlen($fits), 'exactly the limit is not cut');
        $this->assertStringEndsNotWith('…', $fits);
    }

    public function test_recipients_are_split_on_lines_commas_and_semicolons(): void
    {
        $this->assertSame(['a', 'b', 'c', 'd'], Channel::split(" a,b\n c;d , "));
        $this->assertSame([], Channel::split(''));
        $this->assertTrue((new \ReflectionMethod(Channel::class, 'split'))->isPublic(), 'the drivers call it');
        $this->assertSame([], (new Channel)->recipients());
    }
}
