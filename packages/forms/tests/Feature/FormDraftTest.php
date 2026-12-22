<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Admin\Builder\Subjects\FormSubject;
use Atrium\Admin\Fields\FormBuilderField;
use Atrium\Admin\History\Revisions;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Tests\Fixtures\Notice;
use Atrium\Forms\Tests\ModulesTestCase;
use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Inertia\Testing\AssertableInertia;

/**
 * The editor of a form's fields: what it keeps as a draft, previews and
 * publishes. The same steps as the page editor's (BuilderController), on the
 * fields of a form and the texts beside them.
 */
final class FormDraftTest extends ModulesTestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.resources', [...$app['config']->get('atrium.resources'), Notice::class]);
    }

    /**
     * @param  array<string,mixed>  $more
     * @return array<string,mixed>
     */
    private static function item(string $name, string $type = 'text', array $more = []): array
    {
        return ['name' => $name, 'type' => $type, 'width' => 12, 'label' => ['en' => ucfirst($name)], ...$more];
    }

    /**
     * The value a draft holds: the fields and the texts beside them.
     *
     * @param  array<int,array<string,mixed>>  $fields
     * @return array<string,mixed>
     */
    private static function value(array $fields, string $button = 'Send', string $message = 'Thanks'): array
    {
        return ['builder' => $fields, 'button_label' => ['en' => $button], 'success_message' => ['en' => $message]];
    }

    private function step(Form $form, string $step = ''): string
    {
        return "/admin/forms/{$form->id}/builder/builder{$step}";
    }

    /** What a step sends: the draft it has seen and the fingerprint it started from. */
    private function sent(Form $form, mixed $value, ?int $seen = null): array
    {
        return ['draft' => $seen, 'tree' => $value, 'base' => (new FormSubject($this->builderOf($form)))->fingerprint($this->heldBy($form))];
    }

    private function builderOf(Form $form): FormBuilderField
    {
        foreach (Form::getAdministrationFields() as $field) {
            if ($field instanceof FormBuilderField) {
                return $field;
            }
        }

        $this->fail('The form has no builder.');
    }

    /** @return array<string,mixed> what the form holds now, as the editor starts from it */
    private function heldBy(Form $form): array
    {
        $form = $form->fresh() ?? $form;

        return ['builder' => $form->builder, 'button_label' => $form->getTranslations('button_label'), 'success_message' => $form->getTranslations('success_message')];
    }

    private function draftOf(Form $form): ?int
    {
        return app(Revisions::class)->draft($form->fresh() ?? $form, 'builder')?->id;
    }

    private function saved(): Form
    {
        return $this->formWith([
            ['name' => 'name', 'type' => 'text', 'width' => 6],
            ['name' => 'email', 'type' => 'email', 'width' => 6],
        ], attributes: ['button_label' => ['en' => 'Go'], 'success_message' => ['en' => 'Done']]);
    }

    public function test_the_fields_wait_as_a_draft_and_the_form_is_not_touched(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $value = self::value([self::item('city')]);

        $kept = $this->putJson($this->step($form, '/draft'), $this->sent($form, $value))
            ->assertOk()
            ->assertJsonPath('draft.stale', false)
            ->assertJsonPath('draft.author', 'Admin');

        $this->assertSame(['name', 'email'], $form->fresh()->fields->pluck('name')->all());
        $this->assertSame('Go', $form->fresh()->button_label);
        $this->assertEquals(['builder' => $value], app(Revisions::class)->draft($form->fresh(), 'builder')?->values);

        // The next step names the draft it has seen; one that has not seen it is refused until it forces.
        $id = $kept->json('draft.id');
        $this->putJson($this->step($form, '/draft'), $this->sent($form, self::value([self::item('town')]), null))->assertStatus(409)->assertJsonPath('conflict', 'draft');
        $this->putJson($this->step($form, '/draft'), $this->sent($form, self::value([self::item('town')]), $id))->assertOk();
        $this->putJson($this->step($form, '/draft'), [...$this->sent($form, self::value([self::item('town')]), null), 'force' => true])->assertOk();
        $this->assertSame('town', app(Revisions::class)->draft($form->fresh(), 'builder')?->values['builder']['builder'][0]['name']);
    }

    public function test_a_draft_may_be_unfinished_but_not_unsound(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();

        // No name, no label, no options yet, a field not saved is told by its key.
        $unfinished = self::value([['type' => 'select', 'width' => 4, 'key' => 'new-1', 'label' => []], ['name' => 'a b', 'width' => 12]]);

        $seen = $this->putJson($this->step($form, '/draft'), $this->sent($form, $unfinished, $this->draftOf($form)))->assertOk()->json('draft.id');

        foreach ([
            'not a list' => [['builder' => 'x', 'button_label' => [], 'success_message' => []], 'must be an array'],
            'no texts' => [['builder' => []], 'must be present'],
            'a text that is no text' => [['builder' => [], 'button_label' => ['en' => ['x']], 'success_message' => []], 'must be a string'],
            'a field that is none' => [['builder' => ['x'], 'button_label' => [], 'success_message' => []], 'must be an array'],
            'an unknown type' => [self::value([self::item('a', 'file')]), 'type is invalid'],
            'a width off the grid' => [self::value([self::item('a', 'text', ['width' => 13])]), 'between 1 and 12'],
            'a key with spaces' => [self::value([self::item('a', 'text', ['key' => 'a b'])]), 'format is invalid'],
            'a label too long' => [self::value([self::item('a', 'text', ['label' => ['en' => str_repeat('x', 256)]])]), '255 characters'],
        ] as [$value, $word]) {
            $this->putJson($this->step($form, '/draft'), $this->sent($form, $value, $seen))
                ->assertStatus(422)
                ->assertJsonPath('node', null)
                ->assertJsonPath('message', fn (string $message): bool => str_contains($message, $word));
        }

        // A hundred fields at most, as the form itself says.
        $many = self::value(array_map(static fn (int $n): array => self::item("f{$n}"), range(1, 101)));
        $this->putJson($this->step($form, '/draft'), $this->sent($form, $many, $seen))->assertStatus(422);
        $this->putJson($this->step($form, '/draft'), $this->sent($form, null, $seen))->assertStatus(422);
    }

    public function test_the_draft_is_published_through_the_form_and_the_fields_keep_their_places(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        [$name, $email] = $form->fields->all();
        $value = self::value([
            [...self::item('email', 'email', ['id' => $email->id, 'required' => true]), 'key' => 'ignored'],
            self::item('city', 'text', ['key' => 'n1']),
        ], 'Send now', 'We will answer');

        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $value))->json('draft.id');
        $state = $this->postJson($this->step($form, '/publish'), $this->sent($form, $value, $draft))
            ->assertOk()
            ->assertJsonPath('draft', null)
            ->assertJsonPath('published.button_label.en', 'Send now')
            ->assertJsonPath('published.builder.0.name', 'email')
            ->assertJsonPath('published.builder.0.required', true);

        $form = $form->fresh();
        $this->assertSame(['email', 'city'], $form->fields->pluck('name')->all());
        $this->assertSame($email->id, $form->fields[0]->id);
        $this->assertNull($form->fields()->find($name->id));
        $this->assertSame('We will answer', $form->success_message);
        $this->assertNull(app(Revisions::class)->draft($form, 'builder'));
        $this->assertSame($state->json('base'), (new FormSubject($this->builderOf($form)))->fingerprint($this->heldBy($form)));

        // The save is a version of the form: its fields and its texts.
        $versions = $state->json('versions');
        // The form as it was before the first save is kept too.
        $this->assertCount(2, $versions);
        $this->assertTrue($versions[0]['current']);
        $this->assertFalse($versions[1]['current']);
    }

    public function test_publishing_says_what_the_form_does_not_take_and_what_changed_meanwhile(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();

        // The form's own rules: a name that is taken, a label that is missing.
        $twice = self::value([self::item('a'), self::item('a')]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $twice))->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $twice, $draft))
            ->assertStatus(422)
            ->assertJsonPath('node', null)
            ->assertJsonPath('message', fn (string $message): bool => str_contains($message, 'a'));
        $this->assertSame(['name', 'email'], $form->fresh()->fields->pluck('name')->all());

        $unfinished = self::value([['type' => 'text', 'width' => 12, 'name' => 'x', 'label' => []]]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $unfinished, $draft))->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $unfinished, $draft))->assertStatus(422);

        // The form published by someone else meanwhile: the editor started from another form.
        $sound = self::value([self::item('x')]);
        $sent = $this->sent($form, $sound, $draft);
        $this->putJson("/admin/forms/{$form->id}", ['name' => 'Request', 'code' => 'request', 'active' => true, 'builder' => [self::item('y')]])->assertSessionHasNoErrors();
        $this->postJson($this->step($form, '/publish'), $sent)->assertStatus(409)->assertJsonPath('conflict', 'published')->assertJsonPath('draft.stale', true);
        $this->postJson($this->step($form, '/publish'), [...$sent, 'force' => true])->assertOk();
        $this->assertSame(['x'], $form->fresh()->fields->pluck('name')->all());

        // Nothing to publish from a draft the editor has not seen.
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $sound, 999))->assertStatus(409)->assertJsonPath('conflict', 'draft');
    }

    public function test_discarding_goes_back_to_what_is_published(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, self::value([self::item('city')])))->json('draft.id');

        $this->deleteJson($this->step($form, '/draft'), ['draft' => null])->assertStatus(409)->assertJsonPath('conflict', 'draft');
        $this->deleteJson($this->step($form, '/draft'), ['draft' => $draft])
            ->assertOk()
            ->assertJsonPath('draft', null)
            ->assertJsonPath('tree.button_label.en', 'Go')
            ->assertJsonPath('tree.builder.1.name', 'email');
        $this->assertNull(app(Revisions::class)->draft($form->fresh(), 'builder'));
    }

    public function test_an_earlier_version_opens_with_its_fields_and_texts(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $this->putJson("/admin/forms/{$form->id}", ['name' => 'Request', 'code' => 'request', 'active' => true, 'button_label' => ['en' => 'First'], 'builder' => [self::item('one')]])->assertSessionHasNoErrors();
        $this->putJson("/admin/forms/{$form->id}", ['name' => 'Request', 'code' => 'request', 'active' => true, 'button_label' => ['en' => 'Second'], 'builder' => [self::item('two')]])->assertSessionHasNoErrors();

        $revisions = app(Revisions::class)->of($form->fresh())->get();
        $this->assertGreaterThanOrEqual(2, $revisions->count());
        $first = $revisions->first(static fn ($revision): bool => ($revision->values['button_label']['en'] ?? null) === 'First');

        $this->getJson($this->step($form, "/versions/{$first->id}"))
            ->assertOk()
            ->assertJsonPath('tree.builder.0.name', 'one')
            ->assertJsonPath('tree.button_label.en', 'First');

        // A version that holds none of the fields says so; the texts it lacks are empty.
        $bare = $revisions->last();
        $bare->forceFill(['values' => ['name' => 'Request']])->save();
        $this->getJson($this->step($form, "/versions/{$bare->id}"))->assertNotFound();
        $bare->forceFill(['values' => ['builder' => []]])->save();
        $this->getJson($this->step($form, "/versions/{$bare->id}"))->assertOk()->assertJsonPath('tree.success_message', []);
    }

    public function test_the_preview_draws_the_form_as_it_would_be_with_the_changes_and_saves_nothing(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $value = self::value([
            self::item('city', 'select', ['key' => 'n1', '_key' => 'f9', 'width' => 6, 'required' => true, 'label' => ['en' => 'City', 'de' => 'Stadt'], 'options' => ['en' => "Oslo\nRiga"], 'hint' => ['en' => 'Where you live']]),
            self::item('email', 'email', ['id' => $form->fields[1]->id, 'key' => 'stale', 'width' => 6]),
        ], 'Send now', 'We will answer');

        $html = $this->postJson($this->step($form, '/preview'), ['tree' => $value, 'language' => 'en'])->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<option value="Oslo"\s*>Oslo<\/option>/', $html);
        $this->assertStringContainsString('Where you live', $html);
        $this->assertStringContainsString('Send now', $html);
        $this->assertStringContainsString('data-field-id="n1"', $html);
        $this->assertStringContainsString('data-field="city"', $html);
        $this->assertStringContainsString('name="fields[email]"', $html);
        $this->assertStringNotContainsString('stale', $html);
        $this->assertStringContainsString('data-field-id="'.$form->fields[1]->id.'"', $html);
        $this->assertStringContainsString('--atrium-span: 6', $html);
        $this->assertStringNotContainsString('Your name', $html);
        // Shown, not sent: no script runs in the frame, and no captcha is asked for.
        $this->assertStringContainsString("script-src 'none'", $html);
        $this->assertStringContainsString('data-captcha-note', $html);
        $this->assertStringNotContainsString('data-error-for="captcha"', $html);
        $this->assertSame(['name', 'email'], $form->fresh()->fields->pluck('name')->all());
        $this->assertSame('Go', $form->fresh()->button_label);

        // What a field has not got yet is drawn from what is, and a form that is off is drawn too.
        $form->forceFill(['active' => false])->save();
        $this->postJson($this->step($form, '/preview'), ['tree' => self::value([self::item('x', 'checkbox', ['key' => 'k_1'])]), 'language' => 'en'])
            ->assertOk()
            ->assertSee('data-field-id="k_1"', false);
        $this->postJson($this->step($form, '/preview'), ['tree' => self::value([['type' => 'text', 'width' => 12]]), 'language' => 'en'])
            ->assertOk()
            ->assertSee('data-field-id="n0"', false);

        // The same form in another language takes that language's texts.
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'is_active' => true]);
        $this->app->forgetInstance(ContentLanguages::class);
        $this->postJson($this->step($form, '/preview'), ['tree' => $value, 'language' => 'de'])->assertOk()->assertSee('Stadt', false);

        $this->postJson($this->step($form, '/preview'), ['tree' => self::value([self::item('a', 'file')]), 'language' => 'en'])->assertStatus(422);
        $this->postJson($this->step($form, '/preview'), ['tree' => $value, 'language' => 'xx'])->assertStatus(422);
    }

    public function test_the_preview_marks_the_words_a_visitor_reads_so_they_can_be_written_in_place(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $value = self::value([
            self::item('name', 'text', ['_key' => 'f1', 'hint' => ['en' => 'As on the card']]),
            self::item('agree', 'checkbox', ['_key' => 'f2']),
            self::item('topic', 'radio', ['_key' => 'f3', 'options' => ['en' => "Sales\nSupport"]]),
            self::item('kind', 'radio', ['_key' => 'f4', 'source' => '@target']),
        ], 'Send now', 'We will answer');

        $html = $this->postJson($this->step($form, '/preview'), ['tree' => $value, 'language' => 'en'])->assertOk()->getContent();
        $page = new DOMXPath(tap(new DOMDocument, static fn (DOMDocument $document) => @$document->loadHTML($html, LIBXML_NOERROR)));
        $words = static fn (string $query): array => array_map(static fn (DOMNode $node): string => trim($node->textContent), iterator_to_array($page->query($query)));

        // A field with no id yet is marked by the mark the list gave it.
        $this->assertStringContainsString('data-field-id="f1"', $html);
        $this->assertSame(['Name', 'Agree', 'Topic', 'Kind'], $words('//*[@data-edit="label"]'));
        $this->assertSame(['As on the card', '', '', ''], $words('//*[@data-edit="hint"]'));
        $this->assertSame(['Sales', 'Support'], $words('//*[@data-edit="option"]'));
        $this->assertSame(['0', '1'], array_map(static fn (DOMNode $node): string => $node->getAttribute('data-index'), iterator_to_array($page->query('//*[@data-edit="option"]'))));
        $this->assertSame(['Send now'], $words('//button//*[@data-edit-form="button_label"]'));
        // The message after sending is on the form while it is written, and the visitor does not see it before.
        $this->assertSame(['We will answer'], $words('//*[@data-edit-form="success_message"]'));
    }

    public function test_the_form_the_visitor_sees_has_none_of_those_marks(): void
    {
        $form = $this->saved();

        $html = Blade::render("<x-atrium-forms::form code=\"{$form->code}\" />");

        $page = new DOMXPath(tap(new DOMDocument, static fn (DOMDocument $document) => @$document->loadHTML($html, LIBXML_NOERROR)));

        $this->assertSame(0, $page->query('//*[@data-edit or @data-edit-form]')->length);
        $this->assertSame(0, $page->query('//p[contains(@class, "atrium-form__hint")]')->length);
        $this->assertSame('', trim((string) $page->query('//*[@data-atrium-sent]')->item(0)?->textContent));
    }

    public function test_the_preview_of_a_form_without_a_captcha_has_no_note(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();
        $form->forceFill(['captcha' => false])->save();

        $this->postJson($this->step($form, '/preview'), ['tree' => self::value([self::item('a')]), 'language' => 'en'])
            ->assertOk()
            ->assertDontSee('data-captcha-note', false);
    }

    public function test_the_other_fields_of_the_form_are_not_a_subject_of_the_editor(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->saved();

        $this->getJson("/admin/forms/{$form->id}/builder/name/versions/1")->assertNotFound();
        $this->getJson("/admin/forms/{$form->id}/builder/name/usage")->assertNotFound();
        $this->get("/admin/forms/{$form->id}/builder/name")->assertNotFound();
        // The fields of the form have a screen of their own.
        $this->get($this->step($form))->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Builder/FormEditor', false)
            ->where('urls.usage', url($this->step($form, '/usage'))));
    }

    public function test_the_places_of_a_form_are_the_pages_and_texts_that_show_it(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'admin');
        $form = $this->saved();
        $other = $this->formWith([['name' => 'x', 'type' => 'text']], attributes: ['code' => 'other', 'name' => 'Other']);
        $block = static fn (string $type, mixed $id): array => ['id' => 'b'.crc32($type.json_encode($id)), 'type' => $type, 'settings' => ['form' => $id]];
        $tree = static fn (array $blocks): array => ['version' => 1, 'sections' => [['id' => 's1', 'settings' => [], 'columns' => [['id' => 'c1', 'settings' => [], 'blocks' => $blocks]]]]];
        $embed = static fn (string $attributes): string => "<p>Text</p><div {$attributes}></div>";

        Notice::query()->create(['title' => 'On a block', 'layout' => $tree([$block('form', (string) $form->id)])]);
        Notice::query()->create(['title' => 'On a block too', 'layout' => $tree([$block('text', 1), $block('form', $form->id)])]);
        Notice::query()->create(['title' => 'Block of another form', 'layout' => $tree([$block('form', $other->id), $block('text', $form->id)])]);
        Notice::query()->create(['title' => 'In a text', 'body' => ['en' => $embed('data-atrium-embed="form" data-id="'.$form->id.'"'), 'de' => 'Kein']]);
        Notice::query()->create(['title' => 'Id first', 'intro' => $embed("data-id='{$form->id}' data-atrium-embed='form'")]);
        Notice::query()->create(['title' => 'Another embed', 'intro' => $embed('data-atrium-embed="gallery" data-id="'.$form->id.'"')]);
        Notice::query()->create(['title' => 'Another form', 'intro' => $embed('data-atrium-embed="form" data-id="'.$other->id.'"')]);
        Notice::query()->create(['title' => 'Upper case', 'intro' => '<DIV DATA-ATRIUM-EMBED="form" DATA-ID="'.$form->id.'"></DIV>']);
        // A plain text field of the module is not looked through.
        Notice::query()->create(['title' => $embed('data-atrium-embed="form" data-id="'.$form->id.'"')]);
        Notice::query()->create(['title' => 'Nothing', 'layout' => null, 'body' => null, 'intro' => '<p>No embed</p>']);

        $places = $this->getJson($this->step($form, '/usage'))->assertOk()->json('places');

        $this->assertSame(['On a block', 'On a block too', 'In a text', 'Id first', 'Upper case'], array_column($places, 'title'));
        $this->assertSame('A form block in Page', $places[0]['where']);
        $this->assertSame('A form block in Page', $places[1]['where']);
        $this->assertSame('The form is inserted in Text', $places[2]['where']);
        $this->assertSame('The form is inserted in Intro', $places[3]['where']);
        $this->assertStringEndsWith('/admin/notices/'.Notice::query()->where('title', 'On a block')->value('id').'/edit', $places[0]['url']);

        // Only where the administrator may look.
        $this->actingAs($this->editor(['forms.update', 'forms.view']), 'admin');
        $this->getJson($this->step($form, '/usage'))->assertOk()->assertJsonPath('places', []);
        $this->actingAs($this->editor(['forms.update', 'forms.view', 'notices.view']), 'admin');
        $this->assertCount(5, $this->getJson($this->step($form, '/usage'))->json('places'));
    }

    public function test_the_fields_the_editor_sets_on_the_record_are_a_list(): void
    {
        $form = $this->saved();

        $form->setAttribute('builder', [7 => self::item('x'), 9 => self::item('y')]);

        $this->assertSame([0, 1], array_keys($form->builder));
        $this->assertSame(['x', 'y'], array_column($form->builder, 'name'));
        // Nothing is written: the fields saved are still the form's own.
        $this->assertSame(['name', 'email'], $form->fresh()->fields->pluck('name')->all());
    }

    public function test_a_form_that_stands_nowhere_has_no_places(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->getJson($this->step($this->saved(), '/usage'))->assertOk()->assertJsonPath('places', []);
    }

    public function test_the_editor_of_a_form_needs_the_right_to_change_it(): void
    {
        $form = $this->saved();
        $this->actingAs($this->editor(['forms.view']), 'admin');

        $this->putJson($this->step($form, '/draft'), $this->sent($form, self::value([self::item('a')])))->assertForbidden();
        $this->getJson($this->step($form, '/usage'))->assertForbidden();
    }

    public function test_a_field_the_module_takes_its_value_from_cannot_be_taken_away_or_renamed_by_a_draft(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->formWith([['name' => 'name', 'type' => 'text', 'required' => true], ['name' => 'extra', 'type' => 'text']], ['title' => 'name']);
        $keep = $form->fields[0];

        $renamed = self::value([self::item('full_name', 'text', ['id' => $keep->id, 'required' => true])]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $renamed))->assertOk()->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $renamed, $draft))
            ->assertStatus(422)
            ->assertJsonPath('message', fn (string $message): bool => str_contains($message, 'name'));
        $this->assertSame(['name', 'extra'], $form->fresh()->fields->pluck('name')->all());

        // Optional while the module needs it: refused too.
        $optional = self::value([self::item('name', 'text', ['id' => $keep->id])]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $optional, $draft))->assertOk()->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $optional, $draft))->assertStatus(422)->assertJsonPath('message', fn (string $message): bool => str_contains($message, 'required'));

        // The field kept under its code, the other one taken away: the form is published.
        $kept = self::value([self::item('name', 'text', ['id' => $keep->id, 'required' => true])]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $kept, $draft))->assertOk()->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $kept, $draft))->assertOk();
        $this->assertSame(['name'], $form->fresh()->fields->pluck('name')->all());
    }

    public function test_a_field_that_is_changed_or_taken_away_leaves_the_submissions_as_they_were_sent(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $form = $this->formWith([
            ['name' => 'name', 'type' => 'text', 'label' => 'Your name'],
            ['name' => 'phone', 'type' => 'tel', 'label' => 'Phone'],
        ], attributes: []);
        [$name, $phone] = $form->fields->all();

        $this->post('/forms/request', $this->request_(['name' => 'Ada', 'phone' => '+1 555']))->assertSessionHasNoErrors();
        $before = FormSubmission::query()->sole();
        $content = $before->content;

        // The field called "name" is now called "full_name" and has another label, the phone is taken away.
        $value = self::value([self::item('full_name', 'text', ['id' => $name->id, 'label' => ['en' => 'Full name']])]);
        $draft = $this->putJson($this->step($form, '/draft'), $this->sent($form, $value))->json('draft.id');
        $this->postJson($this->step($form, '/publish'), $this->sent($form, $value, $draft))->assertOk();
        $this->assertNull($form->fields()->find($phone->id));

        // What was sent reads as it did, with the labels of the time.
        $after = $before->fresh();
        $this->assertSame($content, $after->content);
        $this->assertSame("Your name: Ada\nPhone: +1 555", $after->content);
        $this->assertSame('Ada · +1 555', $after->preview);
        $this->assertSame(['name', 'phone'], array_column($after->data, 'name'));
        $this->assertSame($form->id, $after->form_id);
        $this->assertSame(1, $form->fresh()->submissions_count);

        // The next one is kept with the field as it is now.
        $this->post('/forms/request', $this->request_(['full_name' => 'Grace']))->assertSessionHasNoErrors();
        $latest = FormSubmission::query()->latest('id')->first();
        $this->assertSame('Full name: Grace', $latest->content);
        $this->assertSame(2, $form->fresh()->submissions_count);

        // And the first is still as it was sent.
        $this->assertSame("Your name: Ada\nPhone: +1 555", $before->fresh()->content);
    }
}
