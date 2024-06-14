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
        Schema::create('custodials', function (Blueprint $table) {
            $table->id();
            $table->string('btc_xpub')->nullable();
            $table->string('btc_mnemonic')->nullable();
            $table->string('eth_xpub')->nullable();
            $table->string('eth_mnemonic')->nullable();
            $table->string('usdt_xpub')->nullable();
            $table->string('usdt_mnemonic')->nullable();
            $table->string('bnb_address')->nullable();
            $table->string('bnb_privateKey')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custodials');
    }
};
