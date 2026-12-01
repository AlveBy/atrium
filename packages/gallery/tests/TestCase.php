<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests;

use Atrium\Admin\AtriumServiceProvider;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\PublicUrl;
use Atrium\Admin\Support\Sites;
use Atrium\Gallery\GalleryServiceProvider;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Theme\ThemeServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\ServiceProvider as InertiaServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Tighten\Ziggy\ZiggyServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [
            InertiaServiceProvider::class,
            ZiggyServiceProvider::class,
            AtriumServiceProvider::class,
            ThemeServiceProvider::class,
            GalleryServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];
        $config->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $config->set('app.name', 'Harbour Studio');
        // CI runs the suite against MySQL and PostgreSQL too: the texts are
        // JSON columns, read differently by each.
        $target = env('DB_CONNECTION');
        $config->set('database.default', in_array($target, ['mysql', 'pgsql'], true) ? $target : 'testing');
        // As in an application: deleting an album takes its items with it.
        $config->set('database.connections.testing.foreign_key_constraints', true);
        $config->set('atrium.demo', false);
        $config->set('atrium.modules', ['alveby/atrium-gallery']);
        $config->set('atrium.auth.two_factor.enabled', false);
        $config->set('atrium.dashboard.timings.enabled', false);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        PublicUrl::forgetPaths();
        Storage::fake('public');
        // No test reaches the video services: each says what they answer.
        Http::preventStrayRequests();
    }

    /**
     * On MySQL and PostgreSQL the whole suite shares one database, set up by
     * whichever package's tests run first: the gallery tables come with these.
     */
    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function admin(): AdminUser
    {
        $admin = AdminUser::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'is_active' => true,
        ]);

        $admin->forceFill(['is_superadmin' => true])->save();

        return $admin;
    }

    /**
     * @param  array<int,string>  $permissions
     */
    protected function editor(array $permissions, string $email = 'editor@example.com'): AdminUser
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => $email, 'password' => 'secret-password', 'is_active' => true]);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Role of '.$email, 'permissions' => $permissions]));

        return $user->fresh() ?? $user;
    }

    /**
     * @return array{0:Site,1:Site}
     */
    protected function twoSites(): array
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['de']]);
        $sites->flush();

        return [$sites->default(), $second];
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    protected function album(string $name, string $code, array $attributes = []): Album
    {
        return Album::query()->create(['name' => ['en' => $name], 'code' => ['en' => $code], ...$attributes]);
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    protected function item(Album $album, array $attributes): Item
    {
        return Item::query()->create(['album_id' => $album->id, ...$attributes]);
    }

    /**
     * A picture on the uploads disk, as the upload leaves it.
     */
    protected function picture(string $path, int $width, int $height, string $type = 'jpeg'): string
    {
        $image = imagecreatetruecolor($width, $height);
        ob_start();
        ('image'.$type)($image);
        Storage::disk('public')->put($path, (string) ob_get_clean());

        return '/storage/'.$path;
    }

    /**
     * The bytes of a small JPEG, as a video service would send them.
     */
    protected function jpeg(int $width = 480, int $height = 360): string
    {
        $image = imagecreatetruecolor($width, $height);
        ob_start();
        imagejpeg($image);

        return (string) ob_get_clean();
    }

    protected function root(): string
    {
        return rtrim(url('/'), '/');
    }
}
