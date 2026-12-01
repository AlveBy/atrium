<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions;

use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Soft;
use Atrium\Admin\Support\PublicUrl;
use Atrium\Solutions\Support\Country;
use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Designs\SiteWriter;
use Atrium\Theme\Pages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use LogicException;

/**
 * A solution as a site template of the panel: its content and its menu,
 * added to one site. The command does more, for a whole fresh project: it
 * switches the modules, names them and moves their pages.
 */
final class SolutionTemplate implements SiteTemplate
{
    private const PAGE = 'Atrium\Pages\Models\Page';

    private const MENU = 'Atrium\Menus\Models\Menu';

    private const MENU_ITEM = 'Atrium\Menus\Models\MenuItem';

    public function __construct(private readonly Solution $solution) {}

    public function label(): string
    {
        return Solution::text($this->solution->label);
    }

    public function description(): string
    {
        return Solution::text($this->solution->description);
    }

    /**
     * The solution's screenshot; its drawing, preview.svg, without one.
     */
    public function picture(): ?string
    {
        foreach ([$this->solution->screenshots['desktop'] ?? 'preview.svg', 'preview.svg'] as $name) {
            if (is_file($file = $this->solution->file($name))) {
                return $file;
            }
        }

        return null;
    }

    public function modules(): array
    {
        return $this->solution->modules;
    }

    public function theme(): ?string
    {
        return $this->solution->skin;
    }

    public function write(SiteWriter $writer): void
    {
        $class = $this->solution->seeder;

        if ($class !== null) {
            $seeder = app($class);

            if (! $seeder instanceof SolutionSeeder) {
                throw new LogicException("{$class} is not a solution seeder.");
            }

            $seeder->forSolution($this->solution, $writer->language())->into($writer);
        }

        $this->menu($writer);
    }

    /**
     * The solution's menu as the site's "header" menu, one per language of
     * the site. A site that has a header menu for a language keeps it.
     */
    private function menu(SiteWriter $writer): void
    {
        if ($this->solution->menu === []) {
            return;
        }

        if (! Soft::available(self::MENU)) {
            $writer->unavailable(app(Modules::class)->find('alveby/atrium-menus')?->label() ?? 'Menus', 'header');

            return;
        }

        $languages = $writer->languages();

        foreach ($languages as $language) {
            $several = count($languages) > 1;
            $menu = new (self::MENU)([
                'code' => 'header',
                'language' => $several ? $language : null,
                'name' => Solution::text($this->solution->label, $language),
                'active' => true,
            ]);

            $writer->create(
                $menu,
                (self::MENU)::query()->where('code', 'header')->where(static fn ($query) => $query->where('language', $language)->orWhereNull('language')),
                $several ? "header ({$language})" : 'header',
                fn (Model $menu) => $this->items($menu, $writer, $language),
            );
        }
    }

    private function items(Model $menu, SiteWriter $writer, string $language): void
    {
        $sort = 0;

        foreach ($this->solution->menu as $entry) {
            if (isset($entry['page'])) {
                $item = $this->pageItem($entry['page'], $language);
            } elseif (isset($entry['module'])) {
                $item = $this->moduleItem($entry['module'], $writer, $language);
            } else {
                $item = null;
            }

            if ($item !== null) {
                (self::MENU_ITEM)::query()->create(['menu_id' => $menu->getKey(), 'sort' => $sort += 10, 'active' => true, ...$item]);
            }
        }
    }

    /**
     * A link to a page at the root of the site, by its code.
     *
     * @return array<string,mixed>|null
     */
    private function pageItem(string $code, string $language): ?array
    {
        if (! Soft::available(self::PAGE)) {
            return null;
        }

        $page = (self::PAGE)::query()->where('code', $code)->whereNull('parent_id')->first();

        return $page === null ? null : [
            'title' => $page->getTranslation('name', $language),
            'linkable_type' => $page::class,
            'linkable_id' => $page->getKey(),
        ];
    }

    /**
     * A link to a module's list. The address is written down as the site
     * has it, with the folder of a site that lives in one.
     *
     * @return array<string,mixed>|null
     */
    private function moduleItem(string $class, SiteWriter $writer, string $language): ?array
    {
        $rule = Soft::available($class) ? PublicUrl::ruleFor($class) : null;

        if ($rule === null || $rule['prefix'] === '' || ! Route::has('atrium.theme.index')) {
            return null;
        }

        $pages = app(Pages::class);
        $root = url('/');
        $folder = $writer->site()->folder;
        $locale = app()->getLocale();
        app()->setLocale(Country::normalise($language));

        try {
            $title = $pages->label($class);
        } finally {
            app()->setLocale($locale);
        }

        return [
            'title' => $title,
            'url' => parse_url($root, PHP_URL_PATH).($folder === null ? '' : '/'.$folder).substr($pages->indexUrl($rule['prefix'], $language), strlen($root)),
        ];
    }
}
