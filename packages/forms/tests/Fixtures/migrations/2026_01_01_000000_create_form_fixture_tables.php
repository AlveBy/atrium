<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The tables of the test modules a form writes into and takes choices from. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->json('layout')->nullable();
            $table->json('body')->nullable();
            $table->text('intro')->nullable();
        });

        Schema::create('countries', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
        });

        Schema::create('regions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('parent_id')->nullable();
        });

        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('site_id')->nullable();
            $table->json('name');
            $table->string('country')->nullable();
            $table->string('zone')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->string('code')->nullable();
            $table->integer('population')->nullable();
            $table->boolean('active')->default(true);
            $table->dateTime('active_from')->nullable();
            $table->dateTime('active_to')->nullable();
            $table->integer('sort')->default(500);
        });

        Schema::create('city_country', function (Blueprint $table): void {
            $table->unsignedBigInteger('city_id');
            $table->unsignedBigInteger('country_id');
        });

        Schema::create('inquiries', function (Blueprint $table): void {
            $table->id();
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->string('title');
            $table->text('details')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->date('due_on')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->boolean('urgent')->default(false);
            $table->boolean('subscribed')->default(false);
            $table->string('kind')->nullable();
            $table->string('stage')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->string('slug')->nullable()->unique();
        });

        Schema::create('city_inquiry', function (Blueprint $table): void {
            $table->unsignedBigInteger('inquiry_id');
            $table->unsignedBigInteger('city_id');
        });
    }
};
