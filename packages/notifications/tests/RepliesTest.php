<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Notifications\Actions\ConnectReplies;
use Atrium\Notifications\Drivers\Slack;
use Atrium\Notifications\Drivers\Telegram;
use Atrium\Notifications\Links;
use Atrium\Notifications\Message;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Identity;
use Atrium\Notifications\Models\Rule;
use Atrium\Notifications\Models\Thread;
use Atrium\Notifications\Reply;
use Atrium\Notifications\Routing\Messages;
use Atrium\Notifications\Threads;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * What lets a messenger's answer come back: the reference a message
 * carries, the threads the drivers remember, Connect replies, the bot's
 * answers and the one-time codes.
 */
final class RepliesTest extends TestCase
{
    public function test_a_module_gives_its_events_a_reference(): void
    {
        $seen = null;
        Hook::filter(Messages::REFERENCE, static function (mixed $reference, $occurrence) use (&$seen): mixed {
            $seen = $occurrence->event;

            return $occurrence->data['name'] === 'Ann' ? 'chat:abc' : $reference;
        });

        $this->assertSame('chat:abc', app(Messages::class)->for($this->occurrence())->reference);
        $this->assertSame('notification_channels.updated', $seen);
        $this->assertNull(app(Messages::class)->for($this->occurrence(data: ['name' => 'Bob']))->reference);
    }

    public function test_no_reference_unless_a_module_gives_a_word(): void
    {
        $this->assertNull(app(Messages::class)->for($this->occurrence())->reference);

        Hook::filter(Messages::REFERENCE, static fn (): string => '');
        $this->assertNull(app(Messages::class)->for($this->occurrence())->reference);

        Hook::filter(Messages::REFERENCE, static fn (): int => 7, 20);
        $this->assertNull(app(Messages::class)->for($this->occurrence())->reference);
    }

    public function test_telegram_remembers_where_a_message_with_a_reference_went(): void
    {
        Http::fake(['api.telegram.org/*' => Http::sequence()
            ->push(['ok' => true, 'result' => ['message_id' => 51, 'chat' => ['id' => -1001]]])
            ->push(['ok' => true, 'result' => ['message_id' => 9, 'chat' => ['id' => 777]]])
            ->push(['ok' => true, 'result' => ['message_id' => 10, 'chat' => ['id' => -1001]]])
            ->push(['ok' => true, 'result' => ['message_id' => 11, 'chat' => ['id' => 777]]])]);
        $channel = $this->channel(['recipient' => "-1001\n@sales"]);

        app(Telegram::class)->send($channel, new Message('T', [], null, 'chat:abc'));
        app(Telegram::class)->send($channel, new Message('T'));

        $this->assertSame([[$channel->id, '-1001:51', 'chat:abc'], [$channel->id, '777:9', 'chat:abc']], $this->threads());
    }

    public function test_slack_with_a_bot_remembers_where_a_message_with_a_reference_went(): void
    {
        Http::fake(['slack.com/api/*' => Http::sequence()
            ->push(['ok' => true, 'channel' => 'C01', 'ts' => '1700000000.000100'])
            ->push(['ok' => true, 'channel' => 'C01', 'ts' => '1700000000.000200'])]);
        $channel = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01']);

        app(Slack::class)->send($channel, new Message('T', [], null, 'chat:abc'));
        app(Slack::class)->send($channel, new Message('T'));

        $this->assertSame([[$channel->id, 'C01:1700000000.000100', 'chat:abc']], $this->threads());
    }

    public function test_a_thread_is_answered_for_thirty_days_on_its_own_channel(): void
    {
        $channel = $this->channel();
        $other = $this->channel();
        Threads::remember($channel, '1:2', 'chat:old');
        Threads::remember($channel, '1:2', 'chat:new');

        $this->assertSame('chat:new', Threads::referenceOf($channel, '1:2'));
        $this->assertNull(Threads::referenceOf($channel, '1:3'));
        $this->assertNull(Threads::referenceOf($other, '1:2'));

        $this->travel(30)->days();
        $this->assertSame('chat:new', Threads::referenceOf($channel, '1:2'));
        $this->travel(1)->minutes();
        $this->assertNull(Threads::referenceOf($channel, '1:2'));
        $this->assertSame(30, Threads::DAYS);
    }

    public function test_remembering_forgets_threads_too_old_to_answer(): void
    {
        $channel = $this->channel();
        Threads::remember($channel, '1:1', 'chat:a');
        $this->travel(30)->days();
        Threads::remember($channel, '1:2', 'chat:b');
        $this->assertSame(['1:1', '1:2'], array_column($this->threads(), 1));

        $this->travel(1)->minutes();
        Threads::remember($channel, '1:3', 'chat:c');
        $this->assertSame(['1:2', '1:3'], array_column($this->threads(), 1));
    }

    public function test_connect_replies_gives_telegram_the_sites_webhook_and_a_secret(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => true])]);
        $this->channel();
        $channel = $this->channel();

        $this->actingAs($this->admin(), 'admin')->post('/admin/notification_channels/'.$channel->id.'/actions/connect-replies')
            ->assertSessionHas('success', __('atrium-notifications::notifications.replies.telegram_connected'));

        $secret = (string) $channel->fresh()?->reply_secret;
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{64}$/', $secret);
        $this->assertNotSame($secret, DB::table('notification_channels')->where('id', $channel->id)->value('reply_secret'), 'encrypted');
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.telegram.org/bot'.self::TOKEN.'/setWebhook'
            && $request['url'] === 'http://localhost/atrium/notifications/telegram/'.$channel->id
            && $request['secret_token'] === $secret
            && $request['allowed_updates'] === ['message']);
    }

    public function test_connect_replies_says_why_telegram_refused(): void
    {
        Http::fake(['api.telegram.org/*' => Http::sequence()
            ->push(['ok' => false, 'description' => 'bad webhook: HTTPS url must be provided'])
            ->push(['ok' => false])
            ->push(['ok' => true], 401)]);
        $channel = $this->channel();

        $this->assertSame('Replies are not connected: Telegram refused the webhook: bad webhook: HTTPS url must be provided', $this->connect($channel));
        $this->assertSame('Replies are not connected: Telegram refused the webhook: unknown error', $this->connect($channel));
        $this->assertStringStartsWith('Replies are not connected: HTTP request returned status code 401', $this->connect($channel));
        $this->assertNull($channel->fresh()?->reply_secret, 'nothing is saved');
    }

    public function test_connect_replies_never_shows_the_token_or_the_secret(): void
    {
        Http::fake(fn () => throw new ConnectionException('cURL error for https://api.telegram.org/bot'.self::TOKEN.'/setWebhook with old-secret'));

        $this->assertSame(
            'Replies are not connected: cURL error for https://api.telegram.org/bot***/setWebhook with ***',
            $this->connect($this->channel(['reply_secret' => 'old-secret'])),
        );
        $this->assertSame(
            'Replies are not connected: cURL error for https://api.telegram.org/bot***/setWebhook with old-secret',
            $this->connect($this->channel()),
        );
    }

    public function test_connect_replies_tells_the_slack_owner_what_to_do(): void
    {
        $webhook = $this->channel(['driver' => 'slack', 'token' => 'https://hooks.slack.com/x', 'recipient' => null, 'reply_secret' => 'secret']);
        $bare = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01']);
        $ready = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01', 'reply_secret' => 'secret']);

        $this->assertSame('Replies are not connected: '.__('atrium-notifications::notifications.replies.slack_webhook'), $this->connect($webhook));
        $this->assertSame('Replies are not connected: '.__('atrium-notifications::notifications.replies.slack_secret'), $this->connect($bare));
        $this->assertSame(
            __('atrium-notifications::notifications.replies.slack_connect', ['url' => 'http://localhost/atrium/notifications/slack/'.$ready->id]),
            $this->connect($ready),
        );
        $this->assertStringContainsString('/atrium/notifications/slack/'.$ready->id, $this->connect($ready));
    }

    public function test_connect_replies_is_for_messengers_that_answer_back(): void
    {
        $whatsapp = ConnectReplies::make('connect-replies')->handle($this->channel(['driver' => 'whatsapp']));
        $this->assertFalse($whatsapp->isSuccessful());
        $this->assertSame(__('atrium-notifications::notifications.replies.none'), $whatsapp->message());

        $rule = ConnectReplies::make('connect-replies')->handle(Rule::query()->create(['name' => 'X', 'events' => []]));
        $this->assertFalse($rule->isSuccessful());
        $this->assertSame(__('atrium::actions.failed'), $rule->message());
    }

    public function test_the_telegram_bot_answers_the_message_it_was_given(): void
    {
        $this->fakeTelegram();

        app(Telegram::class)->answer($this->channel(), '-1001:51', 'Closed <b>');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.telegram.org/bot'.self::TOKEN.'/sendMessage'
            && $request->data() === ['chat_id' => '-1001', 'text' => 'Closed <b>', 'reply_parameters' => ['message_id' => 51, 'allow_sending_without_reply' => true]]);
    }

    public function test_a_refused_telegram_answer_is_an_error(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => false], 400)]);

        $this->expectException(RequestException::class);
        app(Telegram::class)->answer($this->channel(), '-1001:51', 'Closed');
    }

    public function test_the_slack_bot_answers_in_the_thread(): void
    {
        Http::fake(['slack.com/api/*' => Http::sequence()->push(['ok' => true])->push(['ok' => false, 'error' => 'not_in_channel'])]);
        $channel = $this->channel(['driver' => 'slack', 'token' => 'xoxb-1', 'recipient' => 'C01']);

        app(Slack::class)->answer($channel, 'C01:1700000000.000100', 'Closed <b> & co');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://slack.com/api/chat.postMessage'
            && $request->hasHeader('Authorization', 'Bearer xoxb-1')
            && $request->data() === ['channel' => 'C01', 'thread_ts' => '1700000000.000100', 'text' => 'Closed &lt;b&gt; &amp; co']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Slack refused the message to C01: not_in_channel');
        app(Slack::class)->answer($channel, 'C01:1700000000.000100', 'Again');
    }

    public function test_a_reply_answers_through_its_messenger_if_it_can(): void
    {
        $this->fakeTelegram();
        $admin = $this->admin();
        $telegram = new Reply($this->channel(), '-1001:7', 'chat:abc', 'Hi', $admin);
        $whatsapp = new Reply($this->channel(['driver' => 'whatsapp']), '1:7', 'chat:abc', 'Hi', $admin);

        $this->assertSame('telegram', $telegram->driver());
        $this->assertSame('whatsapp', $whatsapp->driver());
        $telegram->answer('Closed');
        $whatsapp->answer('Closed');

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => $request['chat_id'] === '-1001' && $request['text'] === 'Closed');
    }

    public function test_a_code_links_once_within_ten_minutes(): void
    {
        $ann = $this->admin();
        $bob = $this->admin();
        $links = app(Links::class);

        $code = $links->code($ann);
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{8}$/', $code);
        $this->assertSame($ann->id, Cache::get('atrium-notifications:link:'.$code), 'a key of its own in the shared cache');
        $this->travel(9)->minutes();
        $this->assertSame($ann->id, $links->claim(strtolower($code), 'telegram', '42')?->id);
        $this->assertNull($links->claim($code, 'telegram', '43'), 'used');

        $late = $links->code($bob);
        $this->travel(10)->minutes();
        $this->assertNull($links->claim($late, 'telegram', '42'), 'too old');
        $this->assertSame(10, Links::MINUTES);

        // The same messenger user linked again belongs to the new administrator.
        $links->claim($links->code($bob), 'telegram', '42');
        $links->claim($links->code($bob), 'slack', '42');
        $this->assertSame([['telegram', '42', $bob->id], ['slack', '42', $bob->id]], Identity::query()->orderBy('id')->get()
            ->map(fn (Identity $identity): array => [$identity->driver, $identity->external_id, $identity->admin_user_id])->all());
    }

    public function test_a_code_of_a_deleted_administrator_links_nobody(): void
    {
        $admin = $this->admin();
        $code = app(Links::class)->code($admin);
        $admin->delete();

        $this->assertNull(app(Links::class)->claim($code, 'telegram', '42'));
        $this->assertSame(0, Identity::query()->count());
    }

    public function test_only_an_active_administrator_answers_from_a_messenger(): void
    {
        $active = $this->admin();
        $off = $this->admin(active: false);
        Identity::query()->create(['admin_user_id' => $active->id, 'driver' => 'telegram', 'external_id' => '1']);
        Identity::query()->create(['admin_user_id' => $off->id, 'driver' => 'telegram', 'external_id' => '2']);

        $this->assertSame($active->id, app(Links::class)->adminFor('telegram', '1')?->id);
        $this->assertNull(app(Links::class)->adminFor('slack', '1'));
        $this->assertNull(app(Links::class)->adminFor('telegram', '2'));
        $this->assertNull(app(Links::class)->adminFor('telegram', '3'));
    }

    public function test_an_empty_reply_secret_on_edit_keeps_the_saved_one(): void
    {
        $channel = $this->channel(['reply_secret' => 'kept']);

        $this->assertArrayNotHasKey('reply_secret', $channel->toArray());
        $this->assertSame(['name' => 'Renamed'], $channel->transformAdminData(['name' => 'Renamed', 'reply_secret' => ' ']));
        $this->assertSame(['name' => 'Renamed', 'reply_secret' => 'new'], $channel->transformAdminData(['name' => 'Renamed', 'reply_secret' => 'new']));
        $this->assertSame('kept', $channel->fresh()?->reply_secret);
        $this->assertNotSame('kept', DB::table('notification_channels')->where('id', $channel->id)->value('reply_secret'), 'encrypted');
    }

    private function connect(Channel $channel): string
    {
        return (string) ConnectReplies::make('connect-replies')->handle($channel->fresh() ?? $channel)->message();
    }

    /**
     * @return list<array{0:int,1:string,2:string}>
     */
    private function threads(): array
    {
        return Thread::query()->orderBy('id')->get()
            ->map(fn (Thread $thread): array => [$thread->notification_channel_id, $thread->external_id, $thread->reference])->values()->all();
    }
}
