<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Tests;

use Atrium\Admin\Columns\Column;
use Atrium\Admin\Fields\Field;
use Atrium\Notifications\Actions\ConnectReplies;
use Atrium\Notifications\Actions\SendTest;
use Atrium\Notifications\Models\Channel;
use Atrium\Notifications\Models\Rule;
use Atrium\Notifications\NotificationsServiceProvider;
use Illuminate\Support\ServiceProvider;
use ReflectionClass;
use ReflectionMethod;

/**
 * The forms and lists of the two screens, and what the package publishes.
 */
final class DefinitionsTest extends TestCase
{
    /**
     * @param  array<int,Field>  $fields
     * @param  list<string>  $keys
     * @return array<string,array<string,mixed>>
     */
    private function shape(array $fields, array $keys): array
    {
        $shape = [];

        foreach ($fields as $field) {
            $data = $field->toArray();
            $shape[$data['name']] = array_filter(array_map(static fn (string $key): mixed => $data[$key] ?? null, array_combine($keys, $keys)), static fn (mixed $value): bool => $value !== null);
        }

        return $shape;
    }

    /**
     * @param  array<int,Column>  $columns
     * @return array<string,array<string,mixed>>
     */
    private function columns(array $columns): array
    {
        $shape = [];

        foreach ($columns as $column) {
            $data = $column->toArray();
            $shape[$data['name']] = ['sortable' => $data['sortable'], 'searchable' => $data['searchable']];
        }

        return $shape;
    }

    public function test_the_channel_form_has_these_fields(): void
    {
        $this->assertSame([
            'active' => ['required' => false, 'default' => true],
            'name' => ['required' => true, 'maxLength' => 255, 'inputType' => 'text'],
            'driver' => ['required' => true],
            'token' => ['required' => false, 'maxLength' => 2000, 'inputType' => 'password'],
            'reply_secret' => ['required' => false, 'maxLength' => 200, 'inputType' => 'password'],
            'recipient' => ['required' => false, 'maxLength' => 1000, 'rows' => 3],
            'sender' => ['required' => false, 'maxLength' => 100, 'inputType' => 'text'],
            'template' => ['required' => false, 'maxLength' => 200, 'inputType' => 'text'],
        ], $this->shape(Channel::getAdministrationFields(), ['required', 'default', 'maxLength', 'inputType', 'rows']));
    }

    public function test_the_rule_form_has_these_fields(): void
    {
        $this->assertSame([
            'active' => ['required' => false, 'default' => true],
            'name' => ['required' => true, 'maxLength' => 255],
            'events' => ['required' => true, 'minItems' => 1, 'searchable' => true],
            'channels' => ['required' => true, 'minItems' => 1, 'searchable' => true],
            'template' => ['required' => false, 'maxLength' => 4000, 'rows' => 5],
        ], $this->shape(Rule::getAdministrationFields(), ['required', 'default', 'maxLength', 'minItems', 'searchable', 'rows']));
    }

    public function test_the_lists_have_these_columns(): void
    {
        $this->assertSame([
            'id' => ['sortable' => true, 'searchable' => false],
            'name' => ['sortable' => true, 'searchable' => true],
            'driver_label' => ['sortable' => false, 'searchable' => false],
            'active' => ['sortable' => false, 'searchable' => false],
        ], $this->columns(Channel::getAdministrationListColumns()));
        $this->assertSame([
            'id' => ['sortable' => true, 'searchable' => false],
            'name' => ['sortable' => true, 'searchable' => true],
            'events_label' => ['sortable' => false, 'searchable' => false],
            'active' => ['sortable' => false, 'searchable' => false],
        ], $this->columns(Rule::getAdministrationListColumns()));
    }

    public function test_channels_and_rules_are_service_records_and_a_channel_can_be_tested_and_connected(): void
    {
        $this->assertFalse(Channel::isContentModule());
        $this->assertFalse(Rule::isContentModule());

        $actions = Channel::getAdministrationActions();
        $this->assertCount(2, $actions);
        $this->assertInstanceOf(SendTest::class, $actions[0]);
        $this->assertSame('send-test', $actions[0]->getName());
        $this->assertInstanceOf(ConnectReplies::class, $actions[1]);
        $this->assertSame('connect-replies', $actions[1]->getName());
    }

    public function test_the_panel_may_call_these_methods(): void
    {
        foreach ([
            [Channel::class, 'isContentModule'], [Rule::class, 'isContentModule'],
            [Channel::class, 'getAdministrationActions'],
        ] as [$class, $method]) {
            $this->assertTrue((new ReflectionMethod($class, $method))->isPublic(), $class.'::'.$method);
        }
    }

    public function test_the_config_can_be_published(): void
    {
        $from = dirname((string) (new ReflectionClass(NotificationsServiceProvider::class))->getFileName()).'/../config/atrium-notifications.php';

        $this->assertFileExists($from);
        $this->assertSame([$from => config_path('atrium-notifications.php')], ServiceProvider::pathsToPublish(NotificationsServiceProvider::class, 'atrium-notifications-config'));
    }
}
