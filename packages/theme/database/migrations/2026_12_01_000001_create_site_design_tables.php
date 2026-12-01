<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_sites', function (Blueprint $table): void {
            // The theme the site wears; empty: the one of ATRIUM_THEME_SKIN.
            $table->string('skin')->nullable();
        });

        // What was installed on a site from the panel, so it can be undone.
        Schema::create('atrium_site_installs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->constrained('admin_sites')->cascadeOnDelete();
            $table->string('kind', 20);
            $table->string('name');
            $table->string('title');
            $table->json('changes');
            $table->unsignedBigInteger('admin_user_id')->nullable();
            $table->string('admin_name')->nullable();
            $table->dateTime('undone_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atrium_site_installs');

        Schema::table('admin_sites', function (Blueprint $table): void {
            $table->dropColumn('skin');
        });
    }
};
