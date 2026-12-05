<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Replies from a messenger: the messages the bot sent about something that
 * takes answers, and who is who in the messenger.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_channels', function (Blueprint $table): void {
            // Telegram: the webhook's secret token, made by Connect replies.
            // Slack: the app's signing secret. Encrypted like the token.
            $table->text('reply_secret')->nullable()->after('token');
        });

        Schema::create('notification_threads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('notification_channel_id')->constrained('notification_channels')->cascadeOnDelete();
            // The message in the messenger: "chat:message" in Telegram,
            // "channel:ts" in Slack.
            $table->string('external_id', 100);
            // What a reply is about: "chat:{uuid}".
            $table->string('reference', 191);
            $table->timestamp('created_at')->nullable();
            $table->index(['notification_channel_id', 'external_id']);
            $table->index('created_at');
        });

        Schema::create('notification_identities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->string('driver', 40);
            // The Telegram or Slack user.
            $table->string('external_id', 100);
            $table->timestamp('created_at')->nullable();
            $table->unique(['driver', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_identities');
        Schema::dropIfExists('notification_threads');
        Schema::table('notification_channels', function (Blueprint $table): void {
            $table->dropColumn('reply_secret');
        });
    }
};
