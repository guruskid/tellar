<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Promo codes - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .promo-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .promo-hero h1 { color: #fff !important; }
        .promo-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .promo-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .promo-panel { border: 1px solid #e6ebf2; }
        .promo-summary { min-width: 10rem; border: 1px solid #e6ebf2; border-radius: .75rem; }
        .promo-table { min-width: 480px; }
        .promo-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'promo'])</aside>
            <section class="col-lg-9">
                <div class="promo-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="promo-icon"><i class="fas fa-gift" aria-hidden="true"></i></span>
                            <div>
                                <h1 class="h2 mb-1">Promo codes</h1>
                                <p class="text-muted mb-0">Redeem a wallet bonus and keep track of your rewards.</p>
                            </div>
                        </div>
                        <div class="promo-summary bg-white text-dark px-3 py-2">
                            <span class="small text-muted d-block">Total bonuses received</span>
                            <strong class="fs-5">NGN {{ number_format((float) $redemptions->sum('bonus_amount'), 2) }}</strong>
                        </div>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="promo-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="promo-icon bg-light text-primary"><i class="fas fa-ticket" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Redeem a code</h2>
                            <p class="small text-muted mb-0">Enter a wallet bonus code below. Checkout discounts are applied during payment instead.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('account.promo.redeem') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="promo-code">Promo code</label>
                            <input class="form-control text-uppercase @error('code') is-invalid @enderror" id="promo-code" name="code" value="{{ old('code') }}" required maxlength="40" autocomplete="off" placeholder="Enter your code">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="promo-amount">Purchase amount <span class="fw-normal text-muted">(percentage codes only)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">NGN</span>
                                <input class="form-control @error('amount') is-invalid @enderror" id="promo-amount" type="number" name="amount" value="{{ old('amount') }}" min="100" step="1" placeholder="e.g. 1000" inputmode="decimal">
                            </div>
                            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <small class="form-text text-muted">Leave this blank for a fixed wallet bonus.</small>
                        </div>
                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <small class="text-muted"><i class="fas fa-circle-info me-1" aria-hidden="true"></i>Successful bonuses are added directly to your wallet.</small>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Redeem code</button>
                        </div>
                    </form>
                </div>

                <div class="promo-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Redemption history</h2>
                            <p class="small text-muted mb-0">A record of wallet bonuses added from promo codes.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ number_format($redemptions->count()) }} redemption{{ $redemptions->count() === 1 ? '' : 's' }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle promo-table mb-0">
                            <thead><tr><th>Code</th><th>Bonus</th><th>Date</th></tr></thead>
                            <tbody>
                            @forelse ($redemptions as $redemption)
                                <tr>
                                    <td><span class="badge bg-light text-dark">{{ $redemption->promoCode?->code ?: 'Promo code' }}</span></td>
                                    <td class="fw-semibold text-success">+ NGN {{ number_format((float) $redemption->bonus_amount, 2) }}</td>
                                    <td class="text-nowrap">{{ $redemption->created_at?->format('M d, Y H:i') ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-5">
                                    <i class="fas fa-ticket fa-2x d-block mb-3" aria-hidden="true"></i>
                                    <span class="fw-semibold d-block text-dark">No redemptions yet</span>
                                    Your successful wallet bonuses will appear here.
                                </td></tr>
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
