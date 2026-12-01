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
 * What the site templates of the tests write: notes of one site, and tags all
 * sites share.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->nullable();
            $table->foreignId('parent_id')->nullable();
            $table->string('code');
            $table->string('name');
            $table->string('body')->nullable();
            $table->timestamps();
        });

        Schema::create('design_tags', function (Blueprint $table): void {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_notes');
        Schema::dropIfExists('design_tags');
    }
};
