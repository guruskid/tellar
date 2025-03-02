<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // For database operations

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('third_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('airtime');
            $table->string('airtime_date');
            $table->string('data');
            $table->string('data_date');
            $table->string('electricity');
            $table->string('electricity_date');
            $table->timestamps();
        });

        // Insert a default row with '0' for mobilenig and vtpass
        DB::table('third_wallets')->insert([
            'airtime' => '0',
            'airtime_date' => now(),
            'data' => '0',
            'data_date' => now(),
            'electricity' => '0',
            'electricity_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('third_wallets');
    }
};
