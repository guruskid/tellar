<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('kyc_expires_at')->nullable()->after('kyc_verified_at');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('risk_score')->nullable()->after('amount');
            $table->json('risk_flags')->nullable()->after('risk_score');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kyc_expires_at');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['risk_score', 'risk_flags']);
        });
    }
};
