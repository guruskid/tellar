<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Operations &amp; Reconciliation - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .operations-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .operations-hero h1 { color: #fff !important; }
        .operations-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .operations-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .operations-summary { min-width: 7rem; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.1); border-radius: .75rem; }
        .operations-panel { border: 1px solid #e6ebf2; scroll-margin-top: 1rem; }
        .operations-table { min-width: 720px; }
        .operations-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .operations-table tbody tr:last-child td { border-bottom: 0; }
        .operations-section-icon { width: 2.5rem; height: 2.5rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .65rem; background: #edf3fb; color: #2254a2; flex: 0 0 auto; }
        .operations-context { max-width: 360px; overflow-wrap: anywhere; }
        .operations-alert-row td { vertical-align: top; }
        .operations-recovery-warning { border-left: 3px solid #f0ad4e; }
        .operations-rate { min-width: 7rem; }
        .operations-rate .progress { height: .4rem; }
        @media (max-width: 575.98px) { .operations-summary { flex: 1 1 calc(50% - .5rem); } }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner-chase">
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
            </div>
        </div>
    </div>
    <!-- Preloader End -->

<div id="main-wrapper">

    <!-- Header -->
    <header id="header">
        <div class="container">
            <div class="header-row">
                <div class="header-column justify-content-start">
                    <div class="logo me-2 me-lg-3">
                        <a href="{{ route('home') }}"><img src="{{ URL('images/logo.png') }}" alt="Tellar" width="120"></a>
                    </div>
                </div>
                <div class="header-column justify-content-end">
                    @include('partials.public-navigation')
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
                        <span></span><span></span><span></span>
                    </button>
                    <nav class="login-signup navbar navbar-expand">
                        <ul class="navbar-nav">
                            <li><a class="btn btn-sm btn-primary" href="{{ route('account') }}">Dashboard</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                @include('account.partials.admin-navigation', ['active' => 'operations'])
            </aside>

            <section class="col-lg-9">
                <div class="operations-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="operations-icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></span>
                            <div>
                                <span class="small fw-semibold text-uppercase">Operations center</span>
                                <h1 class="h2 mb-1">Operations &amp; recovery</h1>
                                <p class="text-muted mb-0">Review alerts, recover DataPins, and monitor payment activity.</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.reconciliation') }}" class="btn btn-light text-primary fw-semibold"><i class="fas fa-scale-balanced me-1" aria-hidden="true"></i>Reconciliation</a>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a class="operations-summary px-3 py-2 text-decoration-none text-white" href="#operational-alerts">
                            <span class="small d-block text-muted">Alert records</span>
                            <strong>{{ number_format($events->total()) }}</strong>
                        </a>
                        <a class="operations-summary px-3 py-2 text-decoration-none text-white" href="#datapin-recovery">
                            <span class="small d-block text-muted">PINs to review</span>
                            <strong>{{ number_format($pins->total()) }}</strong>
                        </a>
                        <a class="operations-summary px-3 py-2 text-decoration-none text-white" href="#vendor-reliability">
                            <span class="small d-block text-muted">Services tracked</span>
                            <strong>{{ number_format($vendorReliability->count()) }}</strong>
                        </a>
                        <a class="operations-summary px-3 py-2 text-decoration-none text-white" href="#payment-receipts">
                            <span class="small d-block text-muted">Recent receipts</span>
                            <strong>{{ number_format($receipts->count()) }}</strong>
                        </a>
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ============ OPERATIONAL ALERTS ============ --}}
                <div id="operational-alerts" class="operations-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2 mb-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="operations-section-icon"><i class="fas fa-bell" aria-hidden="true"></i></span>
                            <div>
                                <h2 class="h5 mb-1">Operational alerts</h2>
                                <p class="small text-muted mb-0">Audit history and issues requiring review.</p>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border">{{ number_format($events->total()) }} records</span>
                    </div>
                    <div class="alert alert-warning py-2 px-3 small mb-3">
                        <i class="fas fa-circle-info me-1" aria-hidden="true"></i>
                        Resolve alerts only after confirming the underlying issue is fixed.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle operations-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Severity</th>
                                    <th>Event</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                    <th><span class="visually-hidden">Actions</span></th>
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
                                    <tr class="operations-alert-row">
                                        <td class="text-nowrap">{{ $event->occurred_at?->format('M d, Y H:i') ?: '—' }}</td>
                                        <td><span class="badge bg-{{ $badge }}">{{ ucfirst($severity) }}</span></td>
                                        <td class="fw-semibold">{{ $event->event_type }}</td>
                                        <td class="operations-context">
                                            {{ $event->message }}
                                            @if ($context)
                                                <small class="d-block text-muted text-break">{{ \Illuminate\Support\Str::limit($context, 200) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $event->resolved_at ? 'success' : 'warning text-dark' }}">
                                                {{ $event->resolved_at ? 'Resolved' : 'Open' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if (!$event->resolved_at)
                                                <form method="POST"
                                                    action="{{ route('admin.operations.events.resolve', $event->id) }}"
                                                    data-once data-confirm="Mark this alert as resolved? Only do this after confirming the issue is fixed.">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-check me-1" aria-hidden="true"></i>Resolve</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-5"><i class="fas fa-circle-check fa-2x d-block mb-3" aria-hidden="true"></i>No operational alerts recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $events->links() }}
                </div>

                {{-- ============ DATAPIN RECOVERY ============ --}}
                <div id="datapin-recovery" class="operations-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2 mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="operations-section-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="fas fa-rotate" aria-hidden="true"></i>
                                </span>
                                <h2 class="h5 mb-0">DataPin recovery queue</h2>
                            </div>
                            <p class="small text-muted mb-0">Confirm the vendor outcome before refunding or marking a PIN as delivered.</p>
                        </div>
                        <span class="badge bg-warning text-dark px-3 py-2">{{ number_format($pins->total()) }} need review</span>
                    </div>
                    <div class="alert alert-light border operations-recovery-warning small mb-3">
                        <i class="fas fa-triangle-exclamation text-warning me-1" aria-hidden="true"></i>
                        Recovery actions are audited. Refund only after confirming that no data was delivered.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle operations-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer</th>
                                    <th>PIN</th>
                                    <th>Plan</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Purchase order</th>
                                    <th>Recovery</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pins as $pin)
                                    <tr>
                                        <td class="text-break">{{ $pin->user?->email ?? 'Unknown' }}</td>
                                        <td class="text-nowrap"><code>&bull;&bull;&bull;&bull; {{ $pin->code_suffix }}</code></td>
                                        <td>
                                            {{ $pin->network }} {{ $pin->datasize }}
                                            <small class="d-block text-muted">&#8358;{{ number_format((float) $pin->price, 2) }}</small>
                                        </td>
                                        <td class="text-nowrap">{{ $pin->redeemed_phone ?: '—' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $pin->status === 'failed' ? 'danger' : 'warning text-dark' }}">
                                                {{ ucfirst((string) $pin->status) }}
                                            </span>
                                        </td>
                                        <td class="text-break">{{ $pin->purchase_order_id ?: '—' }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                <form method="POST"
                                                    action="{{ route('admin.operations.datapin.recover', $pin->id) }}"
                                                    data-once data-confirm="Refund this PIN only after confirming no data was delivered. Continue?">
                                                    @csrf
                                                    <input type="hidden" name="action" value="refund">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-rotate-left me-1" aria-hidden="true"></i>Refund</button>
                                                </form>
                                                <form method="POST"
                                                    action="{{ route('admin.operations.datapin.recover', $pin->id) }}"
                                                    data-once data-confirm="Confirm the provider delivered this DataPin?">
                                                    @csrf
                                                    <input type="hidden" name="action" value="confirm_redeemed">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-check me-1" aria-hidden="true"></i>Confirm delivered</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-5"><i class="fas fa-circle-check fa-2x d-block mb-3" aria-hidden="true"></i>No DataPins require recovery.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $pins->links() }}
                </div>

                {{-- ============ VENDOR RELIABILITY ============ --}}
                <div id="vendor-reliability" class="operations-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-start gap-2 mb-3">
                        <span class="operations-section-icon bg-info bg-opacity-10 text-info">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-1">Vendor reliability</h2>
                            <p class="small text-muted mb-0">Transaction outcomes over the last 30 days, not provider uptime or response time.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle operations-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Orders</th>
                                    <th>Successful</th>
                                    <th>Failed</th>
                                    <th>Success rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($vendorReliability as $vendor)
                                    <tr>
                                        <td class="fw-semibold">{{ $vendor['service'] }}</td>
                                        <td>{{ number_format($vendor['total']) }}</td>
                                        <td>{{ number_format($vendor['successful']) }}</td>
                                        <td>{{ number_format($vendor['failed']) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2 operations-rate">
                                                <div class="progress flex-grow-1" role="progressbar" aria-label="Success rate" aria-valuenow="{{ $vendor['success_rate'] }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-{{ $vendor['success_rate'] < 80 ? 'warning' : 'success' }}" style="width: {{ $vendor['success_rate'] }}%"></div>
                                                </div>
                                                <span class="small fw-semibold">{{ $vendor['success_rate'] }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="fas fa-chart-line fa-2x d-block mb-3" aria-hidden="true"></i>No recent transactions.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ============ PAYMENT RECEIPTS ============ --}}
                <div id="payment-receipts" class="operations-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex align-items-start gap-2 mb-3">
                        <span class="operations-section-icon bg-success bg-opacity-10 text-success">
                            <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-1">Recent payment receipts</h2>
                            <p class="small text-muted mb-0">Latest provider receipts and their linked transactions.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle operations-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Provider</th>
                                    <th>Reference</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Transaction</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($receipts as $receipt)
                                    <tr>
                                        <td class="text-nowrap">{{ $receipt->created_at ? \Carbon\Carbon::parse($receipt->created_at)->format('M d, Y H:i') : '—' }}</td>
                                        <td>{{ $receipt->provider }}</td>
                                        <td class="text-break">{{ $receipt->external_reference }}</td>
                                        <td class="text-nowrap">{{ $receipt->user_id ?: '—' }}</td>
                                        <td class="text-nowrap">&#8358;{{ number_format((float) $receipt->amount, 2) }}</td>
                                        <td><span class="badge bg-{{ strtolower((string) $receipt->status) === 'success' ? 'success' : 'secondary' }}">{{ ucfirst((string) $receipt->status) }}</span></td>
                                        <td class="text-nowrap">{{ $receipt->transaction_id ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-5"><i class="fas fa-file-invoice-dollar fa-2x d-block mb-3" aria-hidden="true"></i>No payment receipts yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted mb-0">The scheduled reconciliation command checks for stale receipts and missing ledger links and raises alerts here.</p>
                </div>
            </section>
        </div>
    </main>

    @include('account.partials.footer')
</div>
<!-- Document Wrapper end -->

<!-- Back to Top -->
<a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
        class="fa fa-chevron-up"></i></a>

<!-- Script -->
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
<script>
    // Confirm risky actions and block double submits (important for refunds).
    document.querySelectorAll('form[data-once]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                e.preventDefault();
                return;
            }
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
            });
        });
    });

    // If the user comes back with the Back button, the page can be restored with
    // its buttons still disabled. Re-enable them.
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-once]').forEach(function (form) {
            form.dataset.submitting = '0';
            form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
                btn.disabled = false;
            });
        });
    });
</script>
</body>

</html>