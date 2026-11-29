<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LandingTemplate;
use Atrium\Admin\Builder\LandingTemplateCopy;
use Atrium\Admin\Builder\LandingTemplates;
use Atrium\Admin\Builder\Layout;
use Atrium\Admin\Builder\LayoutValidator;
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
 * The landing templates that come with the theme: what is offered, and that
 * each is a page a site can publish — in every language, with pictures of its
 * own and a layout for every screen width.
 */
final class LandingTemplatesTest extends TestCase
{
    private const PRIORITIES = ['product' => 10, 'event' => 20, 'business' => 30, 'lead' => 40];

    private const LANGUAGES = ['be', 'de', 'en', 'es', 'fr', 'it', 'ja', 'kk', 'pl', 'pt_BR', 'ru', 'tr', 'uk', 'uz', 'zh_CN'];

    /** Elements a picture may be drawn with: shapes, nothing that loads or runs. */
    private const SHAPES = ['svg', 'g', 'rect', 'circle', 'ellipse', 'line', 'path', 'polygon', 'polyline', 'defs', 'linearGradient', 'stop'];

    private function resources(string $path = ''): string
    {
        return dirname(__DIR__).'/resources/landing/'.$path;
    }

    /**
     * Stands in for the block of the forms module.
     */
    private function forms(): void
    {
        Hook::register(BlockTypes::REGISTRY, 'form', new ProbeBlock, 70);
    }

    private function template(string $key): LandingTemplate
    {
        $this->forms();
        $template = $this->app->make(LandingTemplates::class)->get($key);
        $this->assertNotNull($template, $key);

        return $template;
    }

    /**
     * @return array<string,array{string}>
     */
    public static function templates(): array
    {
        return array_map(static fn (string $key): array => [$key], array_combine(array_keys(self::PRIORITIES), array_keys(self::PRIORITIES)));
    }

    /**
     * Every block of a template.
     *
     * @return array<int,array{type:string,settings?:array<string,mixed>,screens?:array<string,mixed>}>
     */
    private static function blocks(LandingTemplate $template): array
    {
        $blocks = [];

        foreach ($template->sections as $section) {
            foreach ($section['columns'] as $column) {
                array_push($blocks, ...$column['blocks']);
            }
        }

        return $blocks;
    }

    /**
     * The translation keys a template names: its own and those of its blocks.
     *
     * @return array<int,string>
     */
    private function keys(LandingTemplate $template): array
    {
        $types = $this->app->make(BlockTypes::class)->all();
        $keys = [$template->name, $template->description];

        foreach (self::blocks($template) as $block) {
            // The stub of the form block has no translatable setting, as the real one.
            foreach ($types[$block['type']]->translatable() as $name) {
                if (isset($block['settings'][$name])) {
                    $keys[] = $block['settings'][$name];
                }
            }
        }

        return $keys;
    }

    public function test_the_theme_offers_its_templates_in_this_order(): void
    {
        $this->assertSame(array_keys(self::PRIORITIES), array_keys($this->app->make(Hooks::class)->registered(LandingTemplates::REGISTRY)));
        // No forms module here: the template with a form is not offered.
        $this->assertSame(['product', 'event', 'business'], array_keys($this->app->make(LandingTemplates::class)->all()));
    }

    public function test_the_request_form_is_offered_where_forms_work(): void
    {
        $this->forms();

        $this->assertSame(array_keys(self::PRIORITIES), array_keys($this->app->make(LandingTemplates::class)->all()));
    }

    /**
     * An app replaces one of the theme's templates by registering the same key
     * at the same priority or later; an earlier one is replaced by the theme.
     */
    public function test_each_template_is_registered_at_its_own_priority(): void
    {
        $this->forms();
        $templates = $this->app->make(LandingTemplates::class);
        $own = new LandingTemplate('Own', $this->resources('previews/product.svg'), []);

        foreach (self::PRIORITIES as $key => $priority) {
            Hook::register(LandingTemplates::REGISTRY, $key, $own, $priority - 1);

            $this->assertNotSame($own, $templates->get($key), $key);

            Hook::register(LandingTemplates::REGISTRY, $key, $own, $priority);

            $this->assertSame($own, $templates->get($key), $key);
        }
    }

    #[DataProvider('templates')]
    public function test_every_text_is_translated_into_every_language(string $key): void
    {
        $keys = $this->keys($this->template($key));

        $this->assertGreaterThan(2, count($keys));

        foreach ($keys as $line) {
            $this->assertStringStartsWith("atrium-theme::landing.{$key}.", $line);

            foreach (self::LANGUAGES as $language) {
                $this->assertTrue(Lang::hasForLocale($line, $language), "{$language}: {$line}");
            }
        }
    }

    public function test_every_line_of_the_templates_is_used(): void
    {
        $this->forms();
        $used = [];

        foreach (array_keys(self::PRIORITIES) as $key) {
            array_push($used, ...$this->keys($this->template($key)));
        }

        $lines = array_keys(Arr::dot(require dirname(__DIR__).'/lang/en/landing.php'));

        $this->assertEqualsCanonicalizing(
            array_map(static fn (string $line): string => "atrium-theme::landing.{$line}", $lines),
            array_values(array_unique($used)),
        );
    }

    #[DataProvider('templates')]
    public function test_the_pictures_are_the_themes_own_drawings(string $key): void
    {
        $template = $this->template($key);
        $named = array_values(array_filter(
            Arr::flatten(array_column(self::blocks($template), 'settings')),
            static fn (mixed $value): bool => is_string($value) && str_starts_with($value, 'picture:'),
        ));

        // Every picture a block asks for is there, and every file is asked for.
        $this->assertEqualsCanonicalizing(array_keys($template->files), array_values(array_unique($named)));
        $this->assertSame($this->resources("previews/{$key}.svg"), $template->picture);

        foreach ([$template->picture, ...array_values($template->files)] as $file) {
            $this->assertFileExists($file);
            $svg = new DOMDocument;
            $this->assertTrue($svg->loadXML((string) file_get_contents($file)), $file);
            $this->assertSame('svg', $svg->documentElement?->localName, $file);

            foreach ($svg->getElementsByTagName('*') as $element) {
                $this->assertContains($element->localName, self::SHAPES, $file);

                foreach ($element->attributes as $attribute) {
                    $this->assertStringStartsNotWith('on', $attribute->name, $file);
                    $this->assertNotSame('href', $attribute->localName, $file);
                    $this->assertDoesNotMatchRegularExpression('/url\((?!#)|:\/\//', (string) $attribute->value, $file);
                }
            }
        }
    }

    public function test_no_picture_of_the_templates_is_left_over(): void
    {
        $this->forms();
        $used = [];

        foreach (array_keys(self::PRIORITIES) as $key) {
            $template = $this->template($key);
            array_push($used, $template->picture, ...array_values($template->files));
        }

        $this->assertEqualsCanonicalizing([...glob($this->resources('pictures/*')), ...glob($this->resources('previews/*'))], array_values(array_unique($used)));
    }

    #[DataProvider('templates')]
    public function test_every_template_is_laid_out_for_a_tablet_and_a_phone(string $key): void
    {
        $widths = [];

        foreach ($this->template($key)->sections as $section) {
            foreach ([$section, ...$section['columns']] as $node) {
                $widths += $node['screens'] ?? [];
            }

            // Columns beside each other say how wide they are on a narrower screen.
            if (count($section['columns']) > 1) {
                foreach ($section['columns'] as $column) {
                    $this->assertNotEmpty($column['screens'] ?? []);
                }
            }
        }

        $this->assertArrayHasKey('tablet', $widths);
        $this->assertArrayHasKey('phone', $widths);
    }

    /**
     * The copy in every language: a tree the editor takes, and — all but the
     * form still to be chosen — one that can be published as it is.
     */
    #[DataProvider('templates')]
    public function test_a_page_can_be_made_of_every_template(string $key): void
    {
        Storage::fake('public');

        foreach (self::LANGUAGES as $sort => $language) {
            $code = str_replace('_', '-', strtolower($language));
            Language::query()->updateOrCreate(['code' => $code], ['name' => $code, 'active' => true, 'is_default' => $code === 'en', 'sort' => $sort]);
        }

        $template = $this->template($key);
        $tree = $this->app->make(LandingTemplateCopy::class)->of($template);
        $validator = $this->app->make(LayoutValidator::class);

        $this->assertNull($validator->problem($tree, null, false));
        $this->assertNull($validator->problem($tree, null, true));
        $this->assertSame(
            array_column(self::blocks($template), 'screens'),
            array_column(self::blocks(new LandingTemplate('Copy', $template->picture, $tree['sections'])), 'screens'),
        );
        $this->assertSame(array_column($template->sections, 'screens'), array_column($tree['sections'], 'screens'));
        $this->assertCount(count($template->files), Storage::disk('public')->allFiles('landing'));
        $this->assertStringNotContainsString('picture:', (string) json_encode($tree));
        $this->assertStringNotContainsString('atrium-theme::', (string) json_encode($tree));
    }

    public function test_a_visitor_reads_the_page_in_their_language_with_the_pictures_copied_for_it(): void
    {
        Storage::fake('public');
        Language::query()->updateOrCreate(['code' => 'en'], ['name' => 'English', 'active' => true, 'is_default' => true]);
        Language::query()->updateOrCreate(['code' => 'de'], ['name' => 'Deutsch', 'active' => true]);
        $tree = $this->app->make(LandingTemplateCopy::class)->of($this->template('product'));
        $this->app->setLocale('de');

        $html = $this->app->make(LayoutRenderer::class)->render(Layout::sections($tree))->toHtml();

        $this->assertStringContainsString(__('atrium-theme::landing.product.hero', [], 'de'), $html);
        $this->assertStringContainsString('alt="'.__('atrium-theme::landing.product.hero_alt', [], 'de').'"', $html);
        $this->assertStringContainsString('href="mailto:hello@example.com"', $html);

        foreach (Storage::disk('public')->allFiles('landing') as $file) {
            $this->assertStringContainsString("/storage/{$file}", $html);
        }
    }
}
