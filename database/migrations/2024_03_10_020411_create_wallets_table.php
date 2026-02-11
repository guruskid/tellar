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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->integer('current_balance');
            $table->integer('previous_balance');
            $table->integer('first_deposit');
            $table->integer('last_deposit');
            $table->integer('last_withdrawal');
            $table->integer('total_deposits');
            $table->integer('total_withdrawals');
            $table->integer('total_earnings');
            $table->integer('total_balance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
