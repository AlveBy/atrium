<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Notifications\Links;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Identity;
use Atrium\Notifications\Reply;
use Atrium\Notifications\Threads;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * What Telegram and Slack send to the site: each request proves itself
 * with the channel's secret, "/link CODE" links an administrator, and a
 * linked administrator's reply to the bot's message is handed on.
 */
final class WebhookTest extends TestCase
{
    private const SECRET = 'the-channels-secret';

    /** @var list<Reply> */
    private array $replies = [];

    protected function setUp(): void
    {
        parent::setUp();

        Hook::on(Reply::EVENT, function (object $reply): void {
            $this->replies[] = $reply;
        });
    }

    public function test_telegram_without_the_channels_secret_is_refused(): void
    {
        $channel = $this->telegram();
        $url = '/atrium/notifications/telegram/'.$channel->id;

        $this->postJson($url, $this->update('hello'))->assertForbidden();
        $this->postJson($url, $this->update('hello'), ['X-Telegram-Bot-Api-Secret-Token' => 'wrong'])->assertForbidden();
        $this->postJson($url, $this->update('hello'), ['X-Telegram-Bot-Api-Secret-Token' => self::SECRET])->assertNoContent();
    }

    public function test_telegram_for_no_channel_that_takes_replies_is_not_found(): void
    {
        $headers = ['X-Telegram-Bot-Api-Secret-Token' => self::SECRET];
        $slack = $this->slack();
        $bare = $this->channel();

        $this->postJson('/atrium/notifications/telegram/999', $this->update('hi'), $headers)->assertNotFound();
        $this->postJson('/atrium/notifications/telegram/'.$slack->id, $this->update('hi'), $headers)->assertNotFound();
        $this->postJson('/atrium/notifications/telegram/'.$bare->id, $this->update('hi'), ['X-Telegram-Bot-Api-Secret-Token' => ''])->assertNotFound();
        $this->postJson('/atrium/notifications/telegram/abc', $this->update('hi'), $headers)->assertNotFound();
    }

    public function test_a_telegram_update_without_a_message_is_taken_and_ignored(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();

        $this->hearTelegram($channel, ['update_id' => 1, 'edited_message' => ['text' => '/link ABCD1234']])->assertNoContent();
        $this->hearTelegram($channel, ['update_id' => 1, 'message' => 'text'])->assertNoContent();

        Http::assertNothingSent();
    }

    public function test_link_in_telegram_links_the_sender_to_the_codes_administrator(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $admin = $this->admin();
        $admin->forceFill(['name' => 'Ann'])->save();

        foreach (['/link %s', ' link %s ', '/link@ArkaimBot   %s', '/LINK %s'] as $i => $form) {
            $this->hearTelegram($channel, $this->update(sprintf($form, strtolower(app(Links::class)->code($admin))), from: 100 + $i))->assertNoContent();
        }

        $this->assertSame(['100', '101', '102', '103'], Identity::query()->where('admin_user_id', $admin->id)->orderBy('id')->pluck('external_id')->all());
        Http::assertSentCount(4);
        Http::assertSent(fn (Request $request): bool => $request['chat_id'] === '-1001'
            && $request['text'] === __('atrium-notifications::notifications.replies.linked', ['name' => 'Ann'])
            && $request['reply_parameters']['message_id'] === 70);
    }

    public function test_a_wrong_or_used_code_links_nobody(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $code = app(Links::class)->code($this->admin());
        $this->hearTelegram($channel, $this->update('/link '.$code, from: 1));

        $this->hearTelegram($channel, $this->update('/link '.$code, from: 2));
        $this->hearTelegram($channel, $this->update('/link ZZZZ9999', from: 3));

        $this->assertSame(['1'], Identity::query()->pluck('external_id')->all());
        Http::assertSent(fn (Request $request): bool => $request['text'] === __('atrium-notifications::notifications.replies.bad_code'));
        Http::assertSentCount(3);
    }

    public function test_link_in_answer_to_the_bots_message_is_not_a_reply(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $admin = $this->linked('telegram', '5');
        Threads::remember($channel, '-1001:51', 'chat:abc');

        $this->hearTelegram($channel, $this->update('/link '.app(Links::class)->code($admin), from: 5, answers: 51))->assertNoContent();

        $this->assertSame([], $this->replies);
        Http::assertSentCount(1);
    }

    public function test_what_only_looks_like_link_is_a_plain_message(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $code = app(Links::class)->code($this->admin());

        foreach (['/link '.$code.'X', '/link '.substr($code, 1), 'please /link '.$code, '/linked '.$code, '/link-'.$code, '/link '.$code."\nthanks"] as $text) {
            $this->hearTelegram($channel, $this->update($text));
        }

        Http::assertNothingSent();
        $this->assertSame(0, Identity::query()->count());
    }

    public function test_a_linked_administrators_reply_is_handed_on(): void
    {
        $this->fakeTelegram();
        $shop = Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]);
        $channel = $this->telegram(['site_id' => $shop->id]);
        $admin = $this->linked('telegram', '5');
        Threads::remember($channel, '-1001:51', 'chat:abc');

        $this->hearTelegram($channel, $this->update("  Yes, we ship to Lyon \n", from: 5, answers: 51))->assertNoContent();

        $this->assertCount(1, $this->replies);
        [$reply] = $this->replies;
        $this->assertSame([$channel->id, '-1001:70', 'chat:abc', 'Yes, we ship to Lyon', $admin->id], [$reply->channel->id, $reply->thread, $reply->reference, $reply->text, $reply->admin->id]);
        $this->assertSame($shop->id, app(Sites::class)->current()->id, 'the roles of the channel\'s site apply');
        Http::assertNothingSent();
    }

    public function test_what_answers_no_message_with_a_reference_goes_nowhere(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $this->linked('telegram', '5');
        Threads::remember($channel, '-1001:51', 'chat:abc');

        $this->hearTelegram($channel, $this->update('Hello', from: 5));
        $this->hearTelegram($channel, $this->update('Hello', from: 5, answers: 52));
        $this->hearTelegram($channel, $this->update('   ', from: 5, answers: 51));
        $this->hearTelegram($channel, $this->update(null, from: 5, answers: 51));

        $this->assertSame([], $this->replies);
        Http::assertNothingSent();
    }

    public function test_someone_not_linked_is_asked_to_link_first(): void
    {
        $this->fakeTelegram();
        $channel = $this->telegram();
        $this->linked('telegram', '6', active: false);
        $this->linked('slack', '5');
        Threads::remember($channel, '-1001:51', 'chat:abc');

        $this->hearTelegram($channel, $this->update('Hello', from: 5, answers: 51))->assertNoContent();
        $this->hearTelegram($channel, $this->update('Hello', from: 6, answers: 51))->assertNoContent();

        $this->assertSame([], $this->replies);
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => $request['text'] === __('atrium-notifications::notifications.replies.link_first')
            && $request['reply_parameters']['message_id'] === 70);
    }

    public function test_slack_checks_the_signature_and_its_age(): void
    {
        $channel = $this->slack();
        $this->travelTo(Carbon::createFromTimestamp(1_700_000_000));
        $body = ['type' => 'event_callback', 'event' => ['type' => 'reaction_added']];

        $this->hearSlack($channel, $body)->assertNoContent();
        $this->hearSlack($channel, $body, at: 1_700_000_000 - 300)->assertNoContent();
        $this->hearSlack($channel, $body, at: 1_700_000_000 + 300)->assertNoContent();
        $this->hearSlack($channel, $body, at: 1_700_000_000 - 301)->assertForbidden();
        $this->hearSlack($channel, $body, at: 1_700_000_000 + 301)->assertForbidden();
        $this->hearSlack($channel, $body, secret: 'another')->assertForbidden();
        $this->hearSlack($channel, $body, at: 'soon')->assertForbidden();
        $this->call('POST', '/atrium/notifications/slack/'.$channel->id, [], [], [], ['CONTENT_TYPE' => 'application/json'], (string) json_encode($body))->assertForbidden();
    }

    public function test_slack_for_no_channel_that_takes_replies_is_not_found(): void
    {
        $telegram = $this->telegram();
        $bare = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01']);

        $this->hearSlack($telegram, ['type' => 'url_verification', 'challenge' => 'x'])->assertNotFound();
        $this->hearSlack($bare, ['type' => 'url_verification', 'challenge' => 'x'], secret: '')->assertNotFound();
    }

    public function test_slack_is_answered_its_challenge(): void
    {
        $this->hearSlack($this->slack(), ['type' => 'url_verification', 'challenge' => 'abc123'])
            ->assertOk()
            ->assertExactJson(['challenge' => 'abc123']);
    }

    public function test_slack_retries_bots_edits_and_other_events_are_ignored(): void
    {
        Http::fake();
        $channel = $this->slack();
        $this->linked('slack', 'U1');
        Threads::remember($channel, 'C01:1700000000.000100', 'chat:abc');
        $reply = ['type' => 'message', 'channel' => 'C01', 'user' => 'U1', 'text' => 'Yes', 'ts' => '1700000001.000100', 'thread_ts' => '1700000000.000100'];

        $this->hearSlack($channel, ['event' => $reply], headers: ['X-Slack-Retry-Num' => '1'])->assertNoContent();
        $this->hearSlack($channel, ['event' => [...$reply, 'bot_id' => 'B1']])->assertNoContent();
        $this->hearSlack($channel, ['event' => [...$reply, 'subtype' => 'message_changed']])->assertNoContent();
        $this->hearSlack($channel, ['event' => [...$reply, 'type' => 'app_mention']])->assertNoContent();
        $this->hearSlack($channel, ['event' => 'message'])->assertNoContent();
        $this->assertSame([], $this->replies);

        $this->hearSlack($channel, ['event' => $reply])->assertNoContent();
        $this->assertCount(1, $this->replies);
        Http::assertNothingSent();
    }

    public function test_a_slack_reply_in_the_thread_is_handed_on(): void
    {
        $channel = $this->slack();
        $admin = $this->linked('slack', 'U1');
        Threads::remember($channel, 'C01:1700000000.000100', 'chat:abc');

        $this->hearSlack($channel, ['event' => ['type' => 'message', 'channel' => 'C01', 'user' => 'U1', 'text' => 'Fish &amp; chips &lt;3', 'ts' => '1700000001.000100', 'thread_ts' => '1700000000.000100']]);

        $this->assertCount(1, $this->replies);
        [$reply] = $this->replies;
        $this->assertSame(['C01:1700000000.000100', 'chat:abc', 'Fish & chips <3', $admin->id], [$reply->thread, $reply->reference, $reply->text, $reply->admin->id]);
    }

    public function test_a_slack_message_outside_a_thread_answers_nothing(): void
    {
        Http::fake();
        $channel = $this->slack();
        $this->linked('slack', 'U1');
        Threads::remember($channel, 'C01:1700000000.000100', 'chat:abc');

        $this->hearSlack($channel, ['event' => ['type' => 'message', 'channel' => 'C01', 'user' => 'U1', 'text' => 'Yes', 'ts' => '1700000000.000100']]);
        $this->hearSlack($channel, ['event' => ['type' => 'message', 'channel' => 'C01', 'user' => 'U1', 'text' => 'Yes', 'ts' => '1700000000.000100', 'thread_ts' => '1700000000.000100']]);

        $this->assertSame([], $this->replies);
        Http::assertNothingSent();
    }

    public function test_link_in_slack_is_answered_in_a_thread_of_its_own(): void
    {
        Http::fake(['slack.com/api/*' => Http::response(['ok' => true])]);
        $channel = $this->slack();
        $admin = $this->admin();

        $this->hearSlack($channel, ['event' => ['type' => 'message', 'channel' => 'D01', 'user' => 'U7', 'text' => '/link '.app(Links::class)->code($admin), 'ts' => '1700000005.000100']]);

        $this->assertSame($admin->id, app(Links::class)->adminFor('slack', 'U7')?->id);
        Http::assertSent(fn (Request $request): bool => $request['channel'] === 'D01'
            && $request['thread_ts'] === '1700000005.000100'
            && $request['text'] === __('atrium-notifications::notifications.replies.linked', ['name' => $admin->name]));
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    private function telegram(array $attributes = []): Channel
    {
        return $this->channel(['reply_secret' => self::SECRET, ...$attributes]);
    }

    private function slack(): Channel
    {
        return $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01', 'reply_secret' => self::SECRET]);
    }

    private function linked(string $driver, string $external, bool $active = true): AdminUser
    {
        $admin = $this->admin(active: $active);
        Identity::query()->create(['admin_user_id' => $admin->id, 'driver' => $driver, 'external_id' => $external]);

        return $admin;
    }

    /**
     * @return array<string,mixed>
     */
    private function update(?string $text, int $from = 42, ?int $answers = null): array
    {
        return ['update_id' => 1, 'message' => array_filter([
            'message_id' => 70,
            'from' => ['id' => $from],
            'chat' => ['id' => -1001],
            'text' => $text,
            'reply_to_message' => $answers === null ? null : ['message_id' => $answers],
        ], static fn (mixed $value): bool => $value !== null)];
    }

    /**
     * @param  array<string,mixed>  $update
     * @return TestResponse<Response>
     */
    private function hearTelegram(Channel $channel, array $update): TestResponse
    {
        return $this->postJson('/atrium/notifications/telegram/'.$channel->id, $update, ['X-Telegram-Bot-Api-Secret-Token' => self::SECRET]);
    }

    /**
     * @param  array<string,mixed>  $body
     * @param  array<string,string>  $headers
     * @return TestResponse<Response>
     */
    private function hearSlack(Channel $channel, array $body, int|string|null $at = null, string $secret = self::SECRET, array $headers = []): TestResponse
    {
        $at ??= Carbon::now()->getTimestamp();
        $content = (string) json_encode($body);
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SLACK_REQUEST_TIMESTAMP' => (string) $at, 'HTTP_X_SLACK_SIGNATURE' => 'v0='.hash_hmac('sha256', 'v0:'.$at.':'.$content, $secret)];

        foreach ($headers as $name => $value) {
            $server['HTTP_'.strtoupper(str_replace('-', '_', $name))] = $value;
        }

        return $this->call('POST', '/atrium/notifications/slack/'.$channel->id, [], [], [], $server, $content);
    }
}
