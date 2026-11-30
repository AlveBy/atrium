<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\BelongsToManyField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\Item;
use Atrium\Theme\Data\Kind;
use Atrium\Theme\Data\ModuleFields;
use Atrium\Theme\Data\ModuleSource;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\Brand;
use Atrium\Theme\Tests\Fixtures\CachedOffer;
use Atrium\Theme\Tests\Fixtures\LinkedStory;
use Atrium\Theme\Tests\Fixtures\Offer;
use Atrium\Theme\Tests\Fixtures\ProductSection;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A module with pages on the site as a source of the data blocks: which
 * records it gives a visitor, what they can be narrowed and ordered by, and
 * what of each a card gets.
 */
final class DataSourceTest extends DataTestCase
{
    public function test_every_module_with_pages_is_a_source_and_no_other(): void
    {
        $sources = $this->app->make(Sources::class)->all();

        // Sites and languages are modules too, without pages on the site.
        $this->assertSame(['offers', 'cached_offers', 'linked_stories'], array_keys($sources));
        $this->assertContainsOnlyInstancesOf(ModuleSource::class, $sources);
        $this->assertSame('Offers', $sources['offers']->label());
        $this->assertNull($this->app->make(Sources::class)->get('sites'));
        $this->assertNull($this->app->make(Sources::class)->get(''));
    }

    public function test_a_module_whose_address_rule_has_no_prefix_is_no_source(): void
    {
        config()->set('atrium.public_urls', [Offer::class => ['prefix' => ''], LinkedStory::class => ['prefix' => 'stories']]);

        $this->assertSame(['linked_stories'], array_keys($this->app->make(Sources::class)->all()));
    }

    public function test_a_package_adds_a_source_of_its_own_and_nothing_else_gets_in(): void
    {
        $own = $this->createStub(Source::class);
        Hook::register(Sources::REGISTRY, 'own', $own);
        Hook::register(Sources::REGISTRY, 'broken', 'not a source');

        $sources = $this->app->make(Sources::class)->all();

        $this->assertSame($own, $sources['own']);
        $this->assertSame($own, $this->app->make(Sources::class)->get('own'));
        $this->assertArrayNotHasKey('broken', $sources);
    }

    public function test_only_who_may_view_a_module_may_offer_it(): void
    {
        // Nobody signed in to the panel: the public site, a console command.
        $this->assertTrue($this->source()->allowed());

        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-secret']);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Stories', 'permissions' => ['linked_stories.view']]));
        $this->actingAs($user, 'admin');

        $this->assertFalse($this->source()->allowed());
        $this->assertTrue($this->source('linked_stories')->allowed());
    }

    public function test_the_fields_of_a_source_say_what_can_be_shown_filtered_and_sorted_by(): void
    {
        $fields = array_map(
            static fn (DataField $field): array => [$field->name, $field->label, $field->kind, $field->filterable, $field->sortable, $field->shown],
            $this->source()->fields(),
        );

        $this->assertSame([
            'active_from' => ['active_from', 'Published', Kind::Date, true, true, false],
            'section_id' => ['section_id', 'Section', Kind::Section, true, false, false],
            'summary' => ['summary', 'Summary', Kind::Text, false, false, true],
            'price' => ['price', 'Price', Kind::Number, true, true, true],
            'stock' => ['stock', 'Stock', Kind::Number, true, true, true],
            'issued' => ['issued', 'Issued', Kind::Date, true, true, true],
            'color' => ['color', 'Color', Kind::Choice, true, false, true],
            'tags' => ['tags', 'Tags', Kind::Choices, true, false, true],
            'brand' => ['brand', 'Brand', Kind::Link, true, false, true],
            'similar' => ['similar', 'Similar', Kind::Links, true, false, true],
            'orderable' => ['orderable', 'Orderable', Kind::Flag, true, false, false],
            'hit' => ['hit', 'Hit', Kind::Flag, true, false, false],
        ], $fields);
    }

    public function test_a_translated_column_is_shown_but_neither_filtered_nor_sorted_by(): void
    {
        // Stories have a name, a code and a text: all have places of their own.
        $this->assertSame([], $this->source('linked_stories')->fields());
    }

    public function test_a_field_and_a_selection_ask_for_nothing_unless_told(): void
    {
        $field = new DataField('name', 'Name', Kind::Number);
        $selection = new Selection;

        $this->assertSame([false, false, true], [$field->filterable, $field->sortable, $field->shown]);
        $this->assertSame(
            [[], Selection::MODULE_ORDER, false, 12, 1, 'page', []],
            [$selection->conditions, $selection->sort, $selection->descending, $selection->perPage, $selection->page, $selection->pageName, $selection->show],
        );
    }

    /**
     * Only what the database can answer is filtered or sorted by: a field
     * with no column, no options, no model or no relation is only shown.
     */
    public function test_a_field_the_database_knows_nothing_of_is_not_filtered_or_sorted_by(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model !== Offer::class ? $fields : [
            ...$fields,
            NumberField::make('ghost_number')->label('Number'),
            SelectField::make('ghost_choice')->label('Choice')->options(['a' => 'A']),
            SelectField::make('preview_text_type')->label('No options'),
            BelongsToField::make('ghost_link')->label('Link')->model(Brand::class),
            BelongsToField::make('orphan')->label('No model'),
            CheckboxField::make('ghost_flag')->label('Flag'),
            BelongsToManyField::make('ghost_links')->label('No relation')->model(Brand::class),
            BelongsToManyField::make('similar')->label('Similar without a model'),
            TreeSelectField::make('ghost_sections')->label('Sections')->model(ProductSection::class)->multiple(),
        ]);

        $fields = $this->source()->fields();

        foreach (['ghost_number', 'ghost_choice', 'preview_text_type', 'ghost_link', 'orphan', 'ghost_flag', 'ghost_links', 'similar'] as $name) {
            $this->assertSame([false, false], [$fields[$name]->filterable, $fields[$name]->sortable], $name);
        }

        // Several sections at once are not offered at all.
        $this->assertArrayNotHasKey('ghost_sections', $fields);
        $this->assertSame([], $this->source()->options('orphan'));
    }

    public function test_the_options_of_a_choice_are_text_whatever_the_field_holds(): void
    {
        $field = SelectField::make('size')->options([
            ['value' => ['a'], 'label' => 'A list'],
            ['value' => 1.5, 'label' => 5],
            ['label' => 'No value'],
            ['value' => 'bare'],
        ]);

        $this->assertSame(['1.5' => '5', 'bare' => 'bare'], ModuleFields::choices($field));
        $this->assertSame([], ModuleFields::choices(TextField::make('name')));
    }

    public function test_the_values_of_a_choice_field_are_its_options(): void
    {
        $source = $this->source();

        $this->assertSame(['silver' => 'Silver', 'black' => 'Black'], $source->options('color'));
        $this->assertSame(['new' => 'New', 'sale' => 'Sale', 5 => 'Five'], $source->options('tags'));
        $this->assertSame([], $source->options('price'));
        $this->assertSame([], $source->options('summary'));
        $this->assertSame([], $source->options('nothing'));
    }

    public function test_the_values_of_a_link_are_the_records_a_visitor_may_see(): void
    {
        $acme = $this->brand('Acme');
        $this->brand('');
        $zenit = $this->brand('Zenit');
        $this->offer('Shown');
        $this->offer('Hidden', ['active' => false]);

        $source = $this->source();

        $this->assertSame([$acme->id => 'Acme', $zenit->id => 'Zenit'], $source->options('brand'));
        $this->assertSame(['Shown'], array_values($source->options('similar')));
        $this->assertContains('list:'.Brand::class, $this->app->make(RecordCache::class)->readNames());
    }

    public function test_a_long_list_of_values_is_cut_short(): void
    {
        foreach (range(1, ModuleSource::MAX_OPTIONS + 2) as $number) {
            $this->brand('Brand '.$number);
            ProductSection::query()->create(['name' => 'Section '.$number, 'code' => 's'.$number]);
        }

        $this->assertCount(200, $this->source()->options('brand'));
        $this->assertCount(200, $this->source()->options('section_id'));
    }

    public function test_sections_are_listed_below_their_parents(): void
    {
        $section = static fn (string $name, array $more = []): ProductSection => ProductSection::query()->create(['name' => $name, 'code' => str($name)->slug()->value(), ...$more]);
        $second = $section('Second', ['sort' => 20]);
        $first = $section('First', ['sort' => 10]);
        $child = $section('Child', ['parent_id' => $first->id]);
        $grandchild = $section('Grandchild', ['parent_id' => $child->id]);
        $hidden = $section('Hidden', ['active' => false, 'sort' => 30]);
        $orphan = $section('Orphan', ['parent_id' => $hidden->id, 'sort' => 40]);
        $nameless = ProductSection::query()->create(['name' => '', 'code' => 'nameless', 'sort' => 50]);
        $below = $section('Below', ['parent_id' => $nameless->id]);

        $this->assertSame([
            $first->id => 'First',
            $child->id => '— Child',
            $grandchild->id => '— — Grandchild',
            $second->id => 'Second',
            $orphan->id => 'Orphan',
            $below->id => '— Below',
        ], $this->source()->options('section_id'));
        $this->assertContains('list:'.ProductSection::class, $this->app->make(RecordCache::class)->readNames());
    }

    /**
     * @return array<string,array{0:string}>
     */
    public static function modules(): array
    {
        return ['without a record cache' => ['offers'], 'from the record cache' => ['cached_offers']];
    }

    #[DataProvider('modules')]
    public function test_a_list_has_only_published_records_of_the_current_site(string $key): void
    {
        $second = $this->secondSite();
        $this->offer('Shown', ['active_from' => now()->subDay(), 'active_to' => now()->addDay()]);
        $this->offer('Open', ['active_from' => null]);
        $this->offer('Off', ['active' => false]);
        $this->offer('Later', ['active_from' => now()->addDay()]);
        $this->offer('Over', ['active_to' => now()->subDay()]);
        $this->offer('Elsewhere', ['site_id' => $second->id]);
        $this->offer('No address', ['code' => null]);
        $this->offer('Empty address', ['code' => '']);
        $sites = $this->app->make(Sites::class);

        $sites->setCurrent($sites->default());
        $this->assertEqualsCanonicalizing(['Shown', 'Open'], $this->titles(key: $key));

        $sites->setCurrent($sites->findByCode('second'));
        $this->assertSame(['Elsewhere'], $this->titles(key: $key));
    }

    public function test_a_translated_module_lists_what_is_written_in_the_language(): void
    {
        $this->language('ru');
        LinkedStory::query()->create(['name' => ['en' => 'Both', 'ru' => 'Обе'], 'code' => ['en' => 'both', 'ru' => 'obe']]);
        LinkedStory::query()->create(['name' => ['en' => 'English only'], 'code' => ['en' => 'english']]);
        LinkedStory::query()->create(['name' => ['en' => 'No name', 'ru' => ''], 'code' => ['en' => 'no-name', 'ru' => 'bez']]);
        LinkedStory::query()->create(['name' => ['en' => 'No code', 'ru' => 'Без адреса'], 'code' => ['en' => 'no-code']]);

        $this->assertEqualsCanonicalizing(['Both', 'English only', 'No name', 'No code'], $this->titles(key: 'linked_stories'));

        app()->setLocale('ru');

        $this->assertSame(['Обе'], $this->titles(key: 'linked_stories'));
    }

    /**
     * @return array<string,array{0:array<int,array{0:string,1:array<int,string>,2?:string|null,3?:string|null}>,1:array<int,string>}>
     */
    public static function conditions(): array
    {
        return [
            'nothing asked' => [[], ['One', 'Two', 'Three']],
            'a number from' => [[['price', [], '20', null]], ['Two']],
            'a number up to' => [[['price', [], null, '19.99']], ['One']],
            'a number between' => [[['price', [], '10.5', '20.5']], ['One', 'Two']],
            'a whole number against a fraction' => [[['stock', [], '1.5', null]], ['Two']],
            'a date from' => [[['issued', [], '2026-02-01', null]], ['Two', 'Three']],
            'a date up to' => [[['issued', [], null, '2026-02-01']], ['One', 'Two']],
            'a day of a time' => [[['active_from', [], '2026-01-05', '2026-01-05']], ['One']],
            'one choice' => [[['color', ['black']]], ['Two']],
            'any of the choices' => [[['color', ['black', 'silver']]], ['One', 'Two']],
            'one of several' => [[['tags', ['sale']]], ['One', 'Two']],
            'any of several' => [[['tags', ['new', 'sale']]], ['One', 'Two']],
            'a number kept as text' => [[['tags', ['5']]], ['One', 'Three']],
            'a flag that is on' => [[['orderable', ['1']]], ['One']],
            'a flag that is off or empty' => [[['orderable', ['0']]], ['Two', 'Three']],
            'a boolean that is on' => [[['hit', ['1']]], ['Two']],
            'a boolean that is off or empty' => [[['hit', ['0']]], ['One', 'Three']],
            'all conditions at once' => [[['tags', ['sale']], ['price', [], '20', null]], ['Two']],
            'a choice of nothing' => [[['color', []]], ['One', 'Two', 'Three']],
            'a range whatever its values' => [[['price', ['999'], '20', null]], ['Two']],
            'what follows a field that is not there' => [[['secret', ['1']], ['color', ['black']]], ['Two']],
            'a field that is not there' => [[['secret', ['1']]], ['One', 'Two', 'Three']],
            'a column that is no field' => [[['sort', ['999']]], ['One', 'Two', 'Three']],
            'a field that is only shown' => [[['summary', ['nothing']]], ['One', 'Two', 'Three']],
        ];
    }

    /**
     * @param  array<int,array{0:string,1:array<int,string>,2?:string|null,3?:string|null}>  $asked
     * @param  array<int,string>  $expected
     */
    #[DataProvider('conditions')]
    public function test_the_records_are_narrowed_by_the_fields(array $asked, array $expected): void
    {
        $this->offer('One', ['sort' => 1, 'price' => 10.5, 'stock' => 1, 'issued' => '2026-01-10', 'active_from' => '2026-01-05 23:30:00', 'color' => 'silver', 'tags' => ['sale', '5'], 'orderable' => 'Y', 'hit' => false]);
        $this->offer('Two', ['sort' => 2, 'price' => 20.5, 'stock' => 2, 'issued' => '2026-02-01', 'active_from' => '2026-01-06 00:10:00', 'color' => 'black', 'tags' => ['sale', 'new'], 'orderable' => 'N', 'hit' => true]);
        $this->offer('Three', ['sort' => 3, 'issued' => '2026-03-15', 'tags' => [5]]);

        $conditions = array_map(static fn (array $one): Condition => new Condition($one[0], $one[1], $one[2] ?? null, $one[3] ?? null), $asked);

        $this->assertSame($expected, $this->titles($conditions));
    }

    public function test_a_section_takes_the_sections_below_it(): void
    {
        $section = static fn (string $name, ?int $parent = null): ProductSection => ProductSection::query()->create(['name' => $name, 'code' => $name, 'parent_id' => $parent]);
        $top = $section('top');
        $child = $section('child', $top->id);
        $grandchild = $section('grandchild', $child->id);
        $other = $section('other');
        $this->offer('At the top', ['sort' => 1, 'section_id' => $top->id]);
        $this->offer('Below', ['sort' => 2, 'section_id' => $grandchild->id]);
        $this->offer('Beside', ['sort' => 3, 'section_id' => $other->id]);

        $this->assertSame(['At the top', 'Below'], $this->titles([new Condition('section_id', [(string) $top->id])]));
        $this->assertSame(['Below'], $this->titles([new Condition('section_id', [(string) $child->id])]));
        $this->assertSame(['Below', 'Beside'], $this->titles([new Condition('section_id', [(string) $grandchild->id, (string) $other->id])]));

        // Two sections that are each other's parent end the walk, not the site.
        $top->update(['parent_id' => $grandchild->id]);
        $this->assertSame(['At the top', 'Below'], $this->titles([new Condition('section_id', [(string) $child->id])]));
    }

    public function test_records_are_narrowed_by_what_they_link_to(): void
    {
        $acme = $this->brand('Acme');
        $zenit = $this->brand('Zenit');
        $one = $this->offer('One', ['sort' => 1, 'brand' => $acme->id]);
        $two = $this->offer('Two', ['sort' => 2, 'brand' => $zenit->id]);
        $three = $this->offer('Three', ['sort' => 3]);
        $two->similar()->attach($one->id);
        $three->similar()->attach($two->id);

        $this->assertSame(['One'], $this->titles([new Condition('brand', [(string) $acme->id])]));
        $this->assertSame(['Two'], $this->titles([new Condition('similar', [(string) $one->id])]));
        $this->assertSame(['Two', 'Three'], $this->titles([new Condition('similar', [(string) $one->id, (string) $two->id])]));
    }

    public function test_the_lists_it_was_read_from_are_remembered_for_the_page_cache(): void
    {
        $section = ProductSection::query()->create(['name' => 'Top', 'code' => 'top']);
        $cache = $this->app->make(RecordCache::class);

        $this->titles();
        $this->assertContains('list:'.Offer::class, $cache->readNames());
        $this->assertNotContains('list:'.ProductSection::class, $cache->readNames());
        $this->assertNotContains('list:'.Brand::class, $cache->readNames());

        $cache->reset();
        // Each of the other modules a selection reads.
        $this->titles([new Condition('similar', ['1']), new Condition('section_id', [(string) $section->id])]);
        $this->assertContains('list:'.ProductSection::class, $cache->readNames());
        $this->assertContains('list:'.Offer::class, $cache->readNames());
    }

    public function test_a_cached_list_that_reads_another_module_changes_with_it(): void
    {
        $top = ProductSection::query()->create(['name' => 'Top', 'code' => 'top']);
        $child = ProductSection::query()->create(['name' => 'Child', 'code' => 'child']);
        CachedOffer::query()->create(['name' => 'Inside', 'code' => 'inside', 'section_id' => $child->id]);
        $narrow = [new Condition('section_id', [(string) $top->id])];

        $this->assertSame([], $this->titles($narrow, key: 'cached_offers'));

        $child->update(['parent_id' => $top->id]);

        $this->assertSame(['Inside'], $this->titles($narrow, key: 'cached_offers'));
    }

    /**
     * @return array<string,array{0:string,1:bool,2:array<int,string>}>
     */
    public static function orders(): array
    {
        return [
            'the module\'s own' => [Selection::MODULE_ORDER, false, ['Banana', 'Cherry', 'Apple', 'Damson']],
            'its own whatever the direction' => [Selection::MODULE_ORDER, true, ['Banana', 'Cherry', 'Apple', 'Damson']],
            'by title' => [Selection::BY_TITLE, false, ['Apple', 'Banana', 'Cherry', 'Damson']],
            'by title backwards' => [Selection::BY_TITLE, true, ['Damson', 'Cherry', 'Banana', 'Apple']],
            'by a number, the empty ones last' => ['price', false, ['Apple', 'Banana', 'Cherry', 'Damson']],
            'by a number backwards, the empty ones still last' => ['price', true, ['Banana', 'Apple', 'Cherry', 'Damson']],
            'by publication' => ['active_from', false, ['Damson', 'Apple', 'Cherry', 'Banana']],
            'by a field that does not sort' => ['color', false, ['Banana', 'Cherry', 'Apple', 'Damson']],
            'by a column that is no field' => ['id', true, ['Banana', 'Cherry', 'Apple', 'Damson']],
        ];
    }

    /**
     * @param  array<int,string>  $expected
     */
    #[DataProvider('orders')]
    public function test_the_records_are_ordered_as_asked(string $sort, bool $descending, array $expected): void
    {
        // Cherry and Damson have no price: equal, they keep the order of their keys.
        $this->offer('Cherry', ['sort' => 2, 'active_from' => '2026-03-01', 'color' => 'black']);
        $this->offer('Banana', ['sort' => 1, 'price' => 20, 'active_from' => '2026-04-01', 'color' => 'silver']);
        $this->offer('Apple', ['sort' => 3, 'price' => 10, 'active_from' => '2026-02-01']);
        $this->offer('Damson', ['sort' => 4, 'active_from' => '2026-01-01']);

        $this->assertSame($expected, $this->titles(sort: $sort, descending: $descending));
    }

    public function test_a_translated_title_is_ordered_by_in_the_language_of_the_page(): void
    {
        $this->language('ru');
        LinkedStory::query()->create(['name' => ['en' => 'Alpha', 'ru' => 'Яблоко'], 'code' => ['en' => 'a', 'ru' => 'a'], 'sort' => 2]);
        LinkedStory::query()->create(['name' => ['en' => 'Beta', 'ru' => 'Арбуз'], 'code' => ['en' => 'b', 'ru' => 'b'], 'sort' => 1]);

        $this->assertSame(['Alpha', 'Beta'], $this->titles(sort: Selection::BY_TITLE, key: 'linked_stories'));

        app()->setLocale('ru');

        $this->assertSame(['Арбуз', 'Яблоко'], $this->titles(sort: Selection::BY_TITLE, key: 'linked_stories'));
    }

    #[DataProvider('modules')]
    public function test_a_page_of_the_records_has_its_numbers(string $key): void
    {
        foreach (range(1, 5) as $number) {
            $this->offer('Offer '.$number, ['sort' => $number]);
        }

        $page = $this->source($key)->items(new Selection(perPage: 2, page: 3, pageName: 'p'));

        $this->assertSame([5, 2, 3, 3], [$page->total(), $page->perPage(), $page->currentPage(), $page->lastPage()]);
        $this->assertSame(['Offer 5'], array_map(static fn (Item $item): string => $item->title, $page->items()));
        $this->assertStringEndsWith('?p=2', (string) $page->previousPageUrl());
    }

    #[DataProvider('modules')]
    public function test_a_card_has_the_parts_that_were_asked_for(string $key): void
    {
        $acme = $this->brand('Acme');
        $this->offer('Full', [
            'sort' => 1, 'preview_picture' => 'offers/full.jpg', 'active_from' => '2026-03-01 10:00:00', 'preview_text' => '<p>Short</p>',
            'summary' => 'In a line', 'price' => 12.5, 'issued' => '2026-01-10', 'color' => 'black', 'tags' => ['new', 'sale'], 'brand' => $acme->id, 'orderable' => 'Y',
        ]);
        $this->offer('Bare', ['sort' => 2]);
        $source = $this->source($key);

        [$full, $bare] = $source->items(new Selection(show: [Selection::PICTURE, Selection::DATE, Selection::TEXT, 'brand', 'price', 'summary', 'color', 'tags', 'issued', 'orderable', 'active_from', 'secret']))->items();

        $path = $key === 'offers' ? 'offers' : 'cached-offers';
        $this->assertSame($this->root().'/'.$path.'/full', $full->url);
        $this->assertStringEndsWith('/storage/offers/full.jpg', (string) $full->image);
        $this->assertSame('2026-03-01', $full->date?->toDateString());
        $this->assertSame('<p>Short</p>', $full->text?->toHtml());
        // In the order of the form, and a flag, the date's own field and unknown names are not lines.
        $this->assertSame([
            ['label' => 'Summary', 'value' => 'In a line'],
            ['label' => 'Price', 'value' => '12.5'],
            ['label' => 'Issued', 'value' => 'January 10, 2026'],
            ['label' => 'Color', 'value' => 'Black'],
            ['label' => 'Tags', 'value' => 'New, Sale'],
            ['label' => 'Brand', 'value' => 'Acme'],
        ], array_map(static fn (array $line): array => $line['label'] === 'Price' ? [...$line, 'value' => rtrim($line['value'], '0')] : $line, $full->lines));
        $this->assertSame([null, null, null, []], [$bare->image, $bare->date, $bare->text, $bare->lines]);

        [$full] = $source->items(new Selection)->items();

        $this->assertSame(['Full', null, null, null, []], [$full->title, $full->image, $full->date, $full->text, $full->lines]);
    }

    /**
     * PostgreSQL refuses to compare a numeric key with other text: such a
     * name never reaches the database.
     */
    public function test_a_name_that_cannot_be_a_key_asks_the_database_nothing(): void
    {
        $source = $this->source();
        $source->fields();
        $cache = $this->app->make(RecordCache::class);
        $cache->reset();
        DB::enableQueryLog();

        $this->assertNull($source->item('one', []));
        $this->assertSame([], DB::getQueryLog());
        $this->assertSame([], $cache->readNames());

        $this->assertNull($source->item('1', []));
        $this->assertNotSame([], DB::getQueryLog());
    }

    #[DataProvider('modules')]
    public function test_one_record_is_given_while_a_visitor_may_see_it(string $key): void
    {
        $second = $this->secondSite();
        $shown = $this->offer('Shown', ['price' => 5, 'preview_text' => 'Text']);
        $off = $this->offer('Off', ['active' => false]);
        $elsewhere = $this->offer('Elsewhere', ['site_id' => $second->id]);
        $sites = $this->app->make(Sites::class);
        $sites->setCurrent($sites->default());
        $source = $this->source($key);

        $item = $source->item((string) $shown->id, [Selection::TEXT]);

        $this->assertSame(['Shown', 'Text', null], [$item?->title, $item?->text?->toHtml(), $item?->image]);
        $this->assertSame([], $item?->lines);
        $this->assertNull($source->item((string) $off->id, []));
        $this->assertNull($source->item((string) $elsewhere->id, []));
        $this->assertNull($source->item('999', []));
        $this->assertNull($source->item($shown->id.' or 1=1', []));
        $this->assertNull($source->item('one', []));
        $this->assertContains('list:'.($key === 'offers' ? Offer::class : CachedOffer::class), $this->app->make(RecordCache::class)->readNames());

        $shown->delete();

        $this->assertNull($this->source($key === 'offers' ? $key : 'offers')->item((string) $shown->id, []));
    }

    public function test_the_editor_searches_the_records_of_the_module(): void
    {
        $found = $this->offer('Findable');
        $this->offer('Other');

        $source = $this->source();
        $picker = $source->picker('record', 'https://example.com/search?source=offers')->toArray();

        $this->assertSame(['record', 'belongsTo', 'https://example.com/search?source=offers'], [$picker['name'], $picker['type'], $picker['searchUrl']]);
        $this->assertSame(['data' => [['value' => $found->id, 'label' => 'Findable']], 'more' => false], $source->search('find', 1));
    }

    /**
     * @return array<string,array{0:Kind,1:mixed,2:mixed,3:array{0:?string,1:?string}|null}>
     */
    public static function ranges(): array
    {
        return [
            'two numbers' => [Kind::Number, '1', '2.5', ['1', '2.5']],
            'numbers as they are typed' => [Kind::Number, ' -3,25 ', 7, ['-3.25', '7']],
            'one bound' => [Kind::Number, '', '5', [null, '5']],
            'the other' => [Kind::Number, '5', null, ['5', null]],
            'the longest' => [Kind::Number, '123456789012.123456', null, ['123456789012.123456', null]],
            'too long' => [Kind::Number, '1234567890123', '1.1234567', null],
            'no numbers' => [Kind::Number, '1e3', 'ten', null],
            'text around a number' => [Kind::Number, 'a1', '1a', null],
            'a line break after one' => [Kind::Number, "1\n2", ['1'], null],
            'nothing' => [Kind::Number, null, null, null],
            'two dates' => [Kind::Date, '2026-01-31', ' 2026-02-28 ', ['2026-01-31', '2026-02-28']],
            'a leap day' => [Kind::Date, "2024-02-29\n", null, ['2024-02-29', null]],
            'no such day' => [Kind::Date, '2026-02-29', '2026-13-01', null],
            'not a date' => [Kind::Date, '31.01.2026', 'x2026-01-31', null],
            'text after a date' => [Kind::Date, '2026-01-31x', '2026-1-3', null],
            'a longer year' => [Kind::Date, '12026-01-31', null, null],
        ];
    }

    /**
     * @param  array{0:?string,1:?string}|null  $expected
     */
    #[DataProvider('ranges')]
    public function test_a_range_takes_only_what_it_can_compare(Kind $kind, mixed $min, mixed $max, ?array $expected): void
    {
        $range = Condition::range(new DataField('field', 'Field', $kind), $min, $max);

        $this->assertSame($expected, $range === null ? null : [$range->min, $range->max]);

        if ($range !== null) {
            $this->assertSame(['field', []], [$range->field, $range->values]);
        }
    }
}
