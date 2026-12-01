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
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\AdminUser;
use Atrium\Language\FormulaError;
use Atrium\Theme\Builder\LayoutRenderer;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\Banner;
use Atrium\Theme\Tests\Fixtures\ProbeBlock;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

/**
 * A page drawn with the conditions of its blocks: a visitor gets those that
 * are true, the page editor's preview also says which ones cannot be told.
 */
final class ConditionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        View::addNamespace('probe', __DIR__.'/Fixtures/builder');
        Hook::register(BlockTypes::REGISTRY, 'probe', new ProbeBlock(styles: ['probe.css']));
    }

    /**
     * @return array<string,mixed>
     */
    private function block(string $id, mixed $condition = null, string $type = 'probe'): array
    {
        $settings = ['text' => "Text {$id}"] + ($condition === null ? [] : ['visible_if' => $condition]);

        return ['id' => $id, 'type' => $type, 'settings' => $settings];
    }

    private function render(mixed ...$blocks): string
    {
        return $this->draw(null, ...$blocks);
    }

    private function draw(?Banner $record, mixed ...$blocks): string
    {
        return $this->app->make(LayoutRenderer::class)
            ->render([['id' => 's1', 'columns' => [['id' => 'c1', 'blocks' => $blocks]]]], $record)
            ->toHtml();
    }

    /** The request becomes the one the page editor's preview is asked with. */
    private function preview(string $name = 'admin.pages.builder.preview'): void
    {
        $route = (new Route('POST', 'preview', []))->name($name);
        $this->app['request']->setRouteResolver(static fn (): Route => $route);
    }

    private function probeCss(): string
    {
        return (string) file_get_contents(ProbeBlock::path('probe.css'));
    }

    private function errorCss(): string
    {
        return (string) file_get_contents(__DIR__.'/../resources/css/builder/condition.css');
    }

    public function test_a_block_is_drawn_when_its_condition_is_true_or_it_has_none(): void
    {
        Exceptions::fake();

        $html = $this->render($this->block('plain'), $this->block('yes', 'language = "en"'), $this->block('no', 'language = "ru"'), $this->block('blank', '  '));

        $this->assertStringContainsString('Text plain', $html);
        $this->assertStringContainsString('Text yes', $html);
        $this->assertStringContainsString('Text blank', $html);
        $this->assertStringNotContainsString('Text no', $html);
        $this->assertStringNotContainsString('data-block-id="no"', $html);
        Exceptions::assertNothingReported();
    }

    public function test_the_conditions_of_every_section_and_column_are_asked(): void
    {
        $column = static fn (string $id, array ...$blocks): array => ['id' => $id, 'blocks' => $blocks];

        $html = $this->app->make(LayoutRenderer::class)->render([
            ['id' => 's1', 'columns' => [$column('c1', $this->block('first', 'FALSE')), $column('c2', $this->block('second', 'FALSE'))]],
            ['id' => 's2', 'columns' => [$column('c3', $this->block('third', 'FALSE'), $this->block('fourth'))]],
        ])->toHtml();

        $this->assertStringContainsString('Text fourth', $html);
        $this->assertStringNotContainsString('Text first', $html);
        $this->assertStringNotContainsString('Text second', $html);
        $this->assertStringNotContainsString('Text third', $html);
    }

    public function test_the_preview_keeps_the_styles_of_the_blocks_before_a_broken_one(): void
    {
        Exceptions::fake();
        $this->preview();

        $html = $this->render($this->block('fine'), $this->block('bad', '('));

        $this->assertStringContainsString($this->probeCss(), $html);
        $this->assertStringContainsString($this->errorCss(), $html);
    }

    public function test_the_files_of_a_block_left_out_are_not_on_the_page(): void
    {
        $this->assertStringNotContainsString($this->probeCss(), $this->render($this->block('no', 'FALSE')));
        $this->assertStringContainsString($this->probeCss(), $this->render($this->block('yes', 'TRUE')));
    }

    public function test_the_conditions_see_the_record_of_the_page(): void
    {
        $block = $this->block('b', 'price > 100');

        $this->assertStringContainsString('Text b', $this->draw(new Banner(['price' => 150]), $block));
        $this->assertStringNotContainsString('Text b', $this->draw(new Banner(['price' => 50]), $block));
    }

    public function test_the_page_is_read_once_for_all_conditions_and_not_without_them(): void
    {
        $asked = 0;
        Hook::filter(Sources::FIELDS, static function (array $fields) use (&$asked): array {
            $asked++;

            return $fields;
        });

        $this->draw(new Banner, $this->block('a'));
        $this->assertSame(0, $asked);

        $this->draw(new Banner, $this->block('a', 'TRUE'), $this->block('b', 'TRUE'));
        $this->assertSame(1, $asked);
    }

    public function test_a_block_left_out_is_not_on_the_page_for_the_other_blocks(): void
    {
        $type = new class extends BlockType
        {
            /** @var array<int,array<int,string>> */
            public array $seen = [];

            public function label(): string
            {
                return 'Counting';
            }

            public function view(): string
            {
                return 'probe::text';
            }

            public function dataFor(array $settings, BlockContext $context): array
            {
                $this->seen[] = array_keys($context->settingsOf('probe'));

                return ['text' => ''];
            }
        };
        Hook::register(BlockTypes::REGISTRY, 'counting', $type);
        Exceptions::fake();

        $this->render($this->block('c', type: 'counting'), $this->block('plain'), $this->block('yes', 'TRUE'), $this->block('no', 'FALSE'), $this->block('broken', '('), $this->block('last'));
        $this->preview();
        $this->render($this->block('c', type: 'counting'), $this->block('broken', '('));

        $this->assertSame([['plain', 'yes', 'last'], []], $type->seen);
    }

    /**
     * @return array<string,array{mixed}>
     */
    public static function broken(): array
    {
        return [
            'cannot be read' => ['1 +'],
            'an unknown field' => ['secret'],
            'not yes or no' => ['1'],
            'not a text' => [['TRUE']],
        ];
    }

    #[DataProvider('broken')]
    public function test_a_visitor_gets_no_block_whose_condition_fails_and_nothing_about_it(mixed $condition): void
    {
        Exceptions::fake();

        $html = $this->render($this->block('bad', $condition), $this->block('next'));

        $this->assertStringContainsString('Text next', $html);
        $this->assertStringNotContainsString('Text bad', $html);
        $this->assertStringNotContainsString('data-block-id="bad"', $html);
        $this->assertStringNotContainsString('b-condition-error', $html);
        $this->assertStringNotContainsString('⚠', $html);
        Exceptions::assertReported(static fn (RuntimeException $error): bool => $error->getMessage() === 'The condition of the block "bad" could not be worked out.'
            && $error->getPrevious() instanceof FormulaError);
    }

    /** Only the preview's own address shows what is wrong. */
    public function test_another_address_of_the_panel_is_not_the_preview(): void
    {
        Exceptions::fake();
        $this->preview('admin.pages.builder.publish');

        $this->assertStringNotContainsString('b-condition-error', $this->render($this->block('bad', '(')));
    }

    public function test_the_preview_says_what_is_wrong_in_the_language_of_the_panel(): void
    {
        Exceptions::fake();
        $this->actingAs(AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'locale' => 'ru', 'active' => true]), 'admin');
        $this->preview();

        $html = $this->render($this->block('first', '1 +'), $this->block('second', 'secret'), $this->block('shown', 'TRUE'));

        $this->assertStringContainsString('<div class="b-block b-type-probe" data-block-id="first"><div class="b-condition-error" lang="ru">', $html);
        $this->assertStringContainsString('Посетители не видят этот блок: в его условии ошибка.', $html);
        $this->assertStringContainsString('<li>Строка 1, позиция 4: Формула обрывается раньше времени.</li>', $html);
        $this->assertStringContainsString('<li>Строка 1, позиция 1: Поля «secret» нет.</li>', $html);
        $this->assertStringContainsString('Text shown', $html);
        $this->assertStringNotContainsString('Text first', $html);
        $this->assertSame(1, substr_count($html, $this->errorCss()));
        // The page's own language is as it was.
        $this->assertSame('en', $this->app->getLocale());
        Exceptions::assertNothingReported();
    }

    public function test_the_language_is_written_the_way_browsers_read_it(): void
    {
        $this->actingAs(AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'locale' => 'pt_BR', 'active' => true]), 'admin');
        $this->preview();

        $this->assertStringContainsString('lang="pt-BR"', $this->render($this->block('bad', '(')));
    }

    public function test_the_preview_of_a_sound_page_has_no_error_styles(): void
    {
        $this->preview();

        $html = $this->render($this->block('yes', 'TRUE'), $this->block('no', 'FALSE'));

        $this->assertStringContainsString('Text yes', $html);
        $this->assertStringNotContainsString('Text no', $html);
        $this->assertStringNotContainsString('b-condition-error', $html);
        $this->assertStringNotContainsString($this->errorCss(), $html);
    }

    public function test_a_broken_block_of_no_type_is_still_shown_to_the_editor(): void
    {
        $this->preview();

        $html = $this->render(['id' => 'bad', 'settings' => ['visible_if' => '(']]);

        $this->assertStringContainsString('<div class="b-block b-type-" data-block-id="bad"><div class="b-condition-error"', $html);
    }

    /**
     * @return array<string,array{bool}>
     */
    public static function places(): array
    {
        return ['the site' => [false], 'the preview' => [true]];
    }

    #[DataProvider('places')]
    public function test_any_other_failure_is_reported_and_its_text_is_shown_to_nobody(bool $preview): void
    {
        Exceptions::fake();
        Hook::filter(Sources::FIELDS, static fn (array $fields): array => [...$fields, 'rank' => ['value' => static fn (): never => throw new RuntimeException('password is hunter2')]]);

        if ($preview) {
            $this->preview();
        }

        $html = $this->draw(new Banner, $this->block('bad', 'rank = 1'), $this->block('next'));

        $this->assertStringContainsString('Text next', $html);
        $this->assertStringNotContainsString('hunter2', $html);
        $this->assertSame($preview, str_contains($html, 'b-condition-error'));
        $this->assertStringNotContainsString('<li>', $html);
        Exceptions::assertReported(static fn (RuntimeException $error): bool => $error->getPrevious()?->getMessage() === 'password is hunter2');
    }

    public function test_what_the_error_says_is_printed_as_text(): void
    {
        $this->preview();

        $html = $this->render($this->block('bad', '[<script>alert(1)</script>]'));

        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }
}
