<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->text('encrypted_code')->nullable()->after('code_suffix');
        });
    }

    public function down(): void
    {
        Schema::table('data_pins', function (Blueprint $table) {
            $table->dropColumn('encrypted_code');
        });
    }
};
