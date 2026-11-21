<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('esim_plans', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 40)->default('sandbox');
            $table->string('code', 60)->unique();
            $table->string('name', 120);
            $table->string('country', 80);
            $table->string('region', 80)->nullable();
            $table->unsignedInteger('data_mb')->default(0);
            $table->unsignedInteger('voice_minutes')->default(0);
            $table->unsignedInteger('sms_count')->default(0);
            $table->unsignedSmallInteger('validity_days')->default(30);
            $table->decimal('price', 12, 2);
            $table->boolean('active')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['active', 'country']);
        });

        Schema::table('esims', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('esim_plan_id')->nullable()->after('user_id')->constrained('esim_plans')->nullOnDelete();
            $table->string('provider', 40)->default('sandbox')->after('esim_plan_id');
            $table->string('order_id', 40)->nullable()->after('provider');
            $table->string('transaction_id', 40)->nullable()->after('order_id');
            $table->string('iccid', 40)->nullable()->unique()->after('transaction_id');
            $table->string('msisdn', 20)->nullable()->after('iccid');
            $table->string('activation_code', 80)->nullable()->after('msisdn');
            $table->text('qr_code_url')->nullable()->after('activation_code');
            $table->string('status', 20)->default('pending')->after('qr_code_url');
            $table->decimal('price', 12, 2)->default(0)->after('status');
            $table->timestamp('activated_at')->nullable()->after('price');
            $table->timestamp('expires_at')->nullable()->after('activated_at');
            $table->json('metadata')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('esims', function (Blueprint $table) {
            $table->dropConstrainedForeignId('esim_plan_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'provider', 'order_id', 'transaction_id', 'iccid', 'msisdn',
                'activation_code', 'qr_code_url', 'status', 'price', 'activated_at',
                'expires_at', 'metadata',
            ]);
        });
        Schema::dropIfExists('esim_plans');
    }
};
