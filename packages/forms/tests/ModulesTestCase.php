<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests;

use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Tests\Fixtures\Archive;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Country;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\Fixtures\Journal;
use Atrium\Forms\Tests\Fixtures\Region;
use Illuminate\Support\Facades\Crypt;

/**
 * A panel with modules of the application's own, for the forms that write
 * into them and take choices from them.
 */
abstract class ModulesTestCase extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.resources', [Inquiry::class, City::class, Country::class, Region::class, Archive::class, Journal::class]);
    }

    protected function setUp(): void
    {
        Inquiry::$extraRules = [];

        parent::setUp();
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Fixtures/migrations');
    }

    /**
     * A form with these fields, in order.
     *
     * @param  array<int,array<string,mixed>>  $fields  name, type and what else a field has
     * @param  array<string,string>|null  $target  module field => form field
     */
    protected function formWith(array $fields, ?array $target = null, string $module = 'inquiries', array $attributes = []): Form
    {
        $form = Form::query()->create([
            'name' => 'Request',
            'code' => 'request',
            'target' => $target === null ? null : ['module' => $module, 'fields' => $target],
            ...$attributes,
        ]);

        foreach ($fields as $index => $field) {
            FormField::query()->create(['form_id' => $form->id, 'sort' => $index * 10, 'label' => ucfirst($field['name']), ...$field]);
        }

        return $form->load('fields');
    }

    /**
     * What a visitor sends the "request" form a few seconds after it opened.
     *
     * @param  array<string,mixed>  $fields
     * @return array<string,mixed>
     */
    protected function request_(array $fields): array
    {
        return ['_form' => 'request', '_t' => Crypt::encryptString((string) (time() - 10)), 'website' => '', 'fields' => $fields];
    }

    /**
     * An administrator who may do this and nothing else.
     *
     * @param  array<int,string>  $permissions
     */
    protected function editor(array $permissions): AdminUser
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor'.AdminUser::query()->count().'@example.com', 'password' => 'secret-password', 'is_active' => true]);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Role '.AdminRole::query()->count(), 'permissions' => $permissions]));

        return $user->fresh();
    }
}
