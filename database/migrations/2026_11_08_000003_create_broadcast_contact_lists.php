<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broadcast_contact_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('channel', 20);
            $table->string('file_path', 500);
            $table->unsignedInteger('total_recipients')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['channel', 'created_at']);
        });

        Schema::table('broadcast_campaigns', function (Blueprint $table) {
            $table->foreignId('contact_list_id')->nullable()->after('contacts_file')->constrained('broadcast_contact_lists')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('broadcast_campaigns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('contact_list_id');
        });
        Schema::dropIfExists('broadcast_contact_lists');
    }
};
