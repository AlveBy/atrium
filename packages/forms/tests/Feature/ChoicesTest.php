<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Resources\ResourceRegistry;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Sites;
use Atrium\Forms\Choices\Choice;
use Atrium\Forms\Choices\Choices;
use Atrium\Forms\Choices\Offer;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Country;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\Fixtures\Label;
use Atrium\Forms\Tests\Fixtures\Region;
use Atrium\Forms\Tests\ModulesTestCase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What the lists of a form offer: typed choices, those of the module field a
 * list fills, and the records of a module a visitor may see, all of them
 * narrowed by the list above.
 */
final class ChoicesTest extends ModulesTestCase
{
    /**
     * @param  array<int,array<string,mixed>>  $fields
     * @param  array<string,string>|null  $target
     * @return array<string,Offer>
     */
    private function offers(array $fields, ?array $target = null, string $module = 'inquiries', string $locale = 'en'): array
    {
        return $this->app->make(Choices::class)->of($this->formWith($fields, $target, $module), $locale);
    }

    /**
     * @param  list<Choice>  $choices
     * @return list<array{string,string,string|null}>
     */
    private static function plain(array $choices): array
    {
        return array_map(static fn (Choice $choice): array => [$choice->value, $choice->label, $choice->parent], $choices);
    }

    /**
     * @return list<string>
     */
    private static function labels(Offer $offer): array
    {
        return array_map(static fn (Choice $choice): string => $choice->label, $offer->choices);
    }

    /**
     * @return array<string,array{string,bool,list<array{string,string|null}>}>
     */
    public static function texts(): array
    {
        return [
            'nothing' => ['', false, []],
            'lines of any system, trimmed' => ["  One \r\nTwo\rThree\n\n Four", false, [['One', null], ['Two', null], ['Three', null], ['Four', null]]],
            'brackets are choices where there are no headings' => ["[A]\nB", false, [['[A]', null], ['B', null]]],
            'headings' => ["Alone\n[ Germany ]\nBerlin\nBonn\n[France]\nParis", true, [['Alone', null], ['Berlin', 'Germany'], ['Bonn', 'Germany'], ['Paris', 'France']]],
            'a heading is a whole line in brackets' => ["[A]\n[B] and more\nless [C]\n[]\n[Ü]\nx", true, [['[B] and more', 'A'], ['less [C]', 'A'], ['[]', 'A'], ['x', 'Ü']]],
        ];
    }

    /**
     * @param  list<array{string,string|null}>  $expected
     */
    #[DataProvider('texts')]
    public function test_the_lines_of_typed_choices(string $text, bool $headings, array $expected): void
    {
        $this->assertSame($expected, Choices::lines($text, $headings));
    }

    public function test_a_text_means_a_value_first_and_a_label_next(): void
    {
        $offer = new Offer([new Choice('de', 'Germany'), new Choice('Germany', 'Old Germany'), new Choice('fr', 'France')]);

        $this->assertSame('Germany', Choices::resolve($offer, 'Germany'));
        $this->assertSame('fr', Choices::resolve($offer, 'France'));
        $this->assertSame('de', Choices::resolve($offer, 'de'));
        $this->assertNull(Choices::resolve($offer, 'Spain'));
    }

    public function test_an_offer_says_what_may_be_chosen_under_a_value(): void
    {
        $alone = new Offer([new Choice('1', 'One')]);
        $under = new Offer([new Choice('a', 'A', '1'), new Choice('b', 'B', '2'), new Choice('c', 'C', '1')], 'first');

        $this->assertSame($alone->choices, $alone->under(null));
        $this->assertSame(['a', 'c'], array_column($under->under('1'), 'value'));
        $this->assertSame(['a', 'c'], array_column($under->under(1), 'value'));
        // A list, numbered from the start.
        $this->assertSame([0], array_keys($under->under('2')));
        $this->assertSame([], $under->under(null));
        $this->assertSame([], $under->under(['1']));
        $this->assertSame([], $under->under('3'));
        $this->assertSame('B', $under->label('b'));
        $this->assertNull($under->label('d'));
    }

    public function test_only_lists_and_radio_buttons_offer_choices(): void
    {
        $offers = $this->offers([
            ['name' => 'name', 'type' => 'text'],
            ['name' => 'one', 'type' => 'select', 'options' => "A\nB\nA"],
            ['name' => 'two', 'type' => 'radio', 'options' => ''],
            ['name' => 'agree', 'type' => 'checkbox'],
        ]);

        $this->assertSame(['one', 'two'], array_keys($offers));
        $this->assertSame([['A', 'A', null], ['B', 'B', null]], self::plain($offers['one']->choices));
        $this->assertSame([], $offers['two']->choices);
        $this->assertNull($offers['one']->parent);
    }

    public function test_typed_choices_of_a_dependent_list_stand_under_choices_of_the_one_above(): void
    {
        $offers = $this->offers([
            ['name' => 'country', 'type' => 'select', 'options' => "Germany\nFrance"],
            ['name' => 'city', 'type' => 'select', 'depends_on' => 'country', 'options' => "Nowhere\n[Germany]\nBerlin\nSpringfield\n[France]\nParis\nSpringfield\n[Spain]\nMadrid\n[Germany]\nBerlin"],
            ['name' => 'office', 'type' => 'radio', 'depends_on' => 'city', 'options' => "[Berlin]\nMitte\n[Paris]\nMarais"],
        ]);

        $this->assertSame('country', $offers['city']->parent);
        // Without a heading, or under a choice there is not: left out. The
        // same name may stand under two.
        $this->assertSame(
            [['Berlin', 'Berlin', 'Germany'], ['Springfield', 'Springfield', 'Germany'], ['Paris', 'Paris', 'France'], ['Springfield', 'Springfield', 'France']],
            self::plain($offers['city']->choices),
        );
        $this->assertSame('city', $offers['office']->parent);
        $this->assertSame([['Mitte', 'Mitte', 'Berlin'], ['Marais', 'Marais', 'Paris']], self::plain($offers['office']->choices));
    }

    public function test_a_list_depends_only_on_one_above_it(): void
    {
        $offers = $this->offers([
            ['name' => 'city', 'type' => 'select', 'depends_on' => 'country', 'options' => "[Germany]\nBerlin"],
            ['name' => 'country', 'type' => 'select', 'options' => 'Germany'],
            ['name' => 'self', 'type' => 'select', 'depends_on' => 'self', 'options' => 'Me'],
        ]);

        $this->assertNull($offers['city']->parent);
        $this->assertSame(['[Germany]', 'Berlin'], self::labels($offers['city']));
        $this->assertNull($offers['self']->parent);
    }

    public function test_the_typed_choices_are_those_of_the_language_asked(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'is_active' => true]);
        $this->app->forgetInstance(ContentLanguages::class);

        $offers = $this->offers([['name' => 'one', 'type' => 'select', 'options' => ['en' => 'Yes', 'de' => 'Ja']]], locale: 'de');

        $this->assertSame(['Ja'], self::labels($offers['one']));
    }

    public function test_a_list_takes_the_choices_of_the_module_field_it_fills(): void
    {
        $offers = $this->offers(
            [
                ['name' => 'kind', 'type' => 'select', 'source' => '@target'],
                ['name' => 'tags', 'type' => 'radio', 'source' => '@target'],
                ['name' => 'under', 'type' => 'select', 'source' => '@target'],
            ],
            ['title' => 'kind', 'kind' => 'kind', 'stage' => 'kind', 'tags' => 'tags', 'details' => 'under'],
        );

        // The first list field it fills.
        $this->assertSame([['order', 'Order', null], ['delivery', 'Delivery', null]], self::plain($offers['kind']->choices));
        $this->assertSame([['gift', 'Gift', null], ['bulk', 'Bulk', null]], self::plain($offers['tags']->choices));
        $this->assertSame([], $offers['under']->choices);
    }

    public function test_of_two_module_fields_a_list_fills_the_module_s_first_counts(): void
    {
        // "stage" stands before "tags" in the module, whatever the order of
        // the target; "kind", before both, is not filled by this list.
        $offers = $this->offers([['name' => 'step', 'type' => 'select', 'source' => '@target']], ['tags' => 'step', 'stage' => 'step']);

        $this->assertSame([['new', 'New', null], ['done', 'Done', null]], self::plain($offers['step']->choices));
    }

    public function test_an_option_without_a_value_of_its_own_is_left_out(): void
    {
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model !== Inquiry::class ? $fields : array_map(
            static fn ($field) => $field->getName() === 'kind' ? $field->options([['value' => ['a'], 'label' => 'Group'], ['label' => 'No value'], ['value' => 7]]) : $field,
            $fields,
        ));

        $offers = $this->offers([['name' => 'kind', 'type' => 'select', 'source' => '@target']], ['kind' => 'kind']);

        $this->assertSame([['7', '7', null]], self::plain($offers['kind']->choices));
    }

    /**
     * @return array<string,array{array<string,string>|null,string}>
     */
    public static function noTargetChoices(): array
    {
        return [
            'no module' => [null, 'inquiries'],
            'a module that is gone' => [['kind' => 'kind'], 'ghosts'],
            'nothing filled' => [[], 'inquiries'],
            'no field of that name' => [['colour' => 'kind'], 'inquiries'],
            'a list of records, not of options' => [['city_id' => 'kind'], 'inquiries'],
        ];
    }

    /**
     * @param  array<string,string>|null  $target
     */
    #[DataProvider('noTargetChoices')]
    public function test_without_a_list_field_to_fill_there_is_nothing_to_take(?array $target, string $module): void
    {
        $offers = $this->offers([['name' => 'kind', 'type' => 'select', 'source' => '@target']], $target, $module);

        $this->assertEquals(new Offer([]), $offers['kind']);
    }

    public function test_a_list_offers_the_records_a_visitor_may_see(): void
    {
        Carbon::setTestNow('2026-06-15 12:00:30');
        $shop = Site::query()->create(['code' => 'shop', 'name' => 'Shop']);
        $this->city('Later', sort: 900);
        $first = $this->city('First', sort: 10);
        $this->city('Second', sort: 10);
        $this->city('Off', ['active' => false]);
        $this->city('Not yet', ['active_from' => '2026-06-16 00:00:00']);
        $this->city('Over', ['active_to' => '2026-06-14 00:00:00']);
        $this->city('Now', ['active_from' => '2026-06-15 12:00:00', 'active_to' => '2026-06-15 12:00:00']);
        $this->city('Elsewhere', ['site_id' => $shop->id]);
        City::query()->create(['name' => ['de' => 'Nur deutsch']]);
        $this->app->make(Sites::class)->setCurrent(Site::query()->where('id', '!=', $shop->id)->firstOrFail());

        $offers = $this->offers([['name' => 'city', 'type' => 'select', 'source' => 'cities']]);

        $this->assertSame(['First', 'Second', 'Now', 'Later'], self::labels($offers['city']));
        $this->assertSame((string) $first->id, $offers['city']->choices[0]->value);
        $this->assertNull($offers['city']->parent);
    }

    public function test_the_names_are_those_of_the_language_asked_and_none_stand_in(): void
    {
        $this->city('Munich', ['name' => ['en' => 'Munich', 'de' => 'München']]);
        $this->city('Berlin');

        $offers = $this->offers([['name' => 'city', 'type' => 'select', 'source' => 'cities']], locale: 'de');

        $this->assertSame(['München'], self::labels($offers['city']));
    }

    public function test_a_module_without_publication_offers_all_its_records_by_their_key(): void
    {
        Region::query()->create(['id' => 2, 'name' => 'South']);
        Region::query()->create(['id' => 1, 'name' => 'North']);

        $offers = $this->offers([['name' => 'region', 'type' => 'radio', 'source' => 'regions']]);

        $this->assertSame([['1', 'North', null], ['2', 'South', null]], self::plain($offers['region']->choices));
    }

    public function test_a_module_that_is_not_there_offers_nothing(): void
    {
        $offers = $this->offers([
            ['name' => 'one', 'type' => 'select', 'source' => 'ghosts'],
            ['name' => 'two', 'type' => 'select', 'source' => 'form_submissions'],
        ]);

        $this->assertEquals(new Offer([]), $offers['one']);
        $this->assertEquals(new Offer([]), $offers['two']);
    }

    public function test_a_page_that_shows_records_is_dropped_when_they_change(): void
    {
        $this->offers([['name' => 'city', 'type' => 'select', 'source' => 'cities']]);

        $this->assertContains('list:'.City::class, $this->app->make(RecordCache::class)->readNames());
    }

    public function test_a_list_offers_so_many_records_and_no_more(): void
    {
        Region::query()->insert(array_map(static fn (int $i): array => ['name' => "Region {$i}"], range(1, Choices::MAX_RECORDS + 1)));

        $offers = $this->offers([['name' => 'region', 'type' => 'select', 'source' => 'regions']]);

        $this->assertSame(1000, count($offers['region']->choices));
    }

    public function test_the_fields_a_dependent_list_may_be_filtered_by(): void
    {
        $this->assertSame(
            ['name', 'country', 'zone', 'tags', 'country_id', 'twin_countries', 'region_id', 'code', 'population', 'sort'],
            array_keys($this->app->make(Choices::class)->filters(City::class)),
        );
    }

    /**
     * @return array<string,array{string}>
     */
    public static function filters(): array
    {
        return [
            'a relation' => ['country_id'],
            'several relations' => ['twin_countries'],
            'a tree' => ['region_id'],
            'an option' => ['country'],
            'a text' => ['code'],
            'a number' => ['population'],
        ];
    }

    #[DataProvider('filters')]
    public function test_the_records_are_those_that_go_with_the_choice_above(string $filter): void
    {
        $germany = Country::query()->create(['id' => 10, 'name' => 'Germany', 'code' => 'de']);
        $france = Country::query()->create(['id' => 20, 'name' => 'France', 'code' => 'fr']);
        Region::query()->create(['id' => 10, 'name' => 'Germany']);
        Region::query()->create(['id' => 20, 'name' => 'France']);
        $berlin = $this->city('Berlin', ['country_id' => 10, 'region_id' => 10, 'country' => 'de', 'code' => 'Germany', 'population' => 10]);
        $berlin->twinCountries()->attach([$germany->id, $france->id]);
        $paris = $this->city('Paris', ['country_id' => 20, 'region_id' => 20, 'country' => 'fr', 'code' => 'France', 'population' => 20]);
        $paris->twinCountries()->attach($france);
        $this->city('Atlantis', ['country_id' => 30, 'region_id' => 30, 'code' => 'Atlantis', 'population' => 30]);

        $offers = $this->offers([
            ['name' => 'state', 'type' => 'select', 'source' => $filter === 'region_id' ? 'regions' : 'countries'],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => $filter, 'depends_on' => 'state'],
        ]);

        // Berlin goes with both countries it is twinned with. The list above
        // is matched by value or by name.
        $expected = [[(string) $berlin->id, 'Berlin', '10'], [(string) $paris->id, 'Paris', '20']];

        if ($filter === 'twin_countries') {
            $expected = [[(string) $berlin->id, 'Berlin', '10'], [(string) $berlin->id, 'Berlin', '20'], [(string) $paris->id, 'Paris', '20']];
        }

        if ($filter === 'country') {
            // Its values are "de" and "fr", the countries' keys numbers: no match.
            $expected = [];
        }

        $this->assertSame('state', $offers['city']->parent);
        $this->assertSame($expected, self::plain($offers['city']->choices));
    }

    public function test_records_match_a_typed_choice_by_what_the_field_holds(): void
    {
        $berlin = $this->city('Berlin', ['country' => 'de', 'zone' => 'north', 'tags' => ['sea', 'hills']]);
        $lyon = $this->city('Lyon', ['country' => 'fr', 'tags' => []]);
        $country = [
            ['name' => 'country', 'type' => 'select', 'options' => "de\nfr"],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => 'country', 'depends_on' => 'country'],
        ];
        $zone = [
            ['name' => 'zone', 'type' => 'select', 'options' => 'north'],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => 'zone', 'depends_on' => 'zone'],
        ];
        $tags = [
            ['name' => 'tag', 'type' => 'select', 'options' => "hills\nsea"],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => 'tags', 'depends_on' => 'tag'],
        ];

        $this->assertSame([[(string) $berlin->id, 'Berlin', 'de'], [(string) $lyon->id, 'Lyon', 'fr']], self::plain($this->offers($country)['city']->choices));
        Form::query()->delete();
        $this->assertSame([[(string) $berlin->id, 'Berlin', 'north']], self::plain($this->offers($zone)['city']->choices));
        Form::query()->delete();
        $this->assertSame([[(string) $berlin->id, 'Berlin', 'sea'], [(string) $berlin->id, 'Berlin', 'hills']], self::plain($this->offers($tags)['city']->choices));
    }

    public function test_the_relations_of_the_records_are_read_at_once(): void
    {
        $germany = Country::query()->create(['name' => 'Germany']);

        foreach (['Berlin', 'Bonn', 'Bremen'] as $name) {
            $this->city($name)->twinCountries()->attach($germany);
        }

        $form = $this->formWith([
            ['name' => 'state', 'type' => 'select', 'source' => 'countries'],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => 'twin_countries', 'depends_on' => 'state'],
        ]);
        DB::enableQueryLog();

        $offers = $this->app->make(Choices::class)->of($form, 'en');

        $this->assertCount(3, $offers['city']->choices);
        $this->assertCount(1, array_filter(array_column(DB::getQueryLog(), 'query'), static fn (string $query): bool => str_contains($query, 'city_country')));
    }

    public function test_a_record_not_translated_by_attribute_is_named_by_its_title(): void
    {
        config(['atrium.resources' => [...config('atrium.resources'), Label::class]]);
        $this->app->forgetInstance(ResourceRegistry::class);
        $label = Label::query()->create(['name' => 'Seven', 'code' => '7']);

        $offers = $this->offers([['name' => 'label', 'type' => 'select', 'source' => 'labels']]);

        $this->assertSame([[(string) $label->id, '7', null]], self::plain($offers['label']->choices));
    }

    public function test_a_field_another_package_added_says_where_its_value_is(): void
    {
        $berlin = $this->city('Berlin');
        $this->city('Lyon');
        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model === City::class ? [...$fields, TextField::make('cf_mayor')] : $fields);
        Hook::filter('atrium.site.data.fields', static fn (array $fields, string $model): array => $model === City::class
            ? [...$fields, 'cf_mayor' => ['value' => static fn (City $city): mixed => $city->id === $berlin->id ? 'Ann' : null]]
            : $fields);

        $offers = $this->offers([
            ['name' => 'mayor', 'type' => 'select', 'options' => 'Ann'],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => 'cf_mayor', 'depends_on' => 'mayor'],
        ]);

        $this->assertSame([[(string) $berlin->id, 'Berlin', 'Ann']], self::plain($offers['city']->choices));
    }

    /**
     * @return array<string,array{string|null,string|null}>
     */
    public static function unfiltered(): array
    {
        return [
            'no field named' => [null, 'country'],
            'a field there is not' => ['colour', 'country'],
            'a field nothing is compared with' => ['picture', 'country'],
            'no list above' => ['code', null],
        ];
    }

    #[DataProvider('unfiltered')]
    public function test_without_a_field_to_compare_a_list_offers_every_record_on_its_own(?string $filter, ?string $above): void
    {
        $this->city('Berlin', ['code' => 'x']);

        $offers = $this->offers([
            ['name' => 'country', 'type' => 'select', 'options' => 'x'],
            ['name' => 'city', 'type' => 'select', 'source' => 'cities', 'source_filter' => $filter, 'depends_on' => $above],
        ]);

        $this->assertNull($offers['city']->parent);
        $this->assertSame(['Berlin'], self::labels($offers['city']));
    }

    public function test_the_site_s_own_markup_asks_for_the_choices_by_the_codes(): void
    {
        $this->formWith([['name' => 'name', 'type' => 'text'], ['name' => 'one', 'type' => 'select', 'options' => 'A']]);

        $this->assertEquals([new Choice('A', 'A')], Choices::options('request', 'one'));
        $this->assertSame([], Choices::options('request', 'name'));
        $this->assertSame([], Choices::options('request', 'none'));
        $this->assertSame([], Choices::options('nothing', 'one'));
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    private function city(string $name, array $attributes = [], int $sort = 500): City
    {
        return City::query()->create(['name' => ['en' => $name], 'sort' => $sort, ...$attributes]);
    }
}
