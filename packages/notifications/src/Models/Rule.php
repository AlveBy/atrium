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
use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Fields\BelongsToManyField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Validation\ValidationException;

/**
 * "When these events happen, tell these channels." A rule speaks with the
 * rights of the administrator who made it: an event about records they may
 * not see sends nothing.
 *
 * @property int $id
 * @property int $site_id
 * @property string $name
 * @property list<string> $events
 * @property string|null $template
 * @property bool $active
 * @property int|null $created_by
 * @property-read AdminUser|null $author
 * @property-read Collection<int,Channel> $channels
 * @property-read string $events_label
 */
class Rule extends Model implements Administrable
{
    use BelongsToSite, InteractsWithAdmin;

    protected $table = 'notification_rules';

    protected $fillable = ['name', 'events', 'template', 'active'];

    protected $appends = ['events_label'];

    protected $attributes = ['active' => true];

    protected function casts(): array
    {
        return [
            'events' => 'array',
            'active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(static function (Rule $rule): void {
            $rule->created_by ??= auth((string) config('atrium.auth.guard', 'admin'))->id();
        });
    }

    /**
     * @return BelongsTo<AdminUser,$this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    /**
     * @return BelongsToMany<Channel,$this>
     */
    public function channels(): BelongsToMany
    {
        return $this->belongsToMany(Channel::class, 'notification_rule_channel', 'notification_rule_id', 'notification_channel_id');
    }

    /**
     * Whether the author may still see what $occurrence is about: an active
     * administrator with the right to view its module. An event outside the
     * modules (no module) is for superadministrators only.
     */
    public function allows(Occurrence $occurrence): bool
    {
        $author = $this->author;

        if ($author === null || ! $author->is_active) {
            return false;
        }

        return $occurrence->module === null
            ? $author->isSuperadmin()
            : $author->hasAdminPermission($occurrence->module.'.view');
    }

    protected function getEventsLabelAttribute(): string
    {
        $labels = self::eventOptions();

        return implode(', ', array_map(static fn (string $key): string => $labels[$key] ?? $key, (array) $this->events));
    }

    /**
     * Every event a rule can pick, from the catalogue: key => label.
     *
     * @return array<string,string>
     */
    private static function eventOptions(): array
    {
        return array_map(static fn ($event): string => $event->labelText(), app(Events::class)->all());
    }

    /**
     * The events must be in the catalogue and the channels of this site.
     */
    public function transformAdminData(array $data): array
    {
        $errors = [];
        $unknown = array_diff((array) ($data['events'] ?? []), array_keys(self::eventOptions()));

        if ($unknown !== []) {
            $errors['events'] = __('atrium-notifications::notifications.errors.events', ['events' => implode(', ', $unknown)]);
        }

        $channels = array_unique(array_map('intval', (array) ($data['channels'] ?? [])));

        if (Channel::query()->whereKey($channels)->count() !== count($channels)) {
            $errors['channels'] = __('atrium-notifications::notifications.errors.channels');
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }

    public static function getAdminLabel(): string
    {
        return __('atrium-notifications::notifications.modules.rules');
    }

    public static function getAdminCreateLabel(): string
    {
        return __('atrium-notifications::notifications.create.rule');
    }

    public static function isContentModule(): bool
    {
        return false;
    }

    public static function getAdminRoutePrefix(): string
    {
        return 'notification_rules';
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label(__('atrium::fields.standard.active'))->default(true),
            TextField::make('name')->label(__('atrium-notifications::notifications.fields.name'))->required()->maxLength(255),
            MultiSelectField::make('events')->label(__('atrium-notifications::notifications.fields.events'))
                ->required()->minItems(1)->options(self::eventOptions())->searchable(),
            BelongsToManyField::make('channels')->label(__('atrium-notifications::notifications.fields.channels'))
                ->model(Channel::class)->required()->minItems(1),
            TextareaField::make('template')->label(__('atrium-notifications::notifications.fields.template_text'))->rows(5)->maxLength(4000)
                ->hint(__('atrium-notifications::notifications.hints.template_text')),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('id')->label(__('atrium::fields.standard.id'))->sortable(),
            TextColumn::make('name')->label(__('atrium-notifications::notifications.fields.name'))->sortable()->searchable(),
            TextColumn::make('events_label')->label(__('atrium-notifications::notifications.fields.events')),
            BooleanColumn::make('active')->label(__('atrium::fields.standard.active')),
        ];
    }
}
