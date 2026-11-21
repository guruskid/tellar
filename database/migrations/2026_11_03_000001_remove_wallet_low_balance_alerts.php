<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = array_values(array_filter(
            ['low_balance_threshold', 'low_balance_alerted_at'],
            fn (string $column) => Schema::hasColumn('wallets', $column)
        ));

        if ($columns !== []) {
            Schema::table('wallets', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['low_balance_threshold', 'low_balance_alerted_at'],
            fn (string $column) => ! Schema::hasColumn('wallets', $column)
        ));

        if ($columns === []) {
            return;
        }

        Schema::table('wallets', function (Blueprint $table) use ($columns) {
            if (in_array('low_balance_threshold', $columns, true)) {
                $table->unsignedInteger('low_balance_threshold')->nullable();
            }

            if (in_array('low_balance_alerted_at', $columns, true)) {
                $table->timestamp('low_balance_alerted_at')->nullable();
            }
        });
    }
};
