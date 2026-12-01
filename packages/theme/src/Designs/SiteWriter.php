<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Designs;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\History\Trash;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Models\TrashedRecord;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Scopes\TrashScope;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Sites;
use Atrium\Admin\Traits\BelongsToSite;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Writes a site template into the current site, and keeps the account of it:
 * what is new, what the site has already and keeps, and what is left out.
 * Nothing the site has is ever changed. In a preview nothing is saved, and
 * the account is the same.
 *
 * Statuses of a record: "new", "restore" (an undone install put it in the
 * trash, and it comes back), "kept" (the site has it), "trashed" (in the
 * trash, and it stays there), "shared" (the site is one of several, and the
 * record would show on all of them), "unavailable" (its module is not
 * installed). Of a setting: "new", "kept", "shared", "unavailable".
 */
final class SiteWriter
{
    /** @var list<array{type:string,label:string,status:string}> */
    private array $records = [];

    /** @var list<array{type:string,label:string,status:string}> */
    private array $values = [];

    /** @var list<array{record:Model,label:string}> */
    private array $created = [];

    /** @var list<array{module:string,field:string,label:string}> */
    private array $set = [];

    /** Records of a preview: they get ids no record has. */
    private int $unsaved = 0;

    /**
     * @param  array<int,int>  $undone  the trash entries earlier undone installs made
     */
    public function __construct(
        public readonly bool $preview,
        private readonly array $undone,
        private readonly Sites $sites,
        private readonly ContentLanguages $contentLanguages,
        private readonly Settings $settings,
        private readonly Modules $modules,
        private readonly Trash $trash,
    ) {}

    /** The site being written. */
    public function site(): Site
    {
        return $this->sites->current();
    }

    /**
     * The content languages of the site.
     *
     * @return array<int,string>
     */
    public function languages(): array
    {
        return $this->contentLanguages->codes();
    }

    /** The site's main language. */
    public function language(): string
    {
        return $this->contentLanguages->default();
    }

    /**
     * Create a record, unless the site has it: then that one is given back,
     * unchanged. $same is the query that finds it (by its code, say); the
     * trash is looked into too. $parts adds what belongs to a new record
     * alone, the fields of a form or the items of a menu.
     *
     * Null when the record is left out: it would be shared by all sites.
     *
     * @template T of Model&Administrable
     *
     * @param  T  $record
     * @param  Builder<T>  $same
     * @param  (Closure(T):void)|null  $parts
     * @return T|null
     */
    public function create(Model $record, Builder $same, string $label, ?Closure $parts = null): ?Model
    {
        $existing = (clone $same)->first();

        if ($existing !== null) {
            $this->note($record, $label, 'kept');

            return $existing;
        }

        $trashed = (clone $same)->withoutGlobalScope(TrashScope::class)->first();

        if ($trashed !== null) {
            $this->takeBack($trashed, $label);

            return $trashed;
        }

        if ($this->sites->isMultisite() && ! in_array(BelongsToSite::class, class_uses_recursive($record), true)) {
            $this->note($record, $label, 'shared');

            return null;
        }

        $this->note($record, $label, 'new');

        if ($this->preview) {
            return $record->forceFill([$record->getKeyName() => -++$this->unsaved]);
        }

        $record->save();

        if ($parts !== null) {
            $parts($record);
        }

        $this->created[] = ['record' => $record, 'label' => $label];

        return $record;
    }

    /**
     * Set values of a module's settings for the site. A value saved before
     * stays, and so does a setting that applies to every site when there are
     * several.
     *
     * @param  string  $module  the module's key, "forms"
     * @param  array<string,mixed>  $values  field => value
     */
    public function settings(string $module, array $values): void
    {
        $declaration = $this->settings->declaration($module);
        $labels = [];

        foreach ($declaration?->fields() ?? [] as $field) {
            $labels[$field->getName()] = $field->getLabel();
        }

        $new = [];

        foreach ($values as $name => $value) {
            $label = $labels[$name] ?? "{$module}.{$name}";

            if ($declaration === null || ! isset($labels[$name])) {
                $status = 'unavailable';
            } elseif (! $declaration->perSite && $this->sites->isMultisite()) {
                $status = 'shared';
            } else {
                $saved = $this->settings->stored($module, $this->settings->siteId($declaration))[$name] ?? null;
                $status = $saved === null || $saved === '' ? 'new' : 'kept';
            }

            $this->values[] = ['type' => $this->modules->findByKey($module)?->label() ?? $module, 'label' => $label, 'status' => $status];

            if ($status === 'new') {
                $new[$name] = $value;
                $this->set[] = ['module' => $module, 'field' => $name, 'label' => $label];
            }
        }

        if (! $this->preview && $new !== []) {
            $this->settings->save($module, $new);
        }
    }

    /**
     * Something the template has and this site cannot take: a menu without
     * the menus module.
     */
    public function unavailable(string $type, string $label): void
    {
        $this->records[] = ['type' => $type, 'label' => $label, 'status' => 'unavailable'];
    }

    /**
     * @return array{records:list<array{type:string,label:string,status:string}>,settings:list<array{type:string,label:string,status:string}>}
     */
    public function account(): array
    {
        return ['records' => $this->records, 'settings' => $this->values];
    }

    /**
     * What was made, as the log of installs keeps it. Read after the whole
     * template is written: a later record may touch an earlier one.
     *
     * @return array{records:list<array{model:class-string<Model>,id:int,label:string,hash:string}>,settings:list<array{module:string,field:string,label:string,hash:string}>}
     */
    public function changes(): array
    {
        $records = [];
        $settings = [];

        foreach ($this->created as ['record' => $record, 'label' => $label]) {
            $records[] = ['model' => $record::class, 'id' => (int) $record->getKey(), 'label' => $label, 'hash' => Fingerprint::of($record)];
        }

        foreach ($this->set as $setting) {
            $declaration = $this->settings->declaration($setting['module']);
            $value = $declaration === null ? null : ($this->settings->stored($setting['module'], $this->settings->siteId($declaration))[$setting['field']] ?? null);
            $settings[] = [...$setting, 'hash' => Fingerprint::value($value)];
        }

        return ['records' => $records, 'settings' => $settings];
    }

    /**
     * A record found in the trash: it comes back when it is there because an
     * install was undone, otherwise somebody threw it away, and it stays.
     *
     * @param  Model&Administrable  $record
     */
    private function takeBack(Model $record, string $label): void
    {
        $entry = TrashedRecord::query()
            ->where('module', $record::getAdminRoutePrefix())
            ->where('record_id', $record->getKey())
            ->whereKey($this->undone)
            ->first();

        $this->note($record, $label, $entry === null ? 'trashed' : 'restore');

        if ($entry !== null && ! $this->preview) {
            $this->trash->restore($entry, $record);
            $this->created[] = ['record' => $record, 'label' => $label];
        }
    }

    private function note(Model&Administrable $record, string $label, string $status): void
    {
        $this->records[] = ['type' => $record::getAdminLabel(), 'label' => $label, 'status' => $status];
    }
}
