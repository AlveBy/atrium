<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat;

use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Modules\ModuleSettings;

/**
 * Modules → Chat, for each site: one site may chat and another not.
 */
final class ChatSettings extends ModuleSettings
{
    public const NEVER = 'never';

    public const OFFLINE = 'offline';

    public const ALWAYS = 'always';

    public bool $perSite = true;

    public function description(): string
    {
        return __('atrium-chat::chat.settings.description');
    }

    public function fields(): array
    {
        return [
            CheckboxField::make('enabled')->label(__('atrium-chat::chat.settings.enabled'))
                ->hint(__('atrium-chat::chat.settings.enabled_hint'))->default(false),
            TextField::make('button')->label(__('atrium-chat::chat.settings.button'))
                ->hint(__('atrium-chat::chat.settings.button_hint'))->rules(['max:40']),
            SelectField::make('corner')->label(__('atrium-chat::chat.settings.corner'))->default('right')->required()
                ->options(['right' => __('atrium-chat::chat.settings.corners.right'), 'left' => __('atrium-chat::chat.settings.corners.left')]),
            TextareaField::make('greeting')->label(__('atrium-chat::chat.settings.greeting'))
                ->hint(__('atrium-chat::chat.settings.greeting_hint'))->rows(2)->rules(['max:500']),
            TextareaField::make('offline_text')->label(__('atrium-chat::chat.settings.offline_text'))
                ->hint(__('atrium-chat::chat.settings.offline_text_hint'))->rows(2)->rules(['max:500']),
            SelectField::make('ask_contact')->label(__('atrium-chat::chat.settings.ask_contact'))->default(self::OFFLINE)->required()
                ->options([
                    self::NEVER => __('atrium-chat::chat.settings.ask.never'),
                    self::OFFLINE => __('atrium-chat::chat.settings.ask.offline'),
                    self::ALWAYS => __('atrium-chat::chat.settings.ask.always'),
                ]),
            TextareaField::make('privacy')->label(__('atrium-chat::chat.settings.privacy'))
                ->hint(__('atrium-chat::chat.settings.privacy_hint'))->rows(2)->rules(['max:1000']),
            NumberField::make('retention_days')->label(__('atrium-chat::chat.settings.retention_days'))
                ->hint(__('atrium-chat::chat.settings.retention_days_hint'))->default(180)->rules(['integer', 'min:1', 'max:3650']),
        ];
    }
}
