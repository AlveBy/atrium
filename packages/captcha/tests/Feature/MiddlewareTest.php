<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Captcha\Captchas\BuiltIn;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

/**
 * A form of one's own, checked by the `atrium.captcha` middleware.
 */
final class MiddlewareTest extends TestCase
{
    protected function defineRoutes($router): void
    {
        Route::middleware(['web', 'atrium.captcha'])->post('order', fn () => 'stored')->name('order');
    }

    private function token(int $secondsAgo): string
    {
        return Crypt::encrypt(['t' => now()->getTimestamp() - $secondsAgo, 'n' => 'order-'.$secondsAgo]);
    }

    public function test_a_person_gets_to_the_controller(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/order', [BuiltIn::TOKEN => $this->token(10), BuiltIn::TRAP => ''])
            ->assertOk()
            ->assertSee('stored');
    }

    public function test_a_bot_goes_back_to_the_form_with_the_error_of_the_captcha(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->from('/order-form')
            ->post('/order', [BuiltIn::TOKEN => $this->token(1)])
            ->assertRedirect('/order-form')
            ->assertSessionHasErrors(['captcha' => 'The form was sent too quickly. Wait a few seconds and send it again.']);
    }

    public function test_a_request_for_json_gets_the_errors_in_json(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->postJson('/order', [BuiltIn::TOKEN => 'forged'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['captcha' => 'The check that you are not a robot did not pass. Please try again.']);
    }

    public function test_with_the_captcha_off_every_form_gets_through(): void
    {
        $this->choose(['provider' => 'none']);

        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/order')
            ->assertOk();
    }
}
