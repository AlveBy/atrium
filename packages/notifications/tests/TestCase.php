<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\AtriumServiceProvider;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Integrations\IntegrationsServiceProvider;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Rule;
use Atrium\Notifications\NotificationsServiceProvider;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Inertia\ServiceProvider as InertiaServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Tighten\Ziggy\ZiggyServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    public const TOKEN = '123456789:AAEsecretsecretsecretsecret';

    protected function getPackageProviders($app): array
    {
        return [
            InertiaServiceProvider::class,
            ZiggyServiceProvider::class,
            AtriumServiceProvider::class,
            IntegrationsServiceProvider::class,
            NotificationsServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];
        $config->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $config->set('app.name', 'Demo site');
        $config->set('app.url', 'http://localhost');
        // CI runs the suite against MySQL and PostgreSQL too.
        $target = env('DB_CONNECTION');
        $config->set('database.default', in_array($target, ['mysql', 'pgsql'], true) ? $target : 'testing');
        $config->set('cache.default', 'array');
        $config->set('mail.default', 'array');
        $config->set('atrium.demo', false);
        $config->set('atrium.auth.two_factor.enabled', false);
        $config->set('atrium.dashboard.timings.enabled', false);
        // Installed, as atrium:module:install leaves it.
        $config->set('atrium.modules', [IntegrationsServiceProvider::MODULE, NotificationsServiceProvider::MODULE]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();
        Mail::fake();
    }

    protected function admin(bool $super = true, bool $active = true): AdminUser
    {
        $admin = AdminUser::query()->create([
            'name' => 'Admin',
            'email' => 'admin'.bin2hex(random_bytes(8)).'@example.com',
            'password' => 'secret-password',
            'is_active' => $active,
        ]);

        $admin->forceFill(['is_superadmin' => $super])->save();

        return $admin;
    }

    /**
     * @param  array<int,string>  $permissions
     */
    protected function reader(array $permissions): AdminUser
    {
        $user = $this->admin(false);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Role '.random_int(1, 99999), 'permissions' => $permissions])->id);

        return $user->fresh();
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    protected function channel(array $attributes = []): Channel
    {
        $channel = new Channel;
        $channel->forceFill([
            'name' => 'Sales chat',
            'driver' => 'telegram',
            'token' => self::TOKEN,
            'recipient' => '-1001',
            ...$attributes,
        ])->save();

        return $channel;
    }

    /**
     * @param  array<int,Channel>  $channels
     * @param  array<string,mixed>  $attributes
     */
    protected function rule(array $channels, ?AdminUser $author = null, array $attributes = []): Rule
    {
        $rule = new Rule(['name' => 'Leads', 'events' => ['notification_channels.updated'], ...$attributes]);
        $rule->created_by = ($author ?? $this->admin())->id;
        $rule->save();
        $rule->channels()->sync(array_map(static fn (Channel $channel): int => $channel->id, $channels));

        return $rule;
    }

    /**
     * @param  array<mixed>  $data
     */
    protected function occurrence(string $event = 'notification_channels.updated', ?Model $subject = null, ?string $module = 'notification_channels', array $data = ['name' => 'Ann']): Occurrence
    {
        return new Occurrence('0b6f5c1e-1111-4a5e-9f00-000000000001', $event, $subject, $module, $data, null, CarbonImmutable::now());
    }

    protected function fakeTelegram(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);
    }
}
