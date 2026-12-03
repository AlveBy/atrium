<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Forms\Http\Controllers\SubmitController;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Support\Snippets;
use Atrium\Forms\Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/**
 * The "Captcha" box of a form: the site's captcha is asked only by the forms
 * that keep it on, and only while the forms as a whole do.
 */
final class FormCaptchaTest extends TestCase
{
    public function test_a_new_form_asks_the_captcha(): void
    {
        $form = new Form;

        $this->assertTrue($form->captcha);
        $this->assertTrue($this->contactForm()->fresh()?->captcha);
    }

    public function test_a_form_asks_it_only_while_both_it_and_the_forms_do(): void
    {
        $form = new Form(['captcha' => true]);
        $this->assertTrue($form->usesCaptcha());

        $form->captcha = false;
        $this->assertFalse($form->usesCaptcha());

        $form->captcha = true;
        config(['atrium-forms.captcha' => false]);
        $this->assertFalse($form->usesCaptcha());
    }

    public function test_a_form_with_the_captcha_off_is_sent_without_one(): void
    {
        Mail::fake();
        config(['atrium.captcha.driver' => 'image']);
        $this->contactForm(['captcha' => false]);

        $this->get('/contacts')->assertOk()->assertDontSee('name="captcha_token"', false)->assertDontSee('class="atrium-captcha"', false);
        $this->postJson('/forms/contact', $this->submission(['email' => 'nope']))->assertUnprocessable()->assertJsonMissingPath('captcha');
        $this->postJson('/forms/contact', $this->submission())->assertOk()->assertJsonMissingPath('captcha');
        $this->assertSame(1, FormSubmission::query()->count());

        $snippets = new Snippets(Form::query()->firstOrFail()->load('fields'));
        $this->assertStringNotContainsString('captcha', $snippets->markup().$snippets->fetch().$snippets->json());
    }

    public function test_the_same_form_with_it_on_is_refused_without_an_answer(): void
    {
        config(['atrium.captcha.driver' => 'image']);
        $this->contactForm(['captcha' => true]);

        $this->get('/contacts')->assertSee('name="captcha_token"', false);
        $this->postJson('/forms/contact', $this->submission())->assertUnprocessable()->assertJsonValidationErrors('captcha');
        $this->assertSame(0, FormSubmission::query()->count());
    }

    public function test_a_refusal_known_only_by_the_form_code_brings_no_captcha(): void
    {
        config(['atrium.captcha.driver' => 'image']);
        $request = Request::create('/forms/contact', 'POST', server: ['HTTP_ACCEPT' => 'application/json']);

        $answer = SubmitController::failed($request, 'contact', ['form' => 'Too many'])->response;

        $this->assertNotNull($answer);
        $this->assertSame(['message' => 'Too many', 'errors' => ['form' => ['Too many']]], json_decode((string) $answer->getContent(), true));
    }
}
