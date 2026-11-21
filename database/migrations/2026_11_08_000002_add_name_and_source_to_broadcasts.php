<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('broadcast_recipients', function (Blueprint $table) {
            $table->string('name', 120)->nullable()->after('destination');
        });

        Schema::table('broadcast_campaigns', function (Blueprint $table) {
            $table->string('contacts_source', 20)->default('database')->after('audience');
            $table->string('contacts_file', 500)->nullable()->after('contacts_source');
        });
    }

    public function down(): void
    {
        Schema::table('broadcast_recipients', function (Blueprint $table) {
            $table->dropColumn('name');
        });

        Schema::table('broadcast_campaigns', function (Blueprint $table) {
            $table->dropColumn(['contacts_source', 'contacts_file']);
        });
    }
};
