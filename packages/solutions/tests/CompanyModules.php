<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests;

use Atrium\Gallery\GalleryServiceProvider;
use Atrium\Menus\MenusServiceProvider;

/**
 * The modules of the company website on top of the law firm's: the
 * gallery for the projects and the menus.
 */
trait CompanyModules
{
    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), GalleryServiceProvider::class, MenusServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', [...self::MODULES, 'alveby/atrium-gallery', 'alveby/atrium-menus']);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        foreach (['gallery', 'menus'] as $package) {
            $this->loadMigrationsFrom(dirname(__DIR__, 2).'/'.$package.'/database/migrations');
        }
    }
}
