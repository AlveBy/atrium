<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Feature;

use Atrium\Admin\Support\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The demo module in the sidebar of the panel. Its word comes from
 * lang/{locale}/articles.php, and in English and French that word is also the
 * name of the file, but for the capital.
 */
final class AdminMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string,array{string,string}>
     */
    public static function languages(): array
    {
        return [
            'English' => ['en', 'Articles'],
            'Russian' => ['ru', 'Статьи'],
            'Ukrainian' => ['uk', 'Статті'],
            'Belarusian' => ['be', 'Артыкулы'],
            'Kazakh' => ['kk', 'Мақалалар'],
            'Uzbek' => ['uz', 'Maqolalar'],
            'German' => ['de', 'Artikel'],
            'French' => ['fr', 'Articles'],
            'Spanish' => ['es', 'Artículos'],
            'Portuguese' => ['pt_BR', 'Artigos'],
            'Italian' => ['it', 'Articoli'],
            'Polish' => ['pl', 'Artykuły'],
            'Turkish' => ['tr', 'Makaleler'],
            'Chinese' => ['zh_CN', '文章'],
            'Japanese' => ['ja', '記事'],
        ];
    }

    public function test_every_language_of_the_panel_is_checked(): void
    {
        $this->assertEqualsCanonicalizing(
            array_keys((array) config('atrium.locales')),
            array_column(self::languages(), 0),
        );
    }

    #[DataProvider('languages')]
    public function test_the_menu_names_the_articles(string $locale, string $label): void
    {
        app()->setLocale($locale);

        $this->assertSame($label, $this->articles());
    }

    #[DataProvider('languages')]
    public function test_the_name_stays_on_a_disk_that_ignores_case(string $locale, string $label): void
    {
        app()->setLocale($locale);
        // What macOS answers when the word itself is translated again: the file.
        Lang::addLines(["{$label}.module" => $label], $locale);

        $this->assertSame($label, $this->articles());
    }

    private function articles(): mixed
    {
        return collect(app(Menu::class)->items())->firstWhere('route', 'admin.articles.index')['label'] ?? null;
    }
}
