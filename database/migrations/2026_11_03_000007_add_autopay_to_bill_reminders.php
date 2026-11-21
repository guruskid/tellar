<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bill_reminders', function (Blueprint $table) {
            $table->boolean('autopay_enabled')->default(false)->after('delivery_channel');
            $table->decimal('autopay_amount', 12, 2)->nullable()->after('autopay_enabled');
            $table->timestamp('autopay_last_attempt_at')->nullable()->after('autopay_amount');
            $table->text('autopay_last_error')->nullable()->after('autopay_last_attempt_at');
        });
    }

    public function down(): void
    {
        Schema::table('bill_reminders', function (Blueprint $table) {
            $table->dropColumn(['autopay_enabled', 'autopay_amount', 'autopay_last_attempt_at', 'autopay_last_error']);
        });
    }
};
