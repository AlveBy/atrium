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
        Schema::create('gallery_albums', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->nullable()->index();
            $table->jsonb('name');
            $table->json('code');
            $table->json('description')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->string('picture', 2048)->nullable();
            // The size of the cover and the widths of its lighter copies.
            $table->json('picture_meta')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('album_id')->constrained('gallery_albums')->cascadeOnDelete();
            // A photo, or the preview of a video.
            $table->string('image', 2048)->nullable();
            $table->json('image_meta')->nullable();
            // A video: a link to a video service, or a file of the site.
            $table->string('video_url', 2048)->nullable();
            $table->string('video_file', 2048)->nullable();
            $table->json('caption')->nullable();
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->index(['album_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('gallery_albums');
    }
};
