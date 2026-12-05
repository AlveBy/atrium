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
        Schema::create('chat_conversations', function (Blueprint $table): void {
            $table->id();
            // In addresses: the numeric id is not guessable from it.
            $table->uuid('uuid')->unique();
            $table->foreignId('site_id')->constrained('admin_sites')->cascadeOnDelete();
            // SHA-256 of the visitor's token; the token itself stays in the browser.
            $table->char('token_hash', 64);
            // open, closed.
            $table->string('status', 10)->default('open');
            // waiting (for a person), operator (taken by one).
            $table->string('handler', 10)->default('waiting');
            $table->foreignId('assigned_to')->nullable()->constrained('admin_users')->nullOnDelete();
            $table->string('visitor_name', 100)->nullable();
            // An e-mail or a phone number.
            $table->string('visitor_contact', 191)->nullable();
            $table->string('locale', 12)->nullable();
            // Without its query string.
            $table->string('page_url', 500)->nullable();
            $table->unsignedBigInteger('last_message_id')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedBigInteger('visitor_read_id')->nullable();
            $table->unsignedBigInteger('operator_read_id')->nullable();
            // Set by an operator's Block: new messages of the token are refused.
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['site_id', 'status', 'last_message_at']);
        });

        Schema::create('chat_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('chat_conversation_id')->constrained('chat_conversations')->cascadeOnDelete();
            // visitor, operator, system.
            $table->string('author', 10);
            $table->foreignId('admin_user_id')->nullable()->constrained('admin_users')->nullOnDelete();
            // Plain text, at most 4000 characters.
            $table->text('body');
            // widget, panel.
            $table->string('source', 10);
            $table->timestamp('created_at')->nullable();

            $table->index(['chat_conversation_id', 'id']);
        });

        Schema::create('chat_presence', function (Blueprint $table): void {
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('admin_sites')->cascadeOnDelete();
            $table->timestamp('seen_at');
            $table->primary(['admin_user_id', 'site_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_presence');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_conversations');
    }
};
