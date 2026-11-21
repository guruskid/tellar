<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('admin_permissions')->nullable()->after('kyc_verified_at');
        });

        Schema::create('provider_health', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 80);
            $table->string('service', 40);
            $table->string('status', 20)->default('healthy');
            $table->unsignedInteger('failure_count')->default(0);
            $table->timestamp('last_failure_at')->nullable();
            $table->timestamp('last_success_at')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'service']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_health');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('admin_permissions');
        });
    }
};
