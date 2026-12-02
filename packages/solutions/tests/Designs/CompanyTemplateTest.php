<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Designs;

use Atrium\Admin\Models\Site;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Atrium\Forms\Models\Form;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Menus\Models\Menu;
use Atrium\News\Models\News;
use Atrium\Pages\Models\Page;
use Atrium\Reviews\Models\Review;
use Atrium\Solutions\Solutions;
use Atrium\Solutions\SolutionTemplate;
use Atrium\Solutions\Tests\CompanyModules;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Department;
use Atrium\Team\Models\Member;
use Atrium\Theme\Designs\Installer;
use Illuminate\Support\Facades\Storage;

/**
 * The company website from the panel's "Themes and templates": the preview
 * lists it and adds nothing, installing adds it with its skin, undoing takes
 * it off.
 */
final class CompanyTemplateTest extends DesignsTestCase
{
    use CompanyModules;

    /** The records of the company: model => how many. */
    private const COMPANY = [
        Page::class => 10,
        Department::class => 2,
        Member::class => 6,
        Album::class => 4,
        News::class => 4,
        Store::class => 2,
        Form::class => 1,
        Category::class => 1,
        Question::class => 4,
        Review::class => 3,
    ];

    public function test_the_company_ships_a_picture(): void
    {
        $this->assertFileExists((string) (new SolutionTemplate(app(Solutions::class)->find('company')))->picture());
    }

    public function test_the_preview_lists_what_the_company_would_add_and_adds_nothing(): void
    {
        $plan = $this->plan('company');

        $this->assertSame(['status' => 'switch', 'from' => 'Neutral', 'to' => 'Construction company'], $plan['theme']);
        $this->assertSame([], $plan['missing']);

        foreach (self::COMPANY as $model => $count) {
            $this->assertCount($count, array_keys(array_column($plan['records'], 'type'), $model::getAdminLabel(), true), $model);
            $this->assertSame(0, $model::query()->count(), $model);
        }

        // A project is listed by its name.
        $this->assertContains(['type' => Album::getAdminLabel(), 'label' => 'Library extension', 'status' => 'new'], $plan['records']);
        Storage::disk('public')->assertMissing('demo/company-hero.svg');
    }

    public function test_installing_once_more_has_nothing_to_add(): void
    {
        $this->install('company');

        $this->assertSame(0, $this->plan('company')['changes']);
        $this->assertSame(4, Album::query()->count());
    }

    public function test_installing_adds_the_company_and_undoing_takes_it_off(): void
    {
        $install = $this->install('company');

        foreach (self::COMPANY as $model => $count) {
            $this->assertSame($count, $model::query()->count(), $model);
        }

        $this->assertSame(12, Item::query()->count());
        $this->assertSame(1, Menu::query()->count());
        $this->assertSame('Company website', $install->title);
        $this->assertSame(['from' => null, 'to' => 'company'], $install->changes['theme']);
        $this->assertSame('company', Site::query()->sole()->getAttributes()['skin']);
        $this->assertNotNull(Page::query()->where('code', 'home')->value('layout'));
        Storage::disk('public')->assertExists('demo/company-hero.svg');

        $this->assertSame(0, app(Installer::class)->undo($install));

        foreach (self::COMPANY as $model => $count) {
            $this->assertSame(0, $model::query()->count(), $model);
        }

        $this->assertNull(Site::query()->sole()->getAttributes()['skin']);
        // The photos stay with their albums in the trash, to come back with them.
        $this->assertSame(12, Item::query()->count());
    }
}
