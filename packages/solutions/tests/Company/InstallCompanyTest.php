<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Gallery\Models\Album;
use Atrium\Pages\Models\Page;
use Atrium\Solutions\Tests\CompanyTestCase;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * `atrium:solution:install company` turns a project into the company
 * website: its modules, its name, its content and its skin.
 */
final class InstallCompanyTest extends CompanyTestCase
{
    private string $root;

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        // The command edits config/atrium.php and .env: copies, never the package's.
        $this->root = sys_get_temp_dir().'/atrium-company-'.uniqid();
        mkdir($this->root.'/config', 0777, true);
        file_put_contents($this->root.'/config/atrium.php', str_replace(
            "        // 'alveby/atrium-brands',\n",
            "        'alveby/atrium-pages',\n",
            (string) file_get_contents(dirname(__DIR__, 3).'/admin/config/atrium.php'),
        ));
        file_put_contents($this->root.'/.env', "APP_NAME=Laravel\nAPP_ENV=testing\n");
        $app->useConfigPath($this->root.'/config');
        $app->useEnvironmentPath($this->root);
        // Wearing the skin publishes the theme's assets: into the copy too.
        $app->usePublicPath($this->root.'/public');
        $app['config']->set('app.name', 'Laravel');
        // The project had only pages before.
        $app['config']->set('atrium.modules', ['alveby/atrium-pages']);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->root);

        parent::tearDown();
    }

    public function test_it_sets_the_project_up_as_the_company_in_its_skin(): void
    {
        $this->artisan('atrium:solution:install', ['name' => 'company', '--locale' => 'de'])
            ->expectsOutputToContain('Wearing the company skin')
            ->expectsOutputToContain('Company website is ready')
            ->doesntExpectOutputToContain('FAIL')
            ->assertSuccessful();

        $config = (string) file_get_contents($this->root.'/config/atrium.php');
        $this->assertStringContainsString("'alveby/atrium-gallery'", $config);
        $this->assertStringContainsString("'alveby/atrium-menus'", $config);

        $env = (string) file_get_contents($this->root.'/.env');
        $this->assertStringContainsString('ATRIUM_SOLUTION=company', $env);
        $this->assertStringContainsString('APP_NAME="Brandt und Vogler Bau GmbH"', $env);
        $this->assertSame('company', config('atrium-theme.skin'));
        $this->assertDirectoryExists($this->root.'/public/vendor/atrium-theme/fonts');

        $this->assertNotNull(Page::query()->where('code', 'home')->value('layout'));
        $this->assertSame(4, Album::query()->count());
    }
}
