<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Designs;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Modules\Module;
use Atrium\Admin\Modules\Modules;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\News\Models\News;
use Atrium\Pages\Models\Page;
use Atrium\Reviews\Models\Review;
use Atrium\Solutions\Solution;
use Atrium\Solutions\SolutionTemplate;
use Atrium\Solutions\Tests\Support\ProbeSeeder;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Department;
use Atrium\Team\Models\Member;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteTemplate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use LogicException;
use ReflectionProperty;
use stdClass;

/**
 * Every solution is a site template: what it tells about itself, and what
 * installing it puts on a site.
 */
final class SolutionTemplateTest extends DesignsTestCase
{
    /** The records of the law firm: model => how many. */
    private const LAW = [
        Page::class => 10,
        Department::class => 2,
        Member::class => 6,
        News::class => 4,
        Store::class => 2,
        Form::class => 1,
        Category::class => 1,
        Question::class => 3,
        Review::class => 3,
    ];

    public function test_every_solution_is_a_site_template(): void
    {
        $templates = app(Installer::class)->templates();

        $this->assertSame(['company', 'law'], array_keys($templates));
        $this->assertInstanceOf(SolutionTemplate::class, $templates['law']);
    }

    public function test_a_package_that_registers_the_same_name_replaces_the_solution(): void
    {
        $own = new SolutionTemplate($this->solution());
        app(Hooks::class)->register(SiteTemplate::REGISTRY, 'law', $own);

        $this->assertSame($own, app(Installer::class)->templates()['law']);
    }

    /**
     * The solutions are added at priority 5: what is added before them gives
     * way, what is added from there on stays.
     */
    public function test_the_solutions_are_added_early(): void
    {
        $early = new SolutionTemplate($this->solution());
        app(Hooks::class)->filter(SiteTemplate::REGISTRY, static fn (array $templates): array => [...$templates, 'law' => $early], 4);

        $this->assertNotSame($early, app(Installer::class)->templates()['law']);

        $late = new SolutionTemplate($this->solution());
        app(Hooks::class)->filter(SiteTemplate::REGISTRY, static fn (array $templates): array => [...$templates, 'law' => $late], 5);

        $this->assertSame($late, app(Installer::class)->templates()['law']);
    }

    public function test_templates_of_other_packages_stay_beside_the_solutions(): void
    {
        $own = new SolutionTemplate($this->solution());
        app(Hooks::class)->filter(SiteTemplate::REGISTRY, static fn (array $templates): array => [...$templates, 'own' => $own], 4);

        $this->assertSame(['own', 'company', 'law'], array_keys(app(Installer::class)->templates()));
    }

    public function test_it_tells_its_name_and_purpose_in_the_panel_s_language(): void
    {
        $template = new SolutionTemplate($this->law());

        $this->assertSame('Law firm', $template->label());
        $this->assertStringStartsWith('A business law firm', $template->description());

        app()->setLocale('ru');

        $this->assertSame('Юридическая фирма', $template->label());
        $this->assertStringStartsWith('Сайт юридической фирмы', $template->description());
    }

    public function test_it_brings_the_modules_and_the_theme_of_the_solution(): void
    {
        $template = new SolutionTemplate($this->law());

        $this->assertSame(self::MODULES, $template->modules());
        $this->assertSame('law', $template->theme());
        $this->assertNull((new SolutionTemplate($this->solution()))->theme());
    }

    public function test_its_picture_is_the_screenshot(): void
    {
        touch($this->root.'/wide.png');
        touch($this->root.'/preview.svg');

        $template = new SolutionTemplate($this->solution(['screenshots' => ['desktop' => 'wide.png']]));

        $this->assertSame($this->root.'/wide.png', $template->picture());
    }

    public function test_without_the_screenshot_file_its_picture_is_the_drawing(): void
    {
        touch($this->root.'/preview.svg');

        $this->assertSame($this->root.'/preview.svg', (new SolutionTemplate($this->solution(['screenshots' => ['desktop' => 'wide.png']])))->picture());
        $this->assertSame($this->root.'/preview.svg', (new SolutionTemplate($this->solution()))->picture());
    }

    public function test_without_any_file_it_has_no_picture(): void
    {
        $this->assertNull((new SolutionTemplate($this->solution(['screenshots' => ['desktop' => 'wide.png']])))->picture());
    }

    public function test_the_law_firm_ships_a_picture(): void
    {
        $this->assertFileExists((string) (new SolutionTemplate($this->law()))->picture());
    }

    public function test_the_preview_lists_what_the_law_firm_would_add_and_adds_nothing(): void
    {
        $plan = $this->plan();

        $this->assertSame(['status' => 'missing', 'from' => $plan['theme']['from'], 'to' => 'Law'], $plan['theme']);
        $this->assertSame([], $plan['missing']);
        $this->assertSame([], $plan['settings']);
        $this->assertSame(array_sum(self::LAW), $plan['changes']);

        $records = $plan['records'];
        $menu = array_pop($records);

        $this->assertSame(['type' => app(Modules::class)->find('alveby/atrium-menus')->label(), 'label' => 'header', 'status' => 'unavailable'], $menu);
        $this->assertSame(array_fill(0, array_sum(self::LAW), 'new'), array_column($records, 'status'));
        $this->assertSame(['type' => Page::getAdminLabel(), 'label' => 'Business law, plainly done', 'status' => 'new'], $records[0]);

        foreach (self::LAW as $model => $count) {
            $this->assertCount($count, array_keys(array_column($records, 'type'), $model::getAdminLabel(), true), $model);
            $this->assertSame(0, $model::query()->count(), $model);
        }

        Storage::disk('public')->assertMissing('demo/law-sato.svg');
    }

    public function test_installing_adds_the_law_firm_and_undoing_takes_it_off(): void
    {
        $install = $this->install();

        foreach (self::LAW as $model => $count) {
            $this->assertSame($count, $model::query()->count(), $model);
        }

        $this->assertSame(6, FormField::query()->count());
        $this->assertSame('Law firm', $install->title);
        $this->assertNull($install->changes['theme']);
        $this->assertCount(array_sum(self::LAW), $install->changes['records']);
        $this->assertSame(6, Page::query()->where('parent_id', Page::query()->where('code', 'practice')->value('id'))->count());
        Storage::disk('public')->assertExists('demo/law-sato.svg');

        $this->assertSame(0, app(Installer::class)->undo($install));

        foreach (self::LAW as $model => $count) {
            $this->assertSame(0, $model::query()->count(), $model);
        }

        // The files stay: another site may use them.
        Storage::disk('public')->assertExists('demo/law-sato.svg');
    }

    public function test_installing_once_more_has_nothing_to_add(): void
    {
        $this->install();

        $this->assertSame(0, $this->plan()['changes']);

        try {
            $this->install();
            $this->fail('A second install went through.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('install', $e->errors());
        }

        $this->assertSame(10, Page::query()->count());
        $this->assertSame(3, Question::query()->count());
    }

    public function test_what_the_site_has_is_kept(): void
    {
        $about = new Page(['code' => 'about', 'sort' => 1, 'template' => 'default']);
        $about->setTranslation('name', 'en', 'Our own words')->setTranslation('content', 'en', '<p>Mine</p>');
        $about->save();

        $this->assertContains('About the firm: kept', $this->outcomes($this->plan()['records']));

        $this->install();

        $this->assertSame('Our own words', $about->refresh()->name);
        $this->assertSame(1, $about->sort);
        $this->assertSame(10, Page::query()->count());
    }

    public function test_on_a_second_site_only_that_site_changes_and_shared_records_are_left_out(): void
    {
        $site = $this->secondSite();

        $shared = array_values(array_filter($this->plan()['records'], static fn (array $record): bool => $record['status'] === 'shared'));
        $this->assertSame([Store::getAdminLabel(), Store::getAdminLabel()], array_column($shared, 'type'));

        $this->install();

        $this->assertSame(0, Store::query()->count());
        $this->assertSame([$site->id], Page::query()->withoutGlobalScopes()->distinct()->pluck('site_id')->all());
        $this->assertSame([$site->id], Member::query()->withoutGlobalScopes()->distinct()->pluck('site_id')->all());
    }

    public function test_the_texts_come_in_the_languages_of_the_site(): void
    {
        $this->languages('de', 'ru');

        $this->install();

        $about = Page::query()->where('code', 'about')->sole();
        $this->assertSame(['de', 'ru'], array_keys($about->getTranslations('name')));
        $this->assertSame((require $this->law()->file('content/de.php'))['about'][0], $about->getTranslation('name', 'de'));

        // The legal pages are those of the main language's country, written
        // in that language alone.
        $imprint = Page::query()->where('code', 'impressum')->sole();
        $this->assertSame(['de'], array_keys($imprint->getTranslations('name')));
        $this->assertSame((require $this->law()->file('content/de.php'))['legal']['impressum'][0], $imprint->getTranslation('name', 'de'));
        $this->assertFalse(Page::query()->where('code', 'privacy')->exists());
    }

    public function test_a_language_without_texts_of_its_own_gets_the_main_ones(): void
    {
        $this->languages('nl');

        $this->install();

        $about = Page::query()->where('code', 'about')->sole();
        $this->assertSame(['nl' => 'About the firm'], $about->getTranslations('name'));
        $this->assertSame(['nl'], array_keys(Page::query()->where('code', 'privacy')->sole()->getTranslations('name')));
    }

    public function test_demo_files_are_copied_to_the_uploads_disk_only_where_missing(): void
    {
        config(['atrium.uploads.disk' => 'files']);
        $disk = Storage::fake('files');
        mkdir($this->root.'/demo/nested', 0777, true);
        file_put_contents($this->root.'/demo/new.svg', 'new');
        file_put_contents($this->root.'/demo/ours.svg', 'theirs');
        $disk->put('demo/ours.svg', 'ours');
        $template = new SolutionTemplate($this->solution(['path' => $this->root, 'seeder' => ProbeSeeder::class]));

        $template->write($this->writer(preview: true));
        $disk->assertMissing('demo/new.svg');

        $template->write($this->writer());
        $this->assertSame('new', $disk->get('demo/new.svg'));
        $this->assertSame('ours', $disk->get('demo/ours.svg'));
        $disk->assertMissing('demo/nested');
        Storage::disk('public')->assertMissing('demo/new.svg');
    }

    public function test_a_solution_without_a_seeder_or_a_menu_writes_nothing(): void
    {
        $writer = $this->writer();

        (new SolutionTemplate($this->solution()))->write($writer);

        $this->assertSame(['records' => [], 'settings' => []], $writer->account());
    }

    public function test_a_seeder_that_is_not_a_solution_seeder_is_refused(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('stdClass is not a solution seeder.');

        (new SolutionTemplate($this->solution(['seeder' => stdClass::class])))->write($this->writer());
    }

    public function test_a_menu_without_the_menus_module_is_listed_under_the_module_s_name(): void
    {
        app(Modules::class)->add(new Module(name: 'alveby/atrium-menus', resources: ['Atrium\Menus\Models\Menu'], title: 'Navigation'));

        $this->assertSame([['type' => 'Navigation', 'label' => 'header', 'status' => 'unavailable']], $this->menuOnly());
    }

    public function test_a_menu_of_a_module_nobody_required_is_listed_as_menus(): void
    {
        $modules = app(Modules::class);
        $known = new ReflectionProperty(Modules::class, 'modules');
        $known->setValue($modules, array_diff_key($modules->all(), ['alveby/atrium-menus' => true]));
        // Something else holds the model back, so that it stays unavailable.
        $modules->add(new Module(name: 'acme/menus', resources: ['Atrium\Menus\Models\Menu']));

        $this->assertSame([['type' => 'Menus', 'label' => 'header', 'status' => 'unavailable']], $this->menuOnly());
    }

    /**
     * @return list<array{type:string,label:string,status:string}>
     */
    private function menuOnly(): array
    {
        $writer = $this->writer();
        (new SolutionTemplate($this->solution(['menu' => [['page' => 'about']]])))->write($writer);

        return $writer->account()['records'];
    }
}
