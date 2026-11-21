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
        .campaign-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .campaign-hero h1 { color: #fff !important; }
        .campaign-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .campaign-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .campaign-stat { min-width: 8rem; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.1); border-radius: .75rem; }
        .campaign-panel { border: 1px solid #e6ebf2; }
        .campaign-table { min-width: 860px; }
        .campaign-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .campaign-table tbody tr:last-child td { border-bottom: 0; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'admin-promo-codes'])</aside>
            <section class="col-lg-9">
                <div class="campaign-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="campaign-icon"><i class="fas fa-gift" aria-hidden="true"></i></span>
                            <div>
                                <span class="small fw-semibold text-uppercase">Growth tools</span>
                                <h1 class="h2 mb-1">Promo campaigns</h1>
                                <p class="text-muted mb-0">Create discounts, wallet bonuses, and cashback rules.</p>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <div class="campaign-stat px-3 py-2">
                                <span class="text-muted small d-block">Promo codes</span>
                                <strong class="fs-5">{{ number_format($promoCodes->total()) }}</strong>
                            </div>
                            <div class="campaign-stat px-3 py-2">
                                <span class="text-muted small d-block">Cashback rules</span>
                                <strong class="fs-5">{{ number_format($cashbackRules->count()) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="campaign-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rounded bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="fas fa-ticket" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-0">Create promo code</h2>
                            <small class="text-muted">Set the offer, usage limits, and campaign dates.</small>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.promo-codes.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="rounded border bg-light p-3">
                                    <h3 class="h6 fw-semibold mb-3">Campaign details</h3>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label" for="promo-code">Code</label>
                                            <input class="form-control" id="promo-code" name="code" required maxlength="40"
                                                value="{{ old('code') }}" placeholder="e.g. WELCOME10">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="promo-kind">Campaign kind</label>
                                            <select class="form-select form-select-sm" id="promo-kind" name="kind" required>
                                                <option value="checkout" @selected(old('kind', 'checkout') === 'checkout')>Checkout discount</option>
                                                <option value="wallet_bonus" @selected(old('kind') === 'wallet_bonus')>Wallet bonus</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="promo-service">Service</label>
                                            <select class="form-select form-select-sm" id="promo-service" name="service" required>
                                                @foreach (['all' => 'All services', 'airtime' => 'Airtime', 'data' => 'Data', 'electricity' => 'Electricity'] as $value => $label)
                                                    <option value="{{ $value }}" @selected(old('service', 'all') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" for="promo-description">Description <span class="text-muted fw-normal">(optional)</span></label>
                                            <input class="form-control" id="promo-description" name="description" maxlength="255"
                                                value="{{ old('description') }}" placeholder="Short internal note about this campaign">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="rounded border p-3">
                                    <h3 class="h6 fw-semibold mb-3">Discount settings</h3>
                                    <div class="row g-3">
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-type">Discount type</label>
                                            <select class="form-select form-select-sm" id="promo-type" name="type" required>
                                                <option value="fixed" @selected(old('type') === 'fixed')>Fixed amount</option>
                                                <option value="percent" @selected(old('type', 'percent') === 'percent')>Percent</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-value">Value</label>
                                            <input class="form-control" id="promo-value" type="number" name="value"
                                                step="0.01" min="0.01" required value="{{ old('value') }}">
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-min-amount">Minimum spend</label>
                                            <input class="form-control" id="promo-min-amount" type="number" name="min_amount"
                                                step="0.01" min="0" value="{{ old('min_amount') }}">
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-max-discount">Max discount</label>
                                            <input class="form-control" id="promo-max-discount" type="number" name="max_discount"
                                                step="0.01" min="0.01" value="{{ old('max_discount') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="rounded border p-3">
                                    <h3 class="h6 fw-semibold mb-3">Usage and schedule</h3>
                                    <div class="row g-3 align-items-end">
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-max-uses">Max uses <span class="text-muted fw-normal">(optional)</span></label>
                                            <input class="form-control" id="promo-max-uses" type="number" name="max_uses"
                                                min="1" value="{{ old('max_uses') }}">
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-per-user">Per-user limit</label>
                                            <input class="form-control" id="promo-per-user" type="number" name="per_user_limit"
                                                min="1" value="{{ old('per_user_limit', 1) }}">
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-starts-at">Starts at <span class="text-muted fw-normal">(optional)</span></label>
                                            <input class="form-control" id="promo-starts-at" type="datetime-local" name="starts_at"
                                                value="{{ old('starts_at') }}">
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <label class="form-label" for="promo-expires-at">Expires at <span class="text-muted fw-normal">(optional)</span></label>
                                            <input class="form-control" id="promo-expires-at" type="datetime-local" name="expires_at"
                                                value="{{ old('expires_at') }}">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="first-purchase-only"
                                                    name="first_purchase_only" value="1" @checked(old('first_purchase_only'))>
                                                <label class="form-check-label" for="first-purchase-only">First purchase only</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-plus me-1" aria-hidden="true"></i>Create promo code
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="campaign-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Promo codes</h2>
                            <small class="text-muted">Review campaign settings and turn codes on or off.</small>
                        </div>
                        <span class="badge bg-light text-dark border px-3 py-2">{{ number_format($promoCodes->total()) }} total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle campaign-table mb-0">
                            <thead class="table-light"><tr><th>Code</th><th>Campaign</th><th>Value</th><th>Uses</th><th>Window</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                            <tbody>
                            @forelse ($promoCodes as $promoCode)
                                <tr>
                                    <td class="text-break">
                                        <strong>{{ $promoCode->code }}</strong>
                                        @if ($promoCode->description)<div class="small text-muted">{{ $promoCode->description }}</div>@endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $promoCode->kind === 'checkout' ? 'bg-primary' : 'bg-info text-dark' }}">
                                            {{ $promoCode->kind === 'checkout' ? 'Checkout' : 'Wallet bonus' }}
                                        </span>
                                        <div class="small text-muted">{{ ucfirst($promoCode->service ?? 'all') }}</div>
                                    </td>
                                    <td>
                                        {{ $promoCode->type === 'percent' ? number_format((float) $promoCode->value, 2) . '%' : 'NGN ' . number_format((float) $promoCode->value, 2) }}
                                        @if ($promoCode->min_amount !== null)
                                            <div class="small text-muted">Min NGN {{ number_format((float) $promoCode->min_amount, 2) }}</div>
                                        @endif
                                        @if ($promoCode->max_discount !== null)
                                            <div class="small text-muted">Cap NGN {{ number_format((float) $promoCode->max_discount, 2) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $promoCode->used_count }}{{ $promoCode->max_uses ? '/' . $promoCode->max_uses : '' }}
                                        <div class="small text-muted">{{ $promoCode->per_user_limit ? $promoCode->per_user_limit . ' per user' : 'Unlimited per user' }}</div>
                                    </td>
                                    <td class="text-nowrap">
                                        <div class="small">From: {{ $promoCode->starts_at?->format('M d, Y H:i') ?: 'Now' }}</div>
                                        <div class="small">To: {{ $promoCode->expires_at?->format('M d, Y H:i') ?: 'Never' }}</div>
                                    </td>
                                    <td><span class="badge bg-{{ $promoCode->active ? 'success' : 'secondary' }}">{{ $promoCode->active ? 'Active' : 'Inactive' }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.promo-codes.toggle', $promoCode->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $promoCode->active ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No promo codes yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $promoCodes->links() }}</div>
                </div>

                <div class="campaign-panel bg-white shadow-md rounded p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rounded bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="fas fa-coins" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-0">Cashback rules</h2>
                            <small class="text-muted">Reward customers based on their completed transaction count.</small>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.cashback-rules.store') }}" class="row g-3 mb-4 p-3 bg-light rounded">
                        @csrf
                        <div class="col-md-4"><label class="form-label" for="cashback-name">Rule name</label><input class="form-control" id="cashback-name" name="name" required maxlength="120"></div>
                        <div class="col-md-3"><label class="form-label" for="cashback-min">Minimum transactions</label><input class="form-control" id="cashback-min" type="number" name="min_transactions" min="1" required value="5"></div>
                        <div class="col-md-3"><label class="form-label" for="cashback-rate">Rate (0–1)</label><input class="form-control" id="cashback-rate" type="number" name="rate" step="0.0001" min="0.0001" max="1" required value="0.0020"></div>
                        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100" type="submit"><i class="fas fa-plus me-1" aria-hidden="true"></i>Add</button></div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle campaign-table mb-0">
                            <thead class="table-light"><tr><th>Name</th><th>Min transactions</th><th>Rate</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                            <tbody>
                            @forelse ($cashbackRules as $rule)
                                <tr>
                                    <td>{{ $rule->name }}</td>
                                    <td>{{ $rule->min_transactions }}</td>
                                    <td>{{ number_format((float) $rule->rate * 100, 4) }}%</td>
                                    <td><span class="badge bg-{{ $rule->active ? 'success' : 'secondary' }}">{{ $rule->active ? 'Active' : 'Inactive' }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.cashback-rules.toggle', $rule->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $rule->active ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No cashback rules yet.</td></tr>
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
