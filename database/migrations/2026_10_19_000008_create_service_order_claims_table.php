<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_order_claims', function (Blueprint $table) {
            $table->id();
            $table->char('order_hash', 64)->unique();
            $table->string('provider', 32);
            $table->string('order_id', 64);
            $table->string('status', 24)->default('processing');
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_order_claims');
    }
};
