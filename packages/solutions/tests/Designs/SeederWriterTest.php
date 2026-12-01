<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Designs;

use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\News\Models\News;
use Atrium\Reviews\Models\Review;
use Atrium\Solutions\SolutionSeeder;
use Atrium\Solutions\Tests\Support\ProbeSeeder;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Department;
use Atrium\Team\Models\Member;
use Atrium\Theme\Designs\SiteWriter;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The seeder's helpers while the panel adds the content to a site: the
 * site's languages, and what the site has already.
 */
final class SeederWriterTest extends DesignsTestCase
{
    /**
     * A seeder writing into the current site, with texts of its own.
     *
     * @param  array<string,array<string,mixed>>  $content
     * @param  array<string,string>  $facts
     */
    private function probe(SiteWriter $writer, array $content = [], array $facts = [], string $locale = 'en'): ProbeSeeder
    {
        $seeder = (new ProbeSeeder)->forSolution($this->solution(), $locale)->setContainer($this->app);
        $this->assertInstanceOf(ProbeSeeder::class, $seeder);
        $seeder->into($writer);
        $this->assertSame(1, $seeder->fills);

        return $seeder->with($content, $facts);
    }

    public function test_only_the_site_s_languages_are_given(): void
    {
        $this->languages('de', 'fr');
        $seeder = $this->probe($this->writer(), ['en' => ['hi' => 'Hello'], 'de' => ['hi' => 'Hallo :name'], 'pl' => ['hi' => 'Cześć']]);

        $this->assertSame(['de' => 'Hallo Ada'], $seeder->invoke('translated', 'hi', [':name' => 'Ada']));
        $this->assertSame('de', $seeder->invoke('language'));
    }

    public function test_the_site_s_main_language_gets_its_own_text_not_the_country_s(): void
    {
        $this->languages('de', 'en');
        $seeder = $this->probe($this->writer(), ['en' => ['hi' => 'Hello'], 'de' => ['hi' => 'Hallo']]);

        $this->assertEquals(['de' => 'Hallo', 'en' => 'Hello'], $seeder->invoke('translated', 'hi'));
    }

    public function test_a_main_language_without_a_text_gets_the_country_s(): void
    {
        $this->languages('nl');
        $seeder = $this->probe($this->writer(), ['en' => ['hi' => 'Hello :name']]);

        $this->assertSame(['nl' => 'Hello Ada'], $seeder->invoke('translated', 'hi', [':name' => 'Ada']));
    }

    /**
     * @return array<string,array{array<string,mixed>}>
     */
    public static function nothing(): array
    {
        return ['no key' => [[]], 'an empty text' => [['hi' => '']], 'an empty list' => [['hi' => []]]];
    }

    /**
     * @param  array<string,mixed>  $texts
     */
    #[DataProvider('nothing')]
    public function test_without_a_text_anywhere_there_is_none(array $texts): void
    {
        $this->languages('nl');

        $this->assertSame([], $this->probe($this->writer(), ['en' => $texts])->invoke('translated', 'hi'));
    }

    public function test_a_page_the_site_has_under_the_same_parent_is_kept(): void
    {
        $writer = $this->writer();
        $seeder = $this->probe($writer);

        $first = $seeder->invoke('page', 'about', ['en' => ['About', '']]);
        $other = $seeder->invoke('page', 'about', ['en' => ['Inside', '']], $first);
        $again = $seeder->invoke('page', 'about', ['en' => ['Changed', '']]);
        $nameless = $seeder->invoke('page', 'terms', ['fr' => ['Conditions', '']]);

        $this->assertNotSame($first->getKey(), $other->getKey());
        $this->assertSame($first->getKey(), $again->getKey());
        $this->assertSame('About', $again->name);
        $this->assertNotNull($nameless);
        $this->assertSame(['About: new', 'Inside: new', 'Changed: kept', 'terms: new'], $this->outcomes($writer->account()['records']));
    }

    /**
     * Each helper, called with the same record twice and then with another.
     *
     * @return array<string,array{string,array<int,mixed>,array<int,mixed>,class-string<Model>,string,string}>
     */
    public static function records(): array
    {
        $texts = static fn (string $name): array => ['en' => [$name, 'P', 'D']];

        return [
            'news' => ['news', ['launch', '2026-10-28', $texts('Launch')], ['party', '2026-10-28', $texts('Party')], News::class, 'Launch', 'Party'],
            'department' => ['department', [['en' => 'Partners']], [['en' => 'Associates']], Department::class, 'Partners', 'Associates'],
            'member' => ['member', ['emily', $texts('Emily')], ['amir', $texts('Amir')], Member::class, 'Emily', 'Amir'],
            'form' => ['form', ['contact', 'Contact', [], [], []], ['order', 'Order', [], [], []], Form::class, 'Contact', 'Order'],
            'office' => ['office', ['main', 'Main', 'Portland', [], 'o@example.com', ['lat' => 1.5, 'lng' => 2.5]], ['second', 'Second', 'Salem', [], 'o@example.com', ['lat' => 1.5, 'lng' => 2.5]], Store::class, 'Main', 'Second'],
            'review by the author' => ['review', ['Ann', 5, 'Great', '2026-10-02 10:00:00'], ['Bob', 5, 'Great', '2026-10-02 10:00:00'], Review::class, 'Ann', 'Bob'],
            'review of the date' => ['review', ['Ann', 5, 'Great', '2026-10-02 10:00:00'], ['Ann', 5, 'Great', '2026-10-03 10:00:00'], Review::class, 'Ann', 'Ann'],
        ];
    }

    /**
     * @param  array<int,mixed>  $one
     * @param  array<int,mixed>  $another
     * @param  class-string<Model>  $model
     */
    #[DataProvider('records')]
    public function test_a_record_the_site_has_is_kept_and_another_is_added(string $helper, array $one, array $another, string $model, string $label, string $second): void
    {
        $writer = $this->writer();
        $seeder = $this->probe($writer);

        $first = $seeder->invoke($helper, ...$one);
        $again = $seeder->invoke($helper, ...$one);
        $next = $seeder->invoke($helper, ...$another);

        $this->assertSame($first->getKey(), $again->getKey());
        $this->assertNotSame($first->getKey(), $next->getKey());
        $this->assertSame(2, $model::query()->count());
        $this->assertSame(["{$label}: new", "{$label}: kept", "{$second}: new"], $this->outcomes($writer->account()['records']));
    }

    /**
     * @return array<string,array{string,array<int,mixed>,string}>
     */
    public static function nameless(): array
    {
        $french = ['fr' => ['Nom', 'P', 'D']];

        return [
            'news' => ['news', ['launch', '2026-10-28', $french], 'launch'],
            'member' => ['member', ['emily', $french], 'emily'],
            'a department without a name' => ['department', [[]], ''],
            'a department named in another language' => ['department', [['fr' => 'Associés']], 'Associés'],
        ];
    }

    /**
     * @param  array<int,mixed>  $arguments
     */
    #[DataProvider('nameless')]
    public function test_a_record_without_a_name_in_the_main_language_is_listed_all_the_same(string $helper, array $arguments, string $label): void
    {
        $writer = $this->writer(preview: true);

        $this->probe($writer)->invoke($helper, ...$arguments);

        $this->assertSame(["{$label}: new"], $this->outcomes($writer->account()['records']));
    }

    public function test_a_department_goes_by_its_name_in_the_main_language(): void
    {
        $this->languages('en', 'fr');
        $writer = $this->writer(preview: true);

        $this->probe($writer)->invoke('department', ['fr' => 'Associés', 'en' => 'Associates']);

        $this->assertSame(['Associates: new'], $this->outcomes($writer->account()['records']));
    }

    public function test_a_form_the_site_has_gets_no_new_fields(): void
    {
        Form::query()->create(['code' => 'contact', 'name' => 'Mine', 'active' => true]);

        $this->probe($this->writer())->invoke('form', 'contact', 'Contact', [], [], [['name', 'text', ['en' => 'Name']]]);

        $this->assertSame(0, FormField::query()->count());
        $this->assertSame('Mine', Form::query()->sole()->name);
    }

    public function test_an_office_is_left_out_of_one_of_several_sites(): void
    {
        $this->secondSite();
        $writer = $this->writer();

        $office = $this->probe($writer)->invoke('office', 'main', 'Main', 'Portland', [], 'o@example.com', ['lat' => 1.5, 'lng' => 2.5]);

        $this->assertNull($office);
        $this->assertSame(0, Store::query()->count());
        $this->assertSame(['Main: shared'], $this->outcomes($writer->account()['records']));
    }

    public function test_the_questions_the_site_has_are_kept_and_the_others_added(): void
    {
        $fees = ['en' => ['Fees', 'fees']];
        $this->probe($this->writer())->invoke('questions', $fees, [['en' => ['How much?', 'A lot']]]);
        $writer = $this->writer();
        $seeder = $this->probe($writer);

        $seeder->invoke('questions', $fees, [['en' => ['How much?', 'Changed']], ['en' => ['When?', 'Now']]]);
        // The same question under another heading is another question.
        $seeder->invoke('questions', ['en' => ['Terms', 'terms']], [['en' => ['How much?', 'A lot']]]);

        $this->assertSame(['Fees: kept', 'How much?: kept', 'When?: new', 'Terms: new', 'How much?: new'], $this->outcomes($writer->account()['records']));
        $this->assertSame(2, Category::query()->count());
        $this->assertSame(3, Question::query()->count());
        $this->assertSame('<p>A lot</p>', Question::query()->oldest('id')->firstOrFail()->answer);
    }

    public function test_questions_without_texts_in_the_main_language_are_listed_all_the_same(): void
    {
        $writer = $this->writer(preview: true);

        $this->probe($writer)->invoke('questions', ['fr' => ['Frais', 'frais']], [['fr' => ['Combien ?', 'Beaucoup']]]);

        $this->assertSame([': new', ': new'], $this->outcomes($writer->account()['records']));
    }

    /**
     * A category the seeder's own save() leaves out takes its questions
     * with it.
     */
    public function test_a_category_that_is_left_out_has_no_questions(): void
    {
        $seeder = new class extends SolutionSeeder
        {
            /** @var list<string> */
            public array $asked = [];

            public function ask(): void
            {
                $this->questions(['en' => ['Fees', 'fees']], [['en' => ['How much?', 'A lot']]]);
            }

            protected function filled(): bool
            {
                return false;
            }

            protected function fill(): void {}

            protected function save(Model $record, Builder $same, string $label, ?Closure $parts = null): ?Model
            {
                $this->asked[] = $label;

                return null;
            }
        };
        $seeder->forSolution($this->solution(), 'en')->into($this->writer());

        $seeder->ask();

        $this->assertSame(['Fees'], $seeder->asked);
    }
}
