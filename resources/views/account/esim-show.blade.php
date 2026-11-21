<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>eSIM Details - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .esim-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .esim-hero h1 { color: #fff !important; }
        .esim-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .esim-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .esim-panel { border: 1px solid #e6ebf2; }
        .esim-qr { width: min(100%, 240px); }
        .esim-value { overflow-wrap: anywhere; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'esims'])</aside>
            <section class="col-lg-9">
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->has('esim'))<div class="alert alert-danger">{{ $errors->first('esim') }}</div>@endif

                @php
                    $statusClass = match ($esim->status) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'expired', 'cancelled' => 'secondary',
                        default => 'secondary',
                    };
                @endphp
                <div class="esim-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="esim-icon"><i class="fas fa-sim-card" aria-hidden="true"></i></span>
                            <div>
                                <span class="small text-uppercase fw-semibold">eSIM details</span>
                                <h1 class="h2 mb-1">{{ $esim->plan?->name ?: 'eSIM' }}</h1>
                                <p class="text-muted mb-0">{{ $esim->plan?->country ?: 'Country unavailable' }}@if ($esim->plan?->region) <span class="mx-1">&bull;</span>{{ $esim->plan->region }}@endif</p>
                            </div>
                        </div>
                        <span class="badge bg-{{ $statusClass }} fs-6">{{ ucfirst($esim->status) }}</span>
                    </div>
                </div>

                <div class="esim-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <h2 class="h5 mb-1">Line controls</h2>
                            <p class="small text-muted mb-0">Manage service status or extend your plan.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($esim->status === 'active')
                                <form method="POST" action="{{ route('account.esims.suspend', $esim->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-warning"><i class="fas fa-pause me-1" aria-hidden="true"></i>Suspend</button>
                                </form>
                            @elseif ($esim->status === 'suspended')
                                <form method="POST" action="{{ route('account.esims.resume', $esim->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success"><i class="fas fa-play me-1" aria-hidden="true"></i>Resume</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('account.esims.renew', $esim->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-rotate me-1" aria-hidden="true"></i>Renew · NGN {{ number_format((float) ($esim->plan?->price ?? 0), 2) }}
                                </button>
                            </form>
                            @if ($esim->qr_code_url)
                                <a href="{{ $esim->qr_code_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary">
                                    <i class="fas fa-qrcode me-1" aria-hidden="true"></i>Open QR
                                </a>
                            @endif
                        </div>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Renewal charges your wallet at the plan price. Suspending stops line usage until you resume it.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="esim-panel bg-white shadow-md rounded p-4 h-100">
                            <h2 class="h5 mb-3">Line and plan details</h2>
                            <dl class="row mb-0">
                                <dt class="col-5 text-muted">Phone number</dt>
                                <dd class="col-7 fw-semibold">{{ $esim->msisdn ?: '—' }}</dd>
                                <dt class="col-5 text-muted">ICCID</dt>
                                <dd class="col-7 small esim-value">{{ $esim->iccid ?: '—' }}</dd>
                                <dt class="col-5 text-muted">Activation code</dt>
                                <dd class="col-7 small esim-value">{{ $esim->activation_code ?: '—' }}</dd>
                                <dt class="col-5 text-muted">Data allowance</dt>
                                <dd class="col-7">{{ $esim->plan?->data_mb ? number_format($esim->plan->data_mb / 1024, 2) . ' GB' : '—' }}</dd>
                                <dt class="col-5 text-muted">Voice</dt>
                                <dd class="col-7">{{ $esim->plan?->voice_minutes ?? 0 }} mins</dd>
                                <dt class="col-5 text-muted">SMS</dt>
                                <dd class="col-7">{{ $esim->plan?->sms_count ?? 0 }}</dd>
                                <dt class="col-5 text-muted">Validity</dt>
                                <dd class="col-7">{{ $esim->plan?->validity_days ? $esim->plan->validity_days . ' days' : '—' }}</dd>
                                <dt class="col-5 text-muted">Activated</dt>
                                <dd class="col-7">{{ $esim->activated_at?->format('M d, Y H:i') ?: '—' }}</dd>
                                <dt class="col-5 text-muted">Expires</dt>
                                <dd class="col-7">{{ $esim->expires_at?->format('M d, Y') ?: '—' }}</dd>
                                <dt class="col-5 text-muted">Price paid</dt>
                                <dd class="col-7">NGN {{ number_format((float) $esim->price, 2) }}</dd>
                            </dl>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="esim-panel bg-white shadow-md rounded p-4 text-center h-100">
                            <span class="esim-icon bg-light text-primary mb-3"><i class="fas fa-qrcode fa-lg" aria-hidden="true"></i></span>
                            <h2 class="h5 mb-2">Install your eSIM</h2>
                            @if ($esim->qr_code_url)
                                <img src="{{ $esim->qr_code_url }}" alt="eSIM installation QR code" class="esim-qr img-fluid rounded">
                                <p class="small text-muted mt-3 mb-0">Scan this code in your device's mobile or eSIM settings. You can also enter the activation code manually.</p>
                            @else
                                <p class="small text-muted mb-0">The installation QR code is not available for this eSIM.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('account.esims') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to my eSIMs</a>
                    <a href="{{ route('esim') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>Browse plans</a>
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
