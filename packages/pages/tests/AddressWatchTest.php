<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Pages\Models\Page;
use Atrium\Pages\PagesServiceProvider;
use Atrium\Seo\SeoServiceProvider;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Pages that move are watched only when there is a page to watch and a
 * redirect to leave behind.
 */
final class AddressWatchTest extends PublishingTestCase
{
    /**
     * @return array<string,array{0:array<int,string>,1:bool}>
     */
    public static function installed(): array
    {
        return [
            'pages and SEO' => [[PagesServiceProvider::MODULE, SeoServiceProvider::PACKAGE], true],
            'pages alone' => [[PagesServiceProvider::MODULE], false],
            'SEO alone' => [[SeoServiceProvider::PACKAGE], false],
        ];
    }

    /**
     * The modules are the test's: they must be set before the providers boot.
     */
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.modules', $this->providedData()[0]);
    }

    /**
     * @param  array<int,string>  $modules
     */
    #[DataProvider('installed')]
    public function test_a_page_that_moves_leaves_a_redirect_with_both_modules(array $modules, bool $watched): void
    {
        $this->assertSame($modules, config('atrium.modules'));
        $this->assertSame($watched, app('events')->hasListeners('eloquent.updating: '.Page::class));
        $this->redirect('/offer', '/elsewhere');

        // A new page takes its address back from a redirect.
        $page = $this->page('offer');
        $this->assertSame(['/offer' => ['/elsewhere', 301, ! $watched]], $this->redirects());

        $page->update(['code' => 'summer']);

        $this->assertSame(['/offer' => [$watched ? '/summer' : '/elsewhere', 301, true]], $this->redirects());
    }
}
