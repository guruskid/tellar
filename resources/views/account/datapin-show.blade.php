<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>DataPin Details - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .pin-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .pin-hero h1 { color: #fff !important; }
        .pin-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .pin-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .pin-card, .pin-wallet, .pin-history { border: 1px solid #e6ebf2; }
        .pin-code-box { background: #f3f7fc; border: 1px dashed #b6c8dc; border-radius: .75rem; }
        .pin-code { letter-spacing: .12em; overflow-wrap: anywhere; }
        .pin-detail { border: 1px solid #e9edf2; border-radius: .65rem; padding: .8rem; height: 100%; }
        .pin-wallet-row + .pin-wallet-row { border-top: 1px solid #e9edf2; }
        .pin-wallet-total { background: #f4f8fc; border-radius: .65rem; }
        .pin-table { min-width: 620px; }
        .pin-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .pin-table tbody tr:last-child td { border-bottom: 0; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'datapin'])</aside>
            <section class="col-lg-9">
                <div class="pin-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pin-mark"><i class="fas fa-ticket" aria-hidden="true"></i></span>
                            <div>
                                <div class="small text-uppercase fw-semibold">Data voucher · PIN ending {{ $pin->code_suffix }}</div>
                                <h1 class="h2 mt-1 mb-1">DataPin details</h1>
                                <p class="text-muted mb-0">Review voucher status, usage, and wallet activity.</p>
                            </div>
                        </div>
                        <a href="{{ route('account.datapin') }}" class="btn btn-light btn-sm d-inline-flex align-items-center gap-2">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                            <span>Back to DataPins</span>
                        </a>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-lg-7">
                        <div class="pin-card bg-white shadow-md rounded p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="pin-mark bg-light text-primary"><i class="fas fa-wifi" aria-hidden="true"></i></span>
                                    <div>
                                        <div class="text-muted small text-uppercase fw-semibold">Voucher plan</div>
                                        <h2 class="h4 mb-0">{{ $pin->datasize ?: 'Data voucher' }}</h2>
                                    </div>
                                </div>
                                <span class="badge rounded-pill bg-{{ $pin->status === 'unused' ? 'success' : 'secondary' }} px-3 py-2">
                                    {{ ucfirst($pin->status) }}
                                </span>
                            </div>

                            <div class="pin-code-box p-3 p-md-4 mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="text-muted small text-uppercase fw-semibold mb-2">PIN code</div>
                                        @if ($code)
                                            <code class="pin-code fs-4 fw-semibold" id="pin-code">{{ $code }}</code>
                                        @else
                                            <span class="text-muted">Code unavailable.</span>
                                        @endif
                                    </div>
                                    @if ($code)
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('pin-code').textContent.trim())" aria-label="Copy PIN code">
                                            <i class="fas fa-copy me-1" aria-hidden="true"></i>Copy PIN
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="pin-detail">
                                        <div class="text-muted small mb-1">Redemptions</div>
                                        <div class="fw-semibold">{{ $pin->redemption_count }} of {{ $pin->max_redemptions }} used</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pin-detail">
                                        <div class="text-muted small mb-1">Price per redemption</div>
                                        <div class="fw-semibold">NGN {{ number_format((float) $pin->price) }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pin-detail">
                                        <div class="text-muted small mb-1">Expires</div>
                                        <div class="fw-semibold">{{ $pin->expires_at?->format('M d, Y') ?: '—' }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pin-detail">
                                        <div class="text-muted small mb-1">Created</div>
                                        <div class="fw-semibold">{{ $pin->created_at?->format('M d, Y') ?: '—' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="pin-wallet bg-white shadow-md rounded p-4 h-100">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="fas fa-wallet text-primary" aria-hidden="true"></i>
                                <h2 class="h5 mb-0">Wallet summary</h2>
                            </div>
                            <div class="pin-wallet-total d-flex justify-content-between align-items-center gap-3 p-3 mb-2">
                                <span class="text-muted">Amount withdrawn</span>
                                <span class="fw-semibold text-end">NGN {{ number_format((float) $pin->price * $pin->max_redemptions) }}</span>
                            </div>
                            <div class="pin-wallet-row d-flex justify-content-between gap-3 py-3">
                                <span class="text-muted">Refunded to date</span>
                                <span class="fw-semibold text-end">NGN {{ number_format((float) $pin->refunded_amount) }}</span>
                            </div>
                            <div class="pin-wallet-row d-flex justify-content-between gap-3 py-3">
                                <span class="text-muted">Refundable at expiry</span>
                                <span class="fw-semibold text-end">NGN {{ number_format($pin->status === 'unused' ? (float) $pin->price * $pin->remainingRedemptions() : 0) }}</span>
                            </div>
                            <p class="small text-muted mb-0 mt-2"><i class="fas fa-circle-info me-1" aria-hidden="true"></i>Unused redemption value is refunded to your wallet when the DataPin expires.</p>
                        </div>
                    </div>
                </div>

                <div class="pin-history bg-white shadow-md rounded p-4">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Redemption history</h2>
                            <p class="small text-muted mb-0">Phone numbers and charges recorded for this DataPin.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ $pin->redemptions->count() }} total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle pin-table mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Phone number</th>
                                    <th>Network</th>
                                    <th>Price charged</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($pin->redemptions as $i => $redemption)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $redemption->phone }}</td>
                                    <td>{{ $redemption->network }}</td>
                                    <td>NGN {{ number_format((float) $redemption->price) }}</td>
                                    <td class="text-nowrap">{{ $redemption->created_at?->format('M d, Y H:i') ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No redemptions yet.</td></tr>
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
