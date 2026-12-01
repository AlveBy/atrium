<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A form may write each submission into the table of a module (`target`: the
 * module and which form field fills which of its fields), and the choices of
 * a list may come from a module and depend on another list. A submission
 * remembers the record it made, or why there is none. The forms there are
 * keep working as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms', function (Blueprint $table): void {
            $table->json('target')->nullable()->after('success_message');
        });

        Schema::table('form_fields', function (Blueprint $table): void {
            $table->string('depends_on', 100)->nullable()->after('max');
            $table->string('source', 100)->nullable()->after('depends_on');
            $table->string('source_filter', 100)->nullable()->after('source');
        });

        Schema::table('form_submissions', function (Blueprint $table): void {
            $table->json('record')->nullable()->after('data');
        });
    }

    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table): void {
            $table->dropColumn('target');
        });

        Schema::table('form_fields', function (Blueprint $table): void {
            $table->dropColumn(['depends_on', 'source', 'source_filter']);
        });

        Schema::table('form_submissions', function (Blueprint $table): void {
            $table->dropColumn('record');
        });
    }
};
