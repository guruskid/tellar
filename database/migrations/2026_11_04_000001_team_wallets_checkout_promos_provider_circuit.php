<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->boolean('shared_wallet_enabled')->default(false)->after('owner_id');
            $table->decimal('wallet_balance', 14, 2)->default(0)->after('shared_wallet_enabled');
            $table->boolean('require_approval')->default(false)->after('wallet_balance');
            $table->decimal('approval_threshold', 14, 2)->nullable()->after('require_approval');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->boolean('use_shared_wallet')->default(true)->after('role');
            $table->boolean('can_spend')->default(true)->after('use_shared_wallet');
            $table->decimal('spend_limit', 14, 2)->nullable()->after('can_spend');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->after('user_id')->constrained('teams')->nullOnDelete();
            $table->decimal('discount_amount', 12, 2)->default(0)->after('amount');
            $table->string('promo_code', 40)->nullable()->after('discount_amount');
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->string('kind', 20)->default('wallet_bonus')->after('description');
            $table->string('service', 20)->default('all')->after('kind');
            $table->decimal('min_amount', 12, 2)->nullable()->after('value');
            $table->decimal('max_discount', 12, 2)->nullable()->after('min_amount');
            $table->boolean('first_purchase_only')->default(false)->after('max_discount');
            $table->unsignedInteger('per_user_limit')->default(1)->after('max_uses');
            $table->timestamp('starts_at')->nullable()->after('expires_at');
        });

        Schema::table('promo_redemptions', function (Blueprint $table) {
            $table->decimal('amount_before', 12, 2)->nullable()->after('bonus_amount');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('amount_before');
            $table->string('service', 20)->nullable()->after('discount_amount');
            $table->string('order_id', 64)->nullable()->after('service');
            $table->unsignedBigInteger('transaction_id')->nullable()->after('order_id');
            // Add a normal index first: MySQL will not drop the unique index
            // while it is the only one backing the promo_code_id foreign key.
            $table->index(['promo_code_id', 'user_id']);
            $table->dropUnique(['promo_code_id', 'user_id']);
        });

        Schema::create('team_wallet_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('direction', 10);
            $table->decimal('amount', 14, 2);
            $table->decimal('balance_after', 14, 2);
            $table->string('description', 255);
            $table->string('reference', 80)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['team_id', 'created_at']);
        });

        Schema::create('team_wallet_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('service', 20)->default('all');
            $table->decimal('amount', 14, 2);
            $table->string('status', 20)->default('pending');
            $table->text('note')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('consumed_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['team_id', 'status']);
            $table->index(['user_id', 'status', 'service']);
        });

        Schema::table('provider_health', function (Blueprint $table) {
            $table->timestamp('cooldown_until')->nullable()->after('last_success_at');
            $table->text('last_error')->nullable()->after('cooldown_until');
        });
    }

    public function down(): void
    {
        Schema::table('provider_health', function (Blueprint $table) {
            $table->dropColumn(['cooldown_until', 'last_error']);
        });

        Schema::dropIfExists('team_wallet_requests');
        Schema::dropIfExists('team_wallet_entries');

        Schema::table('promo_redemptions', function (Blueprint $table) {
            $table->unique(['promo_code_id', 'user_id']);
            $table->dropIndex(['promo_code_id', 'user_id']);
            $table->dropColumn(['amount_before', 'discount_amount', 'service', 'order_id', 'transaction_id']);
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->dropColumn(['kind', 'service', 'min_amount', 'max_discount', 'first_purchase_only', 'per_user_limit', 'starts_at']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('team_id');
            $table->dropColumn(['discount_amount', 'promo_code']);
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn(['use_shared_wallet', 'can_spend', 'spend_limit']);
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['shared_wallet_enabled', 'wallet_balance', 'require_approval', 'approval_threshold']);
        });
    }
};
