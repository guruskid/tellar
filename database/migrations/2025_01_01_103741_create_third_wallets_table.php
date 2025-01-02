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
            $table->string('mobilenig');
            $table->string('vtpass');
            $table->timestamps();
        });

        // Insert a default row with '0' for mobilenig and vtpass
        DB::table('third_wallets')->insert([
            'mobilenig' => '0',
            'vtpass' => '0',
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
