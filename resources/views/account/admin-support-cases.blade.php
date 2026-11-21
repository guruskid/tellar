<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Support queue - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .support-queue-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .support-queue-hero h1 { color: #fff !important; }
        .support-queue-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .support-queue-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .support-queue-stat { min-width: 7rem; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.1); border-radius: .75rem; }
        .support-queue-card { border: 1px solid #e6ebf2; }
        .support-queue-message { border-left: 3px solid #2254a2; background: #f3f7fd; }
        .support-queue-meta { color: #687386; font-size: .875rem; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')

    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'admin-support-cases'])</aside>
            <section class="col-lg-9">
                <div class="support-queue-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="support-queue-icon"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                            <div>
                                <span class="small fw-semibold text-uppercase">Customer care</span>
                                <h1 class="h2 mb-1">Support queue</h1>
                                <p class="text-muted mb-0">Review customer requests, update case status, and send a clear response.</p>
                            </div>
                        </div>
                        <div class="support-queue-stat px-3 py-2">
                            <span class="small text-muted d-block">Cases</span>
                            <strong class="fs-5">{{ number_format($cases->total()) }}</strong>
                        </div>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                @forelse ($cases as $case)
                    @php
                        $caseBadge = match ($case->status) {
                            'resolved' => 'success',
                            'in_progress' => 'warning text-dark',
                            default => 'secondary',
                        };
                    @endphp
                    <article class="support-queue-card bg-white shadow-md rounded p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <p class="support-queue-meta mb-1">Case #{{ $case->id }} · Opened {{ $case->created_at?->format('d M Y, H:i') ?: '—' }}</p>
                                <h2 class="h5 mb-1">{{ $case->subject }}</h2>
                                <div class="small text-muted">
                                    <span>{{ trim(($case->user?->fName ?? '') . ' ' . ($case->user?->lName ?? '')) ?: 'Customer' }}</span>
                                    @if ($case->user?->email) · <a href="mailto:{{ $case->user->email }}">{{ $case->user->email }}</a>@endif
                                    <span class="mx-1">&bull;</span>{{ $case->transaction?->order_id ?? 'General support' }}
                                </div>
                            </div>
                            <span class="badge bg-{{ $caseBadge }}">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</span>
                        </div>
                        <div class="support-queue-message rounded p-3 mb-3">
                            <p class="small fw-semibold text-primary mb-1"><i class="fas fa-comment-dots me-1" aria-hidden="true"></i>Customer request</p>
                            <p class="mb-0 text-break">{{ $case->message }}</p>
                        </div>
                        @if ($case->admin_note)
                            <div class="rounded border p-3 mb-3">
                                <p class="small fw-semibold text-muted mb-1">Previous customer-facing response</p>
                                <p class="small mb-0 text-break">{{ $case->admin_note }}</p>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.support-cases.update', $case->id) }}" class="row g-3 align-items-end border-top pt-3">
                            @csrf
                            @method('PUT')
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="case-status-{{ $case->id }}">Case status</label>
                                <select class="form-select" id="case-status-{{ $case->id }}" name="status" required>
                                    <option value="open" @selected($case->status === 'open')>Open</option>
                                    <option value="in_progress" @selected($case->status === 'in_progress')>In progress</option>
                                    <option value="resolved" @selected($case->status === 'resolved')>Resolved</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="case-note-{{ $case->id }}">Customer-facing response</label>
                                <textarea class="form-control" id="case-note-{{ $case->id }}" name="admin_note" maxlength="2000" rows="2" placeholder="Add an update or resolution">{{ $case->admin_note }}</textarea>
                            </div>
                            <div class="col-md-2 d-grid"><button class="btn btn-primary" type="submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Save update</button></div>
                        </form>
                    </article>
                @empty
                    <div class="support-queue-card bg-white shadow-md rounded p-5 text-center">
                        <span class="support-queue-icon bg-light text-primary mb-3"><i class="fas fa-inbox fa-lg" aria-hidden="true"></i></span>
                        <h2 class="h5">Queue is clear</h2>
                        <p class="text-muted mb-0">No customer support cases need attention.</p>
                    </div>
                @endforelse
                <div class="mt-4">{{ $cases->links() }}</div>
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
