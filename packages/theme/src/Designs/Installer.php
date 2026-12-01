<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Designs;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\History\ActivityLog;
use Atrium\Admin\History\Trash;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Hooks\Refused;
use Atrium\Admin\Models\Activity;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Models\TrashedRecord;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\RecordDeleter;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Skins\Skins;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Puts a theme or a site template on the current site, and takes it off
 * again.
 *
 * A theme switches the public look of the site. A template creates records
 * and settings (SiteWriter) and may switch the look too. Nothing the site
 * has is changed: plan() tells beforehand what will happen, and what was
 * done is kept (SiteInstall), so undo() removes what the install made and
 * brings the previous look back.
 *
 * Where the themes and templates come from is the registry's business
 * (Skins::REGISTRY, SiteTemplate::REGISTRY), not the installer's.
 */
final class Installer
{
    public const THEME = 'theme';

    public const TEMPLATE = 'template';

    public function __construct(
        private readonly Hooks $hooks,
        private readonly Skins $skins,
        private readonly Sites $sites,
        private readonly Modules $modules,
        private readonly ContentLanguages $languages,
        private readonly Settings $settings,
        private readonly Trash $trash,
        private readonly RecordDeleter $deleter,
    ) {}

    /**
     * The registered site templates by name.
     *
     * @return array<string,SiteTemplate>
     */
    public function templates(): array
    {
        return array_filter($this->hooks->registered(SiteTemplate::REGISTRY), static fn (mixed $template): bool => $template instanceof SiteTemplate);
    }

    /**
     * What installing would do to the current site. Nothing is saved.
     *
     * "theme": null when the look is not touched, else its status ("switch",
     * "same", or "missing": not installed) and the names. "missing": the
     * modules the template needs and does not find; with any of them it
     * cannot be installed. "changes": how many things would change.
     *
     * @return array{theme:array{status:string,from:string,to:string}|null,records:list<array{type:string,label:string,status:string}>,settings:list<array{type:string,label:string,status:string}>,missing:list<string>,changes:int}
     */
    public function plan(string $kind, string $name): array
    {
        $this->onCurrentSite();
        [$template, $theme] = $this->target($kind, $name);
        $missing = $this->missing($template);
        $account = ['records' => [], 'settings' => []];

        if ($template !== null && $missing === []) {
            // A template is told not to save in a preview; the transaction
            // makes sure of it.
            DB::beginTransaction();

            try {
                $writer = $this->writer(preview: true);
                $template->write($writer);
                $account = $writer->account();
            } finally {
                DB::rollBack();
            }
        }

        $look = $this->look($this->sites->current(), $theme);
        $changes = [...$account['records'], ...$account['settings']];

        return [
            'theme' => $look,
            ...$account,
            'missing' => $missing,
            'changes' => count(array_filter($changes, static fn (array $entry): bool => in_array($entry['status'], ['new', 'restore'], true)))
                + (($look['status'] ?? null) === 'switch' ? 1 : 0),
        ];
    }

    /**
     * Install on the current site, whole or not at all.
     *
     * @throws ValidationException a module is missing, or nothing would change
     */
    public function install(string $kind, string $name, ?AdminUser $admin = null): SiteInstall
    {
        $this->onCurrentSite();
        [$template, $theme, $title] = $this->target($kind, $name);
        $missing = $this->missing($template);

        if ($missing !== []) {
            throw ValidationException::withMessages(['install' => __('atrium-theme::designs.blocked', ['modules' => implode(', ', $missing)])]);
        }

        return $this->whole(function () use ($kind, $name, $admin, $template, $theme, $title): SiteInstall {
            // One install at a time on a site: two would both find it empty.
            $site = Site::query()->lockForUpdate()->findOrFail($this->sites->current()->id);
            $look = null;

            // The look first: what the template writes may ask the skin for
            // the names of the modules.
            if ($theme !== null && ($this->look($site, $theme)['status'] ?? null) === 'switch') {
                $look = ['from' => $site->getAttributes()['skin'] ?? null, 'to' => $theme];
                $site->forceFill(['skin' => $theme])->save();
            }

            $writer = $this->writer(preview: false);
            $template?->write($writer);
            $changes = ['theme' => $look, ...$writer->changes()];

            if ($changes['theme'] === null && $changes['records'] === [] && $changes['settings'] === []) {
                throw ValidationException::withMessages(['install' => __('atrium-theme::designs.nothing')]);
            }

            return SiteInstall::query()->create([
                'site_id' => $site->id,
                'kind' => $kind,
                'name' => $name,
                'title' => $title,
                'changes' => $changes,
                'admin_user_id' => $admin?->getKey(),
                'admin_name' => $admin?->name,
            ]);
        });
    }

    /**
     * What undoing an install of the current site would do.
     *
     * Of a record: "trash", "delete" (its module has no trash, and nobody
     * changed it), "keep" (changed and without a trash, or its module is
     * gone) or "gone" already; "edited" when it was changed since. Of a
     * setting: "reset" to what it was, or "kept" when changed since. Of the
     * look: "restore", or "keep" when another was chosen since.
     *
     * @return array{theme:array{status:string,from:string,to:string}|null,records:list<array{type:string,label:string,status:string,edited:bool}>,settings:list<array{type:string,label:string,status:string}>}
     */
    public function removal(SiteInstall $install): array
    {
        $this->onCurrentSite($install);
        $records = [];
        $settings = [];

        foreach ($install->changes['records'] as $made) {
            [$record, $status] = $this->fate($made);
            $model = $made['model'];

            $records[] = [
                'type' => $this->modules->available($model) && is_subclass_of($model, Administrable::class) ? $model::getAdminLabel() : class_basename($model),
                'label' => $made['label'],
                'status' => $status,
                'edited' => $record !== null && $this->edited($record, $made['hash']),
            ];
        }

        foreach ($install->changes['settings'] as $made) {
            $settings[] = [
                'type' => $this->modules->findByKey($made['module'])?->label() ?? $made['module'],
                'label' => $made['label'],
                'status' => $this->untouched($made) ? 'reset' : 'kept',
            ];
        }

        $look = $install->changes['theme'];

        return [
            'theme' => $look === null ? null : [
                'status' => $this->canRestore($install, $this->sites->current()) ? 'restore' : 'keep',
                'from' => $this->skins->label($this->skins->nameFor($this->sites->current())),
                'to' => $this->skins->label($this->skins->nameFor((new Site)->forceFill(['skin' => $look['from']]))),
            ],
            'records' => $records,
            'settings' => $settings,
        ];
    }

    /**
     * Take an install off the current site: what it made goes (to the trash,
     * where the module has one), its settings are reset and the look comes
     * back, unless changed since.
     *
     * @return int how many of its records stay
     */
    public function undo(SiteInstall $install): int
    {
        $this->onCurrentSite($install);

        return $this->whole(function () use ($install): int {
            $site = Site::query()->lockForUpdate()->findOrFail($install->site_id);
            // Read again under the lock: undone twice at once, once counts.
            $install = SiteInstall::query()->whereNull('undone_at')->findOrFail($install->id);
            $kept = 0;
            $trashed = [];

            // The last made goes first: a page before its parent.
            foreach (array_reverse($install->changes['records']) as $made) {
                [$record, $status] = $this->fate($made);

                if ($status === 'keep') {
                    $kept++;
                } elseif ($record !== null) {
                    try {
                        $deleted = $this->deleter->delete($record);
                    } catch (Refused) {
                        $deleted = false;
                    }

                    if (! $deleted) {
                        $kept++;
                    } elseif ($status === 'trash') {
                        $trashed[] = (int) TrashedRecord::query()->where('module', $record::getAdminRoutePrefix())->where('record_id', $record->getKey())->valueOrFail('id');
                    }
                }
            }

            foreach ($install->changes['settings'] as $made) {
                if ($this->untouched($made)) {
                    $this->settings->save($made['module'], [$made['field'] => null]);
                }
            }

            $this->takeOffLook($install, $site);
            $install->update(['undone_at' => now(), 'changes' => [...$install->changes, 'trashed' => $trashed]]);

            return $kept;
        });
    }

    /**
     * Records of other sites are out of reach from here on. An install must
     * be the current site's own, and not undone.
     */
    private function onCurrentSite(?SiteInstall $install = null): void
    {
        $this->sites->setCurrent($this->sites->current());

        abort_if($install !== null && ($install->site_id !== $this->sites->current()->id || $install->undone_at !== null), 404);
    }

    /**
     * The template (null for a theme), the theme to switch to and the name.
     *
     * @return array{SiteTemplate|null,string|null,string}
     */
    private function target(string $kind, string $name): array
    {
        if ($kind === self::THEME) {
            abort_unless($name === Skins::NEUTRAL || $this->skins->find($name) !== null, 404);

            return [null, $name, $this->skins->label($name)];
        }

        $template = $kind === self::TEMPLATE ? ($this->templates()[$name] ?? null) : null;

        abort_if($template === null, 404);

        return [$template, $template->theme(), $template->label()];
    }

    /**
     * The names of the modules a template needs and does not find.
     *
     * @return list<string>
     */
    private function missing(?SiteTemplate $template): array
    {
        $missing = [];

        foreach ($template?->modules() ?? [] as $package) {
            if (! $this->modules->isInstalled($package)) {
                $missing[] = $this->modules->find($package)?->label() ?? $package;
            }
        }

        return $missing;
    }

    /**
     * @return array{status:string,from:string,to:string}|null
     */
    private function look(Site $site, ?string $theme): ?array
    {
        if ($theme === null) {
            return null;
        }

        $current = $this->skins->nameFor($site);

        return [
            'status' => match (true) {
                $theme !== Skins::NEUTRAL && $this->skins->find($theme) === null => 'missing',
                $theme === $current => 'same',
                default => 'switch',
            },
            'from' => $this->skins->label($current),
            'to' => $this->skins->label($theme),
        ];
    }

    private function writer(bool $preview): SiteWriter
    {
        $undone = [];

        foreach (SiteInstall::query()->where('site_id', $this->sites->current()->id)->whereNotNull('undone_at')->get() as $install) {
            array_push($undone, ...($install->changes['trashed'] ?? []));
        }

        return new SiteWriter($preview, $undone, $this->sites, $this->languages, $this->settings, $this->modules, $this->trash);
    }

    /**
     * What undoing does to one record.
     *
     * @param  array{model:class-string<Model>,id:int,label:string,hash:string}  $made
     * @return array{(Model&Administrable)|null,string}
     */
    private function fate(array $made): array
    {
        if (! $this->modules->available($made['model'])) {
            return [null, 'keep'];
        }

        $record = $made['model']::query()->find($made['id']);

        if (! $record instanceof Administrable) {
            return [null, 'gone'];
        }

        if ($this->trash->enabledFor($record::class)) {
            return [$record, 'trash'];
        }

        // Without a trash a delete is for good: what somebody changed stays.
        return [$record, $this->edited($record, $made['hash']) ? 'keep' : 'delete'];
    }

    /**
     * Whether a record was changed since it was made: its row differs, or
     * the history has an edit, one of a form's fields or a menu's items too.
     *
     * @param  Model&Administrable  $record
     */
    private function edited(Model $record, string $hash): bool
    {
        return Fingerprint::of($record) !== $hash || Activity::query()
            ->where('module', $record::getAdminRoutePrefix())
            ->where('record_id', $record->getKey())
            ->where('event', ActivityLog::UPDATED)
            ->exists();
    }

    /**
     * Whether a setting still has the value the install gave it.
     *
     * @param  array{module:string,field:string,label:string,hash:string}  $made
     */
    private function untouched(array $made): bool
    {
        $declaration = $this->settings->declaration($made['module']);

        return $declaration !== null
            && Fingerprint::value($this->settings->stored($made['module'], $this->settings->siteId($declaration))[$made['field']] ?? null) === $made['hash'];
    }

    /**
     * Whether the site goes back to its earlier look: it wears the one this
     * install put on, and no later install builds on it.
     */
    private function canRestore(SiteInstall $install, Site $site): bool
    {
        $look = $install->changes['theme'];

        return $look !== null && $this->builtOn($install, $look['to']) === null && ($site->getAttributes()['skin'] ?? null) === $look['to'];
    }

    /**
     * The first later install that switched away from the look of this one.
     */
    private function builtOn(SiteInstall $install, string $look): ?SiteInstall
    {
        return SiteInstall::query()
            ->where('site_id', $install->site_id)
            ->where('id', '>', $install->id)
            ->whereNull('undone_at')
            ->orderBy('id')
            ->get()
            ->first(static fn (SiteInstall $later): bool => ($later->changes['theme']['from'] ?? null) === $look);
    }

    private function takeOffLook(SiteInstall $install, Site $site): void
    {
        $look = $install->changes['theme'];

        if ($look === null) {
            return;
        }

        $later = $this->builtOn($install, $look['to']);

        if ($later !== null) {
            // Undoing that one later then goes back past this one.
            $later->update(['changes' => array_replace_recursive($later->changes, ['theme' => ['from' => $look['from']]])]);
        } elseif ($this->canRestore($install, $site)) {
            $site->forceFill(['skin' => $look['from']])->save();
        }
    }

    /**
     * An install or an undo, whole or not at all.
     *
     * @template T
     *
     * @param  Closure():T  $work
     * @return T
     */
    private function whole(Closure $work): mixed
    {
        try {
            return DB::transaction($work);
        } catch (Throwable $e) {
            // What was read and saved meanwhile is gone with the rollback.
            $this->settings->flush();
            $this->sites->flush();

            throw $e;
        }
    }
}
