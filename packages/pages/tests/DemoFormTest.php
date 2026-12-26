<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Modules\Modules;
use Atrium\Forms\FormsServiceProvider;
use Atrium\Forms\Models\Form;
use Atrium\Pages\Models\Page;
use Atrium\Pages\PagesServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabaseState;

/**
 * The demo with forms: its example form stands on the Contacts page.
 */
final class DemoFormTest extends TestCase
{
    /**
     * On MySQL and PostgreSQL the whole suite shares one database, migrated
     * for whichever class came first: without the forms tables. Each side
     * migrates afresh.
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
        return [...parent::getPackageProviders($app), FormsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', [PagesServiceProvider::MODULE, 'alveby/atrium-forms']);
    }

    public function test_the_forms_demo_comes_first_and_contacts_show_its_form(): void
    {
        $this->seedDemo();

        $page = Page::query()->where('code', 'contacts')->sole();
        $text = $page->getTranslations('content');

        $this->assertEquals([
            'version' => 1,
            'sections' => [[
                'id' => 's1',
                'settings' => ['width' => 'full', 'tone' => 'plain'],
                'columns' => [
                    [
                        'id' => 'c1',
                        'settings' => ['span' => 5],
                        'screens' => ['tablet' => ['span' => 12]],
                        'blocks' => [['id' => 'b1', 'type' => 'text', 'settings' => ['html' => $text]]],
                    ],
                    [
                        'id' => 'c2',
                        'settings' => ['span' => 7],
                        'screens' => ['tablet' => ['span' => 12]],
                        'blocks' => [['id' => 'b2', 'type' => 'form', 'settings' => ['form' => Form::query()->where('code', 'callback')->value('id'), 'modal' => false]]],
                    ],
                ],
            ]],
        ], $page->layout);
        $this->assertEqualsCanonicalizing(['en', 'de', 'ru'], array_keys($page->getTranslations('name')));

        $this->get('/contacts')
            ->assertOk()
            ->assertSee('<h1>Contacts</h1>', false)
            ->assertSee('12 Market Street')
            ->assertSee('<form id="form-callback"', false)
            ->assertSee('Your name');
        $this->get('/about')->assertOk()->assertDontSee('atrium-form', false);

        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);

        $this->get('/de/contacts')->assertOk()->assertSee('Altstadt')->assertSee('Ihr Name')->assertDontSee('Old Town');
    }

    public function test_the_editor_of_the_form_names_the_page_it_stands_on(): void
    {
        $this->seedDemo();

        $page = Page::query()->where('code', 'contacts')->sole();

        $this->actingAs($this->admin(), 'admin')
            ->getJson('/admin/forms/'.Form::query()->value('id').'/builder/builder/usage')
            ->assertOk()
            ->assertJsonPath('places.0.title', 'Contacts')
            ->assertJsonPath('places.0.url', url("admin/pages/{$page->id}/edit"))
            ->assertJsonCount(1, 'places');
    }

    public function test_a_demo_without_the_callback_form_leaves_contacts_a_text(): void
    {
        Form::query()->create(['name' => 'Another', 'code' => 'another']);

        $this->seedDemo();

        $this->assertNull(Page::query()->where('code', 'contacts')->value('layout'));
        $this->get('/contacts')->assertOk()->assertSee('12 Market Street')->assertDontSee('atrium-form', false);
    }

    /**
     * Every installed module's demo, as `atrium:install --demo` fills it.
     */
    private function seedDemo(): void
    {
        $modules = app(Modules::class);

        foreach ($modules->dependencyOrder($modules->installed()) as $module) {
            $modules->seedDemo($module);
        }
    }
}
