<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('network', 64);
            $table->decimal('threshold_price', 12, 2);
            $table->boolean('active')->default(true);
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
            $table->index(['active', 'network']);
        });

        Schema::create('canned_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('shortcut', 64);
            $table->text('body');
            $table->timestamps();
            $table->unique(['user_id', 'shortcut']);
        });

        Schema::create('api_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('token_id')->nullable()->index();
            $table->string('endpoint', 255);
            $table->string('method', 10);
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->timestamps();
            $table->index(['token_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_usage_logs');
        Schema::dropIfExists('canned_responses');
        Schema::dropIfExists('price_alerts');
    }
};
