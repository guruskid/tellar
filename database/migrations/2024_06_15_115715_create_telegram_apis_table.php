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
        Schema::create('telegram_apis', function (Blueprint $table) {
            $table->id();
            $table->string('telegram_username')->nullable()->unique();
            $table->string('initial_greeting')->nullable();
            $table->string('type')->nullable();
            $table->string('response')->nullable();
            $table->string('responseChoice')->nullable();
            $table->string('choice')->nullable();
            $table->string('amount')->nullable();
            $table->string('network')->nullable();
            $table->string('thirdnumber')->nullable();
            $table->string('service_id')->nullable();
            $table->string('requestType')->nullable();
            $table->string('productCode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telegram_apis');
    }
};
