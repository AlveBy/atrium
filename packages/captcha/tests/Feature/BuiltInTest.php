<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Captcha\Captchas\BuiltIn;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The check without keys: a field people do not see, and the time.
 */
final class BuiltInTest extends TestCase
{
    private ?BuiltIn $builtIn = null;

    private function builtIn(): BuiltIn
    {
        return $this->builtIn ??= app(BuiltIn::class);
    }

    /**
     * @return array{t:int,n:string}
     */
    private function drawn(string $html): array
    {
        $this->assertSame(1, preg_match('/name="atrium_captcha" value="([^"]+)"/', $html, $match));

        return Crypt::decrypt(html_entity_decode($match[1]));
    }

    /**
     * @param  array<string,mixed>  $extra
     */
    private function sent(mixed $token, array $extra = []): Request
    {
        return Request::create('/', 'POST', ['atrium_captcha' => $token, 'homepage' => '', ...$extra]);
    }

    public function test_the_widget_is_a_hidden_token_and_a_field_out_of_sight(): void
    {
        $this->freezeSecond();
        app()->setLocale('ru');
        $html = (string) $this->builtIn()->widget();
        $drawn = $this->drawn($html);

        $this->assertSame(now()->getTimestamp(), $drawn['t']);
        $this->assertSame(20, strlen($drawn['n']));
        $this->assertSame(
            '<input type="hidden" name="atrium_captcha" value="'.e(html_entity_decode((string) preg_replace('/.*value="([^"]+)".*/s', '$1', $html))).'">'
            .'<span style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">'
            .'<label>Оставьте это поле пустым <input type="text" name="homepage" value="" tabindex="-1" autocomplete="off"></label>'
            .'</span>',
            $html,
        );
        $this->assertNotSame($drawn['n'], $this->drawn((string) $this->builtIn()->widget())['n'], 'every form gets a token of its own');
    }

    public function test_a_page_with_the_widget_is_not_kept(): void
    {
        $this->assertTrue(app(RecordCache::class)->pageKeepable());

        $this->builtIn()->widget();

        $this->assertFalse(app(RecordCache::class)->pageKeepable());
    }

    public function test_a_person_who_took_a_few_seconds_gets_through_once(): void
    {
        $drawn = $this->drawn((string) $this->builtIn()->widget());
        $token = Crypt::encrypt($drawn);
        $this->travel(3)->seconds();

        $this->assertTrue($this->builtIn()->verify($this->sent($token)));
        $this->assertTrue(Cache::get('atrium-captcha:'.$drawn['n']));
        $this->assertSame('atrium-captcha::captcha.failed', $this->builtIn()->failure());

        $this->assertFalse($this->builtIn()->verify($this->sent($token)), 'the same form twice is a bot');
        $this->assertSame('atrium-captcha::captcha.failed', $this->builtIn()->failure());
    }

    public function test_sooner_than_the_least_seconds_is_too_fast(): void
    {
        $this->freezeSecond();
        config(['atrium-captcha.builtin.min_seconds' => 5]);
        $token = Crypt::encrypt(['t' => now()->getTimestamp() - 4, 'n' => 'quick']);

        $this->assertFalse($this->builtIn()->verify($this->sent($token)));
        $this->assertSame('atrium-captcha::captcha.too_fast', $this->builtIn()->failure());
        $this->assertFalse(Cache::has('atrium-captcha:quick'), 'a refused form may come again');

        $token = Crypt::encrypt(['t' => now()->getTimestamp() - 5, 'n' => 'in-time']);
        $this->assertTrue($this->builtIn()->verify($this->sent($token)));
    }

    public function test_later_than_the_most_minutes_is_expired(): void
    {
        $this->freezeSecond();
        config(['atrium-captcha.builtin.max_minutes' => 10]);
        $token = Crypt::encrypt(['t' => now()->getTimestamp() - 601, 'n' => 'old']);

        $this->assertFalse($this->builtIn()->verify($this->sent($token)));
        $this->assertSame('atrium-captcha::captcha.expired', $this->builtIn()->failure());

        $token = Crypt::encrypt(['t' => now()->getTimestamp() - 600, 'n' => 'just-in-time']);
        $this->assertTrue($this->builtIn()->verify($this->sent($token)));
        $this->assertSame('atrium-captcha::captcha.failed', $this->builtIn()->failure(), 'each check starts afresh');

        // Remembered as long as a form may be sent: a while later it is still used.
        $this->travel(9)->minutes();
        $this->assertTrue(Cache::has('atrium-captcha:just-in-time'));
        $this->travel(2)->minutes();
        $this->assertFalse(Cache::has('atrium-captcha:just-in-time'));
    }

    public function test_a_filled_trap_is_a_bot(): void
    {
        $token = Crypt::encrypt(['t' => now()->getTimestamp() - 10, 'n' => 'trapped']);

        $this->assertFalse($this->builtIn()->verify($this->sent($token, ['homepage' => 'https://spam.example'])));
        $this->assertSame('atrium-captcha::captcha.failed', $this->builtIn()->failure());
        $this->assertFalse($this->builtIn()->verify($this->sent($token, ['homepage' => '0'])));
        $this->assertTrue($this->builtIn()->verify(Request::create('/', 'POST', ['atrium_captcha' => $token])), 'a form without the trap at all');
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function forged(): array
    {
        return [
            'none' => [null],
            'empty' => [''],
            'not encrypted' => ['forged'],
            'a list' => [['forged']],
        ];
    }

    #[DataProvider('forged')]
    public function test_a_token_that_is_not_ours_is_refused(mixed $token): void
    {
        $this->assertFalse($this->builtIn()->verify($this->sent($token)));
        $this->assertSame('atrium-captcha::captcha.failed', $this->builtIn()->failure());
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function wrongShapes(): array
    {
        return [
            'text' => ['hello'],
            'no time' => [['n' => 'x']],
            'time as text' => [['t' => '100', 'n' => 'x']],
            'no number' => [['t' => 100]],
            'number not text' => [['t' => 100, 'n' => 5]],
        ];
    }

    #[DataProvider('wrongShapes')]
    public function test_an_encrypted_token_of_another_shape_is_refused(mixed $value): void
    {
        $this->travel(1)->hours();

        $this->assertFalse($this->builtIn()->verify($this->sent(Crypt::encrypt($value))));
    }
}
