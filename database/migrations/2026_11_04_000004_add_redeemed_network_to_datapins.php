<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->string('redeemed_network', 40)->nullable()->after('redeemed_phone');
            $table->decimal('redeemed_price', 12, 2)->nullable()->after('redeemed_network');
        });
    }

    public function down(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->dropColumn(['redeemed_network', 'redeemed_price']);
        });
    }
};
