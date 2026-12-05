<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Models;

use Atrium\Admin\Columns\BooleanColumn;
use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Atrium\Notifications\Actions\ConnectReplies;
use Atrium\Notifications\Actions\SendTest;
use Atrium\Notifications\Drivers\Drivers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/**
 * Where messages go: a Telegram bot and its chats, a Slack webhook, a
 * WhatsApp number. The token is encrypted with the application key, never
 * shown again once saved, and an empty field on edit keeps it.
 *
 * @property int $id
 * @property int $site_id
 * @property string $name
 * @property string $driver
 * @property string|null $token
 * @property string|null $reply_secret
 * @property string|null $recipient
 * @property string|null $sender
 * @property string|null $template
 * @property bool $active
 * @property-read string $driver_label
 */
class Channel extends Model implements Administrable
{
    use BelongsToSite, InteractsWithAdmin;

    protected $table = 'notification_channels';

    protected $fillable = ['name', 'driver', 'token', 'reply_secret', 'recipient', 'sender', 'template', 'active'];

    protected $hidden = ['token', 'reply_secret'];

    protected $appends = ['driver_label'];

    protected $attributes = ['active' => true];

    protected function casts(): array
    {
        return [
            'token' => 'encrypted',
            'reply_secret' => 'encrypted',
            'active' => 'boolean',
        ];
    }

    /**
     * The chats, channels or phone numbers of a list typed one per line or
     * separated by commas.
     *
     * @return list<string>
     */
    public static function split(string $list): array
    {
        return array_values(array_filter((array) preg_split('/[\s,;]+/', $list), static fn (mixed $item): bool => $item !== ''));
    }

    /**
     * @return list<string>
     */
    public function recipients(): array
    {
        return self::split((string) $this->recipient);
    }

    protected function getDriverLabelAttribute(): string
    {
        return app(Drivers::class)->find($this->driver)?->label() ?? $this->driver;
    }

    /**
     * The token is kept when the field comes empty, and what the messenger
     * needs is checked here: the fields do not change with the messenger.
     */
    public function transformAdminData(array $data): array
    {
        foreach (['token', 'reply_secret'] as $secret) {
            if ($this->exists && blank($data[$secret] ?? null)) {
                unset($data[$secret]);
            }
        }

        $driver = app(Drivers::class)->find($data['driver'] ?? $this->driver);
        $errors = $driver === null
            ? ['driver' => __('atrium-notifications::notifications.errors.driver')]
            : $driver->check([
                'token' => $this->exists ? $this->token : null,
                'recipient' => $this->recipient,
                'sender' => $this->sender,
                'template' => $this->template,
                ...$data,
            ]);

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }

    public static function getAdminLabel(): string
    {
        return __('atrium-notifications::notifications.modules.channels');
    }

    public static function getAdminCreateLabel(): string
    {
        return __('atrium-notifications::notifications.create.channel');
    }

    public static function isContentModule(): bool
    {
        return false;
    }

    public static function getAdminRoutePrefix(): string
    {
        return 'notification_channels';
    }

    public static function getAdministrationActions(): array
    {
        return [
            SendTest::make('send-test')->label(__('atrium-notifications::notifications.actions.test')),
            ConnectReplies::make('connect-replies')->label(__('atrium-notifications::notifications.actions.connect')),
        ];
    }

    public static function getAdministrationFields(): array
    {
        $drivers = array_map(static fn ($driver): string => $driver->label(), app(Drivers::class)->all());

        return [
            CheckboxField::make('active')->label(__('atrium::fields.standard.active'))->default(true),
            TextField::make('name')->label(__('atrium-notifications::notifications.fields.name'))->required()->maxLength(255),
            SelectField::make('driver')->label(__('atrium-notifications::notifications.fields.driver'))->required()->options($drivers),
            TextField::make('token')->label(__('atrium-notifications::notifications.fields.token'))->password()->maxLength(2000)
                ->hint(__('atrium-notifications::notifications.hints.token')),
            TextField::make('reply_secret')->label(__('atrium-notifications::notifications.fields.reply_secret'))->password()->maxLength(200)
                ->hint(__('atrium-notifications::notifications.hints.reply_secret')),
            TextareaField::make('recipient')->label(__('atrium-notifications::notifications.fields.recipient'))->rows(3)->maxLength(1000)
                ->hint(__('atrium-notifications::notifications.hints.recipient')),
            TextField::make('sender')->label(__('atrium-notifications::notifications.fields.sender'))->maxLength(100)
                ->hint(__('atrium-notifications::notifications.hints.sender')),
            TextField::make('template')->label(__('atrium-notifications::notifications.fields.template'))->maxLength(200)
                ->hint(__('atrium-notifications::notifications.hints.template')),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('id')->label(__('atrium::fields.standard.id'))->sortable(),
            TextColumn::make('name')->label(__('atrium-notifications::notifications.fields.name'))->sortable()->searchable(),
            TextColumn::make('driver_label')->label(__('atrium-notifications::notifications.fields.driver')),
            BooleanColumn::make('active')->label(__('atrium::fields.standard.active')),
        ];
    }
}
