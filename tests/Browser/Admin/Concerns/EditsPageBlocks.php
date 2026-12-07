<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin\Concerns;

use Atrium\Pages\Models\Page;
use Facebook\WebDriver\WebDriverBy;
use Laravel\Dusk\Browser;

/**
 * What browser tests of the page editor share: stored pages of blocks, and
 * how the editor is read and driven.
 */
trait EditsPageBlocks
{
    /**
     * A page of the layout given: a list of sections, each a list of
     * columns, each a list of blocks. Ids of sections and columns are
     * s1, s2 and c1, c2, … in the order given.
     *
     * @param  list<list<list<array<string,mixed>>>>  $sections
     */
    private function pageOf(array $sections): Page
    {
        return Page::query()->create(['name' => 'Camp', 'code' => 'camp', 'layout' => $this->layoutOf($sections)]);
    }

    /**
     * @param  list<list<list<array<string,mixed>>>>  $sections
     * @return array<string,mixed>
     */
    private function layoutOf(array $sections): array
    {
        $column = 0;
        $tree = [];

        foreach ($sections as $number => $columns) {
            $made = [];

            foreach ($columns as $blocks) {
                $made[] = ['id' => 'c'.(++$column), 'settings' => ['span' => intdiv(12, count($columns))], 'blocks' => $blocks];
            }

            $tree[] = ['id' => 's'.($number + 1), 'settings' => [], 'columns' => $made];
        }

        return ['version' => 1, 'sections' => $tree];
    }

    /** @return array<string,mixed> */
    private function textBlock(string $id, string $text): array
    {
        return ['id' => $id, 'type' => 'text', 'settings' => ['html' => ['en' => "<p>{$text}</p>"]]];
    }

    /** @return array<string,mixed> */
    private function buttonBlock(string $id, string $label, ?string $url = '/contacts'): array
    {
        return ['id' => $id, 'type' => 'button', 'settings' => [
            'label' => ['en' => $label],
            ...($url === null ? [] : ['link' => ['type' => 'url', 'url' => $url]]),
        ]];
    }

    /** The editor of the page, in its structure view. */
    private function openEditor(Browser $browser, Page $page): Browser
    {
        $browser->visit("/admin/pages/{$page->id}/builder/layout")
            ->waitFor('@builder-view-outline')
            ->click('@builder-view-outline')
            ->waitFor('@builder-outline');

        return $this->drawn($browser);
    }

    /** The preview has drawn what is in the editor now. */
    private function drawn(Browser $browser): Browser
    {
        return $browser->waitFor('[dusk="builder-preview"][data-state="ready"]', 10);
    }

    private function editorIs(Browser $browser, string $status): Browser
    {
        return $browser->waitFor('[dusk="builder-status"][data-status="'.$status.'"]', 10);
    }

    /** What was last said to screen readers; the words are not on the screen. */
    private function said(Browser $browser, string $words): Browser
    {
        return $browser->waitUntil('document.querySelector(\'[dusk="builder-announcement"]\').textContent === '.json_encode($words), 5, "Not said: {$words}");
    }

    /** @return list<string> the ids of the blocks of a column, in their order */
    private function order(Browser $browser, int $section, int $column): array
    {
        return $browser->script('return [...document.querySelectorAll(\'[dusk="layout-list-'.$section.'-'.$column.'"] > [data-node-block]\')].map((block) => block.dataset.nodeBlock);')[0];
    }

    /**
     * Clicks a part of the page in the preview with the pointer. The frame may
     * be scaled down, which the driver's own click inside a frame leaves out.
     */
    private function clickInPreview(Browser $browser, string $selector, ?int $fromTop = null): void
    {
        $this->pointInPreview($browser, $selector, $fromTop);
        $browser->driver->action()->click()->perform();
    }

    /**
     * Puts the pointer on a part of the page in the preview: in its middle,
     * or this many pixels of the page below its top edge.
     */
    private function pointInPreview(Browser $browser, string $selector, ?int $fromTop = null): void
    {
        $this->toTop($browser);
        // The pictures of the page are loaded late, and one that arrives moves what is under it from where it was aimed at.
        $browser->waitUntil('[...document.querySelector(\'[dusk="builder-frame"]\').contentDocument.images].every((image) => image.complete)');

        [$right, $down] = $browser->script(
            'const frame = document.querySelector(\'[dusk="builder-frame"]\');'
            .'const outer = frame.getBoundingClientRect(), scale = outer.width / frame.offsetWidth;'
            .'const node = frame.contentDocument.querySelector('.json_encode($selector).').getBoundingClientRect();'
            .'const y = '.($fromTop === null ? 'node.y + node.height / 2' : 'node.y + '.$fromTop).';'
            // The pointer is placed from the middle of the part of the frame that is in the window.
            .'return [Math.round((node.x + node.width / 2) * scale - outer.width / 2),'
            .'Math.round(outer.top + y * scale - (Math.max(outer.top, 0) + Math.min(outer.bottom, innerHeight)) / 2)];'
        )[0];

        $browser->driver->action()
            ->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector('[dusk="builder-frame"]')), $right, $down)
            ->perform();
    }

    /** The editor's buttons are at its top, under the panel's sticky header once scrolled. */
    private function toTop(Browser $browser): void
    {
        $browser->script('window.scrollTo(0, 0);');
    }

    /**
     * Drags the first element onto the second, as a mouse does: press, move
     * a little so a drag starts, move there, release once it has made room:
     * above the second element for a negative offset, below for a positive.
     */
    private function drag(Browser $browser, string $from, string $to, int $down = 0): void
    {
        $find = fn (string $selector) => $browser->driver->findElement(WebDriverBy::cssSelector($selector));
        [$dragged, $target] = [$find($from), $find($to)];
        // In the middle of the window: near its edge the library scrolls the
        // page, and what was aimed at slides away from under the pointer.
        $browser->driver->executeScript('arguments[0].scrollIntoView({block: "center", behavior: "instant"});', [$target]);

        $browser->driver->action()
            ->moveToElement($dragged)
            ->clickAndHold()
            ->moveByOffset(6, 6)
            ->moveByOffset(6, 6)
            ->moveToElement($target, 0, $down)
            ->moveByOffset(1, 1)
            ->perform();

        // The drag library looks under the pointer on a timer of its own: a
        // button released before it did drops the element where it was.
        $browser->waitUsing(5, 50, fn (): bool => $browser->driver->executeScript(
            'const [dragged, target, down] = arguments;'
            // A block, or the box an empty column shows.
            .'const place = target.closest("[data-node-block]") ?? target;'
            .'if (place.contains(dragged)) return true;'
            .'if (!place.parentNode.contains(dragged)) return false;'
            .'const side = down > 0 ? Node.DOCUMENT_POSITION_FOLLOWING : Node.DOCUMENT_POSITION_PRECEDING;'
            .'return down === 0 || (place.compareDocumentPosition(dragged) & side) !== 0;',
            [$dragged, $target, $down],
        ), "Not dragged: {$from} onto {$to}");

        $browser->driver->action()->release()->perform();
    }
}
