<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Http\Controllers;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Skins\Skin;
use Atrium\Theme\Skins\Skins;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "Themes and templates": what packages offer for a site, what installing it
 * would change, the install and its undo. Everything is about the site
 * picked in the panel's header. Superadmins only: a template writes into
 * many modules at once.
 */
final class DesignController extends Controller
{
    /** Pictures the screen can show. */
    private const PICTURES = ['svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp'];

    public function __construct(
        private readonly Installer $installer,
        private readonly Skins $skins,
        private readonly Modules $modules,
        private readonly Sites $sites,
    ) {}

    public function index(): Response
    {
        $site = $this->sites->current();
        $installs = SiteInstall::query()->where('site_id', $site->id)->whereNull('undone_at')->latest('id')->get();
        $current = $this->skins->nameFor($site);
        $themes = [];
        $templates = [];

        foreach ([...array_keys($this->skins->all()), Skins::NEUTRAL] as $name) {
            $themes[] = [...$this->theme($name), 'inUse' => $name === $current];
        }

        foreach ($this->installer->templates() as $name => $template) {
            $templates[] = [
                ...$this->template($name, $template),
                'added' => $installs->contains(static fn (SiteInstall $install): bool => $install->kind === Installer::TEMPLATE && $install->name === $name),
            ];
        }

        return Inertia::render('Admin/Designs/Index', [
            'themes' => $themes,
            'templates' => $templates,
            'installs' => $installs->map(fn (SiteInstall $install): array => $this->entry($install))->values()->all(),
            'labels' => $this->labels(),
        ]);
    }

    public function show(string $kind, string $name): Response
    {
        $plan = $this->installer->plan($kind, $name);
        // plan() has answered 404 for a name nothing is registered under.
        $design = $kind === Installer::THEME ? $this->theme($name) : $this->template($name, $this->installer->templates()[$name]);

        return Inertia::render('Admin/Designs/Show', [
            'kind' => $kind,
            'design' => $design,
            'plan' => $plan,
            'labels' => $this->labels(),
        ]);
    }

    public function install(Request $request, string $kind, string $name): RedirectResponse
    {
        // The site the preview was made for: another may have been picked in
        // another tab since.
        $site = (int) $request->validate(['site_id' => ['required', 'integer']])['site_id'];

        if ($site !== $this->sites->current()->id) {
            return $this->otherSite();
        }

        $admin = $request->user(config('atrium.auth.guard', 'admin'));
        $install = $this->installer->install($kind, $name, $admin instanceof AdminUser ? $admin : null);

        return to_route('admin.designs.index')->with('success', __('atrium-theme::designs.installed_flash', ['title' => $install->title]));
    }

    public function removal(SiteInstall $install): Response
    {
        $plan = $this->installer->removal($install);

        return Inertia::render('Admin/Designs/Undo', [
            'install' => $this->entry($install),
            'plan' => $plan,
            'labels' => $this->labels(),
        ]);
    }

    public function undo(SiteInstall $install): RedirectResponse
    {
        if ($install->site_id !== $this->sites->current()->id) {
            return $this->otherSite();
        }

        $kept = $this->installer->undo($install);

        return to_route('admin.designs.index')->with(
            $kept === 0 ? 'success' : 'warning',
            __($kept === 0 ? 'atrium-theme::designs.undone_flash' : 'atrium-theme::designs.undone_kept', ['title' => $install->title, 'count' => $kept]),
        );
    }

    private function otherSite(): RedirectResponse
    {
        return to_route('admin.designs.index')->with('error', __('atrium-theme::designs.other_site'));
    }

    /**
     * A theme as the screen shows it: a skin, or the neutral look.
     *
     * @return array{name:string,label:string,description:string,picture:string|null,brings:list<string>}
     */
    private function theme(string $name): array
    {
        $skin = $this->skins->find($name);

        return [
            'name' => $name,
            'label' => $this->skins->label($name),
            'description' => $skin === null ? (string) __('atrium-theme::skins.neutral.description') : $skin->description(),
            'picture' => $this->picture($skin === null ? dirname(__DIR__, 3).'/resources/skins/neutral/preview.svg' : $skin->picture()),
            'brings' => $skin === null ? [(string) __('atrium-theme::designs.system_look')] : $this->brings($skin),
        ];
    }

    /**
     * @return list<string>
     */
    private function brings(Skin $skin): array
    {
        $brings = [(string) __('atrium-theme::designs.'.$skin->scheme)];

        if ($skin->fonts !== []) {
            $brings[] = (string) __('atrium-theme::designs.fonts', ['fonts' => implode(', ', $skin->fontNames())]);
        }

        if ($skin->hasView('home')) {
            $brings[] = (string) __('atrium-theme::designs.own_home');
        }

        if ($skin->hasView('list') || $skin->hasView('page')) {
            $brings[] = (string) __('atrium-theme::designs.own_pages');
        }

        return $brings;
    }

    /**
     * @return array{name:string,label:string,description:string,picture:string|null,modules:list<array{label:string,installed:bool}>,theme:string|null}
     */
    private function template(string $name, SiteTemplate $template): array
    {
        $modules = [];

        foreach ($template->modules() as $package) {
            $modules[] = ['label' => $this->modules->find($package)?->label() ?? $package, 'installed' => $this->modules->isInstalled($package)];
        }

        $theme = $template->theme();

        return [
            'name' => $name,
            'label' => $template->label(),
            'description' => $template->description(),
            'picture' => $this->picture($template->picture()),
            'modules' => $modules,
            // A theme nobody registered is not one the template brings.
            'theme' => $theme !== null && ($theme === Skins::NEUTRAL || $this->skins->find($theme) !== null) ? $this->skins->label($theme) : null,
        ];
    }

    /**
     * @return array{id:int,kind:string,title:string,date:string|null,by:string|null}
     */
    private function entry(SiteInstall $install): array
    {
        return [
            'id' => (int) $install->getKey(),
            'kind' => $install->kind,
            'title' => $install->title,
            'date' => $install->created_at?->toIso8601String(),
            'by' => $install->admin_name,
        ];
    }

    /**
     * A picture file inside the page: the files of a package are not
     * published anywhere.
     */
    private function picture(?string $file): ?string
    {
        $type = $file === null ? null : (self::PICTURES[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? null);

        return $type === null || ! is_file($file) ? null : "data:{$type};base64,".base64_encode((string) file_get_contents($file));
    }

    /**
     * @return array<array-key,mixed>
     */
    private function labels(): array
    {
        return (array) trans('atrium-theme::designs');
    }
}
