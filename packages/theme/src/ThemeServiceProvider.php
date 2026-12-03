<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LandingTemplates;
use Atrium\Admin\Builder\SectionLibrary;
use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Contracts\Sitemapable;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\PublicUrl;
use Atrium\Admin\Support\RecordUrls;
use Atrium\Admin\Support\Sitemap;
use Atrium\Admin\Support\Sites;
use Atrium\Admin\Templates\Templates;
use Atrium\Theme\Builder\Blocks\ButtonBlock;
use Atrium\Theme\Builder\Blocks\CalculatorBlock;
use Atrium\Theme\Builder\Blocks\CardBlock;
use Atrium\Theme\Builder\Blocks\FaqBlock;
use Atrium\Theme\Builder\Blocks\FilterBlock;
use Atrium\Theme\Builder\Blocks\GalleryBlock;
use Atrium\Theme\Builder\Blocks\ListBlock;
use Atrium\Theme\Builder\Blocks\MapBlock;
use Atrium\Theme\Builder\Blocks\PictureBlock;
use Atrium\Theme\Builder\Blocks\PricingBlock;
use Atrium\Theme\Builder\Blocks\StepsBlock;
use Atrium\Theme\Builder\Blocks\TextBlock;
use Atrium\Theme\Builder\ConditionField;
use Atrium\Theme\Builder\Visibility;
use Atrium\Theme\Errors\ErrorPages;
use Atrium\Theme\Errors\ErrorViewFinder;
use Atrium\Theme\Http\Controllers\PageController;
use Atrium\Theme\Skins\Skin;
use Atrium\Theme\Skins\Skins;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Factory;

final class ThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atrium-theme.php', 'atrium-theme');
        $this->app->singleton(Pages::class);

        // The theme's error pages, between the app's own and Laravel's.
        $this->app->extend('view', function (Factory $view): Factory {
            ErrorViewFinder::install($view, new ErrorPages);

            return $view;
        });
        $this->app->singleton(Skins::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'atrium-theme');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'atrium-theme');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Below the default priority: a package that registers a theme of the
        // same name replaces it, whichever provider boots first.
        foreach (Skins::builtIn() as $skin) {
            $this->app->make(Hooks::class)->register(Skins::REGISTRY, $skin->name, $skin, 5);
        }

        // The block types of the site builder that need no other module.
        foreach ([10 => ['text', TextBlock::class], 20 => ['picture', PictureBlock::class], 30 => ['gallery', GalleryBlock::class], 40 => ['button', ButtonBlock::class], 50 => ['map', MapBlock::class]] as $priority => [$key, $class]) {
            $this->app->make(Hooks::class)->register(BlockTypes::REGISTRY, $key, $this->app->make($class), $priority);
        }

        // The blocks that draw records of modules (Data\Sources), the
        // calculator and the blocks of ready sections (steps, plans,
        // questions), which need the application to be made.
        foreach ([52 => ListBlock::class, 54 => CardBlock::class, 56 => FilterBlock::class, 58 => CalculatorBlock::class, 60 => StepsBlock::class, 62 => PricingBlock::class, 64 => FaqBlock::class] as $priority => $class) {
            $this->app->make(Hooks::class)->register(BlockTypes::REGISTRY, $class::KEY, $this->app->make($class), $priority);
        }

        // Every block may have a condition it is shown on (Builder\Visibility).
        $this->app->make(Hooks::class)->register(BlockTypes::FIELDS, Visibility::SETTING, static fn (): Field => ConditionField::make(Visibility::SETTING)
            ->label(__('atrium-theme::builder.condition.label'))
            ->hint(__('atrium-theme::builder.condition.hint'))
            ->rows(2)
            ->withAttributes(['group' => __('atrium-theme::builder.condition.group')]));

        // The ready pages an editor starts an empty page from. One with a
        // block of a module that is not installed (the form) is not offered.
        foreach ([10 => 'product', 20 => 'event', 30 => 'business', 40 => 'lead'] as $priority => $key) {
            $this->app->make(Hooks::class)->register(LandingTemplates::REGISTRY, $key, require __DIR__."/../resources/landing/{$key}.php", $priority);
        }

        // The ready sections an editor puts into a page, by category, in the
        // order of their files. One with a block of a module that is not
        // installed (the form) is not offered.
        foreach ([10 => 'hero', 20 => 'about', 30 => 'services', 40 => 'advantages', 50 => 'steps', 60 => 'prices', 70 => 'team', 80 => 'reviews', 90 => 'faq', 100 => 'cta', 110 => 'contacts', 120 => 'footer'] as $priority => $category) {
            $this->app->make(Hooks::class)->register(SectionLibrary::CATEGORIES, $category, "atrium-theme::sections.categories.{$category}", $priority);

            foreach (require __DIR__."/../resources/sections/{$category}.php" as $key => $section) {
                $this->app->make(Hooks::class)->register(SectionLibrary::REGISTRY, $key, $section, $priority);
            }
        }

        View::composer(['atrium-theme::layout', 'atrium-theme::home', 'atrium-theme::list', 'atrium-theme::page', 'atrium-theme::skins.*'], function (\Illuminate\View\View $view): void {
            $pages = $this->app->make(Pages::class);
            $menu = [];

            foreach ($pages->prefixes() as $prefix) {
                $class = $pages->elementModels($prefix)[0] ?? $pages->sectionModels($prefix)[0];
                $menu[] = ['label' => $pages->label($class), 'url' => $pages->indexUrl($prefix), 'prefix' => $prefix];
            }

            $view->with([
                'menu' => $menu,
                'siteName' => $this->app->make(Sites::class)->current()->name ?: config('app.name'),
                'homeUrl' => $pages->homeUrl(),
                'themeStyles' => self::styles(),
                'skin' => $this->app->make(Skins::class)->current(),
            ]);
        });

        // Every error page, the app's own included, knows the site and its
        // language, even for an address that matched no route.
        View::composer(['errors::*', 'atrium-theme::components.error-page'], function (\Illuminate\View\View $view): void {
            $pages = new ErrorPages;

            if ($pages->themed()) {
                $view->with($pages->prepare());
            }
        });

        // The templates an editor picks for a record: the theme's own, and
        // the current skin's before them.
        $this->callAfterResolving(Templates::class, function (Templates $templates): void {
            $templates->roots(function (): array {
                $skin = $this->app->make(Skins::class)->current();

                return [...($skin === null ? [] : ["{$skin->views}::skins.{$skin->name}."]), 'atrium-theme::'];
            });
        });

        $this->admin();

        // After every provider and the app's own routes: a route the app
        // defines itself is matched first, and an app's own "/" stays.
        $this->app->booted(fn () => $this->registerRoutes());

        $this->callAfterResolving(Sitemap::class, function (Sitemap $sitemap): void {
            $sitemap->extend(
                fn (): iterable => $this->sitemapRecords(),
                fn (Model $record, string $language): ?string => $this->sitemapUrl($record, $language),
            );
        });

        // A cached record's card carries its page, worked out once.
        $this->callAfterResolving(RecordCache::class, function (RecordCache $cache): void {
            // atrium:cache:warm opens the home page and the first page of every list.
            $cache->warmUsing(function (string $language): array {
                $pages = $this->app->make(Pages::class);
                $urls = [$pages->homeUrl($language)];

                foreach ($pages->prefixes() as $prefix) {
                    $urls[] = $pages->indexUrl($prefix, $language);
                }

                return $urls;
            });

            $cache->extend('theme', function (Collection $models): array {
                $pages = $this->app->make(Pages::class);
                $first = $models->first();

                // Only the modules whose pages the theme draws.
                if ($first === null || ($rule = PublicUrl::ruleFor($first::class)) === null || $rule['prefix'] === '' || ! Route::has('atrium.theme.page')) {
                    return [];
                }

                $data = [];
                $pages->preloadLinks($models);

                try {
                    foreach ($models as $record) {
                        $data[$record->getKey()] = (new RecordView($record, $pages))->toArray();
                    }
                } finally {
                    $pages->forgetLinks();
                }

                return $data;
            });
        });

        // Other modules (menus, search) ask the core for a record's page;
        // the pages under a prefix are the theme's.
        $this->callAfterResolving(RecordUrls::class, function (RecordUrls $urls): void {
            $urls->extend(function (Model $record, ?string $language): string|false|null {
                if (($rule = PublicUrl::ruleFor($record::class)) === null || $rule['prefix'] === '') {
                    return null;
                }

                return $this->app->make(Pages::class)->url($record, $language) ?? false;
            });
        });

        $flush = function (string $event, array $payload): void {
            $record = $payload[0] ?? null;

            if ($record instanceof Model && ! $record instanceof Sitemapable && PublicUrl::ruleFor($record::class) !== null) {
                $this->app->make(Sitemap::class)->flush();
                PublicUrl::forgetMemo();
            }
        };

        Event::listen('eloquent.saved: *', $flush);
        Event::listen('eloquent.deleted: *', $flush);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/atrium-theme.php' => config_path('atrium-theme.php'),
            ], 'atrium-theme-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/atrium-theme'),
            ], 'atrium-theme-views');

            // The error pages as a start for the app's own, Laravel's way:
            // resources/views/errors wins over the theme and stays the app's.
            $this->publishes([
                __DIR__.'/../resources/views/errors' => resource_path('views/errors'),
            ], 'atrium-errors');

            // The skins' fonts. atrium:install publishes the panel's
            // assets with --force, and these with them.
            $this->publishes([
                Skin::fontsDirectory() => public_path(Skin::FONTS_PATH),
            ], ['atrium-theme-assets', 'atrium-assets']);
        }
    }

    /**
     * The stylesheet goes inline: one request less, and nothing to publish.
     */
    public static function styles(): string
    {
        return once(static fn (): string => File::get(__DIR__.'/../resources/css/theme.css'));
    }

    /**
     * The "Themes and templates" screen. A template writes into many modules
     * at once, and a theme changes the whole site: superadmins only, the
     * menu entry included.
     */
    private function admin(): void
    {
        $config = $this->app['config'];
        $config->push('atrium.superadmin_routes', 'admin.designs.');

        if (! in_array('admin.designs.index', array_column($config->array('atrium.menu', []), 'route'), true)) {
            $config->push('atrium.menu', ['label' => 'atrium-theme::designs.menu', 'route' => 'admin.designs.index', 'icon' => 'swatch']);
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/admin.php');
    }

    private function registerRoutes(): void
    {
        if (! config('atrium-theme.routes', true) || $this->app->routesAreCached()) {
            return;
        }

        $prefixes = $this->app->make(Pages::class)->prefixes();
        $hasHome = collect(Route::getRoutes()->getRoutes())
            ->contains(fn (RoutingRoute $route): bool => $route->uri() === '/' && in_array('GET', $route->methods(), true));

        Route::middleware('web')->group(function () use ($prefixes, $hasHome): void {
            Route::localized(function () use ($prefixes, $hasHome): void {
                if (! $hasHome) {
                    Route::get('/', [PageController::class, 'home'])->name('atrium.theme.home');
                }

                if ($prefixes === []) {
                    return;
                }

                $pattern = implode('|', array_map(static fn (string $prefix): string => preg_quote($prefix, '#'), $prefixes));

                Route::get('{prefix}', [PageController::class, 'index'])
                    ->where('prefix', $pattern)
                    ->name('atrium.theme.index');

                Route::get('{prefix}/{path}', [PageController::class, 'show'])
                    ->where(['prefix' => $pattern, 'path' => '.+'])
                    ->name('atrium.theme.page');
            });
        });
    }

    /**
     * Records of the modules with pages that do not list themselves in the
     * sitemap (Sitemapable modules do).
     *
     * @return iterable<Model>
     */
    private function sitemapRecords(): iterable
    {
        $pages = $this->app->make(Pages::class);

        foreach ($pages->modules() as $module) {
            foreach (array_keys($module) as $class) {
                if (! is_subclass_of($class, Sitemapable::class)) {
                    yield from $pages->visible($class)->lazy();
                }
            }
        }
    }

    /**
     * A record that is not translated has one page, in the default language.
     */
    private function sitemapUrl(Model $record, string $language): ?string
    {
        $pages = $this->app->make(Pages::class);

        if (! $pages->isTranslatable($record, 'code') && $language !== $this->app->make(ContentLanguages::class)->default()) {
            return null;
        }

        return $pages->url($record, $language);
    }
}
