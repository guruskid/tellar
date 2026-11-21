<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Reconciliation - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .recon-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .recon-hero h1 { color: #fff !important; }
        .recon-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .recon-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .recon-panel { border: 1px solid #e6ebf2; }
        .recon-table { min-width: 600px; }
        .recon-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .recon-table tbody tr:last-child td { border-bottom: 0; }
        .recon-warning { border-left: 3px solid #f0ad4e; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'reconciliation'])</aside>
            <section class="col-lg-9">
                <div class="recon-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="recon-icon"><i class="fas fa-scale-balanced" aria-hidden="true"></i></span>
                        <div>
                            <span class="small fw-semibold text-uppercase">Finance operations</span>
                            <h1 class="h2 mb-1">Payment reconciliation</h1>
                            <p class="text-muted mb-0">Compare provider receipts with wallet top-up transactions.</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="recon-panel bg-white shadow-md rounded p-3 h-100 border-start border-primary border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Payment receipts</span>
                                <i class="fas fa-receipt text-primary" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-1">{{ number_format($receiptSummary->sum('total')) }}</div>
                            <small class="text-muted">₦{{ number_format((float) $receiptSummary->sum('amount'), 2) }} total recorded</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="recon-panel bg-white shadow-md rounded p-3 h-100 border-start border-warning border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Top-ups without a receipt</span>
                                <i class="fas fa-triangle-exclamation text-warning" aria-hidden="true"></i>
                            </div>
                            <div class="h3 mb-1">{{ number_format($unmatchedTransactions->count()) }}</div>
                            <small class="text-muted">₦{{ number_format((float) $unmatchedTransactions->sum('amount'), 2) }} across listed top-ups</small>
                        </div>
                    </div>
                </div>

                <div class="recon-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rounded bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="fas fa-chart-pie" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-0">Receipt summary</h2>
                            <small class="text-muted">Receipt counts and value grouped by provider and status.</small>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle recon-table mb-0">
                            <thead class="table-light"><tr><th>Provider</th><th>Status</th><th class="text-end">Count</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                            @forelse ($receiptSummary as $row)
                                <tr>
                                    <td>{{ $row->provider }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ ucfirst((string) $row->status) }}</span></td>
                                    <td class="text-end">{{ number_format($row->total) }}</td>
                                    <td class="text-end">₦{{ number_format((float) $row->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No payment receipts yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="recon-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rounded bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-0">Recent receipts</h2>
                            <small class="text-muted">Latest provider payment records.</small>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle recon-table mb-0">
                            <thead class="table-light"><tr><th>Reference</th><th>User</th><th>Status</th><th class="text-end">Amount</th><th>Created</th></tr></thead>
                            <tbody>
                            @forelse ($recentReceipts as $receipt)
                                <tr>
                                    <td class="text-break">{{ $receipt->external_reference }}</td>
                                    <td class="text-nowrap">{{ $receipt->user_id ?: '—' }}</td>
                                    <td><span class="badge bg-{{ strtolower((string) $receipt->status) === 'success' ? 'success' : 'secondary' }}">{{ ucfirst((string) $receipt->status) }}</span></td>
                                    <td class="text-end text-nowrap">₦{{ number_format((float) $receipt->amount, 2) }}</td>
                                    <td class="text-nowrap">{{ $receipt->created_at ? \Carbon\Carbon::parse($receipt->created_at)->format('M d, Y H:i') : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No receipts yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="recon-panel recon-warning bg-white shadow-md rounded p-4">
                    <div class="d-flex align-items-start gap-2 mb-3">
                        <span class="rounded bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 36px; height: 36px;">
                            <i class="fas fa-link-slash" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-1">Wallet top-ups without a receipt</h2>
                            <p class="small text-muted mb-0">Review these records to confirm whether a corresponding provider receipt exists.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle recon-table mb-0">
                            <thead class="table-light"><tr><th>Order</th><th>Reference</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                            @forelse ($unmatchedTransactions as $transaction)
                                <tr>
                                    <td class="text-break">{{ $transaction->order_id }}</td>
                                    <td class="text-break">{{ $transaction->reference }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ ucfirst((string) $transaction->status) }}</span></td>
                                    <td class="text-end">₦{{ number_format((float) $transaction->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No unmatched top-ups found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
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
