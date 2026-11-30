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
 * A module with a field of every kind the data blocks know.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->nullable();
            $table->foreignId('section_id')->nullable();
            $table->string('name');
            $table->string('code')->nullable();
            $table->boolean('active')->default(true);
            $table->dateTime('active_from')->nullable();
            $table->dateTime('active_to')->nullable();
            $table->integer('sort')->default(500);
            $table->string('summary')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('stock')->nullable();
            $table->date('issued')->nullable();
            $table->string('color')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedBigInteger('brand')->nullable();
            $table->string('orderable')->nullable();
            $table->boolean('hit')->nullable();
            $table->string('preview_picture')->nullable();
            $table->text('preview_text')->nullable();
            $table->string('preview_text_type')->default('html');
            $table->timestamps();
        });

        Schema::create('offers_similar', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('offer_id');
            $table->foreignId('similar_id');
        });
    }
};
