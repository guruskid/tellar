<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Transaction Status - Tellar</title>
    <meta name="description" content="Check the status of a Tellar airtime, data, electricity or wallet transaction using the transaction ID, email, phone or meter number.">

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
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .status-page {
            min-height: 100vh;
            background: #f4f7fb;
        }

        .status-content {
            padding: clamp(2rem, 5vw, 4.5rem) 0;
        }

        .status-container {
            max-width: 1120px;
        }

        .status-page-title {
            margin-bottom: 0.55rem;
            color: #162d4d;
            font-size: clamp(1.8rem, 3.4vw, 2.6rem);
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .status-page-copy {
            max-width: 680px;
            margin-bottom: 0;
            color: #607087;
            line-height: 1.7;
        }

        .status-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
            color: #2672bd;
            font-size: 0.77rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .status-eyebrow a {
            color: inherit;
            text-decoration: none;
        }

        .status-lookup {
            margin-top: 1.5rem;
            padding: clamp(1.25rem, 3vw, 2rem);
            border: 1px solid #e5ebf2;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 12px 32px rgba(20, 42, 75, 0.055);
        }

        .status-lookup h2 {
            color: #1b304d;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .status-lookup p {
            color: #6a7a8e;
            font-size: 0.9rem;
        }

        .status-lookup .form-control {
            min-height: 52px;
            border-color: #dce5ef;
            border-radius: 0.65rem;
        }

        .status-lookup .form-control:focus {
            border-color: #4483c1;
            box-shadow: 0 0 0 0.2rem rgba(57, 116, 198, 0.13);
        }

        .status-lookup .btn {
            min-height: 52px;
            border-radius: 0.65rem;
            font-weight: 600;
        }

        .status-history {
            margin-top: 1.5rem;
            padding: clamp(1.25rem, 3vw, 1.75rem);
            border: 1px solid #e5ebf2;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 24px rgba(20, 42, 75, 0.045);
        }

        .status-history h2 {
            color: #1b304d;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .status-search-summary {
            color: #6a7a8e;
            font-size: 0.88rem;
        }

        @media (max-width: 575.98px) {
            .status-content {
                padding-top: 1.5rem;
            }

            .status-lookup .btn {
                width: 100%;
                margin-top: 0.5rem;
            }
        }

        @media print {
            #header,
            #footer,
            #back-to-top,
            #preloader,
            .no-print {
                display: none !important;
            }
        }
    </style>
    @include('transact.partials.result-styles')
</head>

<body class="status-page">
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
        $transactionStatus = function ($status) {
            $status = strtolower(trim((string) $status));
            if (in_array($status, ['success', 'successful', 'approved', 'completed', 'delivered'], true)) {
                return ['success', 'Successful', 'fa-circle-check'];
            }
            if (in_array($status, ['pending', 'processing', 'initiated'], true)) {
                return ['warning text-dark', 'Processing', 'fa-clock'];
            }
            if (in_array($status, ['failed', 'failure', 'cancelled', 'canceled', 'reversed'], true)) {
                return ['danger', 'Failed', 'fa-circle-exclamation'];
            }
            if ($status === 'refunded') {
                return ['secondary', 'Refunded', 'fa-rotate-left'];
            }
            return ['light text-dark border', $status === '' ? 'Unknown' : ucfirst($status), 'fa-circle-question'];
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
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>

                        <!-- Login Signup -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                @guest
                                    @if (Route::has('signin'))
                                        <li><a href="{{ route('signin') }}">Sign In</a></li>
                                    @endif

                                    @if (Route::has('signup'))
                                        <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                                href="{{ route('signup') }}">Sign Up</a></li>
                                    @endif
                                @else
                                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                            href="{{ route('account') }}">Dashboard</a></li>
                                @endguest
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
            <section class="status-content">
                <div class="container status-container">

                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                        <div>
                            <div class="status-eyebrow">
                                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                                <a href="{{ route('status') }}">Service status</a>
                                <span aria-hidden="true">/</span>
                                <span>Transaction lookup</span>
                            </div>
                            <h1 class="status-page-title">Transaction status</h1>
                            <p class="status-page-copy">Check a Tellar transaction using the transaction ID, email,
                                phone or meter number. No account is required.</p>
                        </div>
                        <a class="btn btn-sm btn-outline-primary no-print" href="{{ route('status') }}">
                            <i class="fas fa-wave-square me-1" aria-hidden="true"></i>Service health
                        </a>
                    </div>

                    <section class="status-lookup" aria-labelledby="transaction-lookup-title">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-5">
                                <h2 id="transaction-lookup-title" class="mb-2">Check a transaction</h2>
                                <p class="mb-0">Enter the transaction ID, the email used at checkout, or the phone /
                                    meter number for the purchase.</p>
                            </div>
                            <div class="col-lg-7">
                                <form method="GET" action="{{ route('search') }}" role="search">
                                    <label for="transaction-id" class="form-label fw-semibold">Transaction ID, email,
                                        phone or meter</label>
                                    <div class="input-group">
                                        <input type="search" class="form-control" name="transid" id="transaction-id"
                                            value="{{ $query ?? request('transid') }}"
                                            placeholder="e.g. TXN123456, you@example.com, 0803..."
                                            autocomplete="off" required aria-describedby="transaction-lookup-error">
                                        <button class="btn btn-primary px-4" type="submit"><i
                                                class="fas fa-magnifying-glass me-2"
                                                aria-hidden="true"></i>Check status</button>
                                    </div>
                                    @error('transid')
                                        <div class="text-danger small mt-2" id="transaction-lookup-error">{{ $message }}
                                        </div>
                                    @else
                                        <small class="form-text text-muted d-block mt-2">Results only appear when the
                                            details match exactly. Contact support if you cannot find a transaction.</small>
                                    @enderror
                                </form>
                            </div>
                        </div>
                    </section>

                    @if (($query ?? '') !== '')
                        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mt-4 mb-2">
                            <div>
                                <h2 class="h5 mb-1">Results for “{{ $query }}”</h2>
                                @php $foundCount = $transactions->count(); @endphp
                                <p class="status-search-summary mb-0">{{ number_format($foundCount) }} {{ \Illuminate\Support\Str::plural('transaction', $foundCount) }} found{{ $foundCount >= 100 ? ' · showing the newest 100' : '' }}</p>
                            </div>
                            <div class="d-flex gap-2 no-print">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('search') }}">Clear</a>
                                @if ($transactions->isNotEmpty())
                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                        onclick="window.print()"><i class="fas fa-print me-1"
                                            aria-hidden="true"></i>Print</button>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($transactions->isNotEmpty())
                        <div class="status-results-scroll" aria-label="Transaction results">
                            @foreach ($transactions as $transaction)
                                @php
                                    [$txBadge, $txLabel, $txIcon] = $transactionStatus($transaction->status);
                                    $paidAt = null;
                                    if ($transaction->paid_at) {
                                        try {
                                            $paidAt = \Carbon\Carbon::parse($transaction->paid_at);
                                        } catch (\Throwable $exception) {
                                            $paidAt = null;
                                        }
                                    }
                                @endphp
                                <article class="status-tx-card">
                                    <div class="status-tx-card-head">
                                        <div>
                                            <h3 class="status-tx-title">{{ $transaction->type ?: 'Transaction' }}</h3>
                                            <div class="status-tx-id">ID: {{ $transaction->order_id ?: 'Unavailable' }}
                                            </div>
                                            <div class="status-tx-date">
                                                {{ $transaction->created_at?->format('M d, Y · h:i A') ?: 'Date unavailable' }}
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="status-tx-amount">@currency($transaction->amount)</div>
                                            <span class="badge rounded-pill bg-{{ $txBadge }}"><i
                                                    class="fas {{ $txIcon }} me-1"
                                                    aria-hidden="true"></i>{{ $txLabel }}</span>
                                        </div>
                                    </div>

                                    <dl class="status-tx-meta">
                                        <div>
                                            <dt>Recipient / meter</dt>
                                            <dd>{{ $transaction->customer ?: 'Not available' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Email</dt>
                                            <dd>{{ $transaction->email ?: 'Not available' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Provider reference</dt>
                                            <dd>{{ $transaction->reference ?: 'Not available' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Trace ID</dt>
                                            <dd>{{ $transaction->tracking ?: 'Not available' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Channel</dt>
                                            <dd>{{ $transaction->channel ?: 'Not recorded' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Paid at</dt>
                                            <dd>{{ $paidAt?->format('M d, Y · h:i A') ?: 'Not available' }}</dd>
                                        </div>
                                        @if ((float) $transaction->discount_amount > 0)
                                            <div>
                                                <dt>Promo discount</dt>
                                                <dd>@currency($transaction->discount_amount)
                                                    @if ($transaction->promo_code)
                                                        <span class="text-muted fw-normal">({{ $transaction->promo_code }})</span>
                                                    @endif
                                                </dd>
                                            </div>
                                        @endif
                                    </dl>

                                    @if ($transaction->events->isNotEmpty())
                                        <ol class="status-tx-timeline" aria-label="Transaction timeline">
                                            @foreach ($transaction->events as $event)
                                                <li class="status-tx-timeline-item">
                                                    <span class="status-tx-timeline-dot" aria-hidden="true"></span>
                                                    <div class="status-tx-timeline-title">{{ $event->title }}</div>
                                                    @if ($event->description)
                                                        <div class="status-tx-timeline-text">
                                                            {{ $event->description }}</div>
                                                    @endif
                                                    <small
                                                        class="text-muted">{{ $event->created_at?->format('M d, Y · h:i A') }}</small>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @elseif (($query ?? '') !== '')
                        <section class="status-history" role="status">
                            <div class="status-empty">
                                <span class="status-empty-icon" aria-hidden="true"><i
                                        class="fas fa-magnifying-glass"></i></span>
                                <h3>No transaction found</h3>
                                <p>We could not find a transaction for “{{ $query }}”. Check the ID, email, phone or
                                    meter number and try again, or contact support if the payment was recent.</p>
                                <a class="btn btn-sm btn-primary mt-3" href="{{ route('support') }}">Contact
                                    support</a>
                            </div>
                        </section>
                    @else
                        <section class="status-history" role="status">
                            <div class="status-empty">
                                <span class="status-empty-icon" aria-hidden="true"><i
                                        class="fas fa-receipt"></i></span>
                                <h3>Enter your transaction details</h3>
                                <p>Use the form above to see the current status, amount, provider reference and
                                    timeline for a transaction.</p>
                            </div>
                        </section>
                    @endif
                </div>
            </section>
        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        <footer id="footer">
            <div class="container">
                <div class="footer-copyright">
                    <p class="copyright-text">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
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
    <script src="{{ URL('js/theme.js') }}"></script>
</body>

</html>
