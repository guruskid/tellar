<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>Service &amp; Transaction Status - Tellar</title>
  <meta name="description" content="Check Tellar service availability and look up the status of an airtime, data, or bill payment transaction.">
  <meta name="keywords" content="transaction status, check payment status, track transaction, verify payment, bill payment history, data purchase history, airtime recharge status, electricity payment tracking, secure transaction monitoring">


  <!-- Web Fonts
============================================= -->
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Stylesheet
============================================= -->
<link rel="stylesheet" type="text/css" href="{{URL('vendor/bootstrap/css/bootstrap.min.css')}}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
    integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" type="text/css" href="{{URL('css/stylesheet.css')}}" />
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

    .status-hero {
      position: relative;
      overflow: hidden;
      padding: clamp(1.75rem, 4vw, 3.25rem);
      border: 1px solid #e4edf6;
      border-radius: 1.25rem;
      background:
        radial-gradient(ellipse at 92% 8%, rgba(162, 202, 241, 0.35), transparent 35%),
        linear-gradient(135deg, #fff 0%, #f0f6fc 100%);
      box-shadow: 0 14px 40px rgba(20, 42, 75, 0.06);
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

    .status-hero h1 {
      margin-bottom: 0.65rem;
      color: #162d4d;
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 700;
      letter-spacing: -0.035em;
    }

    .status-hero-copy {
      max-width: 640px;
      margin-bottom: 0;
      color: #607087;
      font-size: 1rem;
      line-height: 1.7;
    }

    .status-cards {
      margin-top: 1.25rem;
    }

    .status-service-card {
      height: 100%;
      padding: 1.2rem;
      border: 1px solid #e5ebf2;
      border-radius: 0.9rem;
      background: #fff;
      box-shadow: 0 8px 24px rgba(20, 42, 75, 0.045);
    }

    .status-service-icon {
      display: grid;
      width: 2.65rem;
      height: 2.65rem;
      flex: 0 0 auto;
      place-items: center;
      border-radius: 0.75rem;
      background: #edf5fd;
      color: #2672bd;
      font-size: 1rem;
    }

    .status-service-name {
      color: #203652;
      font-weight: 650;
    }

    .status-service-card .badge {
      padding: 0.45rem 0.65rem;
      font-size: 0.73rem;
      font-weight: 650;
    }

    .status-lookup {
      margin-top: 1.5rem;
      padding: clamp(1.25rem, 3vw, 2rem);
      border: 1px solid #e5ebf2;
      border-radius: 1rem;
      background: #fff;
      box-shadow: 0 12px 32px rgba(20, 42, 75, 0.055);
    }

    .status-lookup h2,
    .status-history h2,
    .status-notices h2 {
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

    .status-notices,
    .status-history {
      margin-top: 1.5rem;
      padding: clamp(1.25rem, 3vw, 1.75rem);
      border: 1px solid #e5ebf2;
      border-radius: 1rem;
      background: #fff;
      box-shadow: 0 8px 24px rgba(20, 42, 75, 0.045);
    }

    .status-notices {
      border-color: #f1dfb1;
      background: #fffaf0;
    }

    .status-notice-item + .status-notice-item {
      margin-top: 0.75rem;
      padding-top: 0.75rem;
      border-top: 1px solid rgba(126, 91, 20, 0.12);
    }

    .status-history .table {
      margin-bottom: 0;
    }

    .status-history .table th {
      color: #718096;
      font-size: 0.76rem;
      font-weight: 650;
      letter-spacing: 0.04em;
      text-transform: uppercase;
    }

    .status-rate {
      min-width: 4.2rem;
      padding: 0.42rem 0.6rem;
      font-size: 0.76rem;
      font-weight: 650;
    }

    @media (max-width: 575.98px) {
      .status-content {
        padding-top: 1.5rem;
      }

      .status-service-card {
        padding: 1rem;
      }

      .status-service-card .badge {
        font-size: 0.68rem;
      }
    }
  </style>
  @include('transact.partials.result-styles')
  {{-- <link rel="stylesheet" type="text/css" href="{{URL('vendor/intl-tel-input/css/intlTelInput.min.css')}}" /> --}}
  {{-- <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" /> --}}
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

  <!-- Document Wrapper   
============================================= -->
  <div id="main-wrapper">

    <!-- Header
  ============================================= -->
    <header id="header">
      <div class="container">
        <div class="header-row">
          <div class="header-column justify-content-start">

            <!-- Logo
        ============================================= -->
            <div class="logo">
              <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar" width="120" /></a>
            </div><!-- Logo end -->

          </div>

          <div class="header-column justify-content-end">

            <!-- Primary Navigation
        ============================================= -->
            @include('partials.public-navigation')
            <!-- Primary Navigation end -->

            <!-- Collapse Button
    =============================== -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
              <span></span> <span></span> <span></span> </button>
            <div class="vr mx-2 h-25 my-auto"></div>
            <!-- Login Signup
    =============================== -->
            <nav class="login-signup navbar navbar-expand">
              <ul class="navbar-nav">
                @guest
                    @if (Route::has('signin'))
                        <li><a href="{{ route('signin')}}">Sign In</a> </li>
                    @endif

                    @if (Route::has('signup'))
                        <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                    href="{{Route('signup')}}">Sign
                                    Up</a></li>
                    @endif
                    
                @else
                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                    href="{{Route('account')}}">Dashboard</a></li>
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

            $maskId = function ($value) {
              $value = trim((string) $value);
              if ($value === '') {
                return 'Unavailable';
              }
              if (strlen($value) <= 6) {
                return substr($value, 0, 2) . str_repeat('•', max(1, strlen($value) - 2));
              }
              return substr($value, 0, 4) . str_repeat('•', max(2, strlen($value) - 7)) . substr($value, -3);
            };
          @endphp

          <section class="status-hero" aria-labelledby="status-title">
            <div class="status-eyebrow"><i class="fas fa-magnifying-glass" aria-hidden="true"></i> Transaction status</div>
            <h1 id="status-title">Check your transaction</h1>
            <p class="status-hero-copy">Use your transaction ID, email, phone or meter number to see the latest status. No account is required.</p>
          </section>

          <section class="status-lookup" aria-labelledby="transaction-lookup-title">
            <div class="row align-items-center g-4">
              <div class="col-lg-5">
                <div class="status-eyebrow mb-2"><i class="fas fa-magnifying-glass" aria-hidden="true"></i> Transaction lookup</div>
                <h2 id="transaction-lookup-title" class="mb-2">Check a transaction</h2>
                <p class="mb-0">Enter the transaction ID, the email used at checkout, or the phone / meter number for the purchase.</p>
              </div>
              <div class="col-lg-7">
                <form method="GET" action="{{ route('search') }}">
                  <label for="transaction-id" class="form-label fw-semibold">Transaction ID, email, phone or meter</label>
                  <div class="input-group">
                    <input type="search" class="form-control" name="transid" id="transaction-id"
                      value="{{ request('transid') }}" placeholder="e.g. TXN123456, you@example.com, 0803..."
                      autocomplete="off" required aria-describedby="transaction-lookup-error">
                    <button class="btn btn-primary px-4" type="submit"><i class="fas fa-magnifying-glass me-2" aria-hidden="true"></i>Check status</button>
                  </div>
                  @error('transid')
                    <div class="text-danger small mt-2" id="transaction-lookup-error">{{ $message }}</div>
                  @else
                    <small class="form-text text-muted d-block mt-2">Your transaction details are only shown when they match your search.</small>
                  @enderror
                </form>
              </div>
            </div>
          </section>

          @auth
            <section class="status-history" aria-labelledby="your-transactions-title">
              <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                  <div class="status-eyebrow mb-2"><i class="fas fa-receipt" aria-hidden="true"></i> Your activity</div>
                  <h2 id="your-transactions-title" class="mb-0">Your recent transactions</h2>
                </div>
                <a class="small fw-semibold text-decoration-none" href="{{ route('account.tracker') }}">Open full tracker <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
              </div>

              @if ($recentTransactions->isNotEmpty())
                <div class="status-results-scroll" aria-label="Your recent transactions">
                  @foreach ($recentTransactions as $transaction)
                    @php
                      [$txBadge, $txLabel, $txIcon] = $transactionStatus($transaction->status);
                    @endphp
                    <article class="status-tx-card">
                      <div class="status-tx-card-head">
                        <div>
                          <h3 class="status-tx-title">{{ $transaction->type ?: 'Transaction' }}</h3>
                          <div class="status-tx-id">ID: {{ $transaction->order_id ?: 'Unavailable' }}</div>
                          <div class="status-tx-date">{{ $transaction->created_at?->format('M d, Y · h:i A') ?: 'Date unavailable' }}</div>
                        </div>
                        <div class="text-end">
                          <div class="status-tx-amount">@currency($transaction->amount)</div>
                          <span class="badge rounded-pill bg-{{ $txBadge }}"><i class="fas {{ $txIcon }} me-1" aria-hidden="true"></i>{{ $txLabel }}</span>
                        </div>
                      </div>

                      <dl class="status-tx-meta">
                        <div>
                          <dt>Recipient / meter</dt>
                          <dd>{{ $transaction->customer ?: 'Not available' }}</dd>
                        </div>
                        <div>
                          <dt>Provider reference</dt>
                          <dd>{{ $transaction->reference ?: 'Not available' }}</dd>
                        </div>
                        <div>
                          <dt>Channel</dt>
                          <dd>{{ $transaction->channel ?: 'Not recorded' }}</dd>
                        </div>
                        <div>
                          <dt>Last updated</dt>
                          <dd>{{ $transaction->updated_at?->format('M d, Y · h:i A') ?: 'Not available' }}</dd>
                        </div>
                      </dl>

                      @if ($transaction->events->isNotEmpty())
                        <ol class="status-tx-timeline" aria-label="Transaction timeline">
                          @foreach ($transaction->events as $event)
                            <li class="status-tx-timeline-item">
                              <span class="status-tx-timeline-dot" aria-hidden="true"></span>
                              <div class="status-tx-timeline-title">{{ $event->title }}</div>
                              @if ($event->description)
                                <div class="status-tx-timeline-text">{{ $event->description }}</div>
                              @endif
                              <small class="text-muted">{{ $event->created_at?->format('M d, Y · h:i A') }}</small>
                            </li>
                          @endforeach
                        </ol>
                      @endif
                    </article>
                  @endforeach
                </div>
              @else
                <div class="status-empty">
                  <span class="status-empty-icon" aria-hidden="true"><i class="fas fa-receipt"></i></span>
                  <h3>No transactions yet</h3>
                  <p>Your airtime, data, bill and wallet transactions will appear here.</p>
                </div>
              @endif
            </section>
          @endauth

          @if ($liveTransactions->isNotEmpty())
            <section class="status-history" aria-labelledby="live-transactions-title">
              <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-2">
                <div>
                  <div class="status-eyebrow mb-2"><i class="fas fa-tower-broadcast" aria-hidden="true"></i> Live updates</div>
                  <h2 id="live-transactions-title" class="mb-0">Latest transaction activity</h2>
                </div>
                <small class="text-muted"><i class="fas fa-eye-slash me-1" aria-hidden="true"></i>Identifiers partially hidden</small>
              </div>
              <div class="status-live-list" data-auto-scroll tabindex="0"
                aria-label="Latest transaction activity. Scrolling pauses when focused or hovered.">
                @foreach ($liveTransactions as $transaction)
                  @php
                    [$txBadge, $txLabel, $txIcon] = $transactionStatus($transaction->status);
                  @endphp
                  <div class="status-live-item">
                    <span class="status-live-dot" aria-hidden="true"></span>
                    <div class="status-live-main">
                      <div class="status-live-title">{{ $transaction->type ?: 'Transaction' }}</div>
                      <div class="status-live-id">
                        ID {{ $maskId($transaction->order_id) }}
                        @if ($transaction->channel) · {{ ucfirst($transaction->channel) }} @endif
                        · {{ $transaction->created_at?->diffForHumans() }}
                      </div>
                    </div>
                    <div class="status-live-amount">@currency($transaction->amount)</div>
                    <span class="badge rounded-pill bg-{{ $txBadge }}"><i class="fas {{ $txIcon }} me-1" aria-hidden="true"></i>{{ $txLabel }}</span>
                  </div>
                @endforeach
              </div>
              <small class="form-text text-muted d-block mt-2">This feed refreshes on reload. Use the lookup above to see the full details of your own transaction.</small>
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
  <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{URL('js/theme.js')}}"></script>
  <script>
    (function () {
      'use strict';

      var lists = document.querySelectorAll('[data-auto-scroll]');
      if (!lists.length) return;

      var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      lists.forEach(function (list) {
        var paused = false;

        list.addEventListener('mouseenter', function () { paused = true; });
        list.addEventListener('mouseleave', function () { paused = false; });
        list.addEventListener('focusin', function () { paused = true; });
        list.addEventListener('focusout', function () { paused = false; });

        if (reduceMotion) return;

        window.setInterval(function () {
          if (paused) return;
          if (list.scrollHeight <= list.clientHeight + 4) return;

          // Loop back to the newest item after reaching the oldest one.
          if (list.scrollTop + list.clientHeight >= list.scrollHeight - 2) {
            list.scrollTo({ top: 0, behavior: 'smooth' });
          } else {
            list.scrollTop += 2;
          }
        }, 30);
      });
    })();
  </script>
</body>

</html>