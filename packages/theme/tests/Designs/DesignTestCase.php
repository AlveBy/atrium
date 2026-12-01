<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Designs;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Module;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Designs\SiteWriter;
use Atrium\Theme\Tests\Fixtures\Designs\BannerSettings;
use Atrium\Theme\Tests\Fixtures\Designs\Note;
use Atrium\Theme\Tests\Fixtures\Designs\NoteSettings;
use Atrium\Theme\Tests\Fixtures\Designs\Tag;
use Atrium\Theme\Tests\Fixtures\Designs\Template;
use Atrium\Theme\Tests\TestCase;
use Closure;

abstract class DesignTestCase extends TestCase
{
    protected const NOTES = 'acme/atrium-notes';

    protected const BANNERS = 'acme/atrium-banners';

    protected function setUp(): void
    {
        parent::setUp();

        Tag::$keep = false;

        $modules = app(Modules::class);
        $modules->add(new Module(name: self::NOTES, resources: [Note::class, Tag::class], settings: NoteSettings::class, key: 'notes', title: 'Notebook'));
        $modules->add(new Module(name: self::BANNERS, settings: BannerSettings::class, key: 'banners', title: 'Banners'));
        config(['atrium.modules' => [self::NOTES, self::BANNERS], 'atrium-theme.skin' => null]);
    }

    protected function installer(): Installer
    {
        return app(Installer::class);
    }

    /**
     * Register a template that writes what $writes does.
     *
     * @param  Closure(SiteWriter):void  $writes
     * @param  array<int,string>  $modules
     */
    protected function template(Closure $writes, array $modules = [], ?string $theme = null, string $name = 'starter', string $label = 'Starter', ?string $picture = null): void
    {
        app(Hooks::class)->register(SiteTemplate::REGISTRY, $name, new Template($writes, $modules, $theme, $label, $picture));
    }

    /**
     * Two notes, one under the other, a shared tag, a setting of the site
     * and a shared one; the clinic look.
     */
    protected function starter(?string $theme = 'clinic'): void
    {
        $this->template(function (SiteWriter $writer): void {
            $home = $this->note($writer, 'home', 'Home');
            $this->note($writer, 'about', 'About', $home);
            $writer->create(new Tag(['code' => 'news', 'name' => 'News']), Tag::query()->where('code', 'news'), 'News');
            $writer->settings('notes', ['motto' => 'Hello']);
            $writer->settings('banners', ['banner' => 'Sale']);
        }, theme: $theme);
    }

    protected function note(SiteWriter $writer, string $code, string $name, ?Note $parent = null): ?Note
    {
        return $writer->create(
            new Note(['code' => $code, 'name' => $name, 'parent_id' => $parent?->id]),
            Note::query()->where('code', $code),
            $name,
            static fn (Note $note) => $note->update(['body' => "About {$note->code}"]),
        );
    }

    protected function install(string $name = 'starter', string $kind = Installer::TEMPLATE): SiteInstall
    {
        return $this->installer()->install($kind, $name);
    }

    protected function secondSite(): Site
    {
        return Site::query()->create(['code' => 'second', 'name' => 'Second', 'folder' => 'second']);
    }

    protected function choose(Site $site): void
    {
        app(Sites::class)->setCurrent($site);
    }

    protected function defaultSite(): Site
    {
        return app(Sites::class)->default();
    }

    /** The look saved for a site, as the database has it. */
    protected function skinOf(Site $site): ?string
    {
        return Site::query()->findOrFail($site->id)->getAttributes()['skin'];
    }

    /**
     * The saved settings of a module, read afresh.
     *
     * @return array<string,mixed>
     */
    protected function saved(string $module, int $site = 0): array
    {
        app(Settings::class)->flush();

        return app(Settings::class)->stored($module, $site);
    }

    /**
     * @return list<string>
     */
    protected function notes(): array
    {
        return Note::query()->withoutGlobalScopes()->orderBy('id')->pluck('code')->all();
    }

    protected function superadmin(): AdminUser
    {
        $admin = AdminUser::query()->create(['name' => 'Ada', 'email' => 'ada@example.com', 'password' => 'secret-secret', 'is_active' => true]);
        $admin->forceFill(['is_superadmin' => true])->save();

        return $admin;
    }
}
