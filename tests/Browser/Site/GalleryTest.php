<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * A visitor opens an album and looks through it in the viewer: by the
 * buttons, the keyboard and a swipe; a linked video's player is there only
 * on its own slide; closing gives the focus back.
 */
final class GalleryTest extends DuskTestCase
{
    use DatabaseMigrations;

    private const FOCUSED_FIRST = "return document.activeElement === document.querySelector('[dusk=\"gallery-tile-1\"]');";

    /** Everything on the screen: nothing to scroll sideways to, no button cut off. */
    private const IN_REACH = <<<'JS'
        return [...document.querySelectorAll('[dusk="gallery-viewer"] button')].every((button) => {
            const box = button.getBoundingClientRect();

            return box.width >= 44 && box.height >= 38 && box.left >= 0 && box.top >= 0
                && box.right <= window.innerWidth && box.bottom <= window.innerHeight;
        }) && document.documentElement.scrollWidth <= window.innerWidth;
    JS;

    /** @var list<string> */
    private array $paths = [];

    protected function tearDown(): void
    {
        Storage::disk('public')->delete($this->paths);
        Storage::disk('public')->deleteDirectory('gallery/copies');

        parent::tearDown();
    }

    public function test_a_visitor_looks_through_an_album(): void
    {
        $album = Album::query()->create(['name' => ['en' => 'Lakes'], 'code' => ['en' => 'lakes']]);
        $this->photo($album, 'Morning lake', 1, [90, 150, 210]);
        $this->photo($album, 'Evening lake', 2, [210, 120, 80]);
        Item::query()->create(['album_id' => $album->id, 'sort' => 3, 'video_url' => 'https://vk.com/video-22822305_456239018', 'caption' => ['en' => 'Boat trip']]);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/gallery')
                ->assertSeeIn('@gallery-album-1', 'Lakes')
                ->assertSeeIn('@gallery-album-1', 'Photos and videos: 3')
                ->click('@gallery-album-1')
                ->waitForLocation('/gallery/lakes')
                ->assertSeeIn('h1', 'Lakes')
                ->assertSeeIn('@gallery-tile-3', 'Video')
                ->assertMissing('iframe')
                ->click('@gallery-tile-1')
                ->waitFor('[dusk="gallery-viewer"][open]')
                ->assertSeeIn('@gallery-counter', '1 / 3')
                ->assertSeeIn('@gallery-caption', 'Morning lake')
                ->assertPresent('@gallery-stage img[alt="Morning lake"]')
                ->assertFocused('@gallery-close')
                ->screenshot('gallery/viewer')
                ->click('@gallery-next')
                ->waitForTextIn('@gallery-counter', '2 / 3')
                ->assertSeeIn('@gallery-caption', 'Evening lake')
                ->assertMissing('iframe');

            // A swipe to the left on a touch screen: the next one, the video.
            $this->swipe($browser, 600, 300);
            $browser->waitForTextIn('@gallery-counter', '3 / 3')
                ->waitFor('@gallery-stage iframe');
            $this->assertStringStartsWith('https://vkvideo.ru/video_ext.php?oid=-22822305&id=456239018', $browser->attribute('@gallery-stage iframe', 'src'));

            // To the right: back, and the player is gone.
            $this->swipe($browser, 300, 600);
            $browser->waitForTextIn('@gallery-counter', '2 / 3')
                ->assertMissing('iframe')
                ->keys('@gallery-viewer', '{arrow_right}')
                ->waitForTextIn('@gallery-counter', '3 / 3')
                // Past the last one comes the first.
                ->keys('@gallery-viewer', '{arrow_right}')
                ->waitForTextIn('@gallery-counter', '1 / 3')
                ->keys('@gallery-viewer', '{arrow_left}')
                ->waitForTextIn('@gallery-counter', '3 / 3')
                ->keys('@gallery-viewer', '{home}')
                ->waitForTextIn('@gallery-counter', '1 / 3')
                ->keys('@gallery-viewer', '{end}')
                ->waitForTextIn('@gallery-counter', '3 / 3')
                ->click('@gallery-previous')
                ->waitForTextIn('@gallery-counter', '2 / 3')
                ->keys('@gallery-viewer', '{escape}')
                ->waitUntilMissing('[dusk="gallery-viewer"][open]')
                ->assertMissing('iframe');

            $this->assertTrue($browser->script(self::FOCUSED_FIRST)[0]);
            $this->assertFalse($browser->script("return document.documentElement.classList.contains('atrium-viewer-open');")[0]);

            // On a phone the picture gets the width, and the buttons stay in reach.
            $this->phone($browser, true);

            try {
                $browser->refresh()
                    ->waitFor('@gallery-tile-1')
                    ->click('@gallery-tile-1')
                    ->waitFor('[dusk="gallery-viewer"][open]')
                    ->screenshot('gallery/viewer-phone');
                $this->assertSame(375, $browser->script('return window.innerWidth;')[0]);
                $this->assertTrue($browser->script(self::IN_REACH)[0]);

                $browser->click('@gallery-next')
                    ->waitForTextIn('@gallery-counter', '2 / 3')
                    ->click('@gallery-close')
                    ->waitUntilMissing('[dusk="gallery-viewer"][open]');
            } finally {
                $this->phone($browser, false);
            }
        });
    }

    /** Emulates a phone 375 pixels wide, or puts the window back. */
    private function phone(Browser $browser, bool $on): void
    {
        $browser->driver->executeCustomCommand('/session/:sessionId/goog/cdp/execute', 'POST', $on
            ? ['cmd' => 'Emulation.setDeviceMetricsOverride', 'params' => ['width' => 375, 'height' => 812, 'deviceScaleFactor' => 2, 'mobile' => true]]
            : ['cmd' => 'Emulation.clearDeviceMetricsOverride', 'params' => (object) []]);
    }

    private function swipe(Browser $browser, int $from, int $to): void
    {
        $browser->script(<<<JS
            const stage = document.querySelector('[dusk="gallery-stage"]');
            const touch = (x) => ({ pointerType: 'touch', clientX: x, clientY: 300, bubbles: true });
            stage.dispatchEvent(new PointerEvent('pointerdown', touch({$from})));
            stage.dispatchEvent(new PointerEvent('pointerup', touch({$to})));
        JS);
    }

    /**
     * @param  array{int,int,int}  $colour
     */
    private function photo(Album $album, string $caption, int $sort, array $colour): void
    {
        $image = imagecreatetruecolor(1200, 800);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, ...$colour));
        ob_start();
        imagejpeg($image);

        $path = 'gallery/dusk/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, (string) ob_get_clean());
        $this->paths[] = $path;

        Item::query()->create(['album_id' => $album->id, 'sort' => $sort, 'image' => "/storage/{$path}", 'caption' => ['en' => $caption]]);
    }
}
