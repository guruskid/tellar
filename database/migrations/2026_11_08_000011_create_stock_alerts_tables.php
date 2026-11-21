<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('network', 64);
            $table->boolean('active')->default(true);
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
            $table->index(['active', 'network']);
        });

        Schema::create('network_stock_states', function (Blueprint $table) {
            $table->id();
            $table->string('network', 64)->unique();
            $table->boolean('in_stock')->default(false);
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('network_stock_states');
        Schema::dropIfExists('stock_alerts');
    }
};
