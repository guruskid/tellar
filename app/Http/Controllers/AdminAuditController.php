<?php

namespace App\Http\Controllers;

use App\Models\OperationalEvent;
use App\Models\ProviderHealth;
use App\Services\OperationalEventRecorder;
use App\Services\ProviderHealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuditController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'severity' => 'nullable|in:info,warning,critical',
            'event_type' => 'nullable|string|max:80',
            'status' => 'nullable|in:open,resolved',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);

        $query = OperationalEvent::query()->with('user:id,email');

        if (! empty($filters['q'])) {
            $search = '%' . $filters['q'] . '%';
            $query->where(function ($query) use ($search) {
                $query->where('message', 'like', $search)
                    ->orWhere('event_type', 'like', $search)
                    ->orWhere('context', 'like', $search);
            });
        }

        if (! empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (! empty($filters['event_type'])) {
            $query->where('event_type', $filters['event_type']);
        }

        if (($filters['status'] ?? null) === 'open') {
            $query->whereNull('resolved_at');
        } elseif (($filters['status'] ?? null) === 'resolved') {
            $query->whereNotNull('resolved_at');
        }

        if (! empty($filters['from'])) {
            $query->where('occurred_at', '>=', $filters['from'] . ' 00:00:00');
        }

        if (! empty($filters['to'])) {
            $query->where('occurred_at', '<=', $filters['to'] . ' 23:59:59');
        }

        $events = $query->latest('occurred_at')->paginate(40)->withQueryString();

        $eventTypes = OperationalEvent::query()
            ->select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');

        $summary = [
            'open_critical' => OperationalEvent::whereNull('resolved_at')->where('severity', 'critical')->count(),
            'open_warning' => OperationalEvent::whereNull('resolved_at')->where('severity', 'warning')->count(),
            'resolved_7d' => OperationalEvent::whereNotNull('resolved_at')->where('resolved_at', '>=', now()->subDays(7))->count(),
            'circuits_open' => ProviderHealth::where('status', 'down')
                ->where(fn ($query) => $query->whereNull('cooldown_until')->orWhere('cooldown_until', '>', now()))
                ->count(),
        ];

        $providers = app(ProviderHealthService::class)->statuses();

        return view('account.admin-audit', compact('events', 'eventTypes', 'summary', 'providers', 'filters'));
    }

    public function resolve($id)
    {
        $event = OperationalEvent::findOrFail($id);

        if (! $event->resolved_at) {
            $event->update(['resolved_by' => Auth::id(), 'resolved_at' => now()]);

            app(OperationalEventRecorder::class)->record(
                'audit.event_resolved',
                'An operational event was marked as resolved.',
                ['event_id' => $event->id, 'event_type' => $event->event_type, 'admin_id' => Auth::id()],
                'info',
                Auth::id()
            );
        }

        return back()->with('status', 'Event marked as resolved.');
    }

    public function resetProvider($id)
    {
        $health = ProviderHealth::findOrFail($id);

        app(ProviderHealthService::class)->reset($health->provider, $health->service);

        app(OperationalEventRecorder::class)->record(
            'provider.circuit_reset',
            'A provider circuit breaker was manually reset.',
            [
                'provider' => $health->provider,
                'service' => $health->service,
                'admin_id' => Auth::id(),
            ],
            'info',
            Auth::id()
        );

        return back()->with('status', 'Provider marked healthy. The circuit will be closed.');
    }
}
