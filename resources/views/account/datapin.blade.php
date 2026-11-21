<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My DataPins - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .datapin-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .datapin-hero h1 { color: #fff !important; }
        .datapin-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .datapin-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .datapin-mark-light { background: #eaf3fc; color: #2469a8; }
        .datapin-summary { border: 1px solid #e6ebf2; border-radius: .7rem; }
        .datapin-table { min-width: 760px; }
        .datapin-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .datapin-code-link { font-family: monospace; font-weight: 600; }
        .datapin-actions { white-space: nowrap; }
        .generated-code-card { border: 1px solid #eedc9c; border-radius: .65rem; }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner-chase">
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
            </div>
        </div>
    </div>
    <!-- Preloader End -->

    <div id="main-wrapper">

        <!-- Header -->
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <div class="logo me-2 me-lg-3">
                            <a href="{{ route('home') }}"><img src="{{ URL('images/logo.png') }}" alt="Tellar" width="120"></a>
                        </div>
                    </div>
                    <div class="header-column justify-content-end">
                        @include('partials.public-navigation')
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
                            <span></span><span></span><span></span>
                        </button>
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li><a class="btn btn-sm btn-primary" href="{{ route('account') }}">Dashboard</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <main class="container mt-4 mb-5">
            <div class="row g-4">
                <aside class="col-lg-3">
                    @include('account.partials.admin-navigation', ['active' => 'datapin'])
                </aside>

                <section class="col-lg-9">
                    <div class="datapin-hero shadow-md rounded p-4 p-md-5 mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="datapin-mark"><i class="fas fa-ticket" aria-hidden="true"></i></span>
                                <div>
                                    <h1 class="h2 mb-1">DataPins</h1>
                                    <p class="text-muted mb-0">Gift data with a shareable, one-time code.</p>
                                </div>
                            </div>
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#purchaseModal">
                                <i class="fas fa-plus me-1" aria-hidden="true"></i>Buy a DataPin
                            </button>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Newly generated codes: shown once, straight after purchase --}}
                    @if (session('generated_pins'))
                        <div class="alert alert-warning">
                            <div class="d-flex gap-3">
                                <i class="fas fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                                <div class="flex-grow-1">
                                    <strong>Copy or share your PIN now</strong>
                                    <p class="small mb-2">These codes are shown only once and cannot be viewed again after leaving this page.</p>
                                    <div class="d-flex flex-column gap-2">
                                    @foreach (session('generated_pins') as $generated)
                                        <div class="generated-code-card bg-white p-2 d-flex flex-wrap align-items-center gap-2">
                                            <code class="gift-code fs-5 me-auto">{{ $generated['code'] }}</code>
                                            <button type="button" class="btn btn-sm btn-outline-secondary js-copy-pin"
                                                data-code="{{ $generated['code'] }}">
                                                <i class="fas fa-copy" aria-hidden="true"></i> Copy
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary js-share-pin"
                                                data-code="{{ $generated['code'] }}">
                                                <i class="fas fa-share-alt" aria-hidden="true"></i> Share
                                            </button>
                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="datapin-summary bg-white shadow-md rounded p-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="datapin-mark datapin-mark-light"><i class="fas fa-ticket-simple" aria-hidden="true"></i></span>
                            <div>
                                <div class="small text-muted">Your DataPins</div>
                                <div class="h5 mb-0">{{ number_format($pins->total()) }} saved</div>
                            </div>
                            <small class="text-muted ms-auto d-none d-sm-block">Select a PIN ending to view its details.</small>
                        </div>
                    </div>

                    <div class="bg-white shadow-md rounded p-3 p-md-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle datapin-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Plan</th>
                                        <th>PIN ending</th>
                                        <th>People</th>
                                        <th>Redemptions</th>
                                        <th>Expires</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pins as $pin)
                                        @php
                                            $statusColors = [
                                                'unused' => 'success',
                                                'processing' => 'warning text-dark',
                                                'redeemed' => 'secondary',
                                                'failed' => 'danger',
                                            ];
                                            $statusColor = $statusColors[strtolower((string) $pin->status)] ?? 'dark';
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">{{ $pin->datasize ?: "—" }}</td>
                                            <td><a href="{{ route('account.datapin.show', $pin->id) }}" class="datapin-code-link text-decoration-none">&bull;&bull;&bull;&bull; {{ $pin->code_suffix }}</a></td>
                                            <td>{{ $pin->max_redemptions }}</td>
                                            <td class="text-nowrap">{{ $pin->redemption_count }} <span class="text-muted">/ {{ $pin->max_redemptions }}</span></td>
                                            <td class="text-nowrap">{{ $pin->expires_at?->format('M d, Y H:i') ?: '—' }}</td>
                                            <td><span class="badge bg-{{ $statusColor }}">{{ ucfirst((string) $pin->status) }}</span></td>
                                            <td class="datapin-actions">
                                                @if ($pin->encrypted_code)
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ \Illuminate\Support\Facades\Crypt::decryptString($pin->encrypted_code) }}')" title="Copy PIN" aria-label="Copy PIN">
                                                        <i class="fas fa-copy" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                                @if ($pin->status === 'unused' && $pin->redemption_count === 0)
                                                    <form method="POST" action="{{ route('account.datapin.destroy', $pin->id) }}" class="d-inline" onsubmit="return confirm('Delete this DataPin?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1" title="Delete DataPin" aria-label="Delete DataPin"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">
                                                <i class="fas fa-ticket-simple fa-2x d-block mb-3" aria-hidden="true"></i>
                                                <span class="fw-semibold d-block text-dark">No DataPins yet</span>
                                                Buy a DataPin to create a shareable data voucher.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $pins->links() }}
                    </div>
                </section>
            </div>
        </main>

        @include('account.partials.footer')
    </div>

    <!-- ======================================= -->
    <!--            MODAL: BUY DATAPIN           -->
    <!-- ======================================= -->
    <div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('account.datapin.purchase') }}" id="purchase-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="purchaseModalLabel">Buy DataPin</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="datasize">Data size</label>
                            <select class="form-select @error('datasize') is-invalid @enderror" id="datasize"
                                name="datasize" required @disabled($datasizes->isEmpty())>
                                <option value="">{{ $datasizes->isEmpty() ? 'No plans available right now' : 'Choose a size' }}</option>
                                @foreach ($datasizes as $size)
                                    <option value="{{ $size }}" @selected(old('datasize') === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">The system picks the best available price across networks for this size.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="max_redemptions">Number of PINs (people who can use this pin)</label>
                            <input class="form-control @error('max_redemptions') is-invalid @enderror" type="number" min="1" max="100"
                                value="{{ old('max_redemptions', 1) }}" id="max_redemptions" name="max_redemptions" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="expires_at">Expiry date</label>
                            <input class="form-control @error('expires_at') is-invalid @enderror" type="datetime-local"
                                value="{{ old('expires_at') }}" id="expires_at" name="expires_at" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="prefix">Code prefix (optional)</label>
                            <input class="form-control @error('prefix') is-invalid @enderror" type="text" maxlength="6"
                                value="{{ old('prefix') }}" id="prefix" name="prefix" placeholder="e.g. GIFT">
                            <div class="form-text">Letters/numbers only, up to 6 characters.</div>
                        </div>

                        <p class="small text-muted mb-0">Each code can be redeemed once. The same phone number cannot redeem a pin twice. The wallet is charged at creation based on the highest network price for the selected size.</p>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit" id="purchase-submit" @disabled($plans->isEmpty())>Buy and generate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        (function () {
            var redeemUrl = @json(route('datapin'));

            // ---- Copy / share generated codes ----
            function flash(btn, label) {
                var original = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> ' + label;
                setTimeout(function () { btn.innerHTML = original; }, 1800);
            }

            function copyText(text, onDone) {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(onDone).catch(function () {
                        window.prompt('Copy this text:', text);
                    });
                } else {
                    window.prompt('Copy this text:', text);
                }
            }

            document.addEventListener('click', function (e) {
                var copyBtn = e.target.closest('.js-copy-pin');
                if (copyBtn) {
                    copyText(copyBtn.dataset.code, function () { flash(copyBtn, 'Copied'); });
                    return;
                }

                var shareBtn = e.target.closest('.js-share-pin');
                if (shareBtn) {
                    var text = 'You\u2019ve received a Tellar DataPin: ' + shareBtn.dataset.code +
                        '. Redeem it at ' + redeemUrl;
                    if (navigator.share) {
                        navigator.share({ title: 'Tellar DataPin gift', text: text }).catch(function () {});
                    } else {
                        copyText(text, function () { flash(shareBtn, 'Message copied'); });
                    }
                }
            });

            // ---- Live total in the purchase popup ----
            var plan = document.getElementById('dataprice_id');

            // ---- Prevent double charges: disable the button once the purchase is sent ----
            var form = document.getElementById('purchase-form');
            var submitBtn = document.getElementById('purchase-submit');
            form.addEventListener('submit', function (e) {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Processing...';
            });

            // Back button can restore the page with the button still disabled.
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                form.dataset.submitting = '0';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Buy and generate';
            });

            // ---- Re-open the popup if the purchase failed validation ----
            @if ($errors->any())
                new bootstrap.Modal(document.getElementById('purchaseModal')).show();
            @endif
        })();
    </script>
</body>

</html>