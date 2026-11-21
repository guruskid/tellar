<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broadcast_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('channel', 20);
            $table->string('subject', 255)->nullable();
            $table->longText('body');
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['channel', 'name']);
            $table->index(['channel', 'active']);
        });

        Schema::create('broadcast_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('channel', 20);
            $table->foreignId('template_id')->nullable()->constrained('broadcast_templates')->nullOnDelete();
            $table->string('subject', 255)->nullable();
            $table->longText('body');
            $table->string('audience', 40)->default('all_contacts');
            $table->string('status', 20)->default('queued');
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->unsignedInteger('batch_size')->default(25);
            $table->unsignedInteger('delay_min_ms')->default(800);
            $table->unsignedInteger('delay_max_ms')->default(2500);
            $table->unsignedInteger('daily_limit')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('last_error')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'scheduled_at']);
            $table->index(['channel', 'created_at']);
        });

        Schema::create('broadcast_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('broadcast_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel', 20);
            $table->string('destination', 254);
            $table->string('status', 20)->default('pending');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'destination']);
            $table->index(['campaign_id', 'status', 'next_attempt_at']);
            $table->index(['channel', 'status', 'sent_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('broadcast_recipients');
        Schema::dropIfExists('broadcast_campaigns');
        Schema::dropIfExists('broadcast_templates');
    }
};
