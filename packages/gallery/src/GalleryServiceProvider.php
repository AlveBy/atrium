<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Modules\Modules;
use Atrium\Gallery\Builder\AlbumGalleryBlock;
use Atrium\Gallery\View\AlbumComposer;
use Atrium\Gallery\View\IndexComposer;
use Atrium\Theme\Builder\Blocks\GalleryBlock;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * The model, the /gallery pages and the migrations come from extra.atrium in
 * composer.json, once `atrium:module:install alveby/atrium-gallery` has run.
 */
final class GalleryServiceProvider extends ServiceProvider
{
    public const MODULE = 'alveby/atrium-gallery';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atrium-gallery.php', 'atrium-gallery');
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'atrium-gallery');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'atrium-gallery');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/atrium-gallery.php' => config_path('atrium-gallery.php'),
            ], 'atrium-gallery-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/atrium-gallery'),
            ], 'atrium-gallery-views');

            $this->publishes([
                __DIR__.'/../lang' => $this->app->langPath('vendor/atrium-gallery'),
            ], 'atrium-gallery-lang');
        }

        View::composer('atrium-gallery::index', IndexComposer::class);
        View::composer('atrium-gallery::album', AlbumComposer::class);

        // Required but not installed: no tables, so no upload and no albums
        // to put in a page.
        if (! $this->app->make(Modules::class)->isInstalled(self::MODULE)) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/admin.php');

        // The theme draws the site; without it there is no block to extend.
        // A higher priority than the theme's takes the place of its block.
        if (class_exists(GalleryBlock::class)) {
            $this->app->make(Hooks::class)->register(BlockTypes::REGISTRY, 'gallery', new AlbumGalleryBlock, 31);
        }
    }
}
