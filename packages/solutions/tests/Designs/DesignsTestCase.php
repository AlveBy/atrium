<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Designs;

use Atrium\Admin\History\Trash;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Sites;
use Atrium\Solutions\Solution;
use Atrium\Solutions\Solutions;
use Atrium\Solutions\Tests\TestCase;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Designs\SiteWriter;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Solutions put on one site from the panel.
 */
abstract class DesignsTestCase extends TestCase
{
    /** A folder for the solutions a test makes up. */
    protected string $root = '';

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().'/atrium-design-'.bin2hex(random_bytes(4));
        mkdir($this->root);
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->root);

        parent::tearDown();
    }

    protected function law(): Solution
    {
        return app(Solutions::class)->find('law');
    }

    /**
     * @param  array<string,mixed>  $with
     */
    protected function solution(array $with = []): Solution
    {
        return new Solution(...['name' => 'probe', 'path' => $this->root, 'label' => ['en' => 'Probe'], ...$with]);
    }

    protected function writer(bool $preview = false): SiteWriter
    {
        return new SiteWriter($preview, [], app(Sites::class), app(ContentLanguages::class), app(Settings::class), app(Modules::class), app(Trash::class));
    }

    /**
     * Content languages of the project, the first one the default.
     */
    protected function languages(string ...$codes): void
    {
        Language::query()->update(['is_default' => false, 'active' => false]);

        foreach ($codes as $sort => $code) {
            Language::query()->updateOrCreate(['code' => $code], ['name' => $code, 'active' => true, 'is_default' => $sort === 0, 'sort' => ($sort + 1) * 10]);
        }

        app(ContentLanguages::class)->flush();
    }

    /**
     * Pick a new site in a folder of its own.
     */
    protected function secondSite(): Site
    {
        $site = Site::query()->create(['code' => 'second', 'name' => 'Second', 'folder' => 'second']);
        app(Sites::class)->setCurrent($site);

        return $site;
    }

    protected function install(string $name = 'law'): SiteInstall
    {
        return app(Installer::class)->install(Installer::TEMPLATE, $name);
    }

    /**
     * @return array{theme:array{status:string,from:string,to:string}|null,records:list<array{type:string,label:string,status:string}>,settings:list<array{type:string,label:string,status:string}>,missing:list<string>,changes:int}
     */
    protected function plan(string $name = 'law'): array
    {
        return app(Installer::class)->plan(Installer::TEMPLATE, $name);
    }

    /**
     * "label: status" of each record of an account, in order.
     *
     * @param  array<int,array{label:string,status:string}>  $records
     * @return list<string>
     */
    protected function outcomes(array $records): array
    {
        return array_values(array_map(static fn (array $record): string => "{$record['label']}: {$record['status']}", $records));
    }
}
