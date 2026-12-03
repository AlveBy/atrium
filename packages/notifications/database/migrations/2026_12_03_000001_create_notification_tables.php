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
        Schema::create('notification_channels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->constrained('admin_sites')->cascadeOnDelete();
            $table->string('name');
            // telegram, slack, whatsapp, or a driver another package registers.
            $table->string('driver', 40);
            // The bot token, the Slack webhook address or token, the WhatsApp
            // access token: encrypted with the application key.
            $table->text('token')->nullable();
            // The Telegram chat, the Slack channel, the WhatsApp numbers.
            $table->string('recipient', 1000)->nullable();
            // WhatsApp: the phone number id messages are sent from.
            $table->string('sender', 100)->nullable();
            // WhatsApp: the approved template, "name:language".
            $table->string('template', 200)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('notification_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('site_id')->constrained('admin_sites')->cascadeOnDelete();
            $table->string('name');
            // Keys of the event catalogue: ["forms.submitted", "news.created"].
            $table->json('events');
            $table->text('template')->nullable();
            $table->boolean('active')->default(true);
            // Whose rights the rule sends with: it sends an event only while
            // this administrator may view the event's module.
            $table->foreignId('created_by')->nullable()->constrained('admin_users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notification_rule_channel', function (Blueprint $table): void {
            $table->foreignId('notification_rule_id')->constrained('notification_rules')->cascadeOnDelete();
            $table->foreignId('notification_channel_id')->constrained('notification_channels')->cascadeOnDelete();
            $table->primary(['notification_rule_id', 'notification_channel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_rule_channel');
        Schema::dropIfExists('notification_rules');
        Schema::dropIfExists('notification_channels');
    }
};
