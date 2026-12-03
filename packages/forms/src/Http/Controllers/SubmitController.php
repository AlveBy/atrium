<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Http\Controllers;

use Atrium\Admin\Captcha\CaptchaManager;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Choices\Choices;
use Atrium\Forms\Choices\Offer;
use Atrium\Forms\Mail\SubmissionMail;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Support\SpamGuard;
use Atrium\Forms\Targets\NotSaved;
use Atrium\Forms\Targets\RecordSaver;
use Atrium\Forms\Targets\Target;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * A visitor sends a form: anti-spam, the form's own rules, the record in the
 * form's module when it has one, the submission is stored, mailed and told to
 * the event catalogue. A browser goes back to the page, to the form; a request
 * that wants JSON gets JSON.
 */
final class SubmitController
{
    public function __invoke(Request $request, ContentLanguages $languages, Choices $choices, RecordSaver $records): RedirectResponse|JsonResponse
    {
        $code = $request->route('code');

        // The site's own form only: Form belongs to sites.
        $form = Form::query()->where('code', $code)->where('active', true)->with('fields')->firstOrFail();

        $spam = SpamGuard::check($request);

        // A bot that filled the trap is told it worked and learns nothing.
        if ($spam === SpamGuard::HONEYPOT) {
            return self::sent($request, $form);
        }

        if ($spam === SpamGuard::TOO_FAST) {
            throw self::failed($request, $form, ['form' => __('atrium-forms::forms.public.too_fast')]);
        }

        $offers = $choices->of($form, app()->getLocale());
        $rules = [];
        $attributes = [];
        $messages = [];

        foreach ($form->fields as $field) {
            $offer = $offers[$field->name] ?? null;
            $above = $offer?->parent === null ? null : $request->input("fields.{$offer->parent}");

            $rules["fields.{$field->name}"] = $field->publicRules($offer, $above);
            $attributes["fields.{$field->name}"] = mb_strtolower((string) $field->label);

            if ($offer?->parent !== null) {
                $messages["fields.{$field->name}.in"] = __('atrium-forms::forms.validation.not_under', [
                    'parent' => $form->fields->pluck('label', 'name')[$offer->parent],
                ]);
            }
        }

        // The site's captcha, when one is on and the form asks it.
        if ($form->usesCaptcha()) {
            $rules = [...$rules, ...app(CaptchaManager::class)->rules()];
        }

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            throw self::failed($request, $form, $validator->errors()->toArray());
        }

        $default = $languages->default();
        $values = [];
        $data = [];

        foreach ($form->fields as $field) {
            $value = $request->input("fields.{$field->name}");
            $value = $field->type === 'checkbox' ? (bool) $value : (is_scalar($value) ? trim((string) $value) : null);
            $values[$field->name] = $value;

            $data[] = [
                'name' => $field->name,
                'type' => $field->type,
                // In the default language: the one the site's staff read.
                'label' => $field->getTranslation('label', $default),
                // A chosen record is kept by its name, not its number.
                'value' => is_string($value) ? (($offers[$field->name] ?? null)?->label($value) ?? $value) : $value,
            ];
        }

        // Before the submission: a value the module refuses sends the visitor
        // back to the form, and nothing is kept.
        $record = $this->record($request, $form, $records, $values, $offers);

        $submission = new FormSubmission;
        $submission->forceFill([
            'form_id' => $form->id,
            'form_name' => $form->name,
            'data' => $data,
            'record' => $record,
            'locale' => app()->getLocale(),
            'page_url' => Str::limit((string) $request->headers->get('referer'), 2000, ''),
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ])->save();

        self::mail($form, $submission);

        // What listens to the catalogue (webhooks, rules) must not turn a
        // stored submission into an error the visitor sends again.
        rescue(static fn () => Hook::fire('atrium.forms.submitted', $submission));

        return self::sent($request, $form);
    }

    /**
     * Writes the record of a form that has a module. When that fails for a
     * reason the visitor cannot put right, the submission is kept all the
     * same and says why.
     *
     * @param  array<string,mixed>  $values
     * @param  array<string,Offer>  $offers
     * @return array{module:string,id?:int|string,error?:string}|null
     */
    private function record(Request $request, Form $form, RecordSaver $records, array $values, array $offers): ?array
    {
        $target = Target::from($form->target);

        if ($target === null) {
            return null;
        }

        try {
            return ['module' => $target->module, 'id' => $records->save($target, $values, $offers)->getKey()];
        } catch (ValidationException $exception) {
            throw self::failed($request, $form, $exception->errors());
        } catch (NotSaved $exception) {
            report($exception);

            return ['module' => $target->module, 'error' => $exception->getMessage()];
        }
    }

    /**
     * Where the errors of one form go: forms on the same page keep their own.
     */
    public static function errorBag(string $code): string
    {
        return "form-{$code}";
    }

    private static function mail(Form $form, FormSubmission $submission): void
    {
        $recipients = $form->recipientList();

        if ($recipients === []) {
            return;
        }

        // A mail server that is down must not lose the submission: it is
        // stored already and stays in the admin.
        try {
            Mail::to($recipients)->locale(config('app.locale'))->send(new SubmissionMail($submission));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private static function sent(Request $request, Form $form): RedirectResponse|JsonResponse
    {
        $message = filled($form->success_message) ? $form->success_message : __('atrium-forms::forms.public.sent');

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, ...self::captcha($form)]);
        }

        return back()->with('atrium-forms.sent', $form->code)->withFragment('form-'.$form->code);
    }

    /**
     * Back to the form with its errors and what the visitor typed, less the
     * form's time and the captcha (a used captcha is not asked again); JSON
     * gets 422 with the errors and a new captcha.
     *
     * @param  array<string,mixed>  $errors
     */
    public static function failed(Request $request, Form|string $form, array $errors): ValidationException
    {
        $code = $form instanceof Form ? $form->code : $form;
        $exception = ValidationException::withMessages($errors)->errorBag(self::errorBag($code));

        $exception->response = $request->expectsJson()
            ? response()->json(['message' => $exception->getMessage(), 'errors' => $exception->errors(), ...self::captcha($form)], 422)
            : redirect()->to(url()->previous().'#form-'.$code)
                ->withErrors($exception->errors(), self::errorBag($code))
                ->withInput($request->except([SpamGuard::TIME_FIELD, ...CaptchaManager::INPUTS]));

        return $exception;
    }

    /**
     * Every answer uses the captcha up: a page that stays (the script) is
     * sent a new one with the reply.
     *
     * @return array{captcha?:string}
     */
    private static function captcha(Form|string $form): array
    {
        $captcha = app(CaptchaManager::class);

        return $form instanceof Form && $form->usesCaptcha() && $captcha->enabled() ? ['captcha' => (string) $captcha->widget()] : [];
    }
}
