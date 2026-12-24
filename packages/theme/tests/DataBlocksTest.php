<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\SearchesRecords;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Theme\Builder\Blocks\CardBlock;
use Atrium\Theme\Builder\Blocks\ListBlock;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\Kind;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\ProductSection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The data blocks of the site builder (list, card, filter): the settings the
 * editor offers, what a visitor sees, what the address may ask for and what
 * a page costs.
 */
final class DataBlocksTest extends DataTestCase
{
    private function type(string $key): BlockType
    {
        $type = $this->app->make(BlockTypes::class)->get($key);
        $this->assertNotNull($type);

        return $type;
    }

    /**
     * The settings of a block with this source chosen.
     *
     * @return array<string,array<string,mixed>> by name
     */
    private function settingsOf(string $type, string $source = 'offers'): array
    {
        $fields = [];

        foreach ($this->type($type)->fieldsFor(['source' => $source]) as $field) {
            $field = $field->toArray();
            $fields[$field['name']] = $field;
        }

        return $fields;
    }

    /** The first complaint about a value of a setting, or null. */
    private function complaint(string $type, string $name, mixed $value): ?string
    {
        $field = array_values(array_filter($this->type($type)->fieldsFor(['source' => 'offers']), static fn (Field $field): bool => $field->getName() === $name))[0];

        return Validator::make([$name => $value], [$name => $field->getValidationRules()])->errors()->first() ?: null;
    }

    /**
     * @param  array<string,mixed>  $settings
     * @return array<string,mixed>
     */
    private function offers(string $type = 'list', array $settings = [], string $id = 'b1'): array
    {
        return $this->block($type, ['source' => 'offers', ...$settings], $id);
    }

    private function css(): string
    {
        return (string) file_get_contents(__DIR__.'/../resources/css/builder/data.css');
    }

    private function numbered(int $count): void
    {
        foreach (range(1, $count) as $number) {
            $this->offer('Offer '.$number, ['sort' => $number]);
        }
    }

    /**
     * Where the link of the pagination leads, decoded.
     */
    private function link(string $html, string $rel): ?string
    {
        return preg_match('~<a href="([^"]*)" rel="'.$rel.'">~', $html, $found) === 1 ? urldecode(html_entity_decode($found[1])) : null;
    }

    /**
     * The inputs of the filter forms of a page, as "name=value".
     *
     * @return array<int,string>
     */
    private function inputs(string $html, string $type): array
    {
        preg_match_all('~<input type="'.$type.'" name="([^"]*)" value="([^"]*)"( checked)?~', $html, $found, PREG_SET_ORDER);

        return array_map(static fn (array $input): string => html_entity_decode($input[1]).'='.html_entity_decode($input[2]).(isset($input[3]) ? ' [x]' : ''), $found);
    }

    public function test_the_blocks_are_offered_only_where_there_is_a_module_to_draw(): void
    {
        $types = $this->app->make(BlockTypes::class);

        foreach (['list', 'card', 'filter'] as $key) {
            $this->assertSame('source', $types->get($key)?->variantBy());
        }

        config()->set('atrium.public_urls', []);

        foreach (['list', 'card', 'filter'] as $key) {
            $this->assertNull($types->get($key), $key);
        }

        $this->assertNotNull($types->get('text'));
    }

    public function test_the_editor_chooses_among_the_modules_it_may_view(): void
    {
        $this->assertSame(
            ['offers' => 'Offers', 'cached_offers' => 'Offers', 'linked_stories' => $this->source('linked_stories')->label()],
            array_column($this->settingsOf('list')['source']['options'], 'label', 'value'),
        );
        $this->assertTrue($this->settingsOf('list')['source']['required']);
        $this->assertNull($this->complaint('list', 'source', 'offers'));
        $this->assertNotNull($this->complaint('list', 'source', 'sites'));

        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-secret']);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Stories', 'permissions' => ['linked_stories.view']]));
        $this->actingAs($user, 'admin');

        $type = $this->type('list');
        $this->assertSame(['linked_stories'], array_column($type->fields()[0]->toArray()['options'], 'value'));
        $this->assertSame(['linked_stories'], array_keys($type->variants()));
        $this->assertNotNull($this->complaint('list', 'source', 'offers'));
        $this->assertSame(['source', 'per_page', 'pages', 'filtered'], array_keys($this->settingsOf('list')));

        // Somebody with no module to view may choose none.
        $user->roles()->sync([]);
        $user->unsetRelations();
        $this->assertSame([], $this->type('list')->variants());
        $this->assertNotNull($this->complaint('list', 'source', 'linked_stories'));
    }

    public function test_the_settings_of_a_list_are_those_of_the_chosen_module(): void
    {
        ProductSection::query()->create(['name' => 'Top', 'code' => 'top']);
        $fields = $this->settingsOf('list');

        $this->assertSame([
            'source', 'per_page', 'pages', 'filtered', 'sort', 'direction', 'show',
            'only__active_from__from', 'only__active_from__to', 'only__section_id', 'only__price__from', 'only__price__to',
            'only__stock__from', 'only__stock__to', 'only__issued__from', 'only__issued__to', 'only__color', 'only__tags',
            // No brand and no offer to link to yet: no choice to offer.
            'only__orderable', 'only__hit',
        ], array_keys($fields));
        $this->assertSame([1.0, 48.0, 12], [$fields['per_page']['min'], $fields['per_page']['max'], $fields['per_page']['default']]);
        $this->assertTrue($fields['pages']['default']);
        $this->assertTrue($fields['filtered']['default']);
        $this->assertSame(
            ['@module' => 'The order of the module', '@title' => 'Title', 'active_from' => 'Published', 'price' => 'Price', 'stock' => 'Stock', 'issued' => 'Issued'],
            array_column($fields['sort']['options'], 'label', 'value'),
        );
        $this->assertSame('@module', $fields['sort']['default']);
        $this->assertSame(['asc' => 'Ascending', 'desc' => 'Descending'], array_column($fields['direction']['options'], 'label', 'value'));
        $this->assertSame('asc', $fields['direction']['default']);
        $this->assertSame(
            ['@picture', '@date', '@text', 'summary', 'price', 'stock', 'issued', 'color', 'tags', 'brand', 'similar'],
            array_column($fields['show']['options'], 'value'),
        );
        $this->assertSame(['@picture', '@date', '@text'], $fields['show']['default']);
        $this->assertNull($this->complaint('list', 'show', ['@date', 'price']));
        $this->assertNotNull($this->complaint('list', 'show', ['orderable']));

        $this->assertSame(['date', 'Published, from'], [$fields['only__active_from__from']['type'], $fields['only__active_from__from']['label']]);
        $this->assertSame(['date', 'Published, to'], [$fields['only__active_from__to']['type'], $fields['only__active_from__to']['label']]);
        $this->assertSame(['number', 'Price, from', 2], [$fields['only__price__from']['type'], $fields['only__price__from']['label'], $fields['only__price__from']['decimals']]);
        $this->assertSame(['select', 'Color'], [$fields['only__color']['type'], $fields['only__color']['label']]);
        $this->assertSame(['Top'], array_column($fields['only__section_id']['options'], 'label'));
        $this->assertSame(['1' => 'Yes', '0' => 'No'], array_column($fields['only__hit']['options'], 'label', 'value'));

        foreach ($fields as $name => $field) {
            $this->assertSame(str_starts_with($name, 'only__') ? 'Show only' : null, $field['attributes']['group'] ?? null, $name);
        }
    }

    public function test_the_settings_of_a_card_and_of_a_filter(): void
    {
        $card = $this->settingsOf('card');

        $this->assertSame(['source', 'record', 'show'], array_keys($card));
        $this->assertSame(['belongsTo', 'Record', true], [$card['record']['type'], $card['record']['label'], $card['record']['required']]);
        $this->assertSame(route('admin.site-builder.records', ['type' => 'card', 'source' => 'offers']), $card['record']['searchUrl']);
        $this->assertStringContainsString('source=linked_stories', $this->settingsOf('card', 'linked_stories')['record']['searchUrl']);

        $filter = $this->settingsOf('filter');

        $this->assertSame(['source', 'facets'], array_keys($filter));
        $this->assertTrue($filter['facets']['required']);
        $this->assertContains(['value' => 'price', 'label' => 'Price'], $filter['facets']['options']);
        $this->assertSame(
            ['active_from', 'section_id', 'price', 'stock', 'issued', 'color', 'tags', 'brand', 'similar', 'orderable', 'hit'],
            array_column($filter['facets']['options'], 'value'),
        );
        $this->assertNull($this->complaint('filter', 'facets', ['color', 'price']));
        $this->assertNotNull($this->complaint('filter', 'facets', ['summary']));
        $this->assertNotNull($this->complaint('filter', 'facets', []));
    }

    public function test_the_editor_searches_records_only_in_a_module_it_may_view(): void
    {
        $offer = $this->offer('Findable');
        $card = $this->type('card');
        $this->assertInstanceOf(SearchesRecords::class, $card);

        $this->assertSame([['value' => $offer->id, 'label' => 'Findable']], $card->searchRecords('offers', '', 1)['data'] ?? null);
        $this->assertNull($card->searchRecords('sites', '', 1));

        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-secret']);
        $this->actingAs($user, 'admin');

        $this->assertNull($card->searchRecords('offers', '', 1));
    }

    public function test_a_list_draws_the_records_as_cards_that_lead_to_their_pages(): void
    {
        $this->offer('One', ['sort' => 1, 'active_from' => '2026-03-01 10:00:00', 'preview_text' => '<p>About <b>one</b></p>', 'price' => 7]);
        $this->offer('Two & a half', ['sort' => 2]);
        $this->offer('Off', ['active' => false]);

        $html = $this->visit([$this->offers()]);

        $this->assertSame(['One', 'Two & a half'], $this->cards($html));
        $this->assertStringContainsString('<div class="b-list" id="list-b1">', $html);
        $this->assertStringContainsString('<h3><a href="'.$this->root().'/offers/one">One</a></h3>', $html);
        $this->assertStringContainsString('<time datetime="2026-03-01T10:00:00+00:00">March 1, 2026</time>', $html);
        $this->assertStringContainsString('<div class="card-text"><p>About <b>one</b></p></div>', $html);
        $this->assertStringNotContainsString('card-lines"', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('class="data-empty"', $html);
        $this->assertStringNotContainsString('class="pagination"', $html);
        $this->assertSame(1, substr_count($html, $this->css()));
    }

    public function test_a_card_shows_what_the_editor_chose(): void
    {
        $this->offer('One', ['preview_picture' => 'offers/one.jpg', 'active_from' => '2026-03-01', 'preview_text' => 'About', 'price' => 7, 'color' => 'black']);

        $nothing = $this->visit([$this->offers('list', ['show' => []])]);

        $this->assertSame(['One'], $this->cards($nothing));
        $this->assertStringNotContainsString('<img', $nothing);
        $this->assertStringNotContainsString('<time', $nothing);
        $this->assertStringNotContainsString('card-text">', $nothing);

        $chosen = $this->visit([$this->offers('list', ['show' => ['color', 7, '@picture']])]);

        $this->assertStringContainsString('<div><dt>Color</dt><dd>Black</dd></div>', $chosen);
        $this->assertSame(1, substr_count($chosen, '<dt>'));
        $this->assertMatchesRegularExpression('~<img src="[^"]*/storage/offers/one\.jpg"\s+alt="" loading="lazy">~', $chosen);
        $this->assertStringNotContainsString('srcset', $chosen);
        $this->assertStringNotContainsString('<time', $chosen);

        // Settings that are no list say nothing: the usual parts.
        $usual = $this->visit([$this->offers('list', ['show' => 'price'])]);

        $this->assertStringContainsString('<img', $usual);
        $this->assertStringContainsString('<time', $usual);
        $this->assertStringContainsString('card-text">', $usual);
        $this->assertStringNotContainsString('<dt>', $usual);
    }

    /**
     * @return array<string,array{0:int,1:string,2:int,3:int,4:string}>
     */
    public static function widths(): array
    {
        // span, type, pixels asked for, widest of the set, width in CSS.
        return [
            'a list across the page' => [12, 'list', 273, 546, '17.06'],
            'a list in a wide column' => [10, 'list', 306, 612, '19.08'],
            'a list in half of the page' => [6, 'list', 272, 544, '17'],
            'a list in a column for one card' => [3, 'list', 270, 540, '16.88'],
            'a list in the narrowest column' => [1, 'list', 74, 148, '4.63'],
            'a card across the page' => [12, 'card', 448, 896, '28'],
            'a card in a narrow column' => [3, 'card', 270, 540, '16.88'],
        ];
    }

    #[DataProvider('widths')]
    public function test_a_picture_is_asked_for_at_the_size_it_is_shown(int $span, string $type, int $pixels, int $widest, string $rem): void
    {
        $offer = $this->offer('One', ['preview_picture' => 'offers/one.jpg']);
        config()->set('atrium.cdn.images.driver', 'template');
        config()->set('atrium.cdn.images.template', 'https://img.test/{width}/{path}');
        config()->set('atrium.cdn.images.widths', [$pixels - 1, $pixels, $pixels + 1, $widest, $widest + 1]);

        $html = $this->visit([$this->offers($type, ['record' => $offer->id])], span: $span);

        $this->assertSame(1, preg_match('~<img src="([^"]*)"\s+srcset="([^"]*)" sizes="([^"]*)"~', $html, $image));
        $this->assertStringStartsWith("https://img.test/{$pixels}/", $image[1]);
        preg_match_all('~ (\d+)w~', $image[2], $set);
        $this->assertSame([$pixels - 1, $pixels, $pixels + 1, $widest], array_map(intval(...), $set[1]));
        $this->assertSame("(min-width: 72rem) {$rem}rem, (min-width: 36rem) 50vw, 100vw", $image[3]);
    }

    public function test_a_list_is_split_into_pages(): void
    {
        $this->numbered(5);

        $first = $this->visit([$this->offers('list', ['per_page' => '2'])], 'utm=mail');

        $this->assertSame(['Offer 1', 'Offer 2'], $this->cards($first));
        $this->assertNull($this->link($first, 'prev'));
        $this->assertSame($this->root().'/data-page?utm=mail&page_b1=2#list-b1', $this->link($first, 'next'));
        $this->assertStringContainsString('Page 1 of 3', $first);

        $last = $this->visit([$this->offers('list', ['per_page' => 2])], 'page_b1=3');

        $this->assertSame(['Offer 5'], $this->cards($last));
        $this->assertSame($this->root().'/data-page?page_b1=2#list-b1', $this->link($last, 'prev'));
        $this->assertNull($this->link($last, 'next'));
    }

    public function test_each_list_of_a_page_has_pages_of_its_own(): void
    {
        $this->numbered(3);

        $html = $this->visit([$this->offers('list', ['per_page' => 1]), $this->offers('list', ['per_page' => 1], 'b2')], 'page_b2=3');

        $this->assertSame(['Offer 1', 'Offer 3'], $this->cards($html));
    }

    public function test_a_list_without_pages_stays_at_its_first_records(): void
    {
        $this->numbered(3);

        $html = $this->visit([$this->offers('list', ['per_page' => 2, 'pages' => false])], 'page_b1=2');

        $this->assertSame(['Offer 1', 'Offer 2'], $this->cards($html));
        $this->assertStringNotContainsString('class="pagination"', $html);
    }

    public function test_a_page_past_any_list_shows_nothing(): void
    {
        $this->numbered(2);

        $html = $this->visit([$this->offers('list', ['per_page' => 1])], 'page_b1=900000000000000000');

        $this->assertSame([], $this->cards($html));
        $this->assertSame($this->root().'/data-page?page_b1=99999#list-b1', $this->link($html, 'prev'));

        // Not a number: the first page.
        $this->assertSame(['Offer 1'], $this->cards($this->visit([$this->offers('list', ['per_page' => 1])], 'page_b1=two')));
    }

    /**
     * @return array<string,array{0:mixed,1:int}>
     */
    public static function pageSizes(): array
    {
        return [
            'not said' => [null, 12],
            'no number' => ['many', 12],
            'none' => [0, 1],
            'less than none' => [-3, 1],
            'one' => [1, 1],
            'the most' => [48, 48],
            'too many' => [49, 48],
        ];
    }

    #[DataProvider('pageSizes')]
    public function test_a_page_of_a_list_holds_between_one_and_48_records(mixed $asked, int $shown): void
    {
        $this->numbered(50);

        $this->assertCount($shown, $this->cards($this->visit([$this->offers('list', $asked === null ? [] : ['per_page' => $asked])])));
    }

    public function test_a_list_is_ordered_as_the_editor_chose(): void
    {
        $this->offer('Cheap', ['sort' => 2, 'price' => 1]);
        $this->offer('Dear', ['sort' => 1, 'price' => 9]);
        $this->offer('Middle', ['sort' => 3, 'price' => 5]);

        $cards = fn (array $settings): array => $this->cards($this->visit([$this->offers('list', $settings)]));

        $this->assertSame(['Dear', 'Cheap', 'Middle'], $cards([]));
        $this->assertSame(['Cheap', 'Middle', 'Dear'], $cards(['sort' => 'price']));
        $this->assertSame(['Cheap', 'Middle', 'Dear'], $cards(['sort' => 'price', 'direction' => 'asc']));
        $this->assertSame(['Dear', 'Middle', 'Cheap'], $cards(['sort' => 'price', 'direction' => 'desc']));
        // The address asks for no order.
        $this->assertSame(['Dear', 'Cheap', 'Middle'], $this->cards($this->visit([$this->offers()], 'sort=price&direction=desc')));
    }

    /**
     * @return array<string,array{0:array<string,mixed>,1:array<int,string>}>
     */
    public static function presets(): array
    {
        return [
            'one choice' => [['only__color' => 'black'], ['Two']],
            'a flag that is on' => [['only__hit' => '1'], ['Two']],
            'a flag that is off' => [['only__hit' => '0'], ['One', 'Three']],
            'a number, as a number' => [['only__stock' => 5, 'only__price__from' => 15], ['Two', 'Three']],
            'between two numbers' => [['only__price__from' => 15, 'only__price__to' => '25'], ['Two']],
            'up to a date' => [['only__issued__to' => '2026-02-01'], ['One']],
            'two of them' => [['only__price__from' => 15, 'only__hit' => '0'], ['Three']],
            'nothing chosen' => [['only__color' => '', 'only__hit' => null, 'only__price__from' => ''], ['One', 'Two', 'Three']],
            'a list where a value goes' => [['only__color' => ['black']], ['One', 'Two', 'Three']],
            'a field that is not filtered by' => [['only__summary' => 'nothing'], ['One', 'Two', 'Three']],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     * @param  array<int,string>  $expected
     */
    #[DataProvider('presets')]
    public function test_the_editor_narrows_a_list_to_some_records(array $settings, array $expected): void
    {
        $this->offer('One', ['sort' => 1, 'price' => 10, 'issued' => '2026-01-10', 'color' => 'silver', 'hit' => false]);
        $this->offer('Two', ['sort' => 2, 'price' => 20, 'color' => 'black', 'hit' => true]);
        $this->offer('Three', ['sort' => 3, 'price' => 30, 'issued' => '2026-03-10']);

        $html = $this->visit([$this->offers('list', $settings)]);

        $this->assertSame($expected, $this->cards($html));
    }

    public function test_the_filter_of_the_page_narrows_the_lists_of_its_module(): void
    {
        $this->offer('Silver', ['sort' => 1, 'color' => 'silver', 'price' => 10]);
        $this->offer('Black', ['sort' => 2, 'color' => 'black', 'price' => 20]);
        $list = $this->offers();
        $filter = $this->offers('filter', ['facets' => ['color']], 'f1');
        $asked = 'f[offers][color][]=black';

        $this->assertSame(['Black'], $this->cards($this->visit([$filter, $list], $asked)));
        $this->assertSame(['Black'], $this->cards($this->visit([$list, $filter], $asked)));
        // A field with nothing asked of it does not stop the ones after it.
        $this->assertSame(['Black'], $this->cards($this->visit([$this->offers('filter', ['facets' => ['color', 'price']], 'f1'), $list], 'f[offers][price][min]=15')));
        $this->assertSame(['Silver', 'Black'], $this->cards($this->visit([$filter, $list])));
        // No filter block on the page, or one of another module: the address says nothing.
        $this->assertSame(['Silver', 'Black'], $this->cards($this->visit([$list], $asked)));
        $this->assertSame(['Silver', 'Black'], $this->cards($this->visit([$this->block('filter', ['source' => 'cached_offers', 'facets' => ['color']], 'f1'), $list], $asked)));
        // A list that does not follow the filter.
        $this->assertSame(['Silver', 'Black'], $this->cards($this->visit([$filter, $this->offers('list', ['filtered' => false])], $asked)));
        // A field the filter does not offer, a value it does not, another module's part of the address.
        foreach (['f[offers][price][min]=15', 'f[offers][color][]=red', 'f[cached_offers][color][]=black', 'f[offers]=black', 'f=black', 'f[offers][sort][]=1', 'color=black'] as $query) {
            $this->assertSame(['Silver', 'Black'], $this->cards($this->visit([$filter, $list], $query)), $query);
        }

        // The editor's preset stays: the visitor only narrows it further.
        $this->assertSame([], $this->cards($this->visit([$filter, $this->offers('list', ['only__color' => 'silver'])], $asked)));
    }

    public function test_two_filter_blocks_of_a_module_add_up(): void
    {
        $this->offer('Silver', ['sort' => 1, 'color' => 'silver', 'price' => 30]);
        $this->offer('Black', ['sort' => 2, 'color' => 'black', 'price' => 20]);
        $this->offer('Cheap', ['sort' => 3, 'color' => 'black', 'price' => 5]);

        $html = $this->visit([
            $this->offers('filter', ['facets' => ['color']], 'f1'),
            $this->offers('filter', ['facets' => ['price']], 'f2'),
            $this->offers(),
        ], 'f[offers][color][]=black&f[offers][price][min]=10');

        $this->assertSame(['Black'], $this->cards($html));
    }

    public function test_an_empty_list_says_why(): void
    {
        $this->assertStringContainsString('<p class="data-empty">Nothing here yet.</p>', $this->visit([$this->offers()]));

        $this->offer('Silver', ['color' => 'silver']);
        $blocks = [$this->offers('filter', ['facets' => ['color']], 'f1'), $this->offers()];

        $html = $this->visit($blocks, 'f[offers][color][]=black');

        $this->assertStringContainsString('<p class="data-empty">Nothing matches the filter.</p>', $html);
        $this->assertStringNotContainsString('class="cards"', $html);
        // Empty by the editor's own choice, whatever the address says.
        $this->assertStringContainsString('Nothing here yet.', $this->visit([$this->offers('list', ['only__color' => 'black'])], 'f[offers][color][]=black'));
    }

    public function test_the_filter_is_a_form_of_the_chosen_fields_with_what_was_asked_for(): void
    {
        $acme = $this->brand('Acme');
        $this->offer('One');
        $blocks = [$this->offers('filter', ['facets' => ['color', 'brand', 'orderable', 'price', 'issued', 'summary', 'secret']], 'f1')];

        $html = $this->visit($blocks);

        $this->assertStringContainsString('<form class="b-filter" id="filter-f1" method="get" action="'.$this->root().'/data-page" aria-label="Filter">', $html);
        preg_match_all('~<legend>([^<]*)</legend>~', $html, $legends);
        $this->assertSame(['Color', 'Brand', 'Orderable', 'Price', 'Issued'], $legends[1]);
        $this->assertSame(['f[offers][color][]=silver', 'f[offers][color][]=black', "f[offers][brand][]={$acme->id}"], $this->inputs($html, 'checkbox'));
        $this->assertSame(['f[offers][orderable]= [x]', 'f[offers][orderable]=1', 'f[offers][orderable]=0'], $this->inputs($html, 'radio'));
        $this->assertSame(['f[offers][price][min]=', 'f[offers][price][max]='], $this->inputs($html, 'number'));
        $this->assertSame(['f[offers][issued][min]=', 'f[offers][issued][max]='], $this->inputs($html, 'date'));
        $this->assertSame(2, substr_count($html, 'step="any"'));
        $this->assertSame([], $this->inputs($html, 'hidden'));
        $this->assertStringContainsString('<button type="submit">Apply</button>', $html);
        $this->assertStringNotContainsString('>Reset</a>', $html);
        $this->assertStringContainsString($this->css(), $html);

        $html = $this->visit($blocks, "f[offers][color][]=black&f[offers][brand][]={$acme->id}&f[offers][orderable]=0&f[offers][price][max]=20&f[offers][issued][min]=2026-01-02");

        $this->assertSame(['f[offers][color][]=silver', 'f[offers][color][]=black [x]', "f[offers][brand][]={$acme->id} [x]"], $this->inputs($html, 'checkbox'));
        $this->assertSame(['f[offers][orderable]=', 'f[offers][orderable]=1', 'f[offers][orderable]=0 [x]'], $this->inputs($html, 'radio'));
        $this->assertSame(['f[offers][price][min]=', 'f[offers][price][max]=20'], $this->inputs($html, 'number'));
        $this->assertSame(['f[offers][issued][min]=2026-01-02', 'f[offers][issued][max]='], $this->inputs($html, 'date'));
        $this->assertStringContainsString('<a href="'.$this->root().'/data-page">Reset</a>', $html);
    }

    public function test_the_filter_keeps_the_rest_of_the_address(): void
    {
        $this->offer('One');
        $blocks = [
            $this->offers('filter', ['facets' => ['color', 'price']], 'f1'),
            $this->offers('list', [], 'b1'),
            $this->offers('list', [], 'b2'),
            $this->block('list', ['source' => 'cached_offers'], 'b3'),
        ];

        $html = $this->visit($blocks, 'utm=mail&f[offers][color][]=black&f[offers][price][min]=5&f[offers][stock][min]=1&f[cached_offers][color][]=silver&page_b1=3&page_b2=2&page_b3=4&q=&tag[]=a&tag[]=b');

        $this->assertSame([
            'utm=mail', 'f[offers][stock][min]=1', 'f[cached_offers][color][]=silver', 'page_b3=4', 'tag[0]=a', 'tag[1]=b',
        ], array_map(static fn (string $input): string => str_replace('[cached_offers][color][0]', '[cached_offers][color][]', $input), $this->inputs($html, 'hidden')));
        preg_match('~<a href="([^"]*)">Reset</a>~', $html, $reset);
        $this->assertSame(
            $this->root().'/data-page?utm=mail&f[cached_offers][color][0]=silver&page_b3=4&tag[0]=a&tag[1]=b',
            urldecode(html_entity_decode($reset[1] ?? '')),
        );
    }

    /**
     * Parameters that are numbers are sent again like any other.
     */
    public function test_the_filter_sends_numbered_parameters_again(): void
    {
        $html = $this->visit([$this->offers('filter', ['facets' => ['color']], 'f1')], '7=x&8[a]=y&9=');

        $this->assertSame(['7=x', '8[a]=y'], $this->inputs($html, 'hidden'));
    }

    /**
     * What a source is asked for is clean: names for the parts of a card,
     * the editor's choices as text, and only values it offers.
     */
    public function test_a_source_is_asked_only_for_what_makes_sense(): void
    {
        $asked = null;
        $source = $this->createStub(Source::class);
        $source->method('fields')->willReturn([
            'brand' => new DataField('brand', 'Brand', Kind::Link, true),
            'hit' => new DataField('hit', 'Hit', Kind::Flag, true),
            'color' => new DataField('color', 'Color', Kind::Choice, true),
        ]);
        $source->method('options')->willReturn(['black' => 'Black']);
        $source->method('items')->willReturnCallback(function (Selection $selection) use (&$asked): LengthAwarePaginator {
            $asked = $selection;

            return new LengthAwarePaginator([], 0, $selection->perPage);
        });
        Hook::register(Sources::REGISTRY, 'spy', $source);

        $this->visit([
            $this->block('filter', ['source' => 'spy', 'facets' => ['color']], 'f1'),
            $this->block('list', ['source' => 'spy', 'show' => [1, '@picture', ['@date']], 'only__brand' => 5, 'only__hit' => false]),
        ], 'f[spy][color][]=junk&f[spy][color][]=black');

        $this->assertInstanceOf(Selection::class, $asked);
        $this->assertSame(['@picture'], $asked->show);
        $this->assertSame(
            [[0, 'brand', ['5']], [1, 'color', ['black']]],
            array_map(static fn (int $key, Condition $condition): array => [$key, $condition->field, $condition->values], array_keys($asked->conditions), $asked->conditions),
        );

        $data = $this->app->make(ListBlock::class)->dataFor(['source' => 'spy'], new BlockContext('b1', 12, []));

        // Whole pixels.
        $this->assertSame(['rem' => 17.06, 'px' => 273], $data['picture'] ?? null);
    }

    public function test_a_filter_with_nothing_to_choose_is_left_out(): void
    {
        // No section is written, and a text is not filtered by.
        foreach ([['section_id'], ['summary'], [], 'color'] as $facets) {
            $this->assertStringNotContainsString('b-filter', $this->visit([$this->offers('filter', ['facets' => $facets], 'f1')]));
        }

        $html = $this->visit([$this->offers('filter', ['facets' => ['section_id', 'color']], 'f1')]);

        $this->assertSame(1, substr_count($html, '<legend>'));
    }

    public function test_a_card_draws_one_record(): void
    {
        $offer = $this->offer('One', ['price' => 3, 'preview_text' => 'About']);

        $html = $this->visit([$this->offers('card', ['record' => $offer->id, 'show' => ['@text', 'color']])]);

        $this->assertStringContainsString('<div class="b-block b-type-card" data-block-id="b1">', $html);
        $this->assertSame(['One'], $this->cards($html));
        $this->assertStringContainsString('card-text">About</div>', $html);
        $this->assertSame(1, substr_count($html, '<li class="card">'));
        $this->assertStringContainsString($this->css(), $html);
    }

    public function test_the_place_of_a_card_whose_record_is_gone_stays_empty(): void
    {
        Exceptions::fake();
        $offer = $this->offer('One');
        $off = $this->offer('Off', ['active' => false]);

        foreach ([
            ['record' => $off->id],
            ['record' => $offer->id + 100],
            ['record' => ''],
            ['record' => null],
            ['record' => [$offer->id]],
            ['record' => false],
            [],
            ['record' => $offer->id, 'source' => 'sites'],
            ['record' => $offer->id, 'source' => null],
        ] as $settings) {
            $html = $this->visit([$this->offers('card', $settings)]);

            $this->assertStringNotContainsString('b-type-card"', $html, (string) json_encode($settings));
        }

        $offer->delete();

        $this->assertStringNotContainsString('b-type-card"', $this->visit([$this->offers('card', ['record' => $offer->id])]));
        $this->assertNull($this->app->make(CardBlock::class)->dataFor(['source' => 'offers', 'record' => $offer->id], new BlockContext('b1', 12, [])));
        // An empty place, not a block that failed.
        Exceptions::assertNothingReported();
    }

    public function test_a_block_whose_module_is_gone_is_left_out(): void
    {
        Exceptions::fake();
        $this->offer('One', ['color' => 'black']);

        $html = $this->visit([
            $this->block('list', ['source' => 'gone'], 'b1'),
            $this->block('filter', ['source' => 'gone', 'facets' => ['color']], 'f1'),
            $this->block('list', [], 'b2'),
            $this->block('card', ['source' => 'gone', 'record' => '1'], 'c1'),
        ]);

        $this->assertStringNotContainsString('data-block-id', $html);
        Exceptions::assertNothingReported();
    }

    public function test_a_page_without_data_blocks_gets_none_of_their_styles(): void
    {
        $this->assertStringNotContainsString($this->css(), $this->visit([$this->block('text', ['html' => ['en' => 'Hello']])]));
    }

    /**
     * @return array<string,array{0:string,1:int}>
     */
    public static function costs(): array
    {
        // Both: the brands the filter offers (a module without a cache).
        // Without a record cache: also the count, the page, and one query for
        // each of the two links the cards show.
        return ['without a record cache' => ['offers', 5], 'from the record cache' => ['cached_offers', 1]];
    }

    /**
     * Whatever the number of records, a page costs the same.
     */
    #[DataProvider('costs')]
    public function test_a_page_of_cards_costs_the_same_for_any_number_of_records(string $source, int $expected): void
    {
        // A cached list is kept by the minute: the next one, come between two visits, would read it anew.
        $this->freezeTime();
        $first = $this->offer('First');
        $make = function (int $number) use ($first): void {
            $offer = $this->offer('Offer '.$number, [
                'brand' => $this->brand('Brand '.$number)->id, 'price' => $number, 'color' => 'black',
                'preview_picture' => "offers/{$number}.jpg", 'preview_text' => 'Text',
            ]);
            $offer->similar()->attach($first->id);
        };
        $blocks = [
            $this->block('filter', ['source' => $source, 'facets' => ['color', 'brand', 'price']], 'f1'),
            $this->block('list', ['source' => $source, 'show' => ['@picture', '@date', '@text', 'price', 'color', 'brand', 'similar']], 'b1'),
        ];
        $queries = function () use ($blocks): int {
            // The first visit fills the caches.
            $this->visit($blocks);
            DB::flushQueryLog();
            DB::enableQueryLog();
            $html = $this->visit($blocks);
            DB::disableQueryLog();
            $this->assertStringContainsString('<dt>Brand</dt>', $html);
            $this->assertStringContainsString('<dt>Similar</dt><dd>First</dd>', $html);

            return count(DB::getQueryLog());
        };

        $make(1);
        $make(2);
        $few = $queries();

        foreach (range(3, 12) as $number) {
            $make($number);
        }

        $many = $queries();

        $this->assertSame($few, $many);
        $this->assertSame($expected, $many);
    }
}
