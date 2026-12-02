<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Admin\Builder\LayoutValidator;
use Atrium\Admin\Models\Site;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Atrium\Forms\Models\Form;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\News\Models\News;
use Atrium\Pages\Models\Page;
use Atrium\Reviews\Models\Review;
use Atrium\Solutions\Seeders\CompanySeeder;
use Atrium\Solutions\Solutions;
use Atrium\Solutions\Tests\CompanyTestCase;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Department;
use Atrium\Team\Models\Member;
use Illuminate\Support\Facades\Storage;

/**
 * The company website as `atrium:solution:install company` fills it for
 * an American installer: pages, people, projects, news, offices, the
 * estimate request, questions, reviews, and the home page and contacts put
 * together from the site builder's blocks.
 */
final class CompanySeedTest extends CompanyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function seedCompany(string $locale = 'en'): void
    {
        $solution = $this->app->make(Solutions::class)->find('company');

        $this->assertTrue((new CompanySeeder)->forSolution($solution, $locale)->setContainer($this->app)->__invoke());
    }

    public function test_the_company_has_these_pages_in_this_order(): void
    {
        $this->seedCompany();

        $pages = Page::query()->orderBy('id')->get();
        $codes = $pages->pluck('id', 'code');

        $this->assertSame([
            'services' => [100, null, 'children', 'Services'],
            'design' => [10, 'services', 'default', 'Design and permits'],
            'construction' => [20, 'services', 'default', 'New construction'],
            'renovation' => [30, 'services', 'default', 'Renovation and fit-out'],
            'engineering' => [40, 'services', 'default', 'Building services'],
            'survey' => [50, 'services', 'default', 'Surveys and inspections'],
            'about' => [300, null, 'default', 'About us'],
            'privacy' => [900, null, 'default', 'Privacy policy'],
            'contacts' => [400, null, 'default', 'Contacts'],
            'home' => [10, null, 'default', 'Home'],
        ], $pages->mapWithKeys(fn (Page $page): array => [$page->code => [
            $page->sort,
            $page->parent_id === null ? null : $codes->search($page->parent_id),
            $page->template,
            $page->getTranslation('name', 'en'),
        ]])->all());

        $content = fn (string $code, string $language = 'en'): string => (string) Page::query()->where('code', $code)->sole()->getTranslation('content', $language);
        $this->assertSame('<p>Surveys, architectural and structural design, and the permits, drawn up by our own engineers.</p>', $content('design'));
        $this->assertStringStartsWith('<h1>We design and build in Portland</h1><p>Corbel and Joist Builders plans,', $content('home'));
        $this->assertStringStartsWith('<p>Emily Whitaker and Marcus Brennan founded Corbel and Joist Builders in 2009:', $content('about'));
        $this->assertSame('<p>1120 NW Lovejoy Street, Portland, OR 97209<br>+1 503 555 0140<br>office@corbeljoist.com</p>', $content('contacts'));
        $this->assertStringContainsString('Corbel and Joist Builders, 1120 NW Lovejoy Street, Portland, OR 97209', $content('privacy'));
        $this->assertCount(15, Page::query()->where('code', 'home')->sole()->getTranslations('name'));
        $this->assertCount(15, Page::query()->where('code', 'survey')->sole()->getTranslations('content'));
        $this->assertSame(['en'], array_keys(Page::query()->where('code', 'privacy')->sole()->getTranslations('name')), 'A legal page is the main country\'s only.');
    }

    public function test_the_home_page_is_put_together_from_blocks(): void
    {
        $this->seedCompany();

        $page = Page::query()->where('code', 'home')->sole();
        $this->assertNull(app(LayoutValidator::class)->problem($page->layout));
        $this->assertSame(1, $page->layout['version']);

        // Each section: its tone, then each column: its width, its width on a tablet, its blocks.
        $this->assertSame([
            ['plain', [[7, 12, ['text', 'button', 'button']], [5, 12, ['picture']]]],
            ['tinted', [[12, null, ['text']], [4, null, ['text', 'button']], [4, null, ['text', 'button']], [4, null, ['text', 'button']]]],
            ['plain', [[12, null, ['text', 'list']]]],
            ['tinted', [[6, 12, ['text', 'button']], [6, 12, ['calculator']]]],
            ['plain', [[6, 12, ['text', 'list']], [6, 12, ['text', 'list']]]],
            ['tinted', [[5, 12, ['text', 'map']], [7, 12, ['text', 'form']]]],
        ], $this->shape($page->layout));

        $this->assertSame(['s1', 'c2', 'b3', 'b4', 'b5', 'c6', 'b7', 's8'], array_slice($this->ids($page->layout), 0, 8), 'The nodes are numbered from the top.');

        $blocks = $this->blocks($page->layout);
        $this->assertStringStartsWith('<h1>We design and build in Portland</h1>', $blocks[0]['html']['en']);
        $this->assertStringStartsWith('<h1>', $blocks[0]['html']['de']);
        $this->assertSame([
            ['Request an estimate', 'contacts', 'primary'],
            ['Our services', 'services', 'secondary'],
            ['Read more', 'design', 'secondary'],
            ['Read more', 'construction', 'secondary'],
            ['Read more', 'renovation', 'secondary'],
            ['Request an estimate', 'contacts', 'primary'],
        ], array_map(fn (array $button): array => [
            $button['label']['en'],
            Page::query()->findOrFail($button['link']['id'])->code,
            $button['style'],
        ], array_values(array_filter($blocks, fn (array $block): bool => isset($block['link'])))));

        foreach (array_filter($blocks, fn (array $block): bool => isset($block['link'])) as $button) {
            $this->assertEqualsCanonicalizing(['type', 'model', 'id'], array_keys($button['link']));
            $this->assertSame([Page::class, false], [$button['link']['model'], $button['new_tab']]);
        }

        $this->assertSame(['image' => 'demo/company-hero.svg'], array_intersect_key($blocks[3], ['image' => 0]));
        $this->assertSame('A drawing of a building going up next to a yellow tower crane', $blocks[3]['alt']['en']);
        $this->assertSame('<h3>Design and permits</h3><p>Surveys, architectural and structural design, and the permits, drawn up by our own engineers.</p>', $blocks[5]['html']['en']);

        $lists = array_values(array_filter($blocks, fn (array $block): bool => isset($block['source'], $block['per_page'])));
        $this->assertTree([
            ['source' => 'gallery_albums', 'per_page' => 3, 'pages' => false, 'filtered' => false, 'show' => ['@picture', '@text']],
            ['source' => 'team_members', 'per_page' => 3, 'pages' => false, 'filtered' => false, 'show' => ['@picture', '@text']],
            ['source' => 'news', 'per_page' => 3, 'pages' => false, 'filtered' => false, 'show' => ['@date', '@text']],
        ], $lists);

        $this->assertContains($this->sorted(['source' => 'stores', 'zoom' => 13]), $this->sorted($blocks));
        $this->assertContains($this->sorted(['form' => Form::query()->sole()->getKey(), 'modal' => false]), $this->sorted($blocks));
    }

    public function test_the_calculator_counts_the_price_of_a_square_metre_in_dollars(): void
    {
        $this->seedCompany();

        $calculator = array_values(array_filter($this->blocks(Page::query()->where('code', 'home')->sole()->layout), fn (array $block): bool => isset($block['result1_formula'])))[0];

        $this->assertTree([
            'input1_name' => 'area',
            'input1_type' => 'number',
            'input1_default' => '100',
            'input1_min' => '1',
            'input1_max' => '100000',
            'input2_name' => 'work',
            'input2_type' => 'choice',
            'result1_formula' => 'area * work',
            'result1_decimals' => 0,
        ], array_filter($calculator, 'is_scalar'));
        $this->assertSame('Floor area, m²', $calculator['input1_label']['en']);
        $this->assertSame('Kind of work', $calculator['input2_label']['en']);
        $this->assertSame("Light renovation = 250\nFull renovation = 900\nNew building = 2400", $calculator['input2_options']['en']);
        $this->assertStringEndsWith('= 2400', $calculator['input2_options']['de'], 'Every language counts in the main country\'s money.');
        $this->assertSame('Approximate cost', $calculator['result1_label']['en']);
        $this->assertSame(['en' => 'USD'], $calculator['result1_suffix']);
    }

    public function test_the_contacts_are_the_offices_on_a_map_beside_the_estimate_request(): void
    {
        $this->seedCompany();

        $page = Page::query()->where('code', 'contacts')->sole();
        $this->assertNull(app(LayoutValidator::class)->problem($page->layout));
        $this->assertSame([['plain', [[6, 12, ['text', 'map']], [6, 12, ['form']]]]], $this->shape($page->layout));
        $this->assertSame(['s1', 'c2', 'b3', 'b4', 'c5', 'b6'], $this->ids($page->layout));
        $this->assertSame('<h2>Visit us</h2><p>1120 NW Lovejoy Street, Portland, OR 97209<br>+1 503 555 0140<br>office@corbeljoist.com</p>', $this->blocks($page->layout)[0]['html']['en']);
    }

    public function test_the_company_has_two_departments_and_six_people(): void
    {
        $this->seedCompany();

        $this->assertSame([['Management', 100], ['Engineers and site managers', 200]], Department::query()->orderBy('sort')->get()->map(fn (Department $d): array => [$d->getTranslation('name', 'en'), $d->sort])->all());

        $members = Member::query()->orderBy('sort')->get();
        $this->assertSame([
            ['emily-whitaker', 'Management', 10, 'emily@corbeljoist.com', 'demo/company-founder.svg', 'Managing director, structural engineer'],
            ['marcus-brennan', 'Management', 20, 'marcus@corbeljoist.com', 'demo/company-director.svg', 'Construction director'],
            ['hannah-calloway', 'Engineers and site managers', 30, null, 'demo/company-architect.svg', 'Lead architect'],
            ['ryan-delgado', 'Engineers and site managers', 40, null, 'demo/company-engineer.svg', 'Building services engineer'],
            [$members[4]->getTranslation('code', 'en'), 'Engineers and site managers', 50, null, 'demo/company-site.svg', 'Site manager'],
            ['rachel-hollis', 'Engineers and site managers', 60, null, 'demo/company-estimator.svg', 'Estimator'],
        ], $members->map(fn (Member $m): array => [
            $m->getTranslation('code', 'en'),
            Department::query()->find($m->department_id)->getTranslation('name', 'en'),
            $m->sort,
            $m->email,
            $m->preview_picture,
            $m->getTranslation('position', 'en'),
        ])->all());

        $this->assertStringEndsWith('-foster', $members[4]->getTranslation('code', 'en'), 'The site manager is a man of the fifth family.');
        $this->assertSame('<p>Twenty years of houses, schools and bridges.</p>', $members[0]->getTranslation('preview_text', 'en'));
        $this->assertStringStartsWith('<p>Emily founded the company', $members[0]->getTranslation('detail_text', 'en'));
        $this->assertStringStartsWith('<p>Marcus runs the sites.', $members[1]->getTranslation('detail_text', 'en'));
        $this->assertNull($members[2]->getTranslation('detail_text', 'en', false));
        $this->assertCount(15, $members[0]->getTranslations('position'));
    }

    public function test_each_finished_project_is_an_album_of_three_photos(): void
    {
        $this->seedCompany();

        $albums = Album::query()->orderBy('sort')->get();
        $this->assertSame([
            ['library', 'Library extension', 10, 'demo/company-library-1.svg', true],
            ['house', 'Timber family house', 20, 'demo/company-house-1.svg', true],
            ['school', 'School sports hall', 30, 'demo/company-school-1.svg', true],
            ['workshop', 'Workshop and offices', 40, 'demo/company-workshop-1.svg', true],
        ], $albums->map(fn (Album $a): array => [$a->getTranslation('code', 'en'), $a->getTranslation('name', 'en'), $a->sort, $a->picture, $a->active])->all());
        $this->assertSame('<p>A timber reading room added to a 1960s library, with a glass wall onto the park.</p>', $albums[0]->getTranslation('description', 'en'));
        $this->assertCount(15, $albums[0]->getTranslations('name'));

        $items = Item::query()->where('album_id', $albums[0]->getKey())->orderBy('sort')->get();
        $this->assertSame(['demo/company-library-1.svg', 'demo/company-library-2.svg', 'demo/company-library-3.svg'], $items->pluck('image')->all());
        $this->assertSame(['The new reading room from the park', 'Inside the reading room', 'The timber frame going up'], $items->map(fn (Item $i): string => $i->getTranslation('caption', 'en'))->all());
        $this->assertCount(15, $items[2]->getTranslations('caption'));
        $this->assertSame(12, Item::query()->count());
    }

    public function test_the_news_are_dated_newest_first_with_a_photo_of_a_project(): void
    {
        $this->seedCompany();

        $this->assertSame([
            'library' => ['2026-11-12 09:00:00', 'demo/company-library-1.svg'],
            'heat-pumps' => ['2026-10-03 09:00:00', 'demo/company-house-2.svg'],
            'safety' => ['2026-08-21 09:00:00', 'demo/company-school-3.svg'],
            'apprentices' => ['2026-06-09 09:00:00', 'demo/company-workshop-2.svg'],
        ], News::query()->orderBy('id')->get()->mapWithKeys(fn (News $n): array => [$n->getTranslation('code', 'en') => [$n->active_from->format('Y-m-d H:i:s'), $n->preview_picture]])->all());

        $news = News::query()->orderBy('id')->first();
        $this->assertSame('The library extension is open', $news->getTranslation('name', 'en'));
        $this->assertSame('<p>The new reading room opened to readers on time and on budget.</p>', $news->getTranslation('preview_text', 'en'));
        $this->assertStringStartsWith('<p>After eleven months of work', $news->getTranslation('detail_text', 'en'));
        $this->assertCount(15, $news->getTranslations('name'));
    }

    public function test_the_company_has_an_office_and_a_yard_on_the_map(): void
    {
        $this->seedCompany();

        $stores = Store::query()->orderBy('id')->get();

        $this->assertSame(['main', 'yard'], $stores->pluck('code')->all());
        $this->assertSame(['Corbel and Joist Builders, Pearl District', 'Corbel and Joist Builders, Central Eastside'], $stores->pluck('name')->all());
        $this->assertSame(["1120 NW Lovejoy Street\nPortland, OR 97209", "415 SE Water Avenue\nPortland, OR 97214"], $stores->pluck('address')->all());
        $this->assertSame([['+1 503 555 0140'], ['+1 503 555 0141']], $stores->pluck('phones')->all());
        $this->assertSame(['office@corbeljoist.com', 'yard@corbeljoist.com'], $stores->pluck('email')->all());
        $this->assertEquals([
            ['lat' => 45.5299, 'lng' => -122.683, 'address' => '1120 NW Lovejoy Street'],
            ['lat' => 45.5185, 'lng' => -122.665, 'address' => '415 SE Water Avenue'],
        ], $stores->pluck('location')->all());
        $this->assertSame(['<p>Monday to Friday, 8 am to 5 pm</p>', '<p>Monday to Friday, 8 am to 5 pm</p>'], $stores->pluck('detail_text')->all());
    }

    public function test_the_estimate_request_asks_seven_things_in_order(): void
    {
        $this->seedCompany();

        $form = Form::query()->sole();
        $this->assertSame(['estimate', 'Estimate request', true], [$form->code, $form->name, $form->active]);
        $this->assertSame('Request an estimate', $form->getTranslation('button_label', 'en'));
        $this->assertSame('Thank you. An engineer will call you within one business day.', $form->getTranslation('success_message', 'en'));
        $this->assertCount(15, $form->getTranslations('button_label'));

        $fields = $form->fields()->orderBy('sort')->get();
        $this->assertSame([
            ['name', 'text', 'Your name', true, 10],
            ['phone', 'tel', 'Phone', true, 20],
            ['email', 'email', 'Email', false, 30],
            ['service', 'select', 'Service', false, 40],
            ['area', 'number', 'Floor area, m²', false, 50],
            ['message', 'textarea', 'Briefly, what are you planning?', false, 60],
            ['consent', 'checkbox', 'I agree that my details are used to answer this request', true, 70],
        ], $fields->map(fn ($f): array => [$f->name, $f->type, $f->getTranslation('label', 'en'), (bool) $f->required, $f->sort])->all());
        $this->assertSame(
            "Design and permits\nNew construction\nRenovation and fit-out\nBuilding services\nSurveys and inspections",
            $fields[3]->getTranslation('options', 'en'),
        );
        $this->assertCount(15, $fields[3]->getTranslations('options'));
    }

    public function test_the_questions_about_prices_carry_the_prices(): void
    {
        $this->seedCompany();

        $category = Category::query()->sole();
        $this->assertSame(['Prices and how we work', 'how-we-work'], [$category->getTranslation('name', 'en'), $category->getTranslation('code', 'en')]);
        $this->assertCount(15, $category->getTranslations('code'));

        $questions = Question::query()->orderBy('sort')->get();
        $this->assertSame([10, 20, 30, 40], $questions->pluck('sort')->all());
        $this->assertSame('<p>A design project for a house starts at $4,500. A building survey with a written report costs $600.</p>', $questions[1]->getTranslation('answer', 'en'));
        $this->assertCount(15, $questions[1]->getTranslations('answer'));
    }

    public function test_three_clients_have_their_say_on_their_dates(): void
    {
        $this->seedCompany();

        $reviews = Review::query()->orderBy('id')->get();

        $this->assertSame([
            ['Emily Langley, head of a public library', '2026-11-20 10:00:00'],
            ['Marcus Mercer, owner of a furniture workshop', '2026-10-14 10:00:00'],
            ['Nathan Foster and family', '2026-08-30 10:00:00'],
        ], $reviews->map(fn (Review $r): array => [$r->author_name, $r->posted_at->format('Y-m-d H:i:s')])->all());
        $this->assertSame([5, 5, 5], $reviews->pluck('rating')->all());
        $this->assertSame('One manager for design, permits and the build. We never had to chase anyone.', $reviews[1]->text);
    }

    public function test_the_site_is_the_company_in_fifteen_languages_english_first(): void
    {
        $this->seedCompany();

        $site = Site::query()->orderBy('id')->first();
        $this->assertSame(['Corbel and Joist Builders', 'en'], [$site->name, $site->default_language]);
        $this->assertCount(15, $site->languages);
    }

    public function test_where_a_name_has_no_latin_letters_the_people_are_found_by_their_role(): void
    {
        $this->seedCompany('ja');

        $members = Member::query()->orderBy('sort')->get();

        $this->assertSame(['founder', 'director', 'architect', 'engineer', 'site', 'estimator'], $members->map(fn (Member $m): string => $m->getTranslation('code', 'ja'))->all());
        $this->assertSame(2, substr_count(implode(' ', $members->pluck('email')->filter()->all()), '@'));
        $this->assertStringStartsWith('founder@', (string) $members[0]->email);
        $this->assertStringStartsWith('director@', (string) $members[1]->email);
    }

    public function test_without_the_modules_of_the_blocks_the_home_page_keeps_what_it_can_show(): void
    {
        config(['atrium.modules' => ['alveby/atrium-pages']]);
        $this->seedCompany();

        $home = Page::query()->where('code', 'home')->sole();
        $this->assertNull(app(LayoutValidator::class)->problem($home->layout));
        $this->assertSame([
            ['plain', [[7, 12, ['text', 'button', 'button']], [5, 12, ['picture']]]],
            ['tinted', [[12, null, ['text']], [4, null, ['text', 'button']], [4, null, ['text', 'button']], [4, null, ['text', 'button']]]],
            ['plain', [[12, null, ['text']]]],
            ['tinted', [[6, 12, ['text', 'button']], [6, 12, ['calculator']]]],
            ['plain', [[6, 12, ['text']], [6, 12, ['text']]]],
            ['tinted', [[5, 12, ['text']], [7, 12, ['text']]]],
        ], $this->shape($home->layout));
        $this->assertSame([['plain', [[6, 12, ['text']], [6, 12, []]]]], $this->shape(Page::query()->where('code', 'contacts')->sole()->layout));
    }

    public function test_without_pages_the_rest_is_still_put_in(): void
    {
        config(['atrium.modules' => ['alveby/atrium-team', 'alveby/atrium-gallery']]);
        $this->seedCompany();

        $this->assertSame(6, Member::query()->count());
        $this->assertSame(4, Album::query()->count());
    }

    /**
     * @param  array<string,mixed>  $layout
     * @return list<array{0:string,1:list<array{0:int,1:int|null,2:list<string>}>}>
     */
    private function shape(array $layout): array
    {
        return array_map(static fn (array $section): array => [$section['settings']['tone'], array_map(static fn (array $column): array => [
            $column['settings']['span'],
            $column['screens']['tablet']['span'] ?? null,
            array_column($column['blocks'], 'type'),
        ], $section['columns'])], $layout['sections']);
    }

    /**
     * @param  array<string,mixed>  $layout
     * @return list<string>
     */
    private function ids(array $layout): array
    {
        $ids = [];

        foreach ($layout['sections'] as $section) {
            $ids[] = $section['id'];

            foreach ($section['columns'] as $column) {
                $ids[] = $column['id'];
                array_push($ids, ...array_column($column['blocks'], 'id'));
            }
        }

        return $ids;
    }

    /**
     * The settings of every block, from the top.
     *
     * @param  array<string,mixed>  $layout
     * @return list<array<string,mixed>>
     */
    private function blocks(array $layout): array
    {
        $blocks = [];

        foreach ($layout['sections'] as $section) {
            foreach ($section['columns'] as $column) {
                array_push($blocks, ...array_column($column['blocks'], 'settings'));
            }
        }

        return $blocks;
    }
}
