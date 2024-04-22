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
        Schema::create('dataprices', function (Blueprint $table) {
            $table->id();
            $table->string('network');
            $table->string('price');
            $table->string('originalPrice');
            $table->string('agentPrice');
            $table->string('productCode')->unique();
            $table->string('datasize');
            $table->string('service_id');
            $table->string('requestType');
            $table->string('validity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dataprices');
    }
};
