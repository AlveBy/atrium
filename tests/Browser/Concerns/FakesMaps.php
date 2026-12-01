<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Concerns;

use Atrium\Admin\Modules\Settings;
use Illuminate\Support\Facades\File;

/**
 * The map providers of the browser tests: the files of tests/Browser/Fakes/maps
 * served by the app itself in place of the tiles, the address search and the
 * scripts of the providers. Nothing leaves the machine. The keys are made up.
 */
trait FakesMaps
{
    /**
     * Runs the test with the app pointed at the stand-ins.
     *
     * @param  array<string,string>  $env  more lines for the app's .env, or other ones
     */
    protected function withFakeMaps(callable $test, array $env = []): void
    {
        File::copyDirectory(base_path('tests/Browser/Fakes/maps'), public_path('dusk-maps'));
        // Settings are cached, and the cache outlives the database of a test.
        app(Settings::class)->flush();

        try {
            $this->withEnv([
                'ATRIUM_MAPS_TILES' => '/dusk-maps/tile.svg?{z}/{x}/{y}',
                'ATRIUM_MAPS_SEARCH' => '/dusk-maps/search.json',
                'ATRIUM_MAPS_YANDEX_SCRIPT' => '/dusk-maps/yandex.js',
                'ATRIUM_MAPS_GOOGLE_SCRIPT' => '/dusk-maps/google.js',
                ...$env,
            ], $test);
        } finally {
            File::deleteDirectory(public_path('dusk-maps'));
            app(Settings::class)->flush();
        }
    }

    /** The provider the site chose on the "Maps" screen, and its key. */
    protected function chooseMaps(string $provider, string $key = ''): void
    {
        app(Settings::class)->save('maps', [
            'provider' => $provider,
            ...($key === '' ? [] : ["{$provider}_api_key" => $key]),
        ]);
    }
}
