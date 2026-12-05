<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Captcha\Captchas\HCaptcha;
use Atrium\Captcha\Captchas\RecaptchaV2;
use Atrium\Captcha\Captchas\RecaptchaV3;
use Atrium\Captcha\Captchas\RemoteCaptcha;
use Atrium\Captcha\Captchas\SmartCaptcha;
use Atrium\Captcha\Captchas\Turnstile;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClassConstant;

/**
 * The captchas of outside services. Their answers are all faked: no request
 * leaves the test, and the keys are made up.
 */
final class RemoteCaptchaTest extends TestCase
{
    private const SITE = 'fake-site-key';

    private const SECRET = 'fake-secret-key';

    /**
     * class, field, address of the check, page script (pt_BR), drawing config,
     * element drawn in, what the server sends, a passing reply, a failing one.
     *
     * @return array<string,array{class-string<RemoteCaptcha>,string,string,string,string,string,array<string,string>,array<string,mixed>,array<string,mixed>}>
     */
    public static function services(): array
    {
        $google = 'https://www.google.com/recaptcha/api/siteverify';

        return [
            'turnstile' => [
                Turnstile::class, 'cf-turnstile-response', 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                '{"script":"https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit","api":"turnstile","options":{"sitekey":"fake-site-key"}}',
                '<div></div>', 'answer',
                ['secret' => self::SECRET, 'response' => 'answer', 'remoteip' => '10.0.0.7'],
                ['success' => true], ['success' => false, 'error-codes' => ['invalid-input-response']],
            ],
            'hcaptcha' => [
                HCaptcha::class, 'h-captcha-response', 'https://api.hcaptcha.com/siteverify',
                '{"script":"https://js.hcaptcha.com/1/api.js?render=explicit\u0026hl=pt-BR","api":"hcaptcha","options":{"sitekey":"fake-site-key"}}',
                '<div></div>', 'answer',
                ['secret' => self::SECRET, 'response' => 'answer', 'remoteip' => '10.0.0.7', 'sitekey' => self::SITE],
                ['success' => true], ['success' => 'true'],
            ],
            'recaptcha v2' => [
                RecaptchaV2::class, 'g-recaptcha-response', $google,
                '{"script":"https://www.google.com/recaptcha/api.js?render=explicit\u0026hl=pt-BR","api":"grecaptcha","options":{"sitekey":"fake-site-key"}}',
                '<div></div>', 'answer',
                ['secret' => self::SECRET, 'response' => 'answer', 'remoteip' => '10.0.0.7'],
                ['success' => true], [],
            ],
            'recaptcha v3' => [
                RecaptchaV3::class, 'g-recaptcha-response', $google,
                '{"script":"https://www.google.com/recaptcha/api.js?render=fake-site-key\u0026hl=pt-BR","api":"grecaptcha","execute":"fake-site-key"}',
                '<input type="hidden" name="g-recaptcha-response" value="">', 'answer',
                ['secret' => self::SECRET, 'response' => 'answer', 'remoteip' => '10.0.0.7'],
                ['success' => true, 'action' => 'submit', 'score' => 0.9], ['success' => false, 'action' => 'submit', 'score' => 0.9],
            ],
            'yandex' => [
                SmartCaptcha::class, 'smart-token', 'https://smartcaptcha.yandexcloud.net/validate',
                '{"script":"https://smartcaptcha.yandexcloud.net/captcha.js?render=onload","api":"smartCaptcha","options":{"sitekey":"fake-site-key","hl":"pt"}}',
                '<div></div>', 'answer',
                ['secret' => self::SECRET, 'token' => 'answer', 'ip' => '10.0.0.7'],
                ['status' => 'ok'], ['status' => 'failed', 'message' => 'Token invalid or expired.'],
            ],
        ];
    }

    /**
     * @param  class-string<RemoteCaptcha>  $class
     */
    private function make(string $class, string $siteKey = self::SITE): RemoteCaptcha
    {
        return new $class($siteKey, self::SECRET);
    }

    private function script(string $config): string
    {
        return str_replace('CONFIG', $config, (string) (new ReflectionClassConstant(RemoteCaptcha::class, 'SCRIPT'))->getValue());
    }

    private function request(string $field, mixed $answer): Request
    {
        return Request::create('/', 'POST', [$field => $answer], server: ['REMOTE_ADDR' => '10.0.0.7']);
    }

    /**
     * @param  class-string<RemoteCaptcha>  $class
     * @param  array<string,string>  $payload
     * @param  array<string,mixed>  $pass
     * @param  array<string,mixed>  $fail
     */
    #[DataProvider('services')]
    public function test_the_widget_loads_the_services_script_in_the_language_of_the_page(string $class, string $field, string $url, string $config, string $place, string $answer, array $payload, array $pass, array $fail): void
    {
        app()->setLocale('pt_BR');
        $captcha = $this->make($class);

        $this->assertSame($field, $captcha->field());
        $this->assertSame($place.'<script>'.$this->script($config).'</script>', (string) $captcha->widget());

        Vite::useCspNonce('n"1');
        $this->assertSame($place.'<script nonce="n&quot;1">'.$this->script($config).'</script>', (string) $captcha->widget());
    }

    /**
     * @param  class-string<RemoteCaptcha>  $class
     * @param  array<string,string>  $payload
     * @param  array<string,mixed>  $pass
     * @param  array<string,mixed>  $fail
     */
    #[DataProvider('services')]
    public function test_the_server_asks_the_service_with_the_secret_key(string $class, string $field, string $url, string $config, string $place, string $answer, array $payload, array $pass, array $fail): void
    {
        $timeouts = [];
        $replies = [$pass, $fail];
        Http::fake(function (HttpRequest $request, array $options) use (&$timeouts, &$replies) {
            $timeouts[] = $options['timeout'];

            return Http::response(array_shift($replies));
        });
        $captcha = $this->make($class);

        $this->assertTrue($captcha->verify($this->request($field, $answer)));
        Http::assertSent(static fn (HttpRequest $sent): bool => $sent->method() === 'POST' && $sent->url() === $url && $sent->isForm() && $sent->data() === $payload);
        $this->assertSame([5], $timeouts);

        $this->assertFalse($captcha->verify($this->request($field, $answer)));
        $this->assertSame('atrium-captcha::captcha.failed', $captcha->failure());
    }

    /**
     * @param  class-string<RemoteCaptcha>  $class
     * @param  array<string,string>  $payload
     * @param  array<string,mixed>  $pass
     * @param  array<string,mixed>  $fail
     */
    #[DataProvider('services')]
    public function test_no_answer_in_the_form_is_refused_without_asking(string $class, string $field, string $url, string $config, string $place, string $answer, array $payload, array $pass, array $fail): void
    {
        Http::fake();
        $captcha = $this->make($class);

        $this->assertFalse($captcha->verify(Request::create('/', 'POST')));
        $this->assertFalse($captcha->verify($this->request($field, '')));
        $this->assertFalse($captcha->verify($this->request($field, ['answer'])));
        $this->assertSame('atrium-captcha::captcha.failed', $captcha->failure());
        Http::assertNothingSent();
    }

    public function test_the_keys_cannot_break_out_of_the_script(): void
    {
        $widget = (string) $this->make(Turnstile::class, 'a<b>\'c"&d/')->widget();

        $this->assertStringContainsString('"options":{"sitekey":"a\u003Cb\u003E\u0027c\u0022\u0026d/"}', $widget);
    }

    public function test_the_time_to_wait_comes_from_the_config(): void
    {
        config(['atrium-captcha.timeout' => 9]);
        $timeouts = [];
        Http::fake(function (HttpRequest $request, array $options) use (&$timeouts) {
            $timeouts[] = $options['timeout'];

            return Http::response(['success' => true]);
        });

        $this->assertTrue($this->make(Turnstile::class)->verify($this->request('cf-turnstile-response', 'answer')));
        $this->assertSame([9], $timeouts);
    }

    public function test_a_visitor_without_an_address_is_still_checked(): void
    {
        Http::fake(['*' => Http::response(['status' => 'ok'])]);
        $request = $this->request('smart-token', 'answer');
        $request->server->remove('REMOTE_ADDR');

        $this->assertTrue($this->make(SmartCaptcha::class)->verify($request));
        Http::assertSent(static fn (HttpRequest $sent): bool => $sent->body() === 'secret=fake-secret-key&token=answer');
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function silences(): array
    {
        return [
            'no connection' => ['connection'],
            'a server error, whatever it says' => [[['success' => true], 500]],
            'not found' => [[['success' => true], 404]],
            'not json' => [['oops', 200]],
            'json that is no object' => [['true', 200]],
        ];
    }

    #[DataProvider('silences')]
    public function test_a_service_that_does_not_answer_refuses_the_form(mixed $reply): void
    {
        $this->silence($reply, ['success' => false]);
        Log::shouldReceive('warning')->once()->with('The captcha service did not answer; the form was refused.', ['captcha' => 'Turnstile']);
        $captcha = $this->make(Turnstile::class);

        $this->assertFalse($captcha->verify($this->request('cf-turnstile-response', 'answer')));
        $this->assertSame('atrium-captcha::captcha.unavailable', $captcha->failure());

        $this->assertFalse($captcha->verify($this->request('cf-turnstile-response', 'answer')));
        $this->assertSame('atrium-captcha::captcha.failed', $captcha->failure(), 'each check starts afresh');
    }

    #[DataProvider('silences')]
    public function test_a_site_may_let_the_form_through_when_the_service_is_silent(mixed $reply): void
    {
        config(['atrium-captcha.fail_open' => true]);
        $this->silence($reply);
        Log::shouldReceive('warning')->once()->with('The captcha service did not answer; the form was let through.', ['captcha' => 'HCaptcha']);
        $captcha = $this->make(HCaptcha::class);

        $this->assertTrue($captcha->verify($this->request('h-captcha-response', 'answer')));
        $this->assertSame('atrium-captcha::captcha.failed', $captcha->failure());
    }

    public function test_letting_through_is_only_for_silence_not_for_a_no(): void
    {
        config(['atrium-captcha.fail_open' => true]);
        Http::fake(['*' => Http::response(['success' => false])]);

        $this->assertFalse($this->make(Turnstile::class)->verify($this->request('cf-turnstile-response', 'answer')));
    }

    /**
     * The service is silent once, then says what follows.
     *
     * @param  array<string,mixed>  ...$then
     */
    private function silence(mixed $reply, array ...$then): void
    {
        $sequence = Http::sequence();
        $reply === 'connection' ? $sequence->pushFailedConnection() : $sequence->push(...$reply);

        foreach ($then as $next) {
            $sequence->push($next);
        }

        Http::fake(['*' => $sequence]);
    }

    /**
     * @return array<string,array{array<string,mixed>,bool}>
     */
    public static function scores(): array
    {
        return [
            'a person' => [['success' => true, 'action' => 'submit', 'score' => 0.9], true],
            'just enough' => [['success' => true, 'action' => 'submit', 'score' => 0.5], true],
            'a whole one' => [['success' => true, 'action' => 'submit', 'score' => 1], true],
            'just below' => [['success' => true, 'action' => 'submit', 'score' => 0.49], false],
            'none at all' => [['success' => true, 'action' => 'submit', 'score' => 0], false],
            'a score in words' => [['success' => true, 'action' => 'submit', 'score' => '0.9'], false],
            'no score' => [['success' => true, 'action' => 'submit'], false],
            'another action' => [['success' => true, 'action' => 'login', 'score' => 0.9], false],
            'no action' => [['success' => true, 'score' => 0.9], false],
            'not a success' => [['success' => false, 'action' => 'submit', 'score' => 0.9], false],
        ];
    }

    /**
     * @param  array<string,mixed>  $reply
     */
    #[DataProvider('scores')]
    public function test_recaptcha_v3_lets_through_a_score_from_the_config_up(array $reply, bool $passes): void
    {
        Http::fake(['*' => Http::response($reply)]);

        $this->assertSame($passes, $this->make(RecaptchaV3::class)->verify($this->request('g-recaptcha-response', 'answer')));
    }

    public function test_the_score_to_reach_comes_from_the_config(): void
    {
        config(['atrium-captcha.recaptcha_v3.score' => 0.95]);
        Http::fake(['*' => Http::response(['success' => true, 'action' => 'submit', 'score' => 0.9])]);

        $this->assertFalse($this->make(RecaptchaV3::class)->verify($this->request('g-recaptcha-response', 'answer')));
    }
}
