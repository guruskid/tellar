<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Favourites - Recharge & Bill Payment</title>
    <meta name="description" content="Tellar - Recharge & Bill Payment">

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
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/daterangepicker/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .favorites-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .favorites-hero h1 { color: #fff !important; }
        .favorites-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .favorites-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .favorites-mark-light { background: #eaf3fc; color: #2469a8; }
        .favorite-list-card { border: 1px solid #e6ebf2; }
        .favorite-entry { border: 1px solid #e8edf3; border-radius: .75rem; }
        .favorite-entry + .favorite-entry { margin-top: .75rem; }
        .favorite-service-icon { width: 2.75rem; height: 2.75rem; flex: 0 0 2.75rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .7rem; background: #edf4ff; color: #2469a8; }
        .favorite-value { overflow-wrap: anywhere; }
        .favorite-actions form { margin: 0; }
        @media (max-width: 575.98px) {
            .favorite-actions { width: 100%; }
            .favorite-actions .btn { flex: 1; }
        }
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

                        <!-- Logo
        ============================================= -->
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{URL('images/logo.png')}}"
                                    alt="Tellar" width="120" /></a></div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
        ============================================= -->
                        @include('partials.public-navigation')
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button
    =============================== -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <!-- Login Signup
    =============================== -->
                        <nav class="login-signup navbar navbar-expand">
                          <ul class="navbar-nav">
                            <li class="profile dropdown active"><a class="pe-0 dropdown-toggle" href="#"
                                    title="My Profile"><span class="d-none d-sm-inline-block">My Profile</span>
                                    <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span></a>
                                <ul class="dropdown-menu">
                                    <li class="text-center text-3 py-2">Hi, {{ucfirst(Auth::user()->fName)}} {{ucfirst(Auth::user()->lName)}}</li>
                                    <li class="dropdown-divider mx-n3"></li>
                                    <li><a class="dropdown-item" href="{{URL('account/profile')}}"><i
                                                class="fas fa-user"></i>Personal Information</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{URL('account/favorites')}}"><i
                                                class="fas fa-bookmark"></i>Favourites</a></li>
                                    <li><a class="dropdown-item" href="{{URL('account/history')}}"><i
                                                class="fas fa-history"></i>Orders
                                            History</a></li>
                                    <li class="dropdown-divider mx-n3"></li>
                                    <li><a class="dropdown-item" href="{{ route('support') }}"><i
                                                class="fas fa-life-ring"></i>Need Help?</a></li>
                                    <li><a class="dropdown-item" href="{{ route('signout')}}"><i class="fas fa-sign-out-alt"></i>Sign Out</a></li>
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
                        <!-- Nav Link
          ============================================= -->
                        @include('account.partials.admin-navigation', ['active' => 'favorites'])
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <div class="favorites-hero shadow-md rounded p-4 p-md-5 mb-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="favorites-mark"><i class="fas fa-bookmark" aria-hidden="true"></i></span>
                                    <div>
                                        <h1 class="h2 mb-1">Favourites</h1>
                                        <p class="text-muted mb-0">Keep recipients handy for your next purchase.</p>
                                    </div>
                                </div>
                                <span class="badge bg-light text-primary px-3 py-2">{{ number_format($savedRecipients->count()) }} / 50 saved</span>
                            </div>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <div class="favorite-list-card bg-white shadow-md rounded p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="h5 mb-1">Saved recipients</h2>
                                    <p class="small text-muted mb-0">Select a recipient to review a purchase, or remove it from your list.</p>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="small text-muted">{{ $savedRecipients->count() }} saved</span>
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#addRecipientModal"
                                            @disabled($savedRecipients->count() >= 50)>
                                        <i class="fas fa-user-plus me-1" aria-hidden="true"></i>Add recipient
                                    </button>
                                </div>
                            </div>
                            @forelse ($savedRecipients as $savedRecipient)
                                @php
                                    $serviceIcon = match ($savedRecipient->service) {
                                        'airtime' => 'fa-mobile-screen-button',
                                        'data' => 'fa-wifi',
                                        'electricity' => 'fa-bolt',
                                        default => 'fa-user',
                                    };
                                @endphp
                                <article class="favorite-entry p-3">
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <span class="favorite-service-icon" aria-hidden="true"><i class="fas {{ $serviceIcon }}"></i></span>
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <h3 class="h6 mb-0">{{ $savedRecipient->label }}</h3>
                                                <span class="badge bg-light text-dark">{{ ucfirst($savedRecipient->service) }}</span>
                                            </div>
                                            <div class="favorite-value text-muted small mt-1">
                                                <span>{{ $savedRecipient->recipient }}</span>
                                                <span class="mx-1">·</span>
                                                <span>{{ $savedRecipient->provider ?: 'No provider specified' }}</span>
                                            </div>
                                        </div>
                                        <div class="favorite-actions d-flex flex-wrap gap-2">
                                            <a class="btn btn-sm btn-primary" href="{{ route('account.favorites.use', $savedRecipient->id) }}"><i class="fas fa-repeat me-1" aria-hidden="true"></i>Buy again</a>
                                            <form method="POST" action="{{ route('account.favorites.destroy', $savedRecipient->id) }}" onsubmit="return confirm('Delete this saved recipient?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fas fa-trash-can me-1" aria-hidden="true"></i>Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="text-center rounded bg-light py-5 px-3">
                                    <i class="fas fa-bookmark fa-2x text-muted mb-3" aria-hidden="true"></i>
                                    <h3 class="h6">No saved recipients yet</h3>
                                    <p class="small text-muted mb-3">Add a number or meter to make future purchases quicker.</p>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRecipientModal">
                                        <i class="fas fa-user-plus me-1" aria-hidden="true"></i>Add recipient
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content end -->

        <!-- Add Recipient Modal
  ============================================= -->
        <div class="modal fade" id="addRecipientModal" tabindex="-1" aria-labelledby="addRecipientLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ route('account.favorites.store') }}">
                        @csrf
                        <div class="modal-header">
                            <div class="d-flex align-items-center gap-3">
                                <span class="favorites-mark favorites-mark-light"><i class="fas fa-user-plus" aria-hidden="true"></i></span>
                                <div>
                                    <h2 class="modal-title h5 mb-0" id="addRecipientLabel">Add recipient</h2>
                                    <p class="small text-muted mb-0">Prefill a recipient next time; review service, amount, and price before payment.</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="saved-label">Name</label>
                                    <input id="saved-label" class="form-control" name="label" maxlength="80" value="{{ old('label') }}" required placeholder="e.g. Home">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="saved-service">Service</label>
                                    <select id="saved-service" class="form-select form-select-sm" name="service" required>
                                        <option value="airtime" @selected(old('service') === 'airtime')>Airtime</option>
                                        <option value="data" @selected(old('service') === 'data')>Data</option>
                                        <option value="electricity" @selected(old('service') === 'electricity')>Electricity</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="saved-recipient">Phone number or meter</label>
                                    <input id="saved-recipient" class="form-control" name="recipient" inputmode="numeric" maxlength="20" value="{{ old('recipient') }}" required placeholder="Enter phone or meter number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="saved-provider">Network or provider <span class="fw-normal text-muted">(optional)</span></label>
                                    <input id="saved-provider" class="form-control" name="provider" maxlength="80" value="{{ old('provider') }}" placeholder="e.g. MTN">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-between">
                            <small class="text-muted">You can save up to 50 recipients.</small>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button class="btn btn-primary" type="submit"><i class="fas fa-bookmark me-1" aria-hidden="true"></i>Save recipient</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Add Recipient Modal end -->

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
    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('vendor/daterangepicker/moment.min.js')}}"></script>
    <script src="{{URL('vendor/daterangepicker/daterangepicker.js')}}"></script>
    <script>
        $(function () {
            'use strict';
            // Birth Date
            $('#birthDate').daterangepicker({
                singleDatePicker: true,
                "showDropdowns": true,
                autoUpdateInput: false,
                maxDate: moment().add(0, 'days'),
            }, function (chosen_date) {
                $('#birthDate').val(chosen_date.format('MM-DD-YYYY'));
            });
        });
    </script>
    <script src="{{URL('js/theme.js')}}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modalEl = document.getElementById('addRecipientModal');

            // Reopen the modal if the server returned validation errors
            @if ($errors->any())
                new bootstrap.Modal(modalEl).show();
            @endif

            // Fully clear the form (and any stale error box) when the modal closes
            modalEl.addEventListener('hidden.bs.modal', function () {
                var form = modalEl.querySelector('form');
                form.querySelectorAll('input[name="label"], input[name="recipient"], input[name="provider"]')
                    .forEach(function (input) { input.value = ''; });
                form.querySelector('select[name="service"]').selectedIndex = 0;
                var alertBox = modalEl.querySelector('.alert-danger');
                if (alertBox) { alertBox.remove(); }
            });
        });
    </script>
</body>

</html>
