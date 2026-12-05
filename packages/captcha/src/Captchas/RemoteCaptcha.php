<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Admin\Captcha\ExplainsFailure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;

/**
 * A captcha of an outside service: the visitor's browser loads the
 * service's script, which puts its answer into a field of the form, and the
 * server asks the service whether that answer is good, with the secret key.
 *
 * The widget is drawn by a small script of its own, so that a form sent
 * without reloading the page gets a new one: the forms' script fires
 * `atrium-captcha:reset` on the `.atrium-captcha` box after every answer.
 * The service's script is loaded once however many forms the page has.
 */
abstract class RemoteCaptcha implements CaptchaDriver, ExplainsFailure
{
    private const SCRIPT = <<<'JS'
(function (me) {
    var c = CONFIG, place = me.previousElementSibling, box = me.closest('.atrium-captcha') || me.parentNode, id;
    if (!document.querySelector('script[data-atrium-captcha="' + c.api + '"]')) {
        var s = document.createElement('script');
        s.src = c.script;
        s.async = true;
        s.setAttribute('data-atrium-captcha', c.api);
        document.head.appendChild(s);
    }
    function ready(then) {
        var api = window[c.api];
        if (api && api[c.execute ? 'execute' : 'render']) { then(api); } else { setTimeout(function () { ready(then); }, 100); }
    }
    function draw(api) {
        if (c.execute) {
            api.ready(function () { api.execute(c.execute, { action: 'submit' }).then(function (token) { place.value = token; }); });
        } else {
            id = api.render(place, c.options);
        }
    }
    ready(draw);
    if (c.execute) { setInterval(function () { ready(draw); }, 90000); }
    box.addEventListener('atrium-captcha:reset', function (event) {
        event.preventDefault();
        ready(function (api) { if (c.execute) { draw(api); } else { api.reset(id); } });
    });
})(document.currentScript);
JS;

    private string $failure = 'atrium-captcha::captcha.failed';

    final public function __construct(protected readonly string $siteKey, protected readonly string $secretKey) {}

    /** The field of the form the service's answer comes in. */
    abstract public function field(): string;

    /** Where the server checks the answer. */
    abstract protected function verifyUrl(): string;

    /** The address of the service's script, for a page in that language ("pt-BR"). */
    abstract protected function script(string $language): string;

    /** What the service's script is called in the browser (window.turnstile). */
    abstract protected function api(): string;

    /**
     * What the widget is drawn with: the options of the script's render(),
     * or `execute` with the site key for a captcha that shows nothing.
     *
     * @return array<string,mixed>
     */
    protected function browser(string $language): array
    {
        return ['options' => ['sitekey' => $this->siteKey]];
    }

    /** The element the widget is drawn in. */
    protected function place(): string
    {
        return '<div></div>';
    }

    /**
     * What the server sends to the service.
     *
     * @return array<string,mixed>
     */
    protected function payload(string $answer, Request $request): array
    {
        return ['secret' => $this->secretKey, 'response' => $answer, 'remoteip' => $request->ip()];
    }

    /**
     * Whether the service's reply lets the form through.
     *
     * @param  array<mixed>  $reply
     */
    protected function passed(array $reply): bool
    {
        return ($reply['success'] ?? null) === true;
    }

    public function widget(): HtmlString
    {
        $language = str_replace('_', '-', app()->getLocale());
        $config = ['script' => $this->script($language), 'api' => $this->api(), ...$this->browser($language)];
        $nonce = Vite::cspNonce();

        return new HtmlString(
            $this->place()
            .'<script'.($nonce === null ? '' : ' nonce="'.e($nonce).'"').'>'
            .str_replace('CONFIG', (string) json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES), self::SCRIPT)
            .'</script>'
        );
    }

    public function verify(Request $request): bool
    {
        $this->failure = 'atrium-captcha::captcha.failed';
        $answer = $request->input($this->field());

        if (! is_string($answer) || $answer === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(config()->integer('atrium-captcha.timeout'))->post($this->verifyUrl(), $this->payload($answer, $request));
        } catch (ConnectionException) {
            return $this->unanswered();
        }

        $reply = $response->json();

        return $response->successful() && is_array($reply) ? $this->passed($reply) : $this->unanswered();
    }

    public function failure(): string
    {
        return $this->failure;
    }

    /**
     * The service did not answer: refused, unless the site lets such forms
     * through (atrium-captcha.fail_open). The keys stay out of the log.
     */
    private function unanswered(): bool
    {
        $open = config()->boolean('atrium-captcha.fail_open');

        Log::warning('The captcha service did not answer; the form was '.($open ? 'let through' : 'refused').'.', ['captcha' => class_basename($this)]);

        if ($open) {
            return true;
        }

        $this->failure = 'atrium-captcha::captcha.unavailable';

        return false;
    }
}
