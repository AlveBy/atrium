<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Feature;

use Atrium\CustomFields\Tests\TestCase;
use Inertia\Testing\AssertableInertia;

/**
 * The package stays in vendor/ while its module is off: the lists of the
 * other modules open, without the buttons to screens that are not there.
 */
final class SwitchedOffTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.disabled_modules', ['alveby/atrium-custom-fields']);
    }

    public function test_a_list_opens_without_the_buttons_while_the_module_is_switched_off(): void
    {
        $this->assertFalse($this->app['router']->has('admin.custom_fields.index'));

        $this->actingAs($this->admin(), 'admin')
            ->get(route('admin.catalog_products.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('links', []));
    }
}
