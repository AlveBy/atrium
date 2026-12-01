<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Gallery\Database\GalleryDemoSeeder;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use PDOException;

/**
 * The demo albums are written whole or not at all: a deadlock is tried again,
 * three times in all.
 *
 * Laravel retries only the outermost transaction, so these tests run without
 * the one each test is usually wrapped in, on a database migrated afresh.
 */
final class DemoRetryTest extends TestCase
{
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();

        $this->withoutDefer();
    }

    protected function tearDown(): void
    {
        // What was written stays: the next test starts on a fresh database.
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    /** The writing of the pictures and videos hits a deadlock so many times. */
    private function deadlock(int $times): void
    {
        DB::listen(static function (QueryExecuted $query) use (&$times): void {
            if ($times > 0 && preg_match('/^insert\s.*\bgallery_items\b/i', str_replace(['"', '`'], '', $query->sql)) === 1) {
                $times--;

                throw new PDOException('Deadlock found when trying to get lock; try restarting transaction');
            }
        });
    }

    public function test_the_demo_is_written_again_after_two_deadlocks(): void
    {
        $this->deadlock(2);

        $this->assertTrue(app(GalleryDemoSeeder::class)->run());

        $this->assertSame(3, Album::query()->count());
        $this->assertSame(8, Item::query()->count());
    }

    public function test_after_three_deadlocks_nothing_of_the_demo_is_left(): void
    {
        $this->deadlock(3);

        try {
            app(GalleryDemoSeeder::class)->run();
            $this->fail('The third deadlock was not thrown on.');
        } catch (PDOException $exception) {
            $this->assertStringStartsWith('Deadlock found', $exception->getMessage());
        }

        $this->assertSame(0, Album::query()->count());
        $this->assertSame(0, Item::query()->count());
    }
}
