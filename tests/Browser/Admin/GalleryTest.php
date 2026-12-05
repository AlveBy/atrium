<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Models\Language;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverBy;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * An editor fills an album in a real browser — photos several at a time, a
 * video file, a video link — puts it in order, captions it in two languages,
 * and then shows it in a block of a page.
 */
final class GalleryTest extends AdminTestCase
{
    use EditsPageBlocks;

    /** A video the service gives no preview of without a key: nothing is fetched. */
    private const LINK = 'https://vk.com/video-22822305_456239018';

    /** @var list<string> files made for the test, and where uploads put them */
    private array $files = [];

    protected function tearDown(): void
    {
        foreach ($this->files as $file) {
            @unlink($file);
        }

        foreach (Item::query()->get() as $item) {
            foreach (array_filter([$item->image, $item->video_file]) as $address) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $address));
            }
        }

        Storage::disk('public')->deleteDirectory('gallery/copies');

        parent::tearDown();
    }

    public function test_the_editor_fills_an_album_orders_it_and_captions_it(): void
    {
        $admin = $this->admin();
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        $first = $this->photo('first-hill.jpg', [70, 130, 90]);
        $second = $this->photo('second-hill.jpg', [200, 150, 90]);
        $film = $this->file('film.mp4', "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom");

        $this->browse(function (Browser $browser) use ($admin, $first, $second, $film): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin/gallery_albums/create')
                ->waitFor('#name')
                ->type('#name', 'Summer trip')
                ->waitUsing(5, 100, fn (): bool => $browser->value('[data-field="code"] input') === 'summer-trip')
                ->click('[data-tab="items"]')
                ->waitFor('@album-empty');

            // Two photos picked at once, as from the file dialog.
            $browser->driver->findElement(WebDriverBy::cssSelector('[dusk="album-photo-input"]'))->sendKeys($first."\n".$second);
            $browser->waitFor('@album-item-1', 15)
                ->waitUntilMissing('@album-progress', 15)
                ->attach('@album-video-input', $film)
                ->waitFor('@album-item-2', 15)
                ->type('@album-link', self::LINK)
                ->click('@album-add-link')
                ->waitFor('@album-item-3')
                ->assertInputValue('@album-link', '')
                ->assertSeeIn('@album-count', 'Added: 4 of 1000')
                ->assertMissing('@album-errors');

            // The link is dragged to the front.
            $browser->script(<<<'JS'
                const at = { bubbles: true, cancelable: true, dataTransfer: new DataTransfer() };
                const source = document.querySelector('[dusk="album-drag-3"]');
                const target = document.querySelector('[dusk="album-item-0"]');
                source.dispatchEvent(new DragEvent('dragstart', at));
                target.dispatchEvent(new DragEvent('dragover', at));
                target.dispatchEvent(new DragEvent('drop', at));
                source.dispatchEvent(new DragEvent('dragend', at));
            JS);

            $browser->waitForTextIn('@album-item-0', 'Video link');
            $moved = (string) $browser->attribute('[dusk="album-item-2"] img', 'src');

            // The second photo goes before the first with its button.
            $browser->click('@album-up-2')
                ->waitUsing(5, 100, fn (): bool => $browser->attribute('[dusk="album-item-1"] img', 'src') === $moved)
                ->assertAttribute('@album-up-0', 'disabled', 'true')
                ->assertAttribute('@album-down-3', 'disabled', 'true')
                ->type('@album-caption-1', 'Green hills')
                ->click('[data-content-locale="de"]')
                ->waitUsing(5, 100, fn (): bool => $browser->value('@album-caption-1') === '')
                ->type('@album-caption-1', 'Grüne Hügel')
                ->click('[data-content-locale="en"]')
                ->waitUsing(5, 100, fn (): bool => $browser->value('@album-caption-1') === 'Green hills')
                // The video file is taken out again.
                ->click('@album-remove-3')
                ->waitUntilMissing('@album-item-3')
                ->assertSeeIn('@album-count', 'Added: 3 of 1000')
                ->screenshot('gallery/editor')
                ->press('[data-action="save"]')
                ->waitFor('[data-flash="success"]')
                ->click('[data-action="cancel"]')
                ->waitForLocation('/admin/gallery_albums')
                ->waitForText('Summer trip');

            $album = Album::query()->sole();
            [$link, $hill, $other] = $album->items()->get()->all();
            $this->assertSame(self::LINK, $link->video_url);
            $this->assertSame(['en' => 'Green hills', 'de' => 'Grüne Hügel'], $hill->getTranslations('caption'));
            $this->assertNull($other->video_url);
            // The second photo, brown, now comes before the first, green.
            $this->assertGreaterThan($this->red((string) $other->image), $this->red((string) $hill->image));

            $browser->visit("/admin/gallery_albums/{$album->id}/edit")
                ->waitFor('[data-tab="items"]')
                ->click('[data-tab="items"]')
                ->waitFor('@album-item-2')
                ->assertInputValue('@album-caption-1', 'Green hills')
                // A strange address is refused on saving, and said why.
                ->type('@album-link', 'https://example.com/film')
                ->click('@album-add-link')
                ->waitFor('@album-item-3')
                ->press('[data-action="save"]')
                ->waitForText('Item 4: a link to a YouTube, VK Video or Rutube video is expected.')
                ->assertPathIs("/admin/gallery_albums/{$album->id}/edit");

            $this->assertSame(3, $album->items()->count());
        });
    }

    public function test_the_editor_shows_an_album_in_a_block_of_a_page(): void
    {
        $admin = $this->admin();
        $album = Album::query()->create(['name' => ['en' => 'Summer trip'], 'code' => ['en' => 'summer-trip']]);
        $path = 'gallery/dusk/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, (string) file_get_contents($this->photo('hill.jpg', [70, 130, 90])));
        Item::query()->create(['album_id' => $album->id, 'image' => "/storage/{$path}", 'caption' => ['en' => 'Green hills']]);
        $page = Page::query()->create(['name' => 'Camp', 'code' => 'camp']);

        $this->browse(function (Browser $browser) use ($admin, $album, $page): void {
            $browser->loginAs($admin, 'admin');
            $this->openEditor($browser, $page)
                ->click('@layout-add-section')
                ->waitFor('@layout-column-0-0')
                ->click('@layout-select-column-0-0')
                ->click('@builder-add-gallery')
                ->waitFor('@layout-setting-album [data-relation-input]')
                ->type('@layout-setting-album [data-relation-input]', 'Summer')
                ->waitFor('@layout-setting-album [data-option-value="'.$album->id.'"]')
                ->click('@layout-setting-album [data-option-value="'.$album->id.'"]')
                ->waitFor('@layout-setting-album [data-chip-value="'.$album->id.'"]')
                // The preview has the album itself.
                ->waitUntil('!!document.querySelector(\'[dusk="builder-frame"]\').contentDocument?.querySelector(\'[data-atrium-gallery] img[alt="Green hills"]\')', 10)
                ->tap($this->toTop(...))->click('@builder-publish');
            $this->editorIs($browser, 'published');

            $this->assertSame($album->id, (int) $page->fresh()->layout['sections'][0]['columns'][0]['blocks'][0]['settings']['album']);

            $browser->visit('/camp')
                ->click('@gallery-tile-1')
                ->waitFor('[dusk="gallery-viewer"][open]')
                ->assertSeeIn('@gallery-caption', 'Green hills')
                ->screenshot('gallery/block')
                ->click('@gallery-close')
                ->waitUntilMissing('[dusk="gallery-viewer"][open]');
        });
    }

    private function file(string $name, string $content): string
    {
        $path = sys_get_temp_dir().'/'.uniqid('atrium-').'-'.$name;
        file_put_contents($path, $content);

        return $this->files[] = $path;
    }

    /**
     * @param  array{int,int,int}  $colour
     */
    private function photo(string $name, array $colour): string
    {
        $image = imagecreatetruecolor(900, 600);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, ...$colour));
        ob_start();
        imagejpeg($image);

        return $this->file($name, (string) ob_get_clean());
    }

    /** How much red an uploaded picture of one colour has. */
    private function red(string $address): int
    {
        $image = imagecreatefromstring((string) Storage::disk('public')->get(str_replace('/storage/', '', $address)));

        return (imagecolorat($image, 10, 10) >> 16) & 0xFF;
    }
}
