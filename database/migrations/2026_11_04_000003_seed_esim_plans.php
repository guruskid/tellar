<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $plans = [
            ['provider' => 'sandbox', 'code' => 'US-NUMBER-1GB', 'name' => 'US Number - 1GB Data + Voice + SMS', 'country' => 'United States', 'region' => 'North America', 'data_mb' => 1024, 'voice_minutes' => 100, 'sms_count' => 50, 'validity_days' => 30, 'price' => 15.00, 'active' => true],
            ['provider' => 'sandbox', 'code' => 'UK-NUMBER-5GB', 'name' => 'UK Number - 5GB Data + Voice + SMS', 'country' => 'United Kingdom', 'region' => 'Europe', 'data_mb' => 5120, 'voice_minutes' => 300, 'sms_count' => 200, 'validity_days' => 30, 'price' => 25.00, 'active' => true],
            ['provider' => 'sandbox', 'code' => 'GLOBAL-10GB', 'name' => 'Global Bundle - 10GB Data + Voice + SMS', 'country' => 'Global', 'region' => 'Global', 'data_mb' => 10240, 'voice_minutes' => 500, 'sms_count' => 300, 'validity_days' => 30, 'price' => 45.00, 'active' => true],
            ['provider' => 'sandbox', 'code' => 'NG-TRAVEL-3GB', 'name' => 'Nigeria Travel eSIM - 3GB Data', 'country' => 'Nigeria', 'region' => 'Africa', 'data_mb' => 3072, 'voice_minutes' => 0, 'sms_count' => 0, 'validity_days' => 15, 'price' => 12.00, 'active' => true],
            ['provider' => 'sandbox', 'code' => 'EU-2GB-VOICE', 'name' => 'Europe eSIM - 2GB + 50 Mins + 20 SMS', 'country' => 'Europe', 'region' => 'Europe', 'data_mb' => 2048, 'voice_minutes' => 50, 'sms_count' => 20, 'validity_days' => 14, 'price' => 18.00, 'active' => true],
        ];

        foreach ($plans as $plan) {
            DB::table('esim_plans')->updateOrInsert(['code' => $plan['code']], $plan + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('esim_plans')->truncate();
    }
};
