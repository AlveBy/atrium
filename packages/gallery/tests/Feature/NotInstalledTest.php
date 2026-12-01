<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Gallery\Tests\TestCase;
use Atrium\Theme\Builder\Blocks\GalleryBlock;
use Illuminate\Support\Facades\Route;

/**
 * Required with Composer but not installed with atrium:module:install: the
 * gallery is nowhere, neither in the panel nor on the site.
 */
final class NotInstalledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', []);
    }

    public function test_the_module_stays_out_of_the_panel_and_the_site(): void
    {
        $this->actingAs($this->admin(), 'admin')->get('/admin/gallery_albums')->assertNotFound();
        $this->get('/gallery')->assertNotFound();

        $this->assertFalse(Route::has('admin.gallery.video'));
        $this->postJson('/admin/gallery/video')->assertNotFound();
    }

    public function test_the_page_builder_keeps_the_themes_gallery(): void
    {
        $this->assertInstanceOf(GalleryBlock::class, app(BlockTypes::class)->get('gallery'));
    }
}
