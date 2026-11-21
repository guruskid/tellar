<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_email')->default(true)->after('marketing_unsubscribed_at');
            $table->boolean('notify_whatsapp')->default(true)->after('notify_email');
            $table->boolean('notify_telegram')->default(true)->after('notify_whatsapp');
            $table->boolean('notify_low_balance')->default(true)->after('notify_telegram');
        });

        Schema::table('support_cases', function (Blueprint $table) {
            $table->string('priority', 20)->default('normal')->after('status');
            $table->timestamp('due_at')->nullable()->after('priority');
            $table->timestamp('first_responded_at')->nullable()->after('due_at');
            $table->timestamp('resolved_at')->nullable()->after('first_responded_at');
            $table->index(['status', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::table('support_cases', function (Blueprint $table) {
            $table->dropIndex(['status', 'due_at']);
            $table->dropColumn(['priority', 'due_at', 'first_responded_at', 'resolved_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notify_email', 'notify_whatsapp', 'notify_telegram', 'notify_low_balance']);
        });
    }
};
