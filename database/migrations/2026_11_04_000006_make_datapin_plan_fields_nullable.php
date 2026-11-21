<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->foreignId('dataprice_id')->nullable()->change();
            $table->string('network')->nullable()->change();
            $table->string('product_code')->nullable()->change();
            $table->string('service_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->foreignId('dataprice_id')->nullable(false)->change();
            $table->string('network')->nullable(false)->change();
            $table->string('product_code')->nullable(false)->change();
            $table->string('service_id')->nullable(false)->change();
        });
    }
};
