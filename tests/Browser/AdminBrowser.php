<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser;

use Facebook\WebDriver\WebDriverElement;
use Laravel\Dusk\Browser;

/**
 * A browser that clicks the way a person does on a record form: the save bar
 * stays at the foot of the window, so a button that sits under it is scrolled
 * up first. WebDriver itself scrolls only an element out of the window, and
 * one under the bar would get its click stolen.
 *
 * Nothing else moves: an element in sight and clear of the bar is clicked
 * where it is, so an open menu that closes on scroll stays open.
 */
class AdminBrowser extends Browser
{
    private const CLEAR_OF_THE_BAR = <<<'JS'
        const element = arguments[0];
        const box = element.getBoundingClientRect();
        const x = box.left + box.width / 2;
        const y = box.top + box.height / 2;
        const outside = y < 0 || y > window.innerHeight || x < 0 || x > window.innerWidth;
        const hit = outside ? null : document.elementFromPoint(x, y);

        if (outside || (hit && !element.contains(hit) && hit.closest('[data-save-bar]') && !element.closest('[data-save-bar]'))) {
            element.scrollIntoView({ block: 'center', inline: 'nearest' });
        }
        JS;

    public function click($selector = null)
    {
        if ($selector !== null) {
            foreach ($this->resolver->all($selector) as $element) {
                $this->clearOfTheBar($element);
            }
        }

        return parent::click($selector);
    }

    public function press($button)
    {
        $this->clearOfTheBar($this->resolver->resolveForButtonPress($button));

        return parent::press($button);
    }

    public function check($field, $value = null)
    {
        $this->clearOfTheBar($this->resolver->resolveForChecking($field, $value));

        return parent::check($field, $value);
    }

    public function uncheck($field, $value = null)
    {
        $this->clearOfTheBar($this->resolver->resolveForChecking($field, $value));

        return parent::uncheck($field, $value);
    }

    private function clearOfTheBar(WebDriverElement $element): void
    {
        $this->driver->executeScript(self::CLEAR_OF_THE_BAR, [$element]);
    }
}
