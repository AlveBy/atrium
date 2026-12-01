<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Designs;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Skins\Skin;
use Atrium\Theme\Skins\Skins;
use PHPUnit\Framework\Attributes\DataProvider;
use stdClass;

/**
 * Which look a site wears, and the list of looks packages add to.
 */
final class ThemeChoiceTest extends DesignTestCase
{
    /**
     * @return array<string,array{mixed,string|null,string}>
     */
    public static function choices(): array
    {
        return [
            'nothing chosen' => [null, null, 'neutral'],
            'the configured one' => ['travel', null, 'travel'],
            'spaces around it' => [' travel ', null, 'travel'],
            'an unknown configured one' => ['nope', null, 'neutral'],
            'not a name' => [['travel'], null, 'neutral'],
            'the site\'s own wins' => ['travel', 'shop', 'shop'],
            'the site chose the plain one' => ['travel', 'neutral', 'neutral'],
            'the site\'s own is gone' => ['travel', 'removed', 'neutral'],
        ];
    }

    #[DataProvider('choices')]
    public function test_the_look_of_a_site(mixed $configured, ?string $chosen, string $worn): void
    {
        config(['atrium-theme.skin' => $configured]);
        $site = (new Site)->forceFill(['skin' => $chosen]);

        $this->assertSame($worn, app(Skins::class)->nameFor($site));
    }

    public function test_a_site_read_without_the_column_wears_the_configured_look(): void
    {
        config(['atrium-theme.skin' => 'travel']);

        $this->assertSame('travel', app(Skins::class)->nameFor(new Site));
    }

    public function test_the_current_look_is_the_current_site_s(): void
    {
        $second = $this->secondSite();
        $second->forceFill(['skin' => 'shop'])->save();
        app(Sites::class)->flush();

        $this->assertNull(app(Skins::class)->current());

        $this->choose(Site::query()->findOrFail($second->id));

        $this->assertSame('shop', app(Skins::class)->current()?->name);
    }

    public function test_the_name_an_editor_reads(): void
    {
        $skins = app(Skins::class);

        $this->assertSame('Neutral', $skins->label('neutral'));
        $this->assertSame('Atrium', $skins->label('atrium'));
        $this->assertSame('Old Brick', $skins->label('old-brick'));

        app()->setLocale('ru');

        $this->assertSame(__('atrium-theme::skins.neutral.label'), $skins->label('neutral'));
        $this->assertNotSame('Neutral', $skins->label('neutral'));
        $this->assertSame(__('atrium-theme::skins.clinic.label'), $skins->label('clinic'));
        $this->assertNotSame('Clinic', $skins->label('clinic'));
    }

    public function test_a_skin_s_name_description_and_picture(): void
    {
        $clinic = new Skin('clinic', []);
        $strange = new Skin('old-brick', ['jetbrains-mono', 'acme-serif']);

        $this->assertSame('Clinic', $clinic->label());
        $this->assertSame(__('atrium-theme::skins.clinic.description'), $clinic->description());
        $this->assertSame(dirname(__DIR__, 2).'/resources/skins/clinic/preview.svg', $clinic->picture());
        $this->assertSame('Old Brick', $strange->label());
        $this->assertSame('', $strange->description());
        $this->assertNull($strange->picture());
        $this->assertSame(['JetBrains Mono', 'Acme Serif'], $strange->fontNames());
    }

    public function test_only_skins_are_listed_as_looks(): void
    {
        app(Hooks::class)->register(Skins::REGISTRY, 'broken', new stdClass);

        $this->assertArrayNotHasKey('broken', app(Skins::class)->all());
        $this->assertNull(app(Skins::class)->find('broken'));
        $this->assertSame('neutral', app(Skins::class)->nameFor((new Site)->forceFill(['skin' => 'broken'])));
    }

    public function test_the_built_in_looks_come_before_what_a_package_adds(): void
    {
        $hooks = app(Hooks::class);
        $hooks->register(Skins::REGISTRY, 'late', new Skin('late', []), 5);
        $hooks->register(Skins::REGISTRY, 'early', new Skin('early', []), 4);

        $this->assertSame(['early', 'travel', 'restaurant', 'clinic', 'shop', 'atrium', 'late'], array_keys(app(Skins::class)->all()));
    }

    public function test_a_package_replaces_a_built_in_look_through_the_registry(): void
    {
        $own = new Skin('travel', [], 'dark');
        app(Hooks::class)->register(Skins::REGISTRY, 'travel', $own);

        $this->assertSame($own, app(Skins::class)->find('travel'));
        $this->assertCount(5, app(Skins::class)->all());
    }

    public function test_the_public_pages_wear_what_was_installed_on_their_site(): void
    {
        $second = $this->secondSite();
        $this->get('/')->assertOk()->assertDontSee('data-skin', false);

        $this->choose($second);
        $install = $this->install('restaurant', Installer::THEME);
        app(Sites::class)->flush();

        $this->get('/second')->assertOk()->assertSee('data-skin="restaurant"', false);
        app(Sites::class)->flush();
        $this->get('/')->assertOk()->assertDontSee('data-skin', false);

        app(Sites::class)->flush();
        $this->choose(Site::query()->findOrFail($second->id));
        $this->installer()->undo($install);
        app(Sites::class)->flush();

        $this->get('/second')->assertOk()->assertDontSee('data-skin', false);
    }
}
