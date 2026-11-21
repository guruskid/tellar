<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function show()
    {
        $checks = [];
        $healthy = true;

        try {
            DB::select('select 1');
            $checks['database'] = 'ok';
        } catch (\Throwable $exception) {
            $checks['database'] = 'error';
            $healthy = false;
        }

        try {
            Cache::put('health:check', 'ok', 10);
            $checks['cache'] = Cache::get('health:check') === 'ok' ? 'ok' : 'error';
        } catch (\Throwable $exception) {
            $checks['cache'] = 'error';
            $healthy = false;
        }

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $healthy ? 200 : 503);
    }

    public function page()
    {
        $statuses = app(\App\Services\ProviderHealthService::class)->statuses();

        return view('service-status', compact('statuses'));
    }
}
