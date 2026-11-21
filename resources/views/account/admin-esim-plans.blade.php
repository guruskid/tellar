<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>eSIM Plans - Admin - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .esim-plans-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .esim-plans-hero h1 { color: #fff !important; }
        .esim-plans-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .esim-plans-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .esim-plans-panel { border: 1px solid #e6ebf2; }
        .esim-plans-table { min-width: 860px; }
        .esim-plans-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .esim-plans-table tbody tr:last-child td { border-bottom: 0; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'admin-esim-plans'])</aside>
            <section class="col-lg-9">
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="esim-plans-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="esim-plans-icon"><i class="fas fa-globe" aria-hidden="true"></i></span>
                        <div>
                            <span class="small fw-semibold text-uppercase">Administration</span>
                            <h1 class="h2 mb-1">eSIM plans</h1>
                            <p class="text-muted mb-0">Configure the plans customers can browse and purchase.</p>
                        </div>
                    </div>
                </div>

                <div class="esim-plans-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="esim-plans-icon bg-light text-primary"><i class="fas fa-plus" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Create a plan</h2>
                            <p class="small text-muted mb-0">Provide country, allowance, validity, and pricing details.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.esim-plans.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-3"><label class="form-label fw-semibold" for="plan-code">Code</label><input class="form-control" id="plan-code" name="code" value="{{ old('code') }}" required maxlength="60" placeholder="e.g. NG-1GB-30D"></div>
                        <div class="col-md-5"><label class="form-label fw-semibold" for="plan-name">Name</label><input class="form-control" id="plan-name" name="name" value="{{ old('name') }}" required maxlength="120"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-country">Country</label><input class="form-control" id="plan-country" name="country" value="{{ old('country') }}" required maxlength="80"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-region">Region</label><input class="form-control" id="plan-region" name="region" value="{{ old('region') }}" maxlength="80"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-data">Data (MB)</label><input class="form-control" id="plan-data" type="number" name="data_mb" min="0" required value="{{ old('data_mb', 1024) }}"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-voice">Voice minutes</label><input class="form-control" id="plan-voice" type="number" name="voice_minutes" min="0" required value="{{ old('voice_minutes', 0) }}"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-sms">SMS</label><input class="form-control" id="plan-sms" type="number" name="sms_count" min="0" required value="{{ old('sms_count', 0) }}"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-validity">Validity days</label><input class="form-control" id="plan-validity" type="number" name="validity_days" min="1" required value="{{ old('validity_days', 30) }}"></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-price">Price (NGN)</label><input class="form-control" id="plan-price" type="number" name="price" value="{{ old('price') }}" step="0.01" min="0.01" required></div>
                        <div class="col-md-2"><label class="form-label fw-semibold" for="plan-provider">Provider</label><input class="form-control" id="plan-provider" name="provider" value="{{ old('provider', 'sandbox') }}" maxlength="40"></div>
                        <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary" type="submit"><i class="fas fa-plus me-1" aria-hidden="true"></i>Create plan</button></div>
                    </form>
                </div>

                <div class="esim-plans-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Available plans</h2>
                            <p class="small text-muted mb-0">Activate or deactivate a plan to control its availability.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ number_format($plans->total()) }} plans</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle esim-plans-table mb-0">
                            <thead><tr><th>Code</th><th>Name</th><th>Country</th><th>Data</th><th>Voice</th><th>SMS</th><th>Days</th><th>Price</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($plans as $plan)
                                <tr>
                                    <td class="small text-break">{{ $plan->code }}</td>
                                    <td class="small">{{ $plan->name }}</td>
                                    <td class="small">{{ $plan->country }}</td>
                                    <td class="small">{{ number_format($plan->data_mb / 1024, 2) }} GB</td>
                                    <td class="small">{{ $plan->voice_minutes }}</td>
                                    <td class="small">{{ $plan->sms_count }}</td>
                                    <td class="small">{{ $plan->validity_days }}</td>
                                    <td class="small">NGN {{ number_format((float) $plan->price, 2) }}</td>
                                    <td><span class="badge bg-{{ $plan->active ? 'success' : 'secondary' }}">{{ $plan->active ? 'Active' : 'Inactive' }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.esim-plans.toggle', $plan->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $plan->active ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="text-center text-muted py-4">No plans yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $plans->links() }}</div>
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
