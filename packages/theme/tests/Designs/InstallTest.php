<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Designs;

use Atrium\Admin\History\Trash;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Module;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\RecordDeleter;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Designs\Fingerprint;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Designs\SiteWriter;
use Atrium\Theme\Skins\Skins;
use Atrium\Theme\Tests\Fixtures\Designs\Note;
use Atrium\Theme\Tests\Fixtures\Designs\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Previewing and installing a theme or a site template: what it makes, what
 * it keeps, what it leaves out, and that it does all of it or nothing.
 */
final class InstallTest extends DesignTestCase
{
    public function test_a_preview_tells_what_would_happen_and_saves_nothing(): void
    {
        $this->starter();
        $restored = [];
        Event::listen('eloquent.restored: '.Note::class, function () use (&$restored): void {
            $restored[] = true;
        });

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame([
            'theme' => ['status' => 'switch', 'from' => 'Neutral', 'to' => 'Clinic'],
            'records' => [
                ['type' => 'Notes', 'label' => 'Home', 'status' => 'new'],
                ['type' => 'Notes', 'label' => 'About', 'status' => 'new'],
                ['type' => 'Tags', 'label' => 'News', 'status' => 'new'],
            ],
            'settings' => [
                ['type' => 'Notebook', 'label' => 'Motto', 'status' => 'new'],
                ['type' => 'Banners', 'label' => 'Banner', 'status' => 'new'],
            ],
            'missing' => [],
            'changes' => 6,
        ], $plan);
        $this->assertSame([], $this->notes());
        $this->assertSame(0, Tag::query()->count());
        $this->assertSame([], app(Settings::class)->stored('notes', $this->defaultSite()->id));
        $this->assertSame([], app(Settings::class)->stored('banners'));
        $this->assertNull($this->skinOf($this->defaultSite()));
        $this->assertSame(0, SiteInstall::query()->count());
        $this->assertSame([], $restored);
    }

    public function test_a_template_is_told_it_is_a_preview_and_gets_records_that_cannot_exist(): void
    {
        $seen = [];
        $this->template(function (SiteWriter $writer) use (&$seen): void {
            $parts = static function () use (&$seen): void {
                $seen['parts'] = true;
            };
            $first = $writer->create(new Note(['code' => 'a', 'name' => 'A']), Note::query()->where('code', 'a'), 'A', $parts);
            $second = $writer->create(new Note(['code' => 'b', 'name' => 'B']), Note::query()->where('code', 'b'), 'B');
            $seen = [...$seen, 'preview' => $writer->preview, 'ids' => [$first->getKey(), $second->getKey()], 'saved' => [$first->exists, $second->exists]];
        });

        $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame(['preview' => true, 'ids' => [-1, -2], 'saved' => [false, false]], $seen);

        $this->install();

        $this->assertTrue($seen['parts']);
        $this->assertFalse($seen['preview']);
        $this->assertSame([true, true], $seen['saved']);
    }

    public function test_what_a_preview_saves_past_the_writer_is_rolled_back(): void
    {
        $this->template(static function (): void {
            Note::query()->create(['code' => 'rude', 'name' => 'Rude']);
        });

        $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame([], $this->notes());
    }

    public function test_a_preview_that_fails_is_rolled_back_all_the_same(): void
    {
        $this->template(static function (): void {
            Note::query()->create(['code' => 'rude', 'name' => 'Rude']);

            throw new RuntimeException('Out of paper.');
        });
        $level = DB::transactionLevel();

        try {
            $this->installer()->plan(Installer::TEMPLATE, 'starter');
            $this->fail('A failing template was previewed.');
        } catch (RuntimeException $e) {
            $this->assertSame('Out of paper.', $e->getMessage());
        }

        $this->assertSame($level, DB::transactionLevel());
        $this->assertSame([], $this->notes());
    }

    public function test_the_writer_tells_the_site_and_its_languages(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'active' => true]);
        Language::query()->create(['code' => 'fr', 'name' => 'Français', 'active' => true]);
        $site = $this->secondSite();
        $site->update(['languages' => ['de', 'fr'], 'default_language' => 'fr']);
        $this->choose($site);
        $seen = [];
        $this->template(function (SiteWriter $writer) use (&$seen): void {
            $seen = [$writer->site()->code, $writer->languages(), $writer->language()];
        });

        $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame('second', $seen[0]);
        $this->assertEqualsCanonicalizing(['de', 'fr'], $seen[1]);
        $this->assertSame('fr', $seen[2]);
    }

    public function test_installing_creates_the_records_sets_the_settings_and_switches_the_look(): void
    {
        $this->starter();
        $admin = $this->superadmin();

        $install = $this->installer()->install(Installer::TEMPLATE, 'starter', $admin);

        $site = $this->defaultSite();
        $this->assertSame(['home', 'about'], $this->notes());
        [$home, $about] = Note::query()->orderBy('id')->get()->all();
        $this->assertSame([$site->id, $home->id, 'About about'], [$about->site_id, $about->parent_id, $about->body]);
        $this->assertSame(['news'], Tag::query()->pluck('code')->all());
        $this->assertSame(['motto' => 'Hello'], $this->saved('notes', $site->id));
        $this->assertSame(['banner' => 'Sale'], $this->saved('banners'));
        $this->assertSame('clinic', $this->skinOf($site));
        $this->assertSame('clinic', app(Sites::class)->current()->getAttributes()['skin']);

        $install->refresh();
        $this->assertSame(
            [$site->id, 'template', 'starter', 'Starter', $admin->id, 'Ada', null],
            [$install->site_id, $install->kind, $install->name, $install->title, $install->admin_user_id, $install->admin_name, $install->undone_at],
        );
        // Read back from the database, which may order the keys its own way.
        $this->assertEquals(['from' => null, 'to' => 'clinic'], $install->changes['theme']);
        $tag = Tag::query()->firstOrFail();
        $this->assertEquals([
            ['model' => Note::class, 'id' => $home->id, 'label' => 'Home', 'hash' => Fingerprint::of($home)],
            ['model' => Note::class, 'id' => $about->id, 'label' => 'About', 'hash' => Fingerprint::of($about)],
            ['model' => Tag::class, 'id' => $tag->id, 'label' => 'News', 'hash' => Fingerprint::of($tag)],
        ], $install->changes['records']);
        $this->assertEquals([
            ['module' => 'notes', 'field' => 'motto', 'label' => 'Motto', 'hash' => Fingerprint::value('Hello')],
            ['module' => 'banners', 'field' => 'banner', 'label' => 'Banner', 'hash' => Fingerprint::value('Sale')],
        ], $install->changes['settings']);
    }

    public function test_a_fingerprint_changes_with_the_row(): void
    {
        $note = Note::query()->create(['code' => 'a', 'name' => 'A']);
        $before = Fingerprint::of($note);

        $this->assertSame($before, Fingerprint::of(Note::query()->findOrFail($note->id)));
        $this->assertSame(40, strlen($before));

        $note->forceFill(['name' => 'B'])->saveQuietly();

        // The row, not the object a caller holds.
        $this->assertNotSame($before, Fingerprint::of((new Note)->forceFill(['id' => $note->id])->syncOriginal()));
        $this->assertNotSame(Fingerprint::value('a'), Fingerprint::value('b'));
        $this->assertNotSame(Fingerprint::value(null), Fingerprint::value(''));
    }

    public function test_a_record_a_later_one_touches_is_remembered_as_it_ended_up(): void
    {
        $this->template(function (SiteWriter $writer): void {
            $first = $writer->create(new Note(['code' => 'a', 'name' => 'A']), Note::query()->where('code', 'a'), 'A');
            $writer->create(new Note(['code' => 'b', 'name' => 'B']), Note::query()->where('code', 'b'), 'B', static function () use ($first): void {
                if ($first->exists) {
                    Note::query()->whereKey($first->getKey())->update(['body' => 'touched']);
                }
            });
        });

        $install = $this->install();

        $this->assertSame(Fingerprint::of(Note::query()->where('code', 'a')->firstOrFail()), $install->changes['records'][0]['hash']);
    }

    public function test_what_the_site_has_already_is_kept_as_it_is(): void
    {
        $this->starter();
        $mine = Note::query()->create(['code' => 'home', 'name' => 'Mine']);
        Tag::query()->create(['code' => 'news', 'name' => 'My news']);
        app(Settings::class)->save('notes', ['motto' => 'Mine']);
        // Saved empty is not saved.
        app(Settings::class)->save('banners', ['banner' => '']);

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame(['kept', 'new', 'kept'], array_column($plan['records'], 'status'));
        $this->assertSame(['kept', 'new'], array_column($plan['settings'], 'status'));
        $this->assertSame(3, $plan['changes']);

        $install = $this->install();

        $this->assertSame('Mine', $mine->refresh()->name);
        $this->assertNull($mine->body);
        $this->assertSame($mine->id, Note::query()->where('code', 'about')->firstOrFail()->parent_id);
        $this->assertSame(['My news'], Tag::query()->pluck('name')->all());
        $this->assertSame(['motto' => 'Mine'], $this->saved('notes', $this->defaultSite()->id));
        $this->assertSame(['banner' => 'Sale'], $this->saved('banners'));
        $this->assertSame(['About'], array_column($install->changes['records'], 'label'));
        $this->assertSame(['Banner'], array_column($install->changes['settings'], 'label'));
    }

    public function test_installing_twice_finds_nothing_to_do(): void
    {
        $this->starter();
        $this->install();

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame('same', $plan['theme']['status']);
        $this->assertSame(0, $plan['changes']);

        try {
            $this->install();
            $this->fail('Installed twice.');
        } catch (ValidationException $e) {
            $this->assertSame(['install' => ['The site has all of this already: there is nothing to install.']], $e->errors());
        }

        $this->assertSame(1, SiteInstall::query()->count());
    }

    /**
     * @return array<string,array{0:string,1:list<string>}>
     */
    public static function singleChanges(): array
    {
        return [
            'only a look' => ['theme', ['theme']],
            'only a record' => ['record', ['records']],
            'only a setting' => ['setting', ['settings']],
        ];
    }

    /**
     * @param  list<string>  $made
     */
    #[DataProvider('singleChanges')]
    public function test_one_change_is_enough_to_install(string $what, array $made): void
    {
        $this->template(function (SiteWriter $writer) use ($what): void {
            if ($what === 'record') {
                $this->note($writer, 'a', 'A');
            }

            if ($what === 'setting') {
                $writer->settings('notes', ['motto' => 'Hello']);
            }
        }, theme: $what === 'theme' ? 'shop' : null);

        $this->assertSame(1, $this->installer()->plan(Installer::TEMPLATE, 'starter')['changes']);
        $this->assertSame($made, array_keys(array_filter($this->install()->changes)));
        $this->assertSame(0, $this->installer()->plan(Installer::TEMPLATE, 'starter')['changes']);
    }

    public function test_a_chosen_site_gets_everything_and_the_others_nothing(): void
    {
        $this->starter();
        // The default site has a page of the same code: it is not this site's.
        Note::query()->create(['code' => 'home', 'name' => 'Theirs']);
        $second = $this->secondSite();
        $this->choose($second);

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        // A tag and a banner would show on both sites.
        $this->assertSame(['new', 'new', 'shared'], array_column($plan['records'], 'status'));
        $this->assertSame(['new', 'shared'], array_column($plan['settings'], 'status'));
        $this->assertSame(4, $plan['changes']);

        $install = $this->install();

        $this->assertSame($second->id, $install->site_id);
        $this->assertSame(['Home', 'About'], Note::query()->withoutGlobalScopes()->where('site_id', $second->id)->pluck('name')->all());
        $this->assertSame(['Theirs'], Note::query()->withoutGlobalScopes()->where('site_id', $this->defaultSite()->id)->pluck('name')->all());
        $this->assertSame(0, Tag::query()->count());
        $this->assertSame(['motto' => 'Hello'], $this->saved('notes', $second->id));
        $this->assertSame([], $this->saved('notes', $this->defaultSite()->id));
        $this->assertSame([], $this->saved('banners'));
        $this->assertSame('clinic', $this->skinOf($second));
        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_a_site_that_was_not_picked_is_still_kept_apart(): void
    {
        $this->starter();
        $second = $this->secondSite();
        Note::query()->create(['code' => 'home', 'name' => 'Theirs', 'site_id' => $second->id]);

        // Nobody picked a site: the default one is written, and the other
        // site's records are not taken for its own.
        $this->assertSame('new', $this->installer()->plan(Installer::TEMPLATE, 'starter')['records'][0]['status']);
    }

    public function test_an_install_on_a_site_that_was_not_picked_is_kept_apart_too(): void
    {
        $this->starter();
        $second = $this->secondSite();
        Note::query()->create(['code' => 'home', 'name' => 'Theirs', 'site_id' => $second->id]);
        app(Sites::class)->forgetCurrent();

        $install = $this->install();

        $this->assertSame($this->defaultSite()->id, $install->site_id);
        $this->assertSame(['home', 'home', 'about'], $this->notes());
    }

    public function test_the_site_of_an_install_is_read_as_a_number(): void
    {
        $this->assertSame(2, (new SiteInstall(['site_id' => '2']))->site_id);
    }

    public function test_a_record_somebody_threw_away_stays_in_the_trash(): void
    {
        $this->starter();
        $home = Note::query()->create(['code' => 'home', 'name' => 'Thrown']);
        app(RecordDeleter::class)->delete($home);

        $this->assertSame('trashed', $this->installer()->plan(Installer::TEMPLATE, 'starter')['records'][0]['status']);

        $install = $this->install();

        $this->assertSame(1, app(Trash::class)->entries()->count());
        $this->assertSame(['About', 'News'], array_column($install->changes['records'], 'label'));
        // What hangs on it hangs on it still.
        $this->assertSame($home->id, Note::query()->where('code', 'about')->firstOrFail()->parent_id);
    }

    public function test_settings_of_modules_that_are_not_there_are_left_out(): void
    {
        $this->template(static function (SiteWriter $writer): void {
            $writer->settings('ghost', ['motto' => 'Boo']);
            $writer->settings('notes', ['nothing' => 'x']);
            $writer->unavailable('Menus', 'header');
        });

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame([
            ['type' => 'ghost', 'label' => 'ghost.motto', 'status' => 'unavailable'],
            ['type' => 'Notebook', 'label' => 'notes.nothing', 'status' => 'unavailable'],
        ], $plan['settings']);
        $this->assertSame([['type' => 'Menus', 'label' => 'header', 'status' => 'unavailable']], $plan['records']);
        $this->assertSame(0, $plan['changes']);
        $this->expectException(ValidationException::class);

        $this->install();
    }

    public function test_a_template_whose_modules_are_missing_cannot_be_installed(): void
    {
        app(Modules::class)->add(new Module(name: 'acme/atrium-shop', title: 'Shop'));
        $this->template(function (SiteWriter $writer): void {
            $this->note($writer, 'a', 'A');
        }, modules: [self::NOTES, 'acme/atrium-shop', 'acme/atrium-nowhere'], theme: 'clinic');

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame(['Shop', 'acme/atrium-nowhere'], $plan['missing']);
        $this->assertSame([[], [], 1], [$plan['records'], $plan['settings'], $plan['changes']]);

        try {
            $this->install();
            $this->fail('Installed without its modules.');
        } catch (ValidationException $e) {
            $this->assertSame(['install' => ['Install these modules first: Shop, acme/atrium-nowhere.']], $e->errors());
        }

        $this->assertSame([], $this->notes());
        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_a_theme_nobody_registered_leaves_the_look(): void
    {
        $this->starter('lost-theme');

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame(['status' => 'missing', 'from' => 'Neutral', 'to' => 'Lost Theme'], $plan['theme']);
        $this->assertSame(5, $plan['changes']);

        $install = $this->install();

        $this->assertNull($install->changes['theme']);
        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_a_template_without_a_theme_leaves_the_look(): void
    {
        $this->starter(null);

        $this->assertNull($this->installer()->plan(Installer::TEMPLATE, 'starter')['theme']);
        $this->assertNull($this->install()->changes['theme']);
    }

    public function test_a_theme_switches_the_look_of_the_site_and_nothing_else(): void
    {
        $plan = $this->installer()->plan(Installer::THEME, 'restaurant');

        $this->assertSame([
            'theme' => ['status' => 'switch', 'from' => 'Neutral', 'to' => 'Restaurant'],
            'records' => [],
            'settings' => [],
            'missing' => [],
            'changes' => 1,
        ], $plan);

        $install = $this->install('restaurant', Installer::THEME);

        $this->assertSame('restaurant', $this->skinOf($this->defaultSite()));
        $this->assertSame(['theme', 'restaurant', 'Restaurant', null, null], [$install->kind, $install->name, $install->title, $install->admin_user_id, $install->admin_name]);
        $this->assertSame(['theme' => ['from' => null, 'to' => 'restaurant'], 'records' => [], 'settings' => []], $install->changes);
    }

    public function test_the_neutral_look_is_a_theme_like_the_others(): void
    {
        config(['atrium-theme.skin' => 'travel']);

        $this->assertSame(['status' => 'switch', 'from' => 'Travel', 'to' => 'Neutral'], $this->installer()->plan(Installer::THEME, Skins::NEUTRAL)['theme']);

        $this->install(Skins::NEUTRAL, Installer::THEME);

        $this->assertSame('neutral', $this->skinOf($this->defaultSite()));
        $this->assertNull(app(Skins::class)->current());
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function unknown(): array
    {
        return [
            'an unknown theme' => [Installer::THEME, 'nope'],
            'an unknown template' => [Installer::TEMPLATE, 'nope'],
            'a template asked as a theme' => [Installer::THEME, 'starter'],
            'a theme asked as a template' => [Installer::TEMPLATE, 'clinic'],
            'an unknown kind' => ['plugin', 'starter'],
        ];
    }

    #[DataProvider('unknown')]
    public function test_what_nobody_registered_is_not_found(string $kind, string $name): void
    {
        $this->starter();

        foreach (['plan', 'install'] as $method) {
            try {
                $this->installer()->{$method}($kind, $name);
                $this->fail("{$method}() found {$kind} {$name}.");
            } catch (NotFoundHttpException) {
                $this->assertSame(0, SiteInstall::query()->count());
            }
        }
    }

    public function test_only_templates_are_listed_as_templates(): void
    {
        $this->starter();
        app(Hooks::class)->register(SiteTemplate::REGISTRY, 'broken', new \stdClass);

        $this->assertSame(['starter'], array_keys($this->installer()->templates()));
    }

    public function test_an_install_that_fails_leaves_nothing_behind(): void
    {
        $this->template(function (SiteWriter $writer): void {
            $this->note($writer, 'a', 'A');
            $writer->settings('notes', ['motto' => 'Hello']);

            // Read again in the middle, as a record's address would.
            app(Sites::class)->flush();
            $this->assertSame('clinic', app(Sites::class)->current()->getAttributes()['skin']);

            throw new RuntimeException('Out of paper.');
        }, theme: 'clinic');
        $site = app(Sites::class)->current();

        try {
            $this->install();
            $this->fail('A failing template was installed.');
        } catch (RuntimeException $e) {
            $this->assertSame('Out of paper.', $e->getMessage());
        }

        $this->assertSame([], $this->notes());
        $this->assertSame(0, SiteInstall::query()->count());
        $this->assertNull($this->skinOf($site));
        // What was read meanwhile is read again.
        $this->assertNull(app(Sites::class)->current()->getAttributes()['skin']);
        $this->assertSame([], app(Settings::class)->stored('notes', $site->id));
    }

    public function test_the_site_a_template_writes_wears_its_theme_already(): void
    {
        $worn = null;
        $this->template(function (SiteWriter $writer) use (&$worn): void {
            $worn = app(Skins::class)->nameFor(Site::query()->findOrFail($writer->site()->id));
        }, theme: 'shop');

        $this->install();

        $this->assertSame('shop', $worn);
    }
}
