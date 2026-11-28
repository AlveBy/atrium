<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\Models\Language;
use Atrium\Menus\MenusServiceProvider;
use Atrium\Pages\Models\Page;
use Atrium\Pages\PagesServiceProvider;
use Atrium\Seo\Models\Redirect;
use Atrium\Seo\SeoServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use ReflectionClass;

/**
 * Pages with the modules that put them on the site: SEO and menus.
 */
abstract class PublishingTestCase extends TestCase
{
    /**
     * On MySQL and PostgreSQL the whole suite shares one database: it is
     * migrated again with the tables of the other modules, and once more for
     * whatever runs after.
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        RefreshDatabaseState::$migrated = false;
    }

    public static function tearDownAfterClass(): void
    {
        RefreshDatabaseState::$migrated = false;
        parent::tearDownAfterClass();
    }

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), MenusServiceProvider::class, SeoServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', [PagesServiceProvider::MODULE, 'alveby/atrium-menus', SeoServiceProvider::PACKAGE]);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        foreach ([MenusServiceProvider::class, SeoServiceProvider::class] as $provider) {
            $this->loadMigrationsFrom(dirname((string) (new ReflectionClass($provider))->getFileName(), 2).'/database/migrations');
        }
    }

    protected function german(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'sort' => 200]);
    }

    /**
     * @param  array<string,mixed>  $extra
     */
    protected function page(string $code, ?Page $parent = null, array $extra = []): Page
    {
        return Page::query()->create(['code' => $code, 'name' => ['en' => ucfirst($code)], 'parent_id' => $parent?->id, 'active' => true, ...$extra]);
    }

    protected function redirect(string $source, ?string $target, int $status = 301, bool $active = true): Redirect
    {
        return Redirect::query()->create(['source' => $source, 'target' => $target, 'status' => $status, 'active' => $active]);
    }

    /**
     * Every redirect: [target, status, active] by source, capitals first
     * whatever the database makes of them.
     *
     * @return array<string,array{0:string|null,1:int,2:bool}>
     */
    protected function redirects(): array
    {
        $redirects = Redirect::query()->withoutGlobalScopes()->get()
            ->mapWithKeys(static fn (Redirect $redirect): array => [$redirect->source => [$redirect->target, $redirect->status, $redirect->active]])
            ->all();
        ksort($redirects, SORT_STRING);

        return $redirects;
    }
}
