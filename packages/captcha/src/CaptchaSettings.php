<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Modules\ModuleSettings;

/**
 * The "Captcha" screen of the panel: every site chooses its captcha and
 * keeps the keys of the keyed ones, encrypted. A provider registered by
 * another package brings its own two fields.
 */
final class CaptchaSettings extends ModuleSettings
{
    /** What a key is made of: it goes into the page and into a request. */
    private const KEY = 'regex:/\A[A-Za-z0-9_\-]+\z/';

    public bool $perSite = true;

    public function __construct(private readonly Providers $providers) {}

    public function fields(): array
    {
        $choices = [];

        foreach ($this->providers->all() as $name => $provider) {
            $choices[$name] = $provider->label();
        }

        $fields = [
            SelectField::make('provider')->label(__('atrium-captcha::captcha.provider'))
                ->options([...$choices, SiteCaptcha::OFF => __('atrium-captcha::captcha.providers.none')])
                ->default(Providers::BUILT_IN)
                ->required()
                ->hint(__('atrium-captcha::captcha.provider_hint')),
        ];

        foreach ($this->providers->all() as $name => $provider) {
            if (! $provider->keyed()) {
                continue;
            }

            $fields[] = TextField::make("{$name}_site_key")->label(__('atrium-captcha::captcha.site_key', ['provider' => $provider->label()]))
                ->maxLength(200)
                ->rules(self::KEY)
                ->hint($provider->hint());
            $fields[] = TextField::make("{$name}_secret_key")->label(__('atrium-captcha::captcha.secret_key', ['provider' => $provider->label()]))
                ->maxLength(200)
                ->rules(self::KEY);
        }

        return $fields;
    }

    public function secrets(): array
    {
        $secrets = [];

        foreach ($this->providers->all() as $name => $provider) {
            if ($provider->keyed()) {
                $secrets = [...$secrets, "{$name}_site_key", "{$name}_secret_key"];
            }
        }

        return $secrets;
    }

    public function description(): string
    {
        return __('atrium-captcha::captcha.description');
    }
}
