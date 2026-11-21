<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->json('payload');
            $table->string('frequency', 20)->default('once');
            $table->timestamp('next_run_at')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'next_run_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_purchases');
    }
};
