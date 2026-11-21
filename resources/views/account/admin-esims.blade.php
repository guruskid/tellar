<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>eSIMs - Admin - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .admin-esim-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .admin-esim-hero h1 { color: #fff !important; }
        .admin-esim-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .admin-esim-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .admin-esim-panel { border: 1px solid #e6ebf2; }
        .admin-esim-table { min-width: 760px; }
        .admin-esim-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .admin-esim-table tbody tr:last-child td { border-bottom: 0; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'admin-esims'])</aside>
            <section class="col-lg-9">
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="admin-esim-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="admin-esim-icon"><i class="fas fa-sim-card" aria-hidden="true"></i></span>
                        <div>
                            <span class="small fw-semibold text-uppercase">Administration</span>
                            <h1 class="h2 mb-1">eSIM management</h1>
                            <p class="text-muted mb-0">Search issued lines and update their service status.</p>
                        </div>
                    </div>
                </div>

                <div class="admin-esim-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="admin-esim-icon bg-light text-primary"><i class="fas fa-magnifying-glass" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Find eSIMs</h2>
                            <p class="small text-muted mb-0">Search by phone number, ICCID, or customer email, then narrow by status.</p>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('admin.esims') }}" class="row g-2 align-items-end" role="search">
                        <div class="col-md-6">
                            <label class="visually-hidden" for="esim-search">Search eSIMs</label>
                            <input class="form-control" id="esim-search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Phone number, ICCID, or customer email">
                        </div>
                        <div class="col-md-3">
                            <label class="visually-hidden" for="esim-status-filter">Filter by status</label>
                            <select class="form-select" id="esim-status-filter" name="status">
                                <option value="">All statuses</option>
                                @foreach (['active','suspended','expired','cancelled'] as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex flex-nowrap gap-2">
                            <button class="btn btn-sm btn-primary px-2 text-nowrap" type="submit"><i class="fas fa-filter me-1" aria-hidden="true"></i>Search</button>
                            <a class="btn btn-sm btn-outline-secondary px-2" href="{{ route('admin.esims') }}">Clear</a>
                        </div>
                    </form>
                </div>

                <div class="admin-esim-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Issued eSIMs</h2>
                            <p class="small text-muted mb-0">Update a line status using the selector in its row.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ number_format($esims->total()) }} results</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle admin-esim-table mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Plan</th>
                                    <th>Number</th>
                                    <th>Status</th>
                                    <th>Expires</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($esims as $esim)
                                <tr>
                                    <td class="small">{{ $esim->user?->email ?: 'Unknown' }}</td>
                                    <td class="small">{{ $esim->plan?->name ?: '—' }}</td>
                                    <td class="small text-nowrap fw-semibold">{{ $esim->msisdn ?: '—' }}</td>
                                    <td>
                                        @php
                                            $statusClass = match ($esim->status) {
                                                'active' => 'success',
                                                'suspended' => 'warning text-dark',
                                                'failed', 'cancelled' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">{{ ucfirst($esim->status) }}</span>
                                    </td>
                                    <td class="small text-nowrap">{{ $esim->expires_at?->format('M d, Y') ?: '—' }}</td>
                                    <td class="text-end">
                                        <label class="visually-hidden" for="esim-status-{{ $esim->id }}">Update status for {{ $esim->msisdn }}</label>
                                        <form method="POST" action="{{ route('admin.esims.status', $esim->id) }}" class="d-inline">
                                            @csrf
                                            <select id="esim-status-{{ $esim->id }}" name="status" class="form-select form-select-sm d-inline-block" style="width: 140px" onchange="this.form.submit()">
                                                @foreach (['active','suspended','expired','cancelled'] as $status)
                                                    <option value="{{ $status }}" @selected($esim->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No eSIMs found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $esims->links() }}</div>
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
