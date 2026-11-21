<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Transaction Tracker - Tellar</title>
    <meta name="description" content="Tellar - Recharge &amp; Bill Payment">

    <!-- Web Fonts
============================================= -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.carousel.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .tracker-page {
            min-height: 100vh;
            background: #f4f7fb;
        }

        .tracker-shell {
            overflow: hidden;
            border: 1px solid #e8edf4;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 12px 35px rgba(22, 43, 73, 0.06);
        }

        .tracker-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.25rem;
            padding: clamp(1.25rem, 3vw, 2rem);
            background:
                radial-gradient(ellipse at 92% 10%, rgba(190, 218, 246, 0.32), transparent 38%),
                linear-gradient(135deg, #f8fbff, #eff5fb);
        }

        .tracker-heading-copy {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .tracker-heading-icon {
            display: grid;
            width: 3rem;
            height: 3rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 0.9rem;
            background: #e2effc;
            color: #236daf;
            font-size: 1.15rem;
        }

        .tracker-heading h3 {
            color: #182b49;
            font-weight: 700;
        }

        .tracker-heading p,
        .tracker-heading .tracker-support-link {
            color: #607087;
        }

        .tracker-heading .tracker-support-link {
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
        }

        .tracker-heading .tracker-support-link:hover {
            color: #2167aa;
            text-decoration: underline;
        }

        .tracker-heading-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .tracker-list {
            padding: 1.25rem;
        }

        .tracker-list-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
            color: #738197;
            font-size: 0.82rem;
        }

        .tracker-card {
            position: relative;
            margin-bottom: 0.75rem;
            overflow: hidden;
            border: 1px solid #e5eaf1;
            border-radius: 0.85rem;
            background: #fff;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .tracker-card:hover {
            border-color: #d3deeb;
            box-shadow: 0 8px 22px rgba(22, 43, 73, 0.06);
        }

        .tracker-card .reference {
            word-break: break-all;
        }

        .tracker-main,
        .tracker-metrics {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }

        .tracker-date {
            font-size: 0.77rem;
        }

        .tracker-title {
            color: #1d304b;
            font-size: 1rem;
            font-weight: 650;
            line-height: 1.45;
        }

        .tracker-amount {
            color: #1a2e49;
            font-size: 1.05rem;
        }

        .tracker-status {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.42rem 0.7rem;
            font-size: 0.77rem;
            font-weight: 650;
            letter-spacing: 0.01em;
        }

        .tracker-actions {
            flex-wrap: wrap;
        }

        .tracker-details {
            margin-top: 0.9rem;
            padding: 1rem 0.25rem 0.25rem;
            border-top: 1px solid #edf0f5;
        }

        .tracker-timeline {
            position: relative;
            padding-left: 1.2rem;
        }

        .tracker-timeline::before {
            position: absolute;
            top: 0.35rem;
            bottom: 0.6rem;
            left: 0.24rem;
            width: 1px;
            background: #dce5ef;
            content: "";
        }

        .tracker-timeline-item {
            position: relative;
            padding-bottom: 0.9rem;
        }

        .tracker-timeline-dot {
            position: absolute;
            top: 0.25rem;
            left: -1.2rem;
            width: 0.55rem;
            height: 0.55rem;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #4381c0;
            box-shadow: 0 0 0 1px #4381c0;
        }

        .tracker-empty {
            padding: 3.5rem 1rem;
            text-align: center;
        }

        .tracker-empty-icon {
            display: grid;
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 1rem;
            background: #f0f5fa;
            color: #8092a8;
            font-size: 1.35rem;
        }

        @media (max-width: 767.98px) {
            .tracker-heading {
                flex-direction: column;
            }

            .tracker-heading-actions {
                width: 100%;
                justify-content: flex-start;
                padding-left: 4rem;
            }

            .tracker-list {
                padding: 1rem;
            }

            .tracker-actions {
                justify-content: flex-start !important;
            }
        }

        @media (max-width: 575.98px) {
            .tracker-heading-copy {
                gap: 0.75rem;
            }

            .tracker-heading-icon {
                width: 2.6rem;
                height: 2.6rem;
                border-radius: 0.75rem;
            }

            .tracker-heading-actions {
                padding-left: 0;
            }

            .tracker-heading-actions .btn {
                flex: 1 1 auto;
            }

            .tracker-head {
                align-items: flex-start !important;
            }

            .tracker-main,
            .tracker-metrics {
                width: 100%;
                text-align: left !important;
            }

            .tracker-metrics {
                order: 2 !important;
            }

            .tracker-actions {
                order: 3 !important;
            }
        }

        @media print {
            .no-print,
            #header,
            #footer,
            #back-to-top,
            #preloader,
            .tracker-nav { display: none !important; }
            .col-lg-9 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
            .collapse { display: block !important; }
            .tracker-card { break-inside: avoid; }
            .tracker-shell { border: 0; box-shadow: none; }
        }
    </style>
</head>

<body class="tracker-page">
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

    @php
        $authUser = Auth::user();

        $statusMeta = function ($status) {
            $s = strtolower(trim((string) $status));
            if (in_array($s, ['success', 'successful', 'approved', 'completed', 'delivered'], true)) {
                return ['success', 'Completed', 'fa-check'];
            }
            if (in_array($s, ['pending', 'processing'], true)) {
                return ['warning text-dark', 'Processing', 'fa-clock'];
            }
            if (in_array($s, ['failed', 'failure', 'cancelled', 'canceled'], true)) {
                return ['danger', 'Failed', 'fa-circle-exclamation'];
            }
            if ($s === 'refunded') {
                return ['secondary', 'Refunded', 'fa-rotate-left'];
            }
            return ['light text-dark border', $s === '' ? 'Status unavailable' : ucfirst($s), 'fa-circle-question'];
        };
    @endphp

    <!-- Document Wrapper
============================================= -->
    <div id="main-wrapper">

        <!-- Header
  ============================================= -->
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">

                        <!-- Logo -->
                        <div class="logo">
                            <a href="{{ URL('/') }}"><img src="{{ URL('/images/logo.png') }}" alt="Tellar"
                                    width="120" /></a>
                        </div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation -->
                        @include('partials.public-navigation')
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span>
                        </button>
                        <div class="vr mx-2 h-25 my-auto"></div>

                        <!-- Login Signup -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li class="profile dropdown active">
                                    <a class="pe-0 dropdown-toggle" href="#" title="My Profile">
                                        <span class="d-none d-sm-inline-block">{{ ucfirst($authUser->fName) }}
                                            {{ ucfirst($authUser->lName) }}</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ ucfirst($authUser->fName) }}
                                            {{ ucfirst($authUser->lName) }}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/profile') }}"><i
                                                    class="fas fa-user"></i>Personal Information</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/favorites') }}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/history') }}"><i
                                                    class="fas fa-history"></i>Orders History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('/support') }}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('signout') }}"><i
                                                    class="fas fa-sign-out-alt"></i>Sign Out</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header end -->

        <!-- Content
============================================= -->
        <div id="content">
            <div class="container mt-4">
                <div class="row">
                    <div class="col-lg-3 tracker-nav">
                        <!-- Nav Link -->
                        @include('account.partials.admin-navigation', ['active' => 'tracker'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">
                        {{-- Flash messages (each shown once) --}}
                        @if (Session::has('success') || session('status'))
                            <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                                {{ Session::get('success') ?? session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                                {{ Session::get('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('info'))
                            <div class="alert alert-info alert-dismissible fade show no-print" role="alert">
                                {{ Session::get('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger no-print">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="tracker-shell mb-4">
                            <div class="tracker-heading">
                                <div class="tracker-heading-copy">
                                    <span class="tracker-heading-icon" aria-hidden="true"><i class="fas fa-receipt"></i></span>
                                    <div>
                                        <h3 class="mb-1">Transaction status</h3>
                                        <p class="mb-2">See what’s happening with your purchases and review their details.</p>
                                        <a class="tracker-support-link" href="{{ route('account.support-cases') }}">View support cases <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                <div class="tracker-heading-actions no-print">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('account.wallet.statement') }}"><i class="fas fa-download me-1" aria-hidden="true"></i>Wallet statement</a>
                                    <button class="btn btn-sm btn-outline-primary" type="button" onclick="window.print()">
                                        <i class="fas fa-print me-1" aria-hidden="true"></i>Print
                                    </button>
                                </div>
                            </div>

                            <div class="tracker-list">
                                <div class="tracker-list-heading">
                                    <span class="fw-semibold text-dark">Recent transactions</span>
                                    <span>{{ number_format($transactions->total()) }} total</span>
                                </div>
                            @forelse ($transactions as $transaction)
                                @php
                                    [$color, $statusLabel, $statusIcon] = $statusMeta($transaction->status);
                                    $created = $transaction->created_at
                                        ? \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y · h:i A')
                                        : '—';
                                    $normalizedStatus = strtolower(trim((string) $transaction->status));
                                    $typeLower = strtolower((string) $transaction->type);
                                    $repeatable = !empty($transaction->customer)
                                        && (str_contains($typeLower, 'airtime') || str_contains($typeLower, 'data') || str_contains($typeLower, 'electricity'));
                                    $statusHint = in_array($normalizedStatus, ['success', 'successful', 'approved', 'completed', 'delivered'], true)
                                        ? 'The provider marked this transaction as complete.'
                                        : (in_array($normalizedStatus, ['pending', 'processing'], true)
                                            ? 'The provider has not confirmed completion yet. Check this status before trying again.'
                                            : (in_array($normalizedStatus, ['failed', 'failure', 'cancelled', 'canceled'], true)
                                                ? 'This transaction failed. Check your wallet history for any refund entry.'
                                                : 'See the latest status reported for this transaction.'));
                                    // Keep what the user typed if the help form for THIS transaction failed validation.
                                    $isSupportTarget = (string) old('_support') === (string) $transaction->id;
                                @endphp
                                <article class="tracker-card p-3 p-md-4">
                                    <div class="tracker-head row g-2 align-items-center">
                                        {{-- Left: date, type, ID --}}
                                        <div class="tracker-main col-7 col-md-4">
                                            <div class="tracker-date text-muted">{{ $created }}</div>
                                            <h5 class="tracker-title mb-1 mt-1">{{ $transaction->type ?: 'Transaction' }}</h5>
                                            <div class="small text-muted">ID: <span class="fw-semibold text-dark text-break">{{ $transaction->order_id ?: 'Unavailable' }}</span></div>
                                        </div>

                                        {{-- Middle: Details / Copy ID / Help (drops below the row on small screens) --}}
                                        <div class="tracker-actions col-12 col-md-4 order-3 order-md-2 d-flex justify-content-center gap-1 no-print">
                                            <button class="btn btn-sm btn-outline-secondary px-2 text-nowrap" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#details-{{ $transaction->id }}" aria-expanded="false"
                                                aria-controls="details-{{ $transaction->id }}">
                                                <i class="fas fa-chevron-down me-1"></i>Details
                                            </button>
                                            @if ($transaction->order_id)
                                                <button class="btn btn-sm btn-outline-secondary px-2 text-nowrap js-copy-id" type="button"
                                                    data-copy="{{ $transaction->order_id }}" aria-label="Copy transaction ID">
                                                    <i class="far fa-copy me-1"></i><span class="js-copy-label">Copy ID</span>
                                                </button>
                                            @endif
                                            <a class="btn btn-sm btn-outline-secondary px-2 text-nowrap" href="{{ route('account.transactions.receipt', $transaction->id) }}">Receipt</a>
                                            @if ($repeatable)
                                                <form method="POST" action="{{ route('account.transactions.repeat', $transaction->id) }}" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-outline-secondary px-2 text-nowrap" type="submit">Buy again</button>
                                                </form>
                                            @endif
                                            <button class="btn btn-sm btn-outline-primary px-2 text-nowrap" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#support-{{ $transaction->id }}" aria-expanded="false"
                                                aria-controls="support-{{ $transaction->id }}">
                                                <i class="fas fa-life-ring me-1"></i>Help
                                            </button>
                                        </div>

                                        {{-- Right: amount and status --}}
                                        <div class="tracker-metrics col-5 col-md-4 order-2 order-md-3 text-end">
                                            <div class="tracker-amount fw-bold">&#8358;{{ number_format((float) $transaction->amount, 2) }}</div>
                                            <span class="badge rounded-pill bg-{{ $color }} tracker-status" role="status">
                                                <i class="fas {{ $statusIcon }}" aria-hidden="true"></i>{{ $statusLabel }}
                                            </span>
                                            <small class="d-block text-muted mt-1">{{ $statusHint }}</small>
                                        </div>
                                    </div>

                                    <div class="collapse" id="details-{{ $transaction->id }}">
                                        <div class="tracker-details row g-3 small">
                                            <div class="col-sm-6">
                                                <div class="text-muted">Provider reference</div>
                                                <div class="reference fw-semibold">{{ $transaction->reference ?: 'Not available' }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Trace ID</div>
                                                <div class="reference fw-semibold">{{ $transaction->tracking ?: 'Not available' }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Recipient / meter</div>
                                                <div class="reference fw-semibold">{{ $transaction->customer ?: 'Not available' }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Channel</div>
                                                <div class="fw-semibold">{{ $transaction->channel ?: 'Not recorded' }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Last updated</div>
                                                <div class="fw-semibold">{{ $transaction->updated_at?->format('M d, Y h:i A') ?: 'Not available' }}</div>
                                            </div>
                                        </div>

                                        @if ($transaction->events->isNotEmpty())
                                            <div class="mt-3 pt-3 border-top">
                                                <div class="text-muted small fw-semibold mb-3">Transaction timeline</div>
                                                <ol class="tracker-timeline list-unstyled mb-0">
                                                    @foreach ($transaction->events as $event)
                                                        <li class="tracker-timeline-item">
                                                            <span class="tracker-timeline-dot" aria-hidden="true"></span>
                                                            <div>
                                                                <div class="fw-semibold small">{{ $event->title }}</div>
                                                                @if ($event->description)<div class="small text-muted">{{ $event->description }}</div>@endif
                                                                <small class="text-muted">{{ $event->created_at?->format('M d, Y h:i A') }}</small>
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ol>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="collapse no-print" id="support-{{ $transaction->id }}"
                                        data-open-on-load="{{ $isSupportTarget && $errors->any() ? '1' : '0' }}">
                                        <form class="support-form mt-3 pt-3 border-top" method="POST"
                                            action="{{ route('account.tracker.support', $transaction->id) }}" data-once>
                                            @csrf
                                            <input type="hidden" name="_support" value="{{ $transaction->id }}">
                                            <label class="form-label fw-semibold" for="message-{{ $transaction->id }}">What do you need help with?</label>
                                            <div class="input-group">
                                                <input class="form-control" id="message-{{ $transaction->id }}" name="message"
                                                    value="{{ $isSupportTarget ? old('message') : '' }}"
                                                    maxlength="2000" minlength="10" required placeholder="Describe the issue">
                                                <button class="btn btn-primary" type="submit">Send</button>
                                            </div>
                                            <div class="form-text">At least 10 characters.</div>
                                        </form>
                                    </div>
                                </article>
                            @empty
                                <div class="tracker-empty">
                                    <span class="tracker-empty-icon" aria-hidden="true"><i class="fas fa-receipt"></i></span>
                                    <h5 class="text-dark">No transactions yet</h5>
                                    <p class="text-muted mb-0">Your airtime, data, electricity and wallet transactions will appear here.</p>
                                </div>
                            @endforelse

                            <div class="d-flex justify-content-center mt-3 no-print">{{ $transactions->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        @include('account.partials.footer')
        <!-- Footer end -->

    </div>
    <!-- Document Wrapper end -->

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        (function () {
            // ---- Copy a transaction ID (reads data-copy, so no value is written into inline JavaScript) ----
            function flash(btn) {
                var label = btn.querySelector('.js-copy-label');
                if (!label) return;
                var original = label.textContent;
                label.textContent = 'Copied';
                setTimeout(function () { label.textContent = original; }, 1800);
            }

            function fallbackCopy(value, btn) {
                var ta = document.createElement('textarea');
                ta.value = value;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                var ok = false;
                try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
                document.body.removeChild(ta);
                if (ok) {
                    flash(btn);
                } else {
                    window.prompt('Copy transaction ID:', value);
                }
            }

            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.js-copy-id');
                if (!btn) return;
                var value = btn.getAttribute('data-copy');
                if (!value) return;

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(value).then(function () { flash(btn); }).catch(function () {
                        fallbackCopy(value, btn);
                    });
                } else {
                    fallbackCopy(value, btn);
                }
            });

            // ---- Stop duplicate help messages: disable the button once the form is sent ----
            document.querySelectorAll('form[data-once]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    form.dataset.submitting = '1';
                    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = true; });
                });
            });

            // The Back button can restore the page with the buttons still disabled.
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                document.querySelectorAll('form[data-once]').forEach(function (form) {
                    form.dataset.submitting = '0';
                    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = false; });
                });
            });

            // ---- Re-open the help box that failed validation ----
            document.querySelectorAll('[data-open-on-load="1"]').forEach(function (el) {
                bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
            });
        })();
    </script>
</body>

</html>