<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Transactions - Tellar</title>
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
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/daterangepicker/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .transactions-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .transactions-hero h1 { color: #fff !important; }
        .transactions-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .transactions-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .transactions-total { min-width: 9.5rem; border: 1px solid rgba(255,255,255,.25); background: rgba(255,255,255,.1); border-radius: .75rem; }
        .transactions-panel { border: 1px solid #e6ebf2; }
        .transactions-table { min-width: 760px; }
        .transactions-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .transactions-table tbody tr:last-child td { border-bottom: 0; }
        .transaction-details > td { padding: .5rem 1rem 1rem; background: #f7f9fc; }
        .transaction-details-panel { border: 1px solid #e3e9f1; border-radius: .65rem; }
        .transaction-field { min-height: 3.25rem; overflow-wrap: anywhere; }
        .transaction-field-label { color: #687386; font-size: .75rem; }
        @media (max-width: 575.98px) { .transactions-total { width: 100%; } }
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
                        <div class="logo me-2 me-lg-3">
                            <a href="{{ URL('/') }}"><img src="{{ URL('images/logo.png') }}" alt="Tellar"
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
                                        <span class="d-none d-sm-inline-block">My Profile</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ ucfirst(Auth::user()->fName) }}
                                            {{ ucfirst(Auth::user()->lName) }}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/profile') }}"><i
                                                    class="fas fa-user"></i>Personal Information</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/transactions') }}"><i
                                                    class="fas fa-receipt"></i>Transactions</a></li>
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
                    <div class="col-lg-3">
                        <!-- Nav Link -->
                        @include('account.partials.admin-navigation', ['active' => 'transactions'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">
                        <div class="transactions-hero shadow-md rounded p-4 p-md-5 mb-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="transactions-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                                    <div>
                                        <span class="small fw-semibold text-uppercase">Account activity</span>
                                        <h1 class="h2 mb-1">Transactions</h1>
                                        <p class="text-muted mb-0">Search and review your transaction history.</p>
                                    </div>
                                </div>
                                <div class="transactions-total px-3 py-2">
                                    <span class="text-muted small d-block">Matching records</span>
                                    <strong class="fs-5">{{ number_format($alltransact->total()) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="transactions-panel bg-white shadow-md rounded p-3 p-md-4">
                            <form method="GET" action="{{ url()->current() }}" class="bg-light rounded p-3 p-md-4 mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <label for="transid" class="form-label fw-semibold mb-1">Find a transaction</label>
                                        <p class="small text-muted mb-0">Search by transaction ID, reference, or email.</p>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fas fa-search text-muted" aria-hidden="true"></i>
                                            </span>
                                            <input type="search" class="form-control bg-white border-start-0" name="transid" id="transid"
                                                value="{{ request('transid') }}" maxlength="100"
                                                placeholder="Enter an ID, reference, or email" autocomplete="off">
                                        </div>
                                    </div>
                                    @if (request()->filled('transid'))
                                        <div class="col-auto">
                                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary h-100">Clear</a>
                                        </div>
                                    @endif
                                    <div class="col-auto">
                                        <button class="btn btn-primary px-4 h-100" type="submit">Search</button>
                                    </div>
                                </div>
                                @error('transid')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </form>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <div>
                                    <h2 class="h5 mb-1">{{ request()->filled('transid') ? 'Search results' : 'Recent transactions' }}</h2>
                                    <p class="small text-muted mb-0">
                                        @if ($alltransact->total() > 0)
                                            Showing {{ number_format($alltransact->firstItem()) }}–{{ number_format($alltransact->lastItem()) }} of {{ number_format($alltransact->total()) }}
                                        @else
                                            No matching transactions
                                        @endif
                                    </p>
                                </div>
                                <span class="small text-muted"><i class="fas fa-circle-info me-1" aria-hidden="true"></i>Select a transaction ID to view details.</span>
                            </div>

                            @php
                                $offset = ($alltransact->firstItem() ?? 1) - 1;
                            @endphp
                            <div class="table-responsive mt-3">
                                <table class="table table-hover align-middle transactions-table mb-0">
                                    <thead class="table-light">
                                        <tr class="text-muted">
                                            <th>#</th>
                                            <th>Transaction ID</th>
                                            <th>Service</th>
                                            <th>Amount</th>
                                            <th>Date &amp; Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($alltransact as $transaction)
                                            @php
                                                $status = strtolower((string) $transaction->status);
                                                $badge = in_array($status, ['success', 'successful', 'completed', 'delivered'])
                                                    ? 'success'
                                                    : (in_array($status, ['failed', 'failure', 'cancelled', 'canceled']) ? 'danger' : 'warning');
                                                $date = $transaction->created_at ? \Carbon\Carbon::parse($transaction->created_at) : null;
                                                $canRefund = (int) Auth::user()->role === 2
                                                    && in_array($status, ['cancelled', 'canceled', 'failure', 'failed'])
                                                    && (int) $transaction->failed_count !== 1;
                                            @endphp
                                            <tr>
                                                <th scope="row">{{ $offset + $loop->iteration }}</th>
                                                <td>
                                                    <a href="#transactionDetails{{ $transaction->id }}"
                                                        class="text-primary fw-bold" data-bs-toggle="collapse"
                                                        role="button" aria-expanded="false"
                                                        aria-controls="transactionDetails{{ $transaction->id }}">
                                                        {{ $transaction->order_id }}
                                                    </a>
                                                </td>
                                                <td>{{ $transaction->type }}</td>
                                                <td>@currency($transaction->amount)</td>
                                                <td @if ($date) title="{{ $date->diffForHumans() }}" @endif>{{ $date?->format('d M Y, h:i A') ?: '—' }}</td>
                                                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($transaction->status) }}</span></td>
                                            </tr>

                                            <!-- Collapsible row: details are loaded the first time it opens -->
                                            <tr id="transactionDetails{{ $transaction->id }}"
                                                class="collapse transaction-details"
                                                data-id="{{ $transaction->id }}">
                                                <td colspan="6">
                                                    <div class="transaction-details-panel p-3 bg-white">
                                                        <div class="row">
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Transaction type</span>
                                                                <span class="text-3 d-block fw-bold" data-field="type">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Transaction ID</span>
                                                                <span class="text-3 d-block fw-bold" data-field="order_id">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Transaction status</span>
                                                                <span class="text-3 d-block fw-bold" data-field="status">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Transaction date</span>
                                                                <span class="text-3 d-block fw-bold" data-field="created_at">-</span>
                                                            </div>
                                                        </div>
                                                        <hr>

                                                        <div class="row">
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Reference number</span>
                                                                <span class="text-3 d-block fw-bold" data-field="reference">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Trace ID</span>
                                                                <span class="text-3 d-block fw-bold" data-field="trace_id">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Amount</span>
                                                                <span class="text-3 d-block fw-bold" data-field="amount">-</span>
                                                            </div>
                                                            @if ($canRefund)
                                                                <div class="col-6 col-lg-3">
                                                                    <button type="button" class="btn btn-danger btn-sm px-4 js-refund"
                                                                        data-id="{{ $transaction->id }}">Refund</button>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <hr>

                                                        <div class="row">
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Customer ID</span>
                                                                <span class="text-3 d-block fw-bold" data-field="customer_id">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Email</span>
                                                                <span class="text-3 d-block fw-bold" data-field="email">-</span>
                                                            </div>
                                                            <div class="col-6 col-lg-3 transaction-field"><span class="transaction-field-label">Channel</span>
                                                                <span class="text-3 d-block fw-bold" data-field="channel">-</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-5">
                                                    <i class="fas fa-receipt fa-2x d-block mb-3" aria-hidden="true"></i>
                                                    <span class="fw-semibold d-block text-dark">{{ request()->filled('transid') ? 'No transactions match your search' : 'No transactions yet' }}</span>
                                                    {{ request()->filled('transid') ? 'Try another ID, reference, or email.' : 'Your transactions will appear here.' }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    </table>
                                </div>

                                @if ($alltransact->hasPages())
                                    <div class="mt-4">{{ $alltransact->links() }}</div>
                                @endif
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
    <script src="{{ URL('vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ URL('vendor/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        $(function () {
            var detailsUrl = "{{ url('account/transactions') }}/";
            var refundUrl = "{{ url('account/transactions/refund') }}/";
            var csrfToken = "{{ csrf_token() }}";

            // Load details once, the first time a row is opened.
            $(document).on('show.bs.collapse', '.transaction-details', function () {
                var $row = $(this);
                if ($row.data('loaded') || $row.data('loading')) return;

                $row.data('loading', true);
                $row.find('[data-field]').text('Loading...');

                $.ajax({
                    url: detailsUrl + encodeURIComponent($row.data('id')),
                    type: 'GET',
                    dataType: 'json'
                }).done(function (response) {
                    $row.find('[data-field]').each(function () {
                        var value = response[$(this).data('field')];
                        $(this).text(value !== undefined && value !== null && value !== '' ? value : '-');
                    });
                    $row.data('loaded', true);
                }).fail(function (xhr) {
                    console.error('Error fetching transaction details:', xhr);
                    $row.find('[data-field]').text('-');
                    $row.find('[data-field="status"]').first().text('Could not load details. Close and reopen to retry.');
                }).always(function () {
                    $row.data('loading', false);
                });
            });

            // Refund (admin only; the server must enforce this too).
            $(document).on('click', '.js-refund', function () {
                var $btn = $(this);
                if (!confirm('Are you sure you want to refund this transaction?')) return;

                $btn.prop('disabled', true).text('Refunding...');

                $.ajax({
                    url: refundUrl + encodeURIComponent($btn.data('id')),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    dataType: 'json'
                }).done(function (response) {
                    alert((response && response.message) || 'Transaction refunded successfully!');
                    window.location.reload();
                }).fail(function (xhr) {
                    console.error('Refund failed:', xhr);
                    alert((xhr.responseJSON && xhr.responseJSON.message) || 'Refund failed. Please try again.');
                    $btn.prop('disabled', false).text('Refund');
                });
            });
        });
    </script>
</body>

</html>