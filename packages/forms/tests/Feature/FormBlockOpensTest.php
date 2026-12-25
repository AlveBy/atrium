<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\History\Revisions;
use Atrium\Forms\Tests\ModulesTestCase;

/**
 * The form block of a page takes the editor of the page to the editor of its
 * form, for those who may change forms, and says when the page does not show
 * the form.
 */
final class FormBlockOpensTest extends ModulesTestCase
{
    /**
     * @return array<string,array<string,array{url:string,element?:string,label:string,notice:?string,pending:bool}>>
     */
    private function opens(): array
    {
        $type = $this->app->make(BlockTypes::class)->get('form');
        $this->assertNotNull($type);

        return $type->opens();
    }

    public function test_each_form_opens_in_its_editor_in_the_order_of_the_names(): void
    {
        $zeta = $this->contactForm(['name' => 'Zeta', 'code' => 'zeta']);
        $alpha = $this->contactForm(['name' => 'Alpha', 'code' => 'alpha']);
        $this->actingAs($this->admin(), 'admin');

        $opens = $this->opens();

        $this->assertSame(['form'], array_keys($opens));
        $this->assertSame([$alpha->id, $zeta->id], array_keys($opens['form']));
        $this->assertSame(
            ['url' => url("/admin/forms/{$alpha->id}/builder/builder"), 'element' => 'form.atrium-form', 'label' => 'Edit the form: Alpha', 'notice' => null, 'pending' => false],
            $opens['form'][(string) $alpha->id],
        );
    }

    public function test_a_form_that_is_switched_off_says_the_page_does_not_show_it(): void
    {
        $on = $this->contactForm(['name' => 'On', 'code' => 'on']);
        $off = $this->contactForm(['name' => 'Off', 'code' => 'off', 'active' => false]);
        $this->actingAs($this->admin(), 'admin');

        $opens = $this->opens();

        $this->assertNull($opens['form'][(string) $on->id]['notice']);
        $this->assertSame('The form is switched off, so the page does not show it. Switch it on in the form itself.', $opens['form'][(string) $off->id]['notice']);
    }

    public function test_a_form_with_changes_kept_as_a_draft_says_they_are_not_published(): void
    {
        $kept = $this->contactForm(['name' => 'Kept', 'code' => 'kept']);
        $clean = $this->contactForm(['name' => 'Clean', 'code' => 'clean']);
        $this->actingAs($this->admin(), 'admin');
        $revisions = $this->app->make(Revisions::class);
        $revisions->keepDraft($kept, 'builder', ['builder' => []], 'base', 'Ada');
        // A draft of another field of the form is not a draft of the fields.
        $revisions->keepDraft($clean, 'layout', ['version' => 1], 'base', 'Ada');

        $opens = $this->opens();

        $this->assertTrue($opens['form'][(string) $kept->id]['pending']);
        $this->assertFalse($opens['form'][(string) $clean->id]['pending']);
    }

    public function test_only_those_who_may_change_forms_are_taken_to_the_editor(): void
    {
        $this->contactForm();

        $this->assertSame([], $this->opens());

        $this->actingAs($this->editor(['forms.view']), 'admin');
        $this->assertSame([], $this->opens());

        $this->actingAs($this->editor(['forms.view', 'forms.update']), 'admin');
        $this->assertSame(['form'], array_keys($this->opens()));
    }
}
