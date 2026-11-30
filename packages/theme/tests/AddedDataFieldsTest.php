<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\DateField;
use Atrium\Admin\Fields\MultiSelectField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\Item;
use Atrium\Theme\Data\Kind;
use Atrium\Theme\Data\ModuleQuery;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\Brand;
use Atrium\Theme\Tests\Fixtures\Offer;
use Atrium\Theme\Tests\Fixtures\ProductSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * The fields a package adds to a module's form (custom fields, say): it tells
 * the data blocks what can be done with them, reads their values and answers
 * the query hooks for them.
 */
final class AddedDataFieldsTest extends DataTestCase
{
    /** @var array<string,array<string,mixed>> code of an offer => field => stored value */
    private array $stored = [];

    /** @var array<int,array{0:string,1:mixed}> what the filter hook was asked */
    private array $filtered = [];

    /** @var array<int,array{0:string,1:string}> what the sort hook was asked */
    private array $sorted = [];

    /** How often the data blocks asked what was added. */
    private int $asked = 0;

    protected function setUp(): void
    {
        parent::setUp();

        Hook::filter('atrium.module.fields', static fn (array $fields, string $model): array => $model !== Offer::class ? $fields : [
            ...$fields,
            NumberField::make('weight')->label('Weight'),
            DateField::make('made')->label('Made'),
            CheckboxField::make('boxed')->label('Boxed'),
            SelectField::make('size')->label('Size')->options(['s' => 'Small', 'l' => 'Large', '1.5' => 'Between']),
            MultiSelectField::make('uses')->label('Uses')->options(['home' => 'Home', 'work' => 'Work']),
            BelongsToField::make('maker')->label('Maker')->model(Brand::class),
            BelongsToField::make('origin')->label('Origin'),
            TextField::make('motto')->label('Motto'),
            TreeSelectField::make('zone')->label('Zone')->model(ProductSection::class),
        ]);

        Hook::filter(Sources::FIELDS, function (array $fields, string $model): array {
            if ($model !== Offer::class) {
                return $fields;
            }

            $this->asked++;

            foreach ([
                'weight' => [true, true], 'made' => [true, false], 'boxed' => [true, false], 'size' => [true, false],
                'uses' => [true, false], 'maker' => [true, false], 'origin' => [false, false], 'motto' => [true, true], 'zone' => [true, false],
            ] as $name => [$filter, $sort]) {
                $fields[$name] = [
                    'filter' => $filter,
                    'sort' => $sort,
                    'value' => fn (Model $record): mixed => $this->stored[$record->getAttribute('code')][$name] ?? null,
                ];
            }

            return $fields;
        });

        // The package's own search: the records that have one of the values.
        Hook::filter('atrium.query.filter', function (bool $done, Builder $query, string $name, mixed $value): bool {
            if (! $done) {
                $this->filtered[] = [$name, $value];
                $query->where('offers.summary', $name);
            }

            return true;
        });

        // The package's own order: it keeps its values in "stock".
        Hook::filter('atrium.query.sort', function (bool $done, Builder $query, string $name, string $direction): bool {
            if (! $done) {
                $this->sorted[] = [$name, $direction];
                $query->orderBy('offers.stock', $direction);
            }

            return true;
        });
    }

    public function test_an_added_field_can_do_what_its_package_says(): void
    {
        $fields = array_map(
            static fn (DataField $field): array => [$field->label, $field->kind, $field->filterable, $field->sortable, $field->shown],
            array_intersect_key($this->source()->fields(), array_flip(['weight', 'made', 'boxed', 'size', 'uses', 'maker', 'origin', 'motto', 'zone'])),
        );

        $this->assertSame([
            'weight' => ['Weight', Kind::Number, true, true, true],
            'made' => ['Made', Kind::Date, true, false, true],
            'boxed' => ['Boxed', Kind::Flag, true, false, false],
            'size' => ['Size', Kind::Choice, true, false, true],
            'uses' => ['Uses', Kind::Choices, true, false, true],
            'maker' => ['Maker', Kind::Link, true, false, true],
            'origin' => ['Origin', Kind::Link, false, false, true],
            // A text is never filtered by.
            'motto' => ['Motto', Kind::Text, false, true, true],
            'zone' => ['Zone', Kind::Section, true, false, false],
        ], $fields);
    }

    public function test_what_was_added_is_asked_for_once_for_a_source(): void
    {
        $source = $this->source();
        $source->fields();
        $source->fields();
        $source->options('size');

        $this->assertSame(1, $this->asked);
    }

    public function test_the_package_narrows_the_records_by_its_fields(): void
    {
        $this->offer('Weighed', ['sort' => 1, 'summary' => 'weight', 'color' => 'black']);
        $this->offer('Other', ['sort' => 2, 'summary' => 'other', 'color' => 'black']);
        $this->offer('Silver', ['sort' => 3, 'summary' => 'weight', 'color' => 'silver']);

        // The module's own field after the added one still counts.
        $this->assertSame(['Weighed'], $this->titles([new Condition('weight', [], '1', null), new Condition('color', ['black'])]));
        $this->assertSame([['weight', ['min' => '1', 'max' => null]]], $this->filtered);
    }

    public function test_the_package_is_given_a_value_as_its_kind_asks(): void
    {
        $this->titles([
            new Condition('made', [], null, '2026-02-01'),
            new Condition('boxed', ['0', '1']),
            new Condition('size', ['s', 'l']),
            new Condition('maker', ['7']),
        ]);

        $this->assertSame([
            ['made', ['min' => null, 'max' => '2026-02-01']],
            ['boxed', '0'],
            ['size', ['s', 'l']],
            ['maker', ['7']],
        ], $this->filtered);

        $this->filtered = [];
        $this->titles([new Condition('boxed')]);

        $this->assertSame([['boxed', null]], $this->filtered);
    }

    public function test_a_field_the_package_does_not_filter_by_asks_nothing(): void
    {
        $this->offer('One');

        $this->assertSame(['One'], $this->titles([new Condition('origin', ['1']), new Condition('motto', ['x'])]));
        $this->assertSame([], $this->filtered);
    }

    public function test_the_package_orders_the_records_by_its_fields(): void
    {
        $this->offer('Middle', ['sort' => 1, 'stock' => 2]);
        $this->offer('Least', ['sort' => 2, 'stock' => 1]);
        $this->offer('Most', ['sort' => 3, 'stock' => 3]);

        $this->assertSame(['Least', 'Middle', 'Most'], $this->titles(sort: 'weight'));
        $this->assertSame(['Most', 'Middle', 'Least'], $this->titles(sort: 'weight', descending: true));
        $this->assertSame([['weight', 'asc'], ['weight', 'desc']], $this->sorted);

        // One it does not sort by, and the module's own field, are not its.
        $this->sorted = [];
        $this->assertSame(['Middle', 'Least', 'Most'], $this->titles(sort: 'made'));
        $this->assertSame(['Least', 'Middle', 'Most'], $this->titles(sort: 'stock'));
        $this->assertSame([], $this->sorted);
    }

    /**
     * Equal values keep their places from page to page, whoever orders them.
     */
    public function test_every_order_ends_with_the_key(): void
    {
        $fields = (new \ReflectionMethod($this->source(), 'moduleFields'))->invoke($this->source());

        foreach (['weight', 'stock', Selection::BY_TITLE] as $sort) {
            $query = Offer::query();
            $this->app->make(ModuleQuery::class)->sort($query, $fields, $sort, true);
            $orders = $query->getQuery()->orders;

            $this->assertSame(['column' => 'offers.id', 'direction' => 'asc'], end($orders), $sort);
        }
    }

    public function test_a_card_shows_the_added_values_by_their_names(): void
    {
        $acme = $this->brand('Acme');
        $nameless = $this->brand('');
        $zenit = $this->brand('Zenit');
        $this->offer('Full', ['sort' => 1]);
        $this->offer('Odd', ['sort' => 2]);
        $this->offer('Bare', ['sort' => 3]);
        $this->offer('Other', ['sort' => 4]);
        $this->stored = [
            'full' => [
                'weight' => 0, 'made' => '2026-01-10', 'boxed' => true, 'size' => 'l', 'uses' => ['home', 'work'],
                'maker' => $acme->id, 'origin' => 'nowhere', 'motto' => 'Heavy', 'zone' => 1,
            ],
            // Values no option or record answers to, and shapes with no text.
            'odd' => [
                'weight' => ['a'], 'made' => '', 'size' => 'xxl', 'uses' => [['home'], 'xxl', 'work'], 'maker' => $nameless->id, 'motto' => '',
            ],
            // A number where the option's value is text.
            'other' => ['size' => 1.5, 'maker' => $zenit->id],
        ];

        $show = ['weight', 'made', 'boxed', 'size', 'uses', 'maker', 'origin', 'motto', 'zone'];
        $lines = array_map(
            static fn (Item $item): array => $item->lines,
            $this->source()->items(new Selection(show: $show))->items(),
        );

        $this->assertSame([
            [
                ['label' => 'Weight', 'value' => '0'],
                ['label' => 'Made', 'value' => 'January 10, 2026'],
                ['label' => 'Size', 'value' => 'Large'],
                ['label' => 'Uses', 'value' => 'Home, Work'],
                ['label' => 'Maker', 'value' => 'Acme'],
                ['label' => 'Motto', 'value' => 'Heavy'],
            ],
            [['label' => 'Uses', 'value' => 'Work']],
            [],
            [['label' => 'Size', 'value' => 'Between'], ['label' => 'Maker', 'value' => 'Zenit']],
        ], $lines);
    }

    public function test_the_module_s_own_fields_and_the_added_ones_share_a_card(): void
    {
        $offer = $this->offer('One', ['color' => 'black', 'summary' => 'In a line']);
        $this->stored = ['one' => ['motto' => 'Heavy']];

        $item = $this->source()->item((string) $offer->id, ['summary', 'color', 'motto']);

        $this->assertSame(
            ['Summary' => 'In a line', 'Color' => 'Black', 'Motto' => 'Heavy'],
            array_column($item?->lines ?? [], 'value', 'label'),
        );
    }

    /**
     * Added values are read from the record: a card that shows only them asks
     * the database for nothing of the module's own links.
     */
    public function test_added_values_cost_no_query_of_their_own(): void
    {
        $acme = $this->brand('Acme');

        foreach (['One', 'Two'] as $name) {
            $this->offer($name, ['brand' => $acme->id])->similar()->attach(1);
        }

        $queries = function (array $show): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->source()->items(new Selection(show: $show));
            DB::disableQueryLog();

            return count(DB::getQueryLog());
        };
        $makers = ['one' => ['maker' => $acme->id, 'motto' => 'x'], 'two' => ['maker' => $acme->id]];
        // The first visit also reads the shape of the tables, once for good.
        $this->stored = $makers;
        $queries(['maker']);
        $none = $queries([]);
        // The count and the page: no part of a record's own page is read.
        $this->assertSame(2, $none);

        // Nobody has a maker: nothing to look up.
        $this->stored = [];
        $this->assertSame($none, $queries(['motto', 'maker']));

        $this->stored = $makers;

        // The makers of the whole page come with one query.
        $this->assertSame($none, $queries(['motto', 'size']));
        $this->assertSame($none + 1, $queries(['maker']));
    }
}
