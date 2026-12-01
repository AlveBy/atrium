<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Tests\Fixtures\Inquiry;
use Atrium\Forms\Tests\ModulesTestCase;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Many visitors at once can lock each other out: a record that hits a
 * deadlock is tried again, three times in all.
 *
 * Laravel retries only the outermost transaction, so these tests run without
 * the one each test is usually wrapped in, on a database migrated afresh.
 */
final class RecordRetryTest extends ModulesTestCase
{
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    /**
     * @return array<string,array{int,int}>
     */
    public static function deadlocks(): array
    {
        return ['two, then it goes through' => [2, 1], 'three, and it gives up' => [3, 0]];
    }

    #[DataProvider('deadlocks')]
    public function test_a_record_is_tried_three_times(int $times, int $records): void
    {
        Exceptions::fake();
        $this->formWith([['name' => 'name', 'type' => 'text']], ['title' => 'name']);
        $this->deadlock($times);

        $this->post('/forms/request', $this->request_(['name' => 'Bo']))->assertSessionHasNoErrors();

        $this->assertSame($records, Inquiry::query()->count());
        $this->assertSame($records === 1, isset(FormSubmission::query()->sole()->record['id']));
    }

    /**
     * The next inserts of an inquiry fail as a deadlock does.
     */
    private function deadlock(int $times): void
    {
        DB::listen(static function (QueryExecuted $query) use (&$times): void {
            if ($times > 0 && preg_match('/^insert into [`"]inquiries[`"]/i', $query->sql) === 1) {
                $times--;

                throw new PDOException('Deadlock found when trying to get lock; try restarting transaction');
            }
        });
    }
}
