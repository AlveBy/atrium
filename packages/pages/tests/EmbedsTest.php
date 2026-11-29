<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\Embeds\Embeds;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Templates\Templates as RecordTemplates;
use Atrium\Pages\Models\Page;
use Atrium\Pages\PageView;
use Atrium\Pages\Tests\Fixtures\NoteEmbed;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\View\ViewException;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The forms and blocks an editor put into the text of a page are drawn in
 * their places, in whatever template draws the page.
 */
final class EmbedsTest extends TestCase
{
    private NoteEmbed $notes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notes = new NoteEmbed;
        Hook::register(Embeds::REGISTRY, 'note', $this->notes);
    }

    private function note(string $id, string $type = 'note'): string
    {
        return '<div data-atrium-embed="'.$type.'" data-id="'.$id.'"></div>';
    }

    private function aPage(string $content, array $attributes = []): Page
    {
        return Page::query()->create(['name' => 'About us', 'code' => 'about', 'content' => $content, ...$attributes]);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function templates(): array
    {
        return [
            'the default one' => ['default'],
            'with the pages below' => ['children'],
            'landing' => ['landing'],
            'full width, of the theme' => ['full-width'],
        ];
    }

    #[DataProvider('templates')]
    public function test_the_text_of_a_page_shows_its_embed_in_the_place_of_the_placeholder(string $template): void
    {
        $this->aPage('<p>Before</p>'.$this->note('7').'<p>After</p>', ['template' => $template]);

        $this->get('/about')
            ->assertOk()
            ->assertSeeInOrder(['<p>Before</p>', '<aside>NOTE 7</aside>', '<p>After</p>'], false)
            ->assertDontSee('data-atrium-embed', false);

        $this->assertSame(['7'], $this->notes->drawn);
    }

    public function test_a_template_of_the_site_gets_the_text_with_its_embeds_drawn(): void
    {
        $views = sys_get_temp_dir().'/atrium-pages-embeds-'.uniqid();
        mkdir($views.'/templates/pages', 0777, true);
        file_put_contents($views.'/templates/pages/press.blade.php', "{{-- Template: Press --}}\n<main class=\"press\">{!! \$content !!}</main>");
        view()->addLocation($views);
        app(RecordTemplates::class)->forget();

        $this->aPage($this->note('7'), ['template' => 'press']);

        try {
            $this->get('/about')->assertOk()->assertSee('<aside>NOTE 7</aside>', false)->assertDontSee('data-atrium-embed', false);
        } finally {
            unlink($views.'/templates/pages/press.blade.php');
            rmdir($views.'/templates/pages');
            rmdir($views.'/templates');
            rmdir($views);
            view()->getFinder()->flush();
            app(RecordTemplates::class)->forget();
        }
    }

    public function test_the_text_of_the_language_of_the_address_gives_the_embeds(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'sort' => 200]);
        $this->app->make(ContentLanguages::class)->forgetActive();
        $this->aPage($this->note('1'))->setTranslation('name', 'de', 'Über uns')->setTranslation('content', 'de', $this->note('2'))->save();

        $this->get('/de/about')->assertOk()->assertSee('<aside>NOTE 2</aside>', false)->assertDontSee('NOTE 1');

        $this->assertSame(['2'], $this->notes->drawn);
    }

    public function test_a_placeholder_that_points_at_nothing_leaves_nothing(): void
    {
        $this->aPage('<p>Before</p>'.$this->note('1', 'gone').'<p>After</p>');

        $this->get('/about')
            ->assertOk()
            ->assertSee('<div class="content"><p>Before</p><p>After</p></div>', false);

        $this->assertSame([], $this->notes->drawn);
    }

    public function test_what_an_embed_prints_once_is_printed_once_for_all_in_the_text(): void
    {
        $this->aPage($this->note('1').$this->note('2'));

        $response = $this->get('/about')->assertOk()->assertSeeInOrder(['NOTE 1', 'NOTE 2']);

        $this->assertSame(1, substr_count((string) $response->getContent(), '<style>.note {}</style>'));
    }

    public function test_an_embed_that_fails_is_left_out_and_the_rest_of_the_page_is_drawn(): void
    {
        Exceptions::fake();

        $this->aPage('<p>Before</p>'.$this->note('1').$this->note('broken').$this->note('2').'<p>After</p>');

        $response = $this->get('/about')
            ->assertOk()
            ->assertSee('<h1>About us</h1>', false)
            ->assertSee('<title>About us | Demo site</title>', false)
            ->assertSeeInOrder(['<p>Before</p>', 'NOTE 1', 'NOTE 2', '<p>After</p>', '</html>'], false)
            ->assertDontSee('NOTE broken');

        $this->assertSame(1, substr_count((string) $response->getContent(), '<style>.note {}</style>'));
        Exceptions::assertReported(fn (ViewException $error): bool => str_contains($error->getMessage(), 'broken note'));
    }

    /**
     * @return array<string,array{string}>
     */
    public static function texts(): array
    {
        return [
            'embeds that work' => ['1'],
            'an embed that fails' => ['broken'],
        ];
    }

    #[DataProvider('texts')]
    public function test_drawing_the_text_leaves_no_render_open(string $id): void
    {
        Exceptions::fake();

        $page = $this->aPage($this->note($id));

        app(PageView::class)->make($page, 'en');

        $this->assertTrue(view()->doneRendering());
        // What the text marked @once is forgotten: the next view prints it.
        $this->assertStringContainsString('<style>', Blade::render('@embeds($html)', ['html' => $this->note('2')]));
    }

    public function test_a_page_of_blocks_draws_the_embeds_of_its_blocks_once_and_none_of_its_old_text(): void
    {
        $this->aPage($this->note('9'), ['layout' => ['version' => 1, 'sections' => [[
            'id' => 's1',
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'columns' => [[
                'id' => 'c1',
                'settings' => ['span' => 12],
                'blocks' => [['id' => 'b1', 'type' => 'text', 'settings' => ['html' => ['en' => '<p>Built</p>'.$this->note('3')]]]],
            ]],
        ]]]]);

        $this->get('/about')
            ->assertOk()
            ->assertSeeInOrder(['<p>Built</p>', '<aside>NOTE 3</aside>'], false)
            ->assertDontSee('NOTE 9')
            ->assertDontSee('data-atrium-embed', false);

        $this->assertSame(['3'], $this->notes->drawn);
    }

    public function test_the_editors_preview_draws_the_embeds_of_the_text(): void
    {
        $page = $this->aPage('<p>Text</p>'.$this->note('5'), ['active' => false]);

        $this->actingAs($this->admin(), 'admin')
            ->postJson("/admin/pages/{$page->id}/builder/layout/preview", ['tree' => null, 'language' => 'en'])
            ->assertOk()
            ->assertSeeInOrder(['<p>Text</p>', '<aside>NOTE 5</aside>'], false)
            ->assertDontSee('data-atrium-embed', false);
    }
}
