<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>My eSIMs - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .esim-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .esim-hero h1 { color: #fff !important; }
        .esim-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .esim-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .esim-card { border: 1px solid #e6ebf2; }
        .esim-number { font-size: 1.15rem; letter-spacing: .02em; }
        .esim-stat { min-width: 7rem; }
        @media (max-width: 575.98px) { .esim-stat { min-width: 0; } }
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
                <div class="esim-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="esim-icon"><i class="fas fa-sim-card" aria-hidden="true"></i></span>
                            <div>
                                <h1 class="h2 mb-1">My eSIMs</h1>
                                <p class="text-muted mb-0">Manage your lines, review plan details, and find installation information.</p>
                            </div>
                        </div>
                        <a href="{{ route('esim') }}" class="btn btn-light text-primary fw-semibold"><i class="fas fa-plus me-1" aria-hidden="true"></i>Browse plans</a>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

                @forelse ($esims as $esim)
                    @php
                        $statusClass = match ($esim->status) {
                            'active' => 'success',
                            'suspended' => 'warning',
                            'expired', 'cancelled' => 'secondary',
                            default => 'secondary',
                        };
                    @endphp
                    <article class="esim-card bg-white shadow-md rounded p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="esim-icon bg-light text-primary"><i class="fas fa-sim-card" aria-hidden="true"></i></span>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <h2 class="h5 mb-0">{{ $esim->plan?->name ?: 'eSIM' }}</h2>
                                        <span class="badge bg-{{ $statusClass }}">{{ ucfirst($esim->status) }}</span>
                                    </div>
                                    <div class="esim-number fw-semibold">{{ $esim->msisdn ?: 'Number unavailable' }}</div>
                                    <div class="small text-muted mt-1">
                                        {{ $esim->plan?->country ?: 'Country unavailable' }}
                                        @if ($esim->plan?->region) <span class="mx-1">&bull;</span>{{ $esim->plan->region }} @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('account.esims.show', $esim->id) }}" class="btn btn-outline-primary btn-sm">View details<i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                        </div>
                        <div class="d-flex flex-wrap gap-4 border-top mt-3 pt-3">
                            <div class="esim-stat">
                                <span class="small text-muted d-block">Data allowance</span>
                                <strong>{{ $esim->plan?->data_mb ? number_format($esim->plan->data_mb / 1024, 2) . ' GB' : '—' }}</strong>
                            </div>
                            <div class="esim-stat">
                                <span class="small text-muted d-block">Validity</span>
                                <strong>{{ $esim->plan?->validity_days ? $esim->plan->validity_days . ' days' : '—' }}</strong>
                            </div>
                            <div class="esim-stat">
                                <span class="small text-muted d-block">Expires</span>
                                <strong>{{ $esim->expires_at?->format('M d, Y') ?: '—' }}</strong>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="esim-card bg-white shadow-md rounded p-5 text-center">
                        <span class="esim-icon bg-light text-primary mb-3"><i class="fas fa-sim-card fa-lg" aria-hidden="true"></i></span>
                        <h2 class="h5">No eSIMs yet</h2>
                        <p class="text-muted mb-3">Browse the available plans and choose an eSIM for your next trip.</p>
                        <a href="{{ route('esim') }}" class="btn btn-primary"><i class="fas fa-globe me-1" aria-hidden="true"></i>Browse eSIM plans</a>
                    </div>
                @endforelse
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
