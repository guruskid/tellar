<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cryptowallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('BTC')->nullable();
            $table->string('BTC_derivationKey')->nullable();
            $table->string('ETH')->nullable();
            $table->string('ETH_derivationKey')->nullable();
            $table->string('USDT')->nullable();
            $table->string('USDT_derivationKey')->nullable();
            $table->string('BNB')->nullable();
            $table->string('BNB_derivationKey')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cryptowallets');
    }
};
