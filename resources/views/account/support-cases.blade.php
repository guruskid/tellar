<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Support cases - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .support-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .support-hero h1 { color: #fff !important; }
        .support-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .support-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .support-case { border: 1px solid #e6ebf2; }
        .support-case-meta { color: #687386; font-size: .875rem; }
        .support-response { border-left: 3px solid #2254a2; background: #f3f7fd; }
        .support-table { min-width: 700px; }
        .support-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'support-cases'])</aside>
            <section class="col-lg-9">
                <div class="support-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="support-icon"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
                            <div>
                                <h1 class="h2 mb-1">My support cases</h1>
                                <p class="text-muted mb-0">Track your requests and read replies from Tellar Support.</p>
                            </div>
                        </div>
                        <a href="{{ URL('account/transactions') }}" class="btn btn-light text-primary fw-semibold"><i class="fas fa-receipt me-1" aria-hidden="true"></i>Get help with a transaction</a>
                    </div>
                    <div class="small text-muted mt-3"><i class="fas fa-envelope me-1" aria-hidden="true"></i>We’ll also send status updates and replies to your email.</div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1">Case history</h2>
                        <p class="small text-muted mb-0">{{ number_format($cases->total()) }} {{ $cases->total() === 1 ? 'case' : 'cases' }} in your account</p>
                    </div>
                </div>
                @forelse ($cases as $case)
                    @php
                        $caseBadge = match ($case->status) {
                            'resolved' => 'success',
                            'in_progress' => 'warning text-dark',
                            default => 'secondary',
                        };
                    @endphp
                    <article class="support-case bg-white shadow-md rounded p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <div class="support-case-meta mb-1">
                                    <span class="fw-semibold">Case #{{ $case->id }}</span>
                                    <span class="mx-1">&bull;</span>
                                    Opened {{ $case->created_at?->format('d M Y, H:i') ?: '—' }}
                                </div>
                                <h3 class="h5 mb-1">{{ $case->subject }}</h3>
                                <div class="small text-muted">
                                    Transaction
                                    <span class="fw-semibold text-dark text-break">{{ $case->transaction?->order_id ?? 'General support' }}</span>
                                </div>
                            </div>
                            <span class="badge bg-{{ $caseBadge }} px-3 py-2">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</span>
                        </div>

                        <div class="rounded bg-light p-3 mb-3">
                            <div class="small fw-semibold text-muted mb-1"><i class="fas fa-comment-dots me-1" aria-hidden="true"></i>Your request</div>
                            <p class="mb-0 text-break">{{ $case->message }}</p>
                        </div>

                        @if ($case->admin_note)
                            <div class="support-response rounded p-3">
                                <div class="small fw-semibold text-primary mb-1"><i class="fas fa-headset me-1" aria-hidden="true"></i>Tellar Support</div>
                                <p class="mb-0 text-break">{{ $case->admin_note }}</p>
                                @if ($case->first_responded_at)
                                    <div class="small text-muted mt-2">Replied {{ $case->first_responded_at->format('d M Y, H:i') }}</div>
                                @endif
                            </div>
                        @else
                            <div class="small text-muted"><i class="fas fa-clock me-1" aria-hidden="true"></i>We’re reviewing your request. There’s no response yet.</div>
                        @endif
                    </article>
                @empty
                    <div class="support-case bg-white shadow-md rounded p-5 text-center">
                        <span class="support-icon bg-light text-primary mb-3"><i class="fas fa-comments fa-lg" aria-hidden="true"></i></span>
                        <h2 class="h5">No support cases yet</h2>
                        <p class="text-muted mb-3">If you need help with a transaction, open it from your transaction history to start a case.</p>
                        <a href="{{ URL('account/transactions') }}" class="btn btn-primary"><i class="fas fa-receipt me-1" aria-hidden="true"></i>View transactions</a>
                    </div>
                @endforelse
                @if ($cases->hasPages())<div class="mt-4">{{ $cases->links() }}</div>@endif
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
