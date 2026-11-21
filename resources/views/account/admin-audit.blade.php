<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Audit Log - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .audit-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .audit-hero h1 { color: #fff !important; }
        .audit-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .audit-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .audit-panel { border: 1px solid #e6ebf2; }
        .audit-table { min-width: 760px; }
        .audit-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .audit-table tbody tr:last-child td { border-bottom: 0; }
        .audit-detail { max-width: 360px; overflow-wrap: anywhere; }
        .audit-filter-grid .form-control, .audit-filter-grid .form-select { min-width: 0; }
        .audit-filter-grid {
            display: grid;
            grid-template-columns: 2fr 1.25fr 1.25fr 1.6fr 1.35fr 1.35fr;
            gap: .5rem;
        }

        @media (max-width: 991.98px) {
            .audit-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .audit-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'audit'])</aside>
            <section class="col-lg-9">
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="audit-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="audit-icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span>
                        <div>
                            <span class="small fw-semibold text-uppercase">Operations center</span>
                            <h1 class="h2 mb-1">Audit log</h1>
                            <p class="text-muted mb-0">Review system events and monitor provider health.</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="audit-panel bg-white shadow-md rounded p-3 h-100 border-start border-danger border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Open critical</span>
                                <i class="fas fa-circle-exclamation text-danger" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-0 text-dark">{{ number_format($summary['open_critical']) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="audit-panel bg-white shadow-md rounded p-3 h-100 border-start border-warning border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Open warnings</span>
                                <i class="fas fa-triangle-exclamation text-warning" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-0 text-dark">{{ number_format($summary['open_warning']) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="audit-panel bg-white shadow-md rounded p-3 h-100 border-start border-success border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Resolved in 7 days</span>
                                <i class="fas fa-circle-check text-success" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-0 text-dark">{{ number_format($summary['resolved_7d']) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="audit-panel bg-white shadow-md rounded p-3 h-100 border-start border-primary border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Open circuits</span>
                                <i class="fas fa-plug text-primary" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-0 {{ $summary['circuits_open'] > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($summary['circuits_open']) }}</div>
                        </div>
                    </div>
                </div>

                <div class="audit-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Provider health</h2>
                            <p class="small text-muted mb-0">Current provider circuit status and recent errors.</p>
                        </div>
                        <span class="small text-muted">
                            Circuit opens after {{ (int) config('tellar.provider_circuit.failure_threshold', 3) }} consecutive errors;
                            cooldown {{ (int) config('tellar.provider_circuit.cooldown_minutes', 10) }} min.
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle audit-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Provider</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Failures</th>
                                    <th>Last error</th>
                                    <th>Cooldown</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($providers as $provider)
                                @php
                                    $status = strtolower((string) $provider->status);
                                    $badge = $status === 'down' ? 'danger' : ($status === 'degraded' ? 'warning text-dark' : 'success');
                                @endphp
                                <tr>
                                    <td class="fw-500">{{ $provider->provider }}</td>
                                    <td>{{ ucfirst($provider->service) }}</td>
                                    <td><span class="badge bg-{{ $badge }}">{{ ucfirst($status) }}</span></td>
                                    <td>{{ $provider->failure_count }}</td>
                                    <td class="small text-muted text-break" style="max-width: 260px">
                                        {{ $provider->last_error ? \Illuminate\Support\Str::limit($provider->last_error, 120) : '—' }}
                                    </td>
                                    <td class="text-nowrap small">
                                        {{ $provider->cooldown_until ? $provider->cooldown_until->format('M d, H:i') : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.audit.providers.reset', $provider->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Reset</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No provider health records yet. Records appear after the first provider call.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="audit-panel bg-white shadow-md rounded p-3 mb-4">
                    <form method="GET" action="{{ route('admin.audit') }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center"
                                style="width: 30px; height: 30px;">
                                <i class="fas fa-filter" aria-hidden="true"></i>
                            </span>
                            <h2 class="h6 fw-semibold mb-0">Filter events</h2>
                        </div>
                        @if (collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())
                            <span class="badge bg-light text-primary border">Filters applied</span>
                        @endif
                        <div class="d-flex gap-2 ms-auto">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.audit') }}">Clear</a>
                            <button class="btn btn-sm btn-primary px-3" type="submit">
                                <i class="fas fa-filter me-1" aria-hidden="true"></i>Apply
                            </button>
                        </div>
                    </div>

                        <div class="audit-filter-grid align-items-end">
                            <div>
                                <label class="form-label small mb-1" for="audit-q">Keyword</label>
                                <input class="form-control form-control-sm" id="audit-q" name="q"
                                    value="{{ $filters['q'] ?? '' }}" placeholder="Message, event type, or context">
                            </div>
                            <div>
                                <label class="form-label small mb-1" for="audit-severity">Severity</label>
                                <select class="form-select form-select-sm" id="audit-severity" name="severity">
                                    <option value="">All severities</option>
                                    @foreach (['info', 'warning', 'critical'] as $severity)
                                        <option value="{{ $severity }}" @selected(($filters['severity'] ?? '') === $severity)>{{ ucfirst($severity) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label small mb-1" for="audit-status">Status</label>
                                <select class="form-select form-select-sm" id="audit-status" name="status">
                                    <option value="">All statuses</option>
                                    <option value="open" @selected(($filters['status'] ?? '') === 'open')>Open</option>
                                    <option value="resolved" @selected(($filters['status'] ?? '') === 'resolved')>Resolved</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label small mb-1" for="audit-type">Event type</label>
                                <select class="form-select form-select-sm" id="audit-type" name="event_type">
                                    <option value="">All event types</option>
                                    @foreach ($eventTypes as $eventType)
                                        <option value="{{ $eventType }}" @selected(($filters['event_type'] ?? '') === $eventType)>{{ $eventType }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label small mb-1" for="audit-from">From</label>
                                <input class="form-control form-control-sm" id="audit-from" type="date" name="from"
                                    value="{{ $filters['from'] ?? '' }}">
                            </div>
                            <div>
                                <label class="form-label small mb-1" for="audit-to">To</label>
                                <input class="form-control form-control-sm" id="audit-to" type="date" name="to"
                                    value="{{ $filters['to'] ?? '' }}">
                            </div>
                        </div>
                    </form>
                </div>

                <div class="audit-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <div>
                            <h2 class="h5 mb-1">Operational events</h2>
                            <small class="text-muted">Audit records matching the selected filters.</small>
                        </div>
                        <span class="badge bg-light text-dark border px-3 py-2">{{ number_format($events->total()) }} events</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle audit-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Severity</th>
                                    <th>Event</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($events as $event)
                                @php
                                    $severity = strtolower((string) $event->severity);
                                    $badge = $severity === 'critical'
                                        ? 'danger'
                                        : ($severity === 'warning' ? 'warning text-dark' : 'secondary');
                                    $context = is_string($event->context)
                                        ? $event->context
                                        : ($event->context ? json_encode($event->context, JSON_UNESCAPED_SLASHES) : '');
                                @endphp
                                <tr>
                                    <td class="text-nowrap">
                                        {{ $event->occurred_at?->format('M d, Y H:i') }}
                                        @if ($event->user)<div class="small text-muted">{{ $event->user->email }}</div>@endif
                                    </td>
                                    <td><span class="badge bg-{{ $badge }}">{{ ucfirst($severity) }}</span></td>
                                    <td class="text-break">{{ $event->event_type }}</td>
                                    <td class="audit-detail">
                                        {{ $event->message }}
                                        @if ($context)
                                            <small class="d-block text-muted">{{ \Illuminate\Support\Str::limit($context, 220) }}</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($event->resolved_at)
                                            <span class="badge bg-success">Resolved</span>
                                            <div class="small text-muted">{{ $event->resolved_at->format('M d, H:i') }}</div>
                                        @else
                                            <span class="badge bg-warning text-dark">Open</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if (! $event->resolved_at)
                                            <form method="POST" action="{{ route('admin.audit.events.resolve', $event->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-success" type="submit">Resolve</button>
                                            </form>
                                        @else
                                            <span class="small text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No events match these filters.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $events->links() }}</div>
                </div>
            </section>
        </div>
    </main>
    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
</body>
</html>
