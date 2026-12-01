<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Designs;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\History\ActivityLog;
use Atrium\Admin\History\Trash;
use Atrium\Admin\Hooks\Refused;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Models\TrashedRecord;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Scopes\TrashScope;
use Atrium\Admin\Support\RecordDeleter;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Tests\Fixtures\Designs\Note;
use Atrium\Theme\Tests\Fixtures\Designs\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Undoing an install: what it takes off the site again, and what stays
 * because somebody changed it since.
 */
final class UndoTest extends DesignTestCase
{
    public function test_the_account_of_an_undo_tells_each_line(): void
    {
        $this->starter();
        $install = $this->install();

        $this->assertSame([
            'theme' => ['status' => 'restore', 'from' => 'Clinic', 'to' => 'Neutral'],
            'records' => [
                ['type' => 'Notes', 'label' => 'Home', 'status' => 'trash', 'edited' => false],
                ['type' => 'Notes', 'label' => 'About', 'status' => 'trash', 'edited' => false],
                ['type' => 'Tags', 'label' => 'News', 'status' => 'delete', 'edited' => false],
            ],
            'settings' => [
                ['type' => 'Notebook', 'label' => 'Motto', 'status' => 'reset'],
                ['type' => 'Banners', 'label' => 'Banner', 'status' => 'reset'],
            ],
        ], $this->installer()->removal($install));

        // Looking changes nothing.
        $this->assertSame(['home', 'about'], $this->notes());
        $this->assertNull($install->refresh()->undone_at);
        $this->assertSame('clinic', $this->skinOf($this->defaultSite()));
    }

    public function test_undoing_takes_off_what_was_made_the_last_first(): void
    {
        $this->starter();
        $install = $this->install();
        $gone = [];
        foreach ([Note::class, Tag::class] as $model) {
            Event::listen('eloquent.deleted: '.$model, function (Note|Tag $record) use (&$gone): void {
                $gone[] = $record->code;
            });
        }

        $this->assertSame(0, $this->installer()->undo($install));

        $site = $this->defaultSite();
        $this->assertSame(['news', 'about', 'home'], $gone);
        // Notes have a trash: they are there, hidden. A tag is gone.
        $this->assertSame(0, Note::query()->count());
        $this->assertSame(['home', 'about'], $this->notes());
        $this->assertSame(0, Tag::query()->count());
        $this->assertNull($this->saved('notes', $site->id)['motto'] ?? null);
        $this->assertNull($this->saved('banners')['banner'] ?? null);
        $this->assertNull($this->skinOf($site));
        $install = SiteInstall::query()->findOrFail($install->id);
        $this->assertNotNull($install->undone_at);
        $this->assertSame(
            TrashedRecord::query()->orderBy('id')->pluck('id')->all(),
            $install->changes['trashed'],
        );
        $this->assertCount(2, $install->changes['trashed']);
        // The account of what it made stays.
        $this->assertCount(3, $install->changes['records']);
    }

    public function test_installing_again_brings_the_trashed_records_back(): void
    {
        $this->starter();
        $first = $this->install();
        $ids = Note::query()->orderBy('id')->pluck('id')->all();
        Note::query()->where('code', 'home')->update(['body' => 'Kept as it was']);
        $this->installer()->undo($first);

        $plan = $this->installer()->plan(Installer::TEMPLATE, 'starter');

        $this->assertSame(['restore', 'restore', 'new'], array_column($plan['records'], 'status'));
        $this->assertSame(['new', 'new'], array_column($plan['settings'], 'status'));
        $this->assertSame(6, $plan['changes']);
        $this->assertSame(0, Note::query()->count());

        $again = $this->install();

        $this->assertSame($ids, Note::query()->orderBy('id')->pluck('id')->all());
        // Brought back, not made anew: its parts are not written twice.
        $this->assertSame('Kept as it was', Note::query()->where('code', 'home')->value('body'));
        $this->assertSame(0, app(Trash::class)->entries()->count());
        $this->assertSame(['Home', 'About', 'News'], array_column($again->changes['records'], 'label'));

        $this->assertSame(0, $this->installer()->undo($again));
        $this->assertSame(0, Note::query()->count());
    }

    public function test_a_record_thrown_away_after_an_undo_stays_thrown_away(): void
    {
        $this->starter();
        $this->installer()->undo($this->install());

        $entry = TrashedRecord::query()->orderByDesc('id')->firstOrFail();
        $home = Note::query()->withoutGlobalScope(TrashScope::class)->findOrFail($entry->record_id);
        app(Trash::class)->restore($entry, $home);
        app(RecordDeleter::class)->delete($home);

        $this->assertSame(['trashed', 'restore', 'new'], array_column($this->installer()->plan(Installer::TEMPLATE, 'starter')['records'], 'status'));
    }

    public function test_what_was_changed_since_is_told_and_a_record_without_a_trash_stays(): void
    {
        $this->starter();
        $install = $this->install();
        Tag::query()->where('code', 'news')->update(['name' => 'Our news']);
        Note::query()->where('code', 'about')->update(['name' => 'Who we are']);

        $records = $this->installer()->removal($install)['records'];

        $this->assertSame([['trash', false], ['trash', true], ['keep', true]], array_map(static fn (array $row): array => [$row['status'], $row['edited']], $records));
        $this->assertSame(1, $this->installer()->undo($install));
        $this->assertSame(['Our news'], Tag::query()->pluck('name')->all());
        $this->assertSame(0, Note::query()->count());
        $this->assertCount(2, $install->refresh()->changes['trashed']);
    }

    public function test_an_edit_in_the_history_counts_though_the_row_is_the_same(): void
    {
        $this->starter();
        $install = $this->install();
        $tag = Tag::query()->firstOrFail();
        $log = app(ActivityLog::class);

        // Other events, other records and other modules are not edits of it.
        $log->record($tag, ActivityLog::RESTORED);
        $log->record((clone $tag)->forceFill(['id' => $tag->id + 100]), ActivityLog::UPDATED);
        $log->record((new Note)->forceFill(['id' => $tag->id + 100]), ActivityLog::UPDATED);
        $this->assertSame(['delete', false], $this->tagLine($install));

        // A field of a form or an item of a menu changed, not the row.
        $log->record($tag, ActivityLog::UPDATED);

        $this->assertSame(['keep', true], $this->tagLine($install));
    }

    public function test_an_edit_of_another_module_s_record_with_the_same_id_does_not_count(): void
    {
        $this->starter();
        $install = $this->install();
        $tag = Tag::query()->firstOrFail();

        app(ActivityLog::class)->record((new Note)->forceFill(['id' => $tag->id]), ActivityLog::UPDATED);

        $this->assertSame(['delete', false], $this->tagLine($install));
    }

    public function test_what_is_gone_already_is_told_and_costs_nothing(): void
    {
        $this->starter();
        $install = $this->install();
        Tag::query()->delete();
        app(RecordDeleter::class)->delete(Note::query()->where('code', 'home')->firstOrFail());

        $records = $this->installer()->removal($install)['records'];

        $this->assertSame([['gone', false], ['trash', false], ['gone', false]], array_map(static fn (array $row): array => [$row['status'], $row['edited']], $records));
        $this->assertSame(0, $this->installer()->undo($install));
        // The one thrown away by hand is not the undo's to bring back.
        $this->assertCount(1, $install->refresh()->changes['trashed']);
        $this->assertSame(2, TrashedRecord::query()->count());
    }

    public function test_records_of_a_module_that_was_removed_stay(): void
    {
        $this->starter();
        $install = $this->install();
        config(['atrium.modules' => [self::BANNERS]]);
        app(Settings::class)->flush();

        $removal = $this->installer()->removal($install);

        $this->assertSame([
            ['type' => 'Note', 'label' => 'Home', 'status' => 'keep', 'edited' => false],
            ['type' => 'Note', 'label' => 'About', 'status' => 'keep', 'edited' => false],
            ['type' => 'Tag', 'label' => 'News', 'status' => 'keep', 'edited' => false],
        ], $removal['records']);
        $this->assertSame(['kept', 'reset'], array_column($removal['settings'], 'status'));
        $this->assertSame(3, $this->installer()->undo($install));
        $this->assertSame(['home', 'about'], Note::query()->orderBy('id')->pluck('code')->all());
        $this->assertSame(1, Tag::query()->count());
        $this->assertSame('Hello', $this->saved('notes', $this->defaultSite()->id)['motto']);
        $this->assertNull($this->saved('banners')['banner'] ?? null);
    }

    public function test_a_model_and_a_module_that_are_not_there_at_all(): void
    {
        $this->starter();
        $install = $this->install();
        $changes = $install->changes;
        $changes['records'] = [['model' => 'Acme\\Ghost\\Page', 'id' => 1, 'label' => 'Boo', 'hash' => 'x']];
        $changes['settings'] = [['module' => 'ghost', 'field' => 'motto', 'label' => 'ghost.motto', 'hash' => 'x']];
        $install->update(['changes' => $changes]);

        $removal = $this->installer()->removal($install);

        $this->assertSame([['type' => 'Page', 'label' => 'Boo', 'status' => 'keep', 'edited' => false]], $removal['records']);
        $this->assertSame([['type' => 'ghost', 'label' => 'ghost.motto', 'status' => 'kept']], $removal['settings']);
        $this->assertSame(1, $this->installer()->undo($install));
    }

    public function test_a_record_that_refuses_to_be_deleted_stays(): void
    {
        $this->starter();
        $install = $this->install();
        Tag::$keep = true;

        $this->assertSame(1, $this->installer()->undo($install));
        $this->assertSame(1, Tag::query()->count());
        $this->assertSame(0, Note::query()->count());
    }

    public function test_a_record_a_listener_keeps_stays_and_the_rest_goes(): void
    {
        $this->starter();
        $install = $this->install();
        Hook::on('atrium.record.deleting', static function (Model $record): void {
            if ($record->code === 'about') {
                throw new Refused('Still needed.');
            }
        });

        $this->assertSame(1, $this->installer()->undo($install));
        $this->assertSame(['about'], Note::query()->pluck('code')->all());
        $this->assertSame(0, Tag::query()->count());
        $this->assertCount(1, $install->refresh()->changes['trashed']);
    }

    public function test_an_undo_that_fails_leaves_the_install_whole(): void
    {
        $this->starter();
        $install = $this->install();
        Hook::on('atrium.record.deleting', static function (Model $record): void {
            if ($record->code === 'home') {
                // Read in the middle, as a record's address would.
                app(Sites::class)->flush();
                app(Sites::class)->all();

                throw new RuntimeException('The disk is full.');
            }
        });

        try {
            $this->installer()->undo($install);
            $this->fail('A failing undo went through.');
        } catch (RuntimeException $e) {
            $this->assertSame('The disk is full.', $e->getMessage());
        }

        $this->assertSame(['home', 'about'], Note::query()->orderBy('id')->pluck('code')->all());
        $this->assertSame(1, Tag::query()->count());
        $this->assertSame(0, TrashedRecord::query()->count());
        $this->assertNull($install->refresh()->undone_at);
        $this->assertSame('Hello', $this->saved('notes', $this->defaultSite()->id)['motto']);
        $this->assertSame('clinic', app(Sites::class)->current()->getAttributes()['skin']);
    }

    public function test_a_setting_changed_since_is_kept(): void
    {
        $this->starter();
        $install = $this->install();
        app(Settings::class)->save('notes', ['motto' => 'Mine now']);

        $this->assertSame(['kept', 'reset'], array_column($this->installer()->removal($install)['settings'], 'status'));
        $this->installer()->undo($install);
        $this->assertSame('Mine now', $this->saved('notes', $this->defaultSite()->id)['motto']);
        $this->assertNull($this->saved('banners')['banner'] ?? null);
    }

    public function test_the_second_site_is_undone_without_touching_the_first(): void
    {
        $this->starter();
        $first = $this->install();
        $second = $this->secondSite();
        $this->choose($second);
        $other = $this->install();

        $this->installer()->undo($other);

        $this->assertSame(2, Note::query()->withoutGlobalScopes()->where('site_id', $this->defaultSite()->id)->count());
        $this->assertSame(0, TrashedRecord::query()->where('site_id', $this->defaultSite()->id)->count());
        $this->assertNull($this->skinOf($second));
        $this->assertSame('clinic', $this->skinOf($this->defaultSite()));
        $this->assertSame('Hello', $this->saved('notes', $this->defaultSite()->id)['motto']);
        $this->assertNull($first->refresh()->undone_at);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function bothSteps(): array
    {
        return ['the account' => ['removal'], 'the undo' => ['undo']];
    }

    #[DataProvider('bothSteps')]
    public function test_an_install_of_another_site_is_not_found(string $step): void
    {
        $this->starter();
        $install = $this->install();
        $this->choose($this->secondSite());

        try {
            $this->installer()->{$step}($install);
            $this->fail('Reached another site.');
        } catch (NotFoundHttpException) {
            $this->assertNull($install->refresh()->undone_at);
            $this->assertSame(1, Tag::query()->count());
        }
    }

    #[DataProvider('bothSteps')]
    public function test_an_undone_install_is_not_found(string $step): void
    {
        $this->starter();
        $install = $this->install();
        $this->installer()->undo($install);
        $this->expectException(NotFoundHttpException::class);

        $this->installer()->{$step}(SiteInstall::query()->findOrFail($install->id));
    }

    public function test_an_install_undone_meanwhile_is_undone_once(): void
    {
        $this->install('clinic', Installer::THEME);
        $install = SiteInstall::query()->firstOrFail();
        $stale = SiteInstall::query()->firstOrFail();
        $this->installer()->undo($install);
        $this->defaultSite()->forceFill(['skin' => 'clinic'])->save();

        try {
            $this->installer()->undo($stale);
            $this->fail('Undone twice.');
        } catch (ModelNotFoundException) {
            $this->assertSame('clinic', $this->skinOf($this->defaultSite()));
        }
    }

    public function test_the_look_chosen_before_comes_back(): void
    {
        $this->wear('shop');
        $install = $this->install('clinic', Installer::THEME);

        $this->assertSame(['status' => 'restore', 'from' => 'Clinic', 'to' => 'Shop'], $this->installer()->removal($install)['theme']);

        $this->installer()->undo($install);

        $this->assertSame('shop', $this->skinOf($this->defaultSite()));
        $this->assertSame('shop', app(Sites::class)->current()->getAttributes()['skin']);
    }

    public function test_a_look_chosen_since_stays(): void
    {
        $install = $this->install('clinic', Installer::THEME);
        $this->wear('travel');

        $this->assertSame(['status' => 'keep', 'from' => 'Travel', 'to' => 'Neutral'], $this->installer()->removal($install)['theme']);

        $this->assertSame(0, $this->installer()->undo($install));
        $this->assertSame('travel', $this->skinOf($this->defaultSite()));
    }

    public function test_an_install_without_a_look_says_nothing_of_it(): void
    {
        $this->starter(null);
        $install = $this->install();
        $this->wear('travel');

        $this->assertNull($this->installer()->removal($install)['theme']);

        $this->installer()->undo($install);

        $this->assertSame('travel', $this->skinOf($this->defaultSite()));
    }

    public function test_undoing_the_earlier_of_two_looks_first_still_ends_where_it_began(): void
    {
        $clinic = $this->install('clinic', Installer::THEME);
        $travel = $this->install('travel', Installer::THEME);

        // The later one builds on this: the look stays for now.
        $this->assertSame('keep', $this->installer()->removal($clinic)['theme']['status']);
        $this->installer()->undo($clinic);
        $this->assertSame('travel', $this->skinOf($this->defaultSite()));

        // An object read before that undo still undoes to the right look.
        $this->installer()->undo($travel);

        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_a_look_worn_again_is_not_taken_off_while_a_later_install_builds_on_it(): void
    {
        $first = $this->install('clinic', Installer::THEME);
        $this->install('travel', Installer::THEME);
        $this->install('clinic', Installer::THEME);

        // The site wears what the first one put on, and still it stays.
        $this->assertSame('keep', $this->installer()->removal($first)['theme']['status']);
        $this->installer()->undo($first);
        $this->assertSame('clinic', $this->skinOf($this->defaultSite()));
    }

    public function test_a_later_look_that_was_undone_counts_no_more(): void
    {
        $clinic = $this->install('clinic', Installer::THEME);
        $this->installer()->undo($this->install('travel', Installer::THEME));

        $this->assertSame('restore', $this->installer()->removal($clinic)['theme']['status']);
        $this->installer()->undo($clinic);
        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_an_earlier_install_from_the_same_look_is_not_built_on_it(): void
    {
        $this->wear('clinic');
        $earlier = $this->install('travel', Installer::THEME);
        $later = $this->install('clinic', Installer::THEME);

        $this->installer()->undo($later);

        $this->assertSame('travel', $this->skinOf($this->defaultSite()));
        $this->assertSame('clinic', $earlier->refresh()->changes['theme']['from']);
    }

    public function test_only_the_first_install_built_on_a_look_takes_its_place(): void
    {
        $first = $this->install('clinic', Installer::THEME);
        $second = $this->install('travel', Installer::THEME);
        $this->wear('clinic');
        $third = $this->install('shop', Installer::THEME);

        $this->installer()->undo($first);

        $this->assertNull($second->refresh()->changes['theme']['from']);
        $this->assertSame('travel', $second->changes['theme']['to']);
        $this->assertSame('clinic', $third->refresh()->changes['theme']['from']);
        $this->assertSame('shop', $this->skinOf($this->defaultSite()));
    }

    public function test_another_site_s_look_is_not_built_on_this_one(): void
    {
        $clinic = $this->install('clinic', Installer::THEME);
        $second = $this->secondSite();
        $second->forceFill(['skin' => 'clinic'])->save();
        $this->choose($second);
        $other = $this->install('travel', Installer::THEME);
        $this->choose($this->defaultSite());

        $this->installer()->undo($clinic);

        $this->assertNull($this->skinOf($this->defaultSite()));
        $this->assertSame('clinic', $other->refresh()->changes['theme']['from']);
    }

    /** Wear a look chosen by hand. */
    private function wear(string $skin): void
    {
        Site::query()->findOrFail($this->defaultSite()->id)->forceFill(['skin' => $skin])->save();
        app(Sites::class)->flush();
    }

    /**
     * @return array{string,bool} what an undo would do to the tag
     */
    private function tagLine(SiteInstall $install): array
    {
        $line = $this->installer()->removal($install)['records'][2];

        return [$line['status'], $line['edited']];
    }
}
