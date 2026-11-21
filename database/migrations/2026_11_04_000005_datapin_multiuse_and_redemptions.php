<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->unsignedInteger('max_redemptions')->default(1)->after('price');
            $table->unsignedInteger('redemption_count')->default(0)->after('max_redemptions');
            $table->string('datasize_key', 40)->nullable()->after('datasize');
        });

        Schema::create('data_pin_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_pin_id')->constrained('data_pins')->cascadeOnDelete();
            $table->string('phone', 20);
            $table->string('network', 40);
            $table->decimal('price', 12, 2);
            $table->string('order_id', 40)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['data_pin_id', 'phone']);
            $table->index(['data_pin_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pin_redemptions');
        Schema::table('data_pins', function (Blueprint $table) {
            $table->dropColumn(['max_redemptions', 'redemption_count', 'datasize_key']);
        });
    }
};
