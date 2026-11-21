<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('code_suffix', 4);
            $table->foreignId('dataprice_id')->constrained('dataprices')->restrictOnDelete();
            $table->string('network');
            $table->string('datasize');
            $table->string('product_code');
            $table->string('service_id');
            $table->unsignedInteger('price');
            $table->string('status')->default('unused');
            $table->string('purchase_order_id')->unique();
            $table->string('redemption_order_id')->nullable()->unique();
            $table->string('redeemed_phone', 11)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('redeemed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pins');
    }
};
