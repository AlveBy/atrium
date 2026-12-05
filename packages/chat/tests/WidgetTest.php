<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Chat\Http\Widget;
use Illuminate\Support\Facades\Route;

/**
 * The widget is put before </body> of the site's pages, and nowhere else.
 */
final class WidgetTest extends TestCase
{
    private const PAGE = '<html><body><p>Hello</p></body></html>';

    protected function defineRoutes($router): void
    {
        Route::middleware('web')->group(function (): void {
            Route::get('/page', static fn () => response(self::PAGE));
            Route::get('/two-bodies', static fn () => response('<body>a</body><body>b</body>'));
            Route::get('/no-body', static fn () => response('<p>Hello</p>'));
            Route::get('/json', static fn () => response()->json(['a' => '</body>']));
            Route::get('/missing', static fn () => response(self::PAGE, 404));
            Route::get('/moved', static fn () => response(self::PAGE, 302, ['Location' => '/page']));
            Route::get('/choices', static fn () => response(self::PAGE, 300));
            Route::get('/created', static fn () => response(self::PAGE, 299));
            Route::get('/download', static fn () => response(self::PAGE, 200, ['Content-Disposition' => 'attachment; filename=a.html']));
            Route::get('/admin', static fn () => response(self::PAGE));
            Route::get('/admin/anything', static fn () => response(self::PAGE));
            Route::get('/administration', static fn () => response(self::PAGE));
        });
    }

    public function test_a_page_of_a_site_with_the_chat_gets_the_widget(): void
    {
        $this->enable();

        $content = (string) $this->get('/page')->getContent();

        $this->assertStringContainsString('<p>Hello</p><div id="atrium-chat" data-config="', $content);
        $this->assertStringContainsString('<script src="http://localhost/atrium/chat/widget.js?v='.Widget::version().'" defer></script>'."\n</body></html>", $content);
    }

    public function test_the_widget_carries_the_owners_texts_or_its_own(): void
    {
        $this->enable();
        $config = $this->config('/page');

        $this->assertSame('http://localhost/atrium/chat', $config['endpoint']);
        $this->assertSame('en', $config['locale']);
        $this->assertSame('right', $config['corner']);
        $this->assertSame('offline', $config['ask']);
        $this->assertSame('Chat', $config['button']);
        $this->assertSame('Hello! How can we help you?', $config['greeting']);
        $this->assertSame('We are offline. Leave your e-mail or phone and we will write back.', $config['offline']);
        $this->assertSame('', $config['privacy']);
        $this->assertSame(4000, $config['max']);
        $this->assertSame('Send', $config['t']['send']);

        $this->enable(['button' => ' Ask us ', 'corner' => 'left', 'ask_contact' => 'always', 'greeting' => 'Hi <b>there</b>', 'offline_text' => 'Back at 9', 'privacy' => 'See /privacy']);
        $config = $this->config('/page');

        $this->assertSame('left', $config['corner']);
        $this->assertSame('always', $config['ask']);
        $this->assertSame('Ask us', $config['button']);
        $this->assertSame('Hi <b>there</b>', $config['greeting']);
        $this->assertSame('Back at 9', $config['offline']);
        $this->assertSame('See /privacy', $config['privacy']);

        $this->enable(['ask_contact' => 'never']);
        $this->assertSame('never', $this->config('/page')['ask']);
    }

    public function test_the_texts_cannot_break_out_of_the_attribute(): void
    {
        $this->enable(['greeting' => '"><script>alert(1)</script>']);

        $content = (string) $this->get('/page')->getContent();

        $this->assertStringNotContainsString('<script>alert(1)', $content);
        $this->assertSame('"><script>alert(1)</script>', $this->config('/page')['greeting']);
    }

    public function test_it_goes_before_the_last_body(): void
    {
        $this->enable();

        $content = (string) $this->get('/two-bodies')->getContent();

        $this->assertStringStartsWith('<body>a</body><body>b<div id="atrium-chat"', $content);
    }

    public function test_nothing_is_put_where_it_does_not_belong(): void
    {
        $this->enable();

        $this->assertSame('<p>Hello</p>', $this->get('/no-body')->getContent());
        $this->assertSame('{"a":"<\/body>"}', $this->get('/json')->getContent());
        $this->assertSame(self::PAGE, $this->get('/missing')->getContent());
        $this->assertSame(self::PAGE, $this->get('/moved')->getContent());
        $this->assertSame(self::PAGE, $this->get('/choices')->getContent());
        $this->assertStringContainsString('atrium-chat', (string) $this->get('/created')->getContent());
        $this->assertSame(self::PAGE, $this->get('/download')->getContent());
        $this->assertSame(self::PAGE, $this->get('/admin')->getContent());
        $this->assertSame(self::PAGE, $this->get('/admin/anything')->getContent());
        $this->assertSame(self::PAGE, $this->get('/page', ['X-Inertia' => 'true'])->getContent());
        $this->assertStringContainsString('atrium-chat', (string) $this->get('/administration')->getContent());
    }

    public function test_a_site_without_the_chat_gets_nothing(): void
    {
        $this->assertSame(self::PAGE, $this->get('/page')->getContent());

        $this->enable(['enabled' => false]);
        $this->assertSame(self::PAGE, $this->get('/page')->getContent());
    }

    public function test_another_admin_prefix_is_kept_out_too(): void
    {
        config(['atrium.prefix' => '/administration/']);
        $this->enable();

        $this->assertSame(self::PAGE, $this->get('/administration')->getContent());
        $this->assertStringContainsString('atrium-chat', (string) $this->get('/admin')->getContent());
    }

    public function test_the_script_is_served_for_a_year(): void
    {
        $response = $this->get('/atrium/chat/widget.js?v='.Widget::version());

        $response->assertOk()->assertHeader('Content-Type', 'application/javascript; charset=utf-8');
        $this->assertStringContainsString('immutable', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=31536000', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', (string) $response->headers->get('Cache-Control'));
        $this->assertSame(file_get_contents(Widget::SCRIPT), $response->getContent());
        $this->assertSame([], $response->headers->getCookies());
    }

    public function test_the_version_follows_the_script(): void
    {
        $this->assertSame(substr((string) hash_file('sha256', Widget::SCRIPT), 0, 12), Widget::version());
        $this->assertMatchesRegularExpression('/^[a-f0-9]{12}$/', Widget::version());
    }

    /**
     * @return array<string,mixed>
     */
    private function config(string $url): array
    {
        preg_match('/data-config="([^"]*)"/', (string) $this->get($url)->getContent(), $match);

        return (array) json_decode(html_entity_decode($match[1] ?? '', ENT_QUOTES), true);
    }
}
