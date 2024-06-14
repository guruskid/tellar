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
        Schema::create('crypto_vas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('customerId')->nullable();
            $table->string('BTC_Currency')->nullable();
            $table->string('BTC_identityId')->nullable();
            $table->string('BTC_xpub')->nullable();
            $table->string('ETH_Currency')->nullable();
            $table->string('ETH_identityId')->nullable();
            $table->string('ETH_xpub')->nullable();
            $table->string('USDT_Currency')->nullable();
            $table->string('USDT_identityId')->nullable();
            $table->string('USDT_xpub')->nullable();
            $table->string('BNB_Currency')->nullable();
            $table->string('BNB_identityId')->nullable();
            $table->string('BNB_xpub')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_vas');
    }
};
