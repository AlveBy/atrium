<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\AdminTestCase;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;

/**
 * A form in a narrow place: its fields stand one under another, whatever the
 * window is, and no field goes over its neighbour or out of the form, whatever
 * the control's own width, the longest option or the longest word of a label.
 */
final class FormLayoutTest extends AdminTestCase
{
    use EditsPageBlocks;

    private const LONG = 'Datenschutzgrundverordnungseinverständniserklärung';

    public function test_a_form_in_a_column_of_a_page_keeps_every_field_in_its_own_place(): void
    {
        $form = $this->everyField();
        $this->pageOf([[[['id' => 'b1', 'type' => 'form', 'settings' => ['form' => $form->id]]], [$this->textBlock('b2', 'Call us')], [$this->textBlock('b3', 'Or write')]]]);

        $this->browse(function (Browser $browser): void {
            // A third of the row, as the page is.
            $browser->resize(1440, 900)->visit('/camp')->waitFor('form.atrium-form');
            $this->assertLessThan(400, $this->widthOf($browser));
            $this->assertSame([], $this->crowding($browser, 16), 'in a third of the row');

            $this->narrow($browser, 240);
            $this->assertSame([], $this->crowding($browser, 16), 'in a column of 240 pixels');

            // Without the column of its own a field is as wide as its control, which the check has to notice.
            $browser->script('document.querySelectorAll(\'.atrium-form__field\').forEach((node) => { node.style.gridTemplateColumns = \'none\'; });');
            $this->assertNotSame([], $this->crowding($browser, 16));

            $browser->resize(375, 812)->visit('/camp')->waitFor('form.atrium-form');
            $this->assertSame([], $this->crowding($browser, 16), 'on a phone');
        });
    }

    public function test_a_skin_s_form_keeps_every_field_in_its_own_place(): void
    {
        $this->everyField();

        $this->withEnv(['ATRIUM_THEME_SKIN' => 'atrium'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->resize(1440, 900)->visit('/forms/callback')->waitFor('form.atrium-form');
                // As the skin's home page puts a form: fields in a row that wraps.
                $browser->script('document.querySelector(\'form.atrium-form\').classList.add(\'sk-form\');');

                foreach ([240, 355] as $width) {
                    $this->narrow($browser, $width);
                    $this->assertSame([], $this->crowding($browser, 12), "in a column of {$width} pixels");
                }
            });
        });
    }

    public function test_the_fields_stand_one_under_another_where_the_form_s_own_place_is_narrow(): void
    {
        $this->everyField();

        $this->browse(function (Browser $browser): void {
            $browser->resize(1440, 900)->visit('/forms/callback')->waitFor('form.atrium-form');
            $boxes = $this->boxes($browser);

            // A third of a page, and the last width under the limit of 30rem.
            foreach ([363, 480] as $width) {
                $this->narrow($browser, $width);
                $this->assertSame([], $this->besideOthers($browser), "in a place of {$width} pixels");
                $this->assertSame($boxes, $this->boxes($browser), "in a place of {$width} pixels");
            }

            foreach ([481, 556] as $width) {
                $this->narrow($browser, $width);
                $this->assertContains('first', $this->besideOthers($browser), "in a place of {$width} pixels");
            }

            // The window says nothing: a narrow one with room for the form keeps the rows.
            $browser->resize(600, 900)->visit('/forms/callback')->waitFor('form.atrium-form');
            $this->assertGreaterThan(480, $this->widthOf($browser));
            $this->assertContains('first', $this->besideOthers($browser), 'in a window of 600 pixels');

            $browser->resize(375, 812)->visit('/forms/callback')->waitFor('form.atrium-form');
            $this->assertSame([], $this->besideOthers($browser), 'on a phone');
        });
    }

    public function test_a_form_where_the_parent_is_as_wide_as_what_is_in_it_keeps_its_width(): void
    {
        $this->everyField();

        $this->browse(function (Browser $browser): void {
            $browser->resize(1440, 900)->visit('/forms/callback')->waitFor('form.atrium-form');
            $browser->script('const form = document.querySelector(\'form.atrium-form\'); const holder = document.createElement(\'div\'); form.replaceWith(holder); holder.append(form);');

            foreach (['float: left', 'display: inline-block', 'display: flex', 'display: flex; flex-direction: column; align-items: center', 'position: absolute'] as $parent) {
                $browser->script('document.querySelector(\'form.atrium-form\').parentElement.style.cssText = '.json_encode($parent).';');
                $this->assertSame(640, $this->widthOf($browser), $parent);
                $this->assertContains('first', $this->besideOthers($browser), $parent);
            }
        });
    }

    public function test_a_skin_s_form_stacks_in_a_narrow_place_and_its_boxes_keep_their_size(): void
    {
        $this->everyField();

        $this->withEnv(['ATRIUM_THEME_SKIN' => 'atrium'], function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->resize(1440, 900)->visit('/forms/callback')->waitFor('form.atrium-form');
                $browser->script('document.querySelector(\'form.atrium-form\').classList.add(\'sk-form\');');
                $button = fn (): int => (int) round((float) $browser->script('return document.querySelector(\'form.atrium-form button[type=submit]\').getBoundingClientRect().width;')[0]);

                foreach ([240, 355, 480] as $width) {
                    $this->narrow($browser, $width);
                    $this->assertSame([], $this->besideOthers($browser), "in a place of {$width} pixels");
                    $this->assertSame($width, $button(), "in a place of {$width} pixels");
                    $this->assertSame(['20x20'], $this->boxes($browser), "in a place of {$width} pixels");
                }

                $this->narrow($browser, 481);
                $this->assertContains('first', $this->besideOthers($browser));
                $this->assertLessThan(481, $button());
            });
        });
    }

    /** Every type of field, at a quarter, a third and a half of the row. */
    private function everyField(): Form
    {
        $form = Form::query()->create(['name' => 'Call me back', 'code' => 'callback', 'button_label' => ['en' => 'Send '.self::LONG], 'success_message' => ['en' => 'Thank you']]);
        $options = ['en' => "Oslo\nLlanfairpwllgwyngyll on the northern coast of the island"];
        $fields = [
            ['first', 'text', 3], ['mail', 'email', 3], ['phone', 'tel', 3], ['count', 'number', 3],
            ['day', 'date', 4], ['city', 'select', 4], ['last', 'text', 4],
            ['topic', 'radio', 6], ['agree', 'checkbox', 6], ['note', 'textarea', 6], ['office', 'select', 6],
        ];

        foreach ($fields as $sort => [$name, $type, $width]) {
            FormField::query()->create([
                'form_id' => $form->id, 'name' => $name, 'type' => $type, 'sort' => $sort, 'width' => $width,
                'label' => ['en' => ucfirst($name).' '.self::LONG],
                'hint' => ['en' => self::LONG],
                'options' => in_array($type, FormField::CHOICE_TYPES, true) ? $options : null,
            ]);
        }

        return $form;
    }

    private function narrow(Browser $browser, int $width): void
    {
        $browser->script("document.querySelector('form.atrium-form').style.width = '{$width}px';");
        $this->assertSame($width, $this->widthOf($browser));
    }

    /** @return list<string> the fields that share their row, or leave a part of it free */
    private function besideOthers(Browser $browser): array
    {
        return $browser->script(<<<'JS'
            const form = document.querySelector('form.atrium-form');
            const row = form.getBoundingClientRect().width;
            return [...form.querySelectorAll('.atrium-form__field')].filter((field) => field.getBoundingClientRect().width < row - 1).map((field) => field.dataset.field);
        JS)[0];
    }

    /** @return list<string> the sizes of the radio buttons and checkboxes */
    private function boxes(Browser $browser): array
    {
        return $browser->script('return [...new Set([...document.querySelectorAll(\'form.atrium-form input[type=radio], form.atrium-form input[type=checkbox]\')].map((box) => Math.round(box.getBoundingClientRect().width) + "x" + Math.round(box.getBoundingClientRect().height)))];')[0];
    }

    private function widthOf(Browser $browser): int
    {
        return (int) round((float) $browser->script('return document.querySelector(\'form.atrium-form\').getBoundingClientRect().width;')[0]);
    }

    /**
     * What goes over what: a part of a field outside the field, a field or the
     * button outside the form, two neighbours of a row closer than the gap.
     *
     * @return list<string>
     */
    private function crowding(Browser $browser, int $gap): array
    {
        return $browser->script(<<<JS
            const form = document.querySelector('form.atrium-form');
            const whole = form.getBoundingClientRect();
            const cells = [...form.children].filter((node) => node.offsetParent !== null && !node.matches('.atrium-form__trap, [type=hidden]'));
            const out = [];
            const past = (inner, outer) => inner.width > 0 && (inner.left < outer.left - 0.5 || inner.right > outer.right + 0.5);
            for (const cell of cells) {
                const own = cell.getBoundingClientRect();
                const name = cell.dataset.field || cell.tagName;
                if (past(own, whole)) out.push(name + ' leaves the form');
                if (cell.scrollWidth > cell.clientWidth + 1) out.push(name + ' is wider inside than outside');
                for (const part of cell.querySelectorAll('label, input, select, textarea, fieldset, legend, [role=group], p')) {
                    if (part.offsetParent !== null && past(part.getBoundingClientRect(), own)) out.push(name + ' ' + part.tagName + ' leaves its field');
                }
                for (const other of cells) {
                    const next = other.getBoundingClientRect();
                    if (other !== cell && next.left > own.left && next.top < own.bottom - 1 && own.top < next.bottom - 1 && next.left - own.right < {$gap} - 0.5) {
                        out.push(name + ' and ' + (other.dataset.field || other.tagName) + ' touch');
                    }
                }
            }
            return out;
        JS)[0];
    }
}
