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
use Atrium\Admin\Modules\ActionFailed;
use Atrium\Admin\Modules\HasActions;
use Atrium\Admin\Modules\ModuleSettings;

/**
 * Modules → Chat, for each site: one site may chat and another not.
 */
final class ChatSettings extends ModuleSettings implements HasActions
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
            SelectField::make('transport')->label(__('atrium-chat::chat.settings.transport'))->default(Realtime::POLLING)->required()
                ->hint(__('atrium-chat::chat.settings.transport_hint'))
                ->options([
                    Realtime::POLLING => __('atrium-chat::chat.settings.transports.polling'),
                    Realtime::REVERB => __('atrium-chat::chat.settings.transports.reverb'),
                    Realtime::PUSHER => __('atrium-chat::chat.settings.transports.pusher'),
                ]),
            TextField::make('app_id')->label(__('atrium-chat::chat.settings.app_id'))
                ->hint(__('atrium-chat::chat.settings.keys_hint'))->rules(['max:100']),
            TextField::make('key')->label(__('atrium-chat::chat.settings.key'))->rules(['max:100']),
            TextField::make('secret')->label(__('atrium-chat::chat.settings.secret'))->rules(['max:200']),
            TextField::make('host')->label(__('atrium-chat::chat.settings.host'))
                ->hint(__('atrium-chat::chat.settings.host_hint'))->placeholder('ws.example.com')->rules(['max:255', 'regex:/^[a-z0-9.-]+$/i']),
            NumberField::make('port')->label(__('atrium-chat::chat.settings.port'))->rules(['integer', 'min:1', 'max:65535']),
            SelectField::make('scheme')->label(__('atrium-chat::chat.settings.scheme'))
                ->options(['https' => 'https / wss', 'http' => 'http / ws']),
            TextField::make('cluster')->label(__('atrium-chat::chat.settings.cluster'))
                ->hint(__('atrium-chat::chat.settings.cluster_hint'))->placeholder('eu')->rules(['max:20', 'regex:/^[a-z0-9-]+$/i']),
        ];
    }

    public function secrets(): array
    {
        return ['secret'];
    }

    public function actions(): array
    {
        return [['name' => 'check', 'label' => __('atrium-chat::chat.settings.check')]];
    }

    /**
     * Sends an event no one listens to, to see that the server takes the
     * keys: the answer of a wrong secret is a 401, of a wrong app a 404.
     */
    public function run(string $action): string
    {
        $status = app(Realtime::class)->send(null, ['atrium-chat-check'], [], 'check');

        if ($status === 200) {
            return __('atrium-chat::chat.settings.check_ok');
        }

        throw new ActionFailed(app(Realtime::class)->server() === null
            ? __('atrium-chat::chat.settings.check_polling')
            : __('atrium-chat::chat.settings.check_failed', ['status' => $status ?? '—']));
    }
}
