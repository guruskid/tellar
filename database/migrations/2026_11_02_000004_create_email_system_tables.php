<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('marketing_unsubscribed_at')->nullable();
        });

        Schema::create('email_messages', function (Blueprint $table) {
            $table->id();
            $table->string('direction', 8);
            $table->string('folder', 80)->default('inbox');
            $table->string('remote_id', 191)->nullable()->unique();
            $table->string('message_id', 191)->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender', 254)->nullable()->index();
            $table->string('recipient', 254)->nullable()->index();
            $table->string('subject', 998)->nullable();
            $table->longText('body')->nullable();
            $table->timestamp('received_at')->nullable()->index();
            $table->timestamps();
            $table->index(['direction', 'created_at']);
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('subject', 255);
            $table->text('body');
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('email_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->foreignId('template_id')->constrained('email_templates')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('draft');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('email_campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('email_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email', 254);
            $table->string('status', 20)->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'email']);
            $table->index(['campaign_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_campaign_recipients');
        Schema::dropIfExists('email_campaigns');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('email_messages');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('marketing_unsubscribed_at');
        });
    }
};
