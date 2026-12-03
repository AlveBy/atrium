<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LandingTemplateCopy;
use Atrium\Admin\Builder\Layout;
use Atrium\Admin\Builder\LayoutValidator;
use Atrium\Admin\Builder\SectionLibrary;
use Atrium\Admin\Builder\SectionTemplate;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Language;
use Atrium\Theme\Builder\LayoutRenderer;
use Atrium\Theme\Tests\Fixtures\ProbeBlock;
use DOMDocument;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The ready sections that come with the theme: the categories and what is
 * offered in them, and that each section is a part of a page a site can
 * publish — in every language, with pictures of its own and a layout for
 * every screen width.
 */
final class ReadySectionsTest extends TestCase
{
    private const CATEGORIES = [
        'hero' => 10, 'about' => 20, 'services' => 30, 'advantages' => 40, 'steps' => 50, 'prices' => 60,
        'team' => 70, 'reviews' => 80, 'faq' => 90, 'cta' => 100, 'contacts' => 110, 'footer' => 120,
    ];

    private const LANGUAGES = ['be', 'de', 'en', 'es', 'fr', 'it', 'ja', 'kk', 'pl', 'pt_BR', 'ru', 'tr', 'uk', 'uz', 'zh_CN'];

    /** Elements a picture may be drawn with: shapes, nothing that loads or runs. */
    private const SHAPES = ['svg', 'g', 'rect', 'circle', 'ellipse', 'line', 'path', 'polygon', 'polyline'];

    private static function resources(string $path = ''): string
    {
        return dirname(__DIR__).'/resources/sections/'.$path;
    }

    /**
     * The sections of the theme as its files have them, by key.
     *
     * @return array<string,SectionTemplate>
     */
    private static function files(): array
    {
        $sections = [];

        foreach (array_keys(self::CATEGORIES) as $category) {
            $sections += require self::resources("{$category}.php");
        }

        return $sections;
    }

    /**
     * Stands in for the block of the forms module.
     */
    private function forms(): void
    {
        Hook::register(BlockTypes::REGISTRY, 'form', new ProbeBlock, 70);
    }

    private function section(string $key): SectionTemplate
    {
        $this->forms();
        $section = $this->app->make(SectionLibrary::class)->get($key);
        $this->assertNotNull($section, $key);

        return $section;
    }

    /**
     * @return array<string,array{string}>
     */
    public static function sections(): array
    {
        $keys = array_keys(self::files());

        return array_combine($keys, array_map(static fn (string $key): array => [$key], $keys));
    }

    /**
     * Every block of a section.
     *
     * @return array<int,array{type:string,settings?:array<string,mixed>,screens?:array<string,mixed>}>
     */
    private static function blocks(SectionTemplate $section): array
    {
        $blocks = [];

        foreach ($section->sections as $part) {
            foreach ($part['columns'] as $column) {
                array_push($blocks, ...$column['blocks']);
            }
        }

        return $blocks;
    }

    /**
     * The translation keys a section names: its own and those of its blocks.
     *
     * @return array<int,string>
     */
    private function keys(SectionTemplate $section): array
    {
        $types = $this->app->make(BlockTypes::class)->all();
        $keys = [$section->name, $section->description];

        foreach (self::blocks($section) as $block) {
            foreach ($types[$block['type']]->translatable() as $name) {
                if (isset($block['settings'][$name])) {
                    $keys[] = $block['settings'][$name];
                }
            }
        }

        return $keys;
    }

    public function test_the_theme_offers_twelve_categories_in_this_order(): void
    {
        $this->assertSame(
            array_map(static fn (string $category): string => "atrium-theme::sections.categories.{$category}", array_combine(array_keys(self::CATEGORIES), array_keys(self::CATEGORIES))),
            $this->app->make(SectionLibrary::class)->categories(),
        );
    }

    public function test_the_theme_offers_its_sections_by_category_in_the_order_of_their_files(): void
    {
        $files = self::files();

        $this->assertCount(66, $files);
        $this->assertSame(array_keys($files), array_keys($this->app->make(Hooks::class)->registered(SectionLibrary::REGISTRY)));

        foreach (array_keys(self::CATEGORIES) as $category) {
            $this->assertGreaterThanOrEqual(3, count(array_filter($files, static fn (SectionTemplate $section): bool => $section->category === $category)), $category);
        }

        foreach ($files as $key => $section) {
            $this->assertStringStartsWith("{$section->category}-", $key);
        }

        // No forms module here: the sections with a form are not offered.
        $this->assertSame(array_values(array_diff(array_keys($files), ['cta-form', 'contacts-form'])), array_keys($this->app->make(SectionLibrary::class)->all()));
        $this->forms();
        $this->assertSame(array_keys($files), array_keys($this->app->make(SectionLibrary::class)->all()));
    }

    /**
     * An app replaces a section or a category of the theme by registering the
     * same key at the same priority or later; an earlier one is replaced by
     * the theme.
     */
    public function test_each_category_and_its_sections_are_registered_at_the_categorys_priority(): void
    {
        $this->forms();
        $library = $this->app->make(SectionLibrary::class);
        $own = new SectionTemplate('hero', 'Own', self::resources('previews/hero-split.svg'), []);

        foreach (self::CATEGORIES as $category => $priority) {
            Hook::register(SectionLibrary::CATEGORIES, $category, 'Own', $priority - 1);
            $this->assertNotSame('Own', $library->categories()[$category], $category);
            Hook::register(SectionLibrary::CATEGORIES, $category, 'Own', $priority);
            $this->assertSame('Own', $library->categories()[$category], $category);
        }

        foreach (self::files() as $key => $section) {
            $priority = self::CATEGORIES[$section->category];
            Hook::register(SectionLibrary::REGISTRY, $key, $own, $priority - 1);
            $this->assertNotSame($own, $library->get($key), $key);
            Hook::register(SectionLibrary::REGISTRY, $key, $own, $priority);
            $this->assertSame($own, $library->get($key), $key);
        }
    }

    #[DataProvider('sections')]
    public function test_every_text_is_translated_into_every_language(string $key): void
    {
        $keys = $this->keys($this->section($key));

        $this->assertGreaterThan(2, count($keys));

        foreach ($keys as $line) {
            $this->assertMatchesRegularExpression("/^atrium-theme::sections\\.({$key}|common)\\./", $line);

            foreach (self::LANGUAGES as $language) {
                $this->assertTrue(Lang::hasForLocale($line, $language), "{$language}: {$line}");
            }
        }
    }

    public function test_every_line_of_the_sections_is_used(): void
    {
        $this->forms();
        $used = array_values($this->app->make(SectionLibrary::class)->categories());

        foreach (array_keys(self::files()) as $key) {
            array_push($used, ...$this->keys($this->section($key)));
        }

        $lines = array_keys(Arr::dot(require dirname(__DIR__).'/lang/en/sections.php'));

        $this->assertEqualsCanonicalizing(
            array_map(static fn (string $line): string => "atrium-theme::sections.{$line}", $lines),
            array_values(array_unique($used)),
        );
    }

    #[DataProvider('sections')]
    public function test_the_pictures_are_the_themes_own_drawings(string $key): void
    {
        $section = $this->section($key);
        $named = array_values(array_filter(
            Arr::flatten(array_column(self::blocks($section), 'settings')),
            static fn (mixed $value): bool => is_string($value) && str_starts_with($value, 'picture:'),
        ));

        // Every picture a block asks for is there, and every file is asked for.
        $this->assertEqualsCanonicalizing(array_keys($section->files), array_values(array_unique($named)));
        $this->assertSame(self::resources("previews/{$key}.svg"), $section->picture);

        foreach ([$section->picture, ...array_values($section->files)] as $file) {
            $this->assertFileExists($file);
            $svg = new DOMDocument;
            $this->assertTrue($svg->loadXML((string) file_get_contents($file)), $file);
            $this->assertSame('svg', $svg->documentElement?->localName, $file);

            foreach ($svg->getElementsByTagName('*') as $element) {
                $this->assertContains($element->localName, self::SHAPES, $file);

                foreach ($element->attributes as $attribute) {
                    $this->assertStringStartsNotWith('on', $attribute->name, $file);
                    $this->assertNotSame('href', $attribute->localName, $file);
                    $this->assertDoesNotMatchRegularExpression('/url\(|:\/\//', (string) $attribute->value, $file);
                }
            }
        }
    }

    public function test_no_picture_of_the_sections_is_left_over(): void
    {
        $used = [];

        foreach (self::files() as $section) {
            array_push($used, $section->picture, ...array_values($section->files));
        }

        $this->assertEqualsCanonicalizing([...glob(self::resources('pictures/*')), ...glob(self::resources('previews/*'))], array_values(array_unique($used)));
    }

    /**
     * The padding of a section changes with the screen, and columns that
     * stand beside each other say how wide they are on a tablet; on a phone
     * they stand one under another unless they say otherwise.
     */
    #[DataProvider('sections')]
    public function test_every_section_is_laid_out_for_a_tablet_and_a_phone(string $key): void
    {
        foreach ($this->section($key)->sections as $part) {
            $this->assertSame(['desktop', 'tablet', 'phone'], array_keys($part['screens'] ?? []));

            foreach ($part['columns'] as $column) {
                if ($column['settings']['span'] < 12) {
                    $this->assertArrayHasKey('tablet', $column['screens'] ?? [], $key);
                }
            }
        }
    }

    /**
     * The copy in every language: sections the editor takes, and — all but
     * the form still to be chosen — ones that can be published as they are.
     */
    #[DataProvider('sections')]
    public function test_a_page_can_be_made_of_every_section(string $key): void
    {
        Storage::fake('public');

        foreach (self::LANGUAGES as $sort => $language) {
            $code = str_replace('_', '-', strtolower($language));
            Language::query()->updateOrCreate(['code' => $code], ['name' => $code, 'active' => true, 'is_default' => $code === 'en', 'sort' => $sort]);
        }

        $section = $this->section($key);
        $copy = $this->app->make(LandingTemplateCopy::class)->sections($section->sections, $section->files);
        $tree = ['version' => Layout::VERSION, 'sections' => $copy];
        $validator = $this->app->make(LayoutValidator::class);

        $this->assertNull($validator->problem($tree, null, false));
        $this->assertNull($validator->problem($tree, null, true));
        $this->assertSame(array_column($section->sections, 'screens'), array_column($copy, 'screens'));
        $this->assertCount(count($section->files), Storage::disk('public')->allFiles('landing'));
        $this->assertStringNotContainsString('picture:', (string) json_encode($tree));
        $this->assertStringNotContainsString('atrium-theme::', (string) json_encode($tree));
    }

    public function test_a_visitor_reads_the_sections_in_their_language(): void
    {
        Storage::fake('public');
        Language::query()->updateOrCreate(['code' => 'en'], ['name' => 'English', 'active' => true, 'is_default' => true]);
        Language::query()->updateOrCreate(['code' => 'de'], ['name' => 'Deutsch', 'active' => true]);
        $copy = $this->app->make(LandingTemplateCopy::class);
        $sections = [];

        foreach (['steps-row', 'prices-three', 'faq-single', 'team-four'] as $key) {
            $section = $this->section($key);
            array_push($sections, ...$copy->sections($section->sections, $section->files));
        }

        $this->app->setLocale('de');
        $html = $this->app->make(LayoutRenderer::class)->render(Layout::sections(['version' => Layout::VERSION, 'sections' => $sections]))->toHtml();

        foreach (['step_1_title', 'plan_2_name', 'plan_2_badge', 'question_1', 'heading_team'] as $line) {
            $this->assertStringContainsString(__("atrium-theme::sections.common.{$line}", [], 'de'), $html, $line);
        }

        $this->assertStringContainsString('class="b-steps b-steps-row"', $html);
        $this->assertStringContainsString('b-plan-marked', $html);
        $this->assertStringContainsString('alt="'.__('atrium-theme::sections.common.member_alt', [], 'de').'"', $html);

        foreach (Storage::disk('public')->allFiles('landing') as $file) {
            $this->assertStringContainsString("/storage/{$file}", $html);
        }
    }

    /**
     * The sections that make a page of a small business: a cover with three
     * pictures, a story in years, four plans, a timeline of five steps, a
     * table and a menu, each drawn with what it brings.
     */
    public function test_the_sections_of_a_small_business_are_drawn_with_what_they_bring(): void
    {
        Storage::fake('public');
        Language::query()->updateOrCreate(['code' => 'en'], ['name' => 'English', 'active' => true, 'is_default' => true]);
        $copy = $this->app->make(LandingTemplateCopy::class);
        $render = function (string $key) use ($copy): string {
            $section = $this->section($key);

            return $this->app->make(LayoutRenderer::class)->render(Layout::sections(['version' => Layout::VERSION, 'sections' => $copy->sections($section->sections, $section->files)]))->toHtml();
        };

        $this->assertSame(3, substr_count($render('hero-trio'), 'class="b-picture"'));
        $this->assertSame(3, substr_count($render('about-gallery'), '<img '));
        $this->assertSame(4, substr_count($render('about-history'), 'class="b-step"'));
        $this->assertSame(5, substr_count($html = $render('steps-detailed'), 'class="b-step"'));
        $this->assertStringContainsString(__('atrium-theme::sections.common.step_5_title'), $html);
        $this->assertSame(4, substr_count($html = $render('prices-four'), '<article class="b-plan'));
        $this->assertStringContainsString('On request', $html);
        $this->assertSame(1, substr_count($render('prices-single'), '<article class="b-plan b-plan-marked"'));
        $this->assertStringContainsString('<th>Usually</th>', $render('advantages-compare'));
        $this->assertStringContainsString('Item name · $18', $render('prices-menu'));
        $this->assertStringContainsString('12 March, 18:00', $render('hero-event'));
    }

    /**
     * People, reviews, questions, invitations, addresses and footers: each
     * drawn with what it brings.
     */
    public function test_the_sections_of_people_reviews_and_contacts_are_drawn_with_what_they_bring(): void
    {
        Storage::fake('public');
        Language::query()->updateOrCreate(['code' => 'en'], ['name' => 'English', 'active' => true, 'is_default' => true]);
        $copy = $this->app->make(LandingTemplateCopy::class);
        $render = function (string $key) use ($copy): string {
            $section = $this->section($key);

            return $this->app->make(LayoutRenderer::class)->render(Layout::sections(['version' => Layout::VERSION, 'sections' => $copy->sections($section->sections, $section->files)]))->toHtml();
        };

        $this->assertSame(2, substr_count($render('team-list'), 'class="b-picture"'));
        $this->assertStringContainsString('Book a visit', $render('team-specialist'));
        $this->assertSame(4, substr_count($render('reviews-cards'), '<blockquote>'));
        $this->assertStringContainsString('4.9 out of 5', $render('reviews-rating'));
        $html = $render('faq-columns');
        $this->assertSame(2, substr_count($html, 'class="b-faq"'));
        $this->assertSame(5, substr_count($html, 'class="b-faq-item"'));
        $this->assertStringNotContainsString(' open ', $html);
        $this->assertSame(3, substr_count($render('contacts-branches'), 'href="tel:'));
        $this->assertSame('form', $this->section('contacts-form')->sections[0]['columns'][1]['blocks'][0]['type']);
        $this->assertStringContainsString('href="https://t.me/"', $render('footer-social'));
        $this->assertStringContainsString('class="b-map"', $render('footer-map'));
    }
}
