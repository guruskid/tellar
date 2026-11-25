<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Profile - Tellar</title>
    <meta name="description" content="Tellar - Recharge &amp; Bill Payment">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
        .profile-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .profile-hero h1 { color: #fff !important; }
        .profile-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .profile-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .profile-tabs { gap: .4rem; border-bottom: 1px solid #e4e9f0; }
        .profile-tabs .nav-link { border: 0; border-radius: .5rem .5rem 0 0; color: #586579; padding: .75rem 1rem; }
        .profile-tabs .nav-link.active { background: #fff; color: #185e9e; box-shadow: inset 0 -3px #2878c7; font-weight: 600; }
        .profile-section-card { border: 1px solid #e7ebf1; }
        .profile-info-field { background: #f7f9fc; }
        .preference-list { border: 1px solid #e7ebf1; border-radius: .65rem; overflow: hidden; }
        .preference-row { background: #fff; padding: .9rem 1rem; }
        .preference-row + .preference-row { border-top: 1px solid #edf0f4; }
        .preference-row:hover { background: #f9fbfd; }
        .preference-row .form-check { min-height: auto; margin: 0; }
        .preference-row .form-check-input { float: none; margin: 0; cursor: pointer; }
        .preference-row label { cursor: pointer; }
        .profile-aside { border-left: 3px solid #2878c7; }
        .tokens-panel { border: 1px solid #e6ebf2; }
        .token-output { border: 1px solid #eedc9c; border-radius: .65rem; }
        .token-value { display: block; padding: .8rem 1rem; border-radius: .5rem; background: #fff; overflow-wrap: anywhere; user-select: all; }
        .tokens-table { min-width: 720px; }
        .tokens-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .tokens-table tbody tr:last-child td { border-bottom: 0; }
        .token-abilities { max-width: 260px; overflow-wrap: anywhere; }
        @media (max-width: 575.98px) {
            .profile-tabs { flex-wrap: nowrap; overflow-x: auto; }
            .profile-tabs .nav-link { white-space: nowrap; }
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
                                        <li><a class="dropdown-item" href="{{ route('account.favorites') }}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/history') }}"><i
                                                    class="fas fa-history"></i>Orders History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ route('support') }}"><i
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
                        @include('account.partials.admin-navigation', ['active' => 'profile'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">

                        <div class="profile-hero shadow-md rounded p-4 p-md-5 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="profile-mark"><i class="fas fa-user-gear" aria-hidden="true"></i></span>
                                <div>
                                    <h1 class="h2 mb-1">My profile</h1>
                                    <p class="text-muted mb-0">Manage your personal details, notification preferences, and account security.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Flash messages and validation errors --}}
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ Session::get('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="profile-info-tab" data-bs-toggle="tab"
                                    href="#profile-info" role="tab" aria-controls="profile-info"
                                    aria-selected="true"><i class="fas fa-user me-1" aria-hidden="true"></i>Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="changepass-tab" data-bs-toggle="tab" href="#changepass"
                                    role="tab" aria-controls="changepass" aria-selected="false"><i class="fas fa-lock me-1" aria-hidden="true"></i>Change Password</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="kyc-tab" data-bs-toggle="tab" href="#kyc"
                                    role="tab" aria-controls="kyc" aria-selected="false"><i class="fas fa-id-card me-1" aria-hidden="true"></i>KYC Verification</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="api-tokens-tab" data-bs-toggle="tab" href="#api-tokens"
                                    role="tab" aria-controls="api-tokens" aria-selected="false"><i class="fas fa-key me-1" aria-hidden="true"></i>API Tokens</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="api-usage-tab" data-bs-toggle="tab" href="#api-usage"
                                    role="tab" aria-controls="api-usage" aria-selected="false"><i class="fas fa-chart-bar me-1" aria-hidden="true"></i>API Usage</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="webhooks-tab" data-bs-toggle="tab" href="#webhooks"
                                    role="tab" aria-controls="webhooks" aria-selected="false"><i class="fas fa-plug me-1" aria-hidden="true"></i>Webhooks</a>
                            </li>
                        </ul>

                        <div class="tab-content my-3" id="myTabContent">

                            {{-- ============ PROFILE TAB ============ --}}
                            <div class="tab-pane fade show active" id="profile-info" role="tabpanel"
                                aria-labelledby="profile-info-tab">
                                <div class="profile-section-card bg-white shadow-md rounded p-4">
                                    <div class="d-flex align-items-center gap-3 mb-4">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">Personal information</h2>
                                            <p class="small text-muted mb-0">Your registered account details.</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div id="personalInformation">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="fullName">Full name</label>
                                                    <input type="text" id="fullName"
                                                        value="{{ ucfirst(Auth::user()->fName) }} {{ ucfirst(Auth::user()->lName) }}"
                                                        disabled class="profile-info-field form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="mobileNumber">Mobile number</label>
                                                    <input type="text" id="mobileNumber" value="{{ Auth::user()->number }}"
                                                        disabled class="profile-info-field form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="emailID">Email address</label>
                                                    <input type="text" id="emailID" value="{{ Auth::user()->email }}"
                                                        class="profile-info-field form-control" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 mt-4 mt-lg-0">
                                            <div class="profile-aside bg-light-2 rounded p-4">
                                                <h3 class="h6 mb-2"><i class="fas fa-shield-halved text-primary me-1" aria-hidden="true"></i>Your privacy</h3>
                                                <p class="small mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="{{ url('/privacy') }}">Privacy Policy</a>.</p>
                                                <hr>
                                                <h3 class="h6 mb-2">Need help?</h3>
                                                <p class="small mb-0">For billing enquiries, contact our <a
                                                        href="{{ URL('support') }}">support team</a>.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="profile-section-card bg-white shadow-md rounded p-4 mt-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="profile-mark bg-light text-primary"><i class="fas fa-sliders" aria-hidden="true"></i></span>
                                            <div>
                                                <h2 class="h5 mb-1">Notification preferences</h2>
                                                <p class="small text-muted mb-0">Choose where account updates and security alerts are sent.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('account.profile.notifications') }}">
                                        @csrf
                                        <div class="preference-list">
                                            <div class="preference-row d-flex justify-content-between align-items-center gap-3">
                                                <div>
                                                    <label class="fw-semibold d-block mb-1" for="notify_email">Email notifications</label>
                                                    <small class="text-muted">Receive account and transaction updates by email.</small>
                                                </div>
                                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_email" name="notify_email" value="1" @checked(Auth::user()->notify_email)></div>
                                            </div>
                                            <div class="preference-row d-flex justify-content-between align-items-center gap-3">
                                                <div>
                                                    <label class="fw-semibold d-block mb-1" for="notify_whatsapp">WhatsApp notifications</label>
                                                    <small class="text-muted">Get updates through your linked WhatsApp number.</small>
                                                </div>
                                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_whatsapp" name="notify_whatsapp" value="1" @checked(Auth::user()->notify_whatsapp)></div>
                                            </div>
                                            <div class="preference-row d-flex justify-content-between align-items-center gap-3">
                                                <div>
                                                    <label class="fw-semibold d-block mb-1" for="notify_telegram">Telegram notifications</label>
                                                    <small class="text-muted">Get updates through your linked Telegram account.</small>
                                                </div>
                                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_telegram" name="notify_telegram" value="1" @checked(Auth::user()->notify_telegram)></div>
                                            </div>
                                            <div class="preference-row d-flex justify-content-between align-items-center gap-3">
                                                <div>
                                                    <label class="fw-semibold d-block mb-1" for="notify_low_balance">Low wallet balance alerts</label>
                                                    <small class="text-muted">Be notified when your wallet balance is running low.</small>
                                                </div>
                                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_low_balance" name="notify_low_balance" value="1" @checked(Auth::user()->notify_low_balance)></div>
                                            </div>
                                            <div class="preference-row d-flex justify-content-between align-items-center gap-3">
                                                <div>
                                                    <label class="fw-semibold d-block mb-1" for="two_factor_enabled">Email two-factor authentication</label>
                                                    <small class="text-muted">Add an extra verification step when signing in.</small>
                                                </div>
                                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="two_factor_enabled" name="two_factor_enabled" value="1" @checked(Auth::user()->two_factor_enabled)></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end mt-3">
                                            <button class="btn btn-primary" type="submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Save preferences</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- ============ CHANGE PASSWORD TAB ============ --}}
                            <div class="tab-pane fade" id="changepass" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <h4 class="mb-4">Change Password</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row g-4">
                                        <div class="col-lg-8">
                                            <form id="changePassword" method="POST" action="{{ URL('account/password') }}">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label" for="existingPassword">Existing Password</label>
                                                    <input type="password" class="form-control" id="existingPassword"
                                                        name="current_password" autocomplete="current-password" required
                                                        placeholder="Existing Password">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="newPassword">New Password</label>
                                                    <input type="password" class="form-control" id="newPassword"
                                                        name="password" autocomplete="new-password" minlength="8" required
                                                        placeholder="New Password (at least 8 characters)">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="confirmPassword">Confirm Password</label>
                                                    <input type="password" class="form-control" id="confirmPassword"
                                                        name="password_confirmation" autocomplete="new-password" required
                                                        placeholder="Confirm Password">
                                                </div>
                                                <button class="btn btn-primary" type="submit">Update Password</button>
                                            </form>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="bg-light-2 rounded p-4">
                                                <h3 class="text-4 mb-2">We value your Privacy</h3>
                                                <p class="mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="{{ url('/privacy') }}">Privacy Policy</a>.</p>
                                                <hr class="mx-n4">
                                                <h3 class="text-4 mb-3">Billing Enquiries</h3>
                                                <p class="mb-0">Do not hesitate to reach our <a
                                                        href="{{ URL('support') }}">support team</a> if you have any
                                                    queries.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ============ KYC TAB ============ --}}
                            <div class="tab-pane fade" id="kyc" role="tabpanel" aria-labelledby="kyc-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <div class="d-flex align-items-center gap-3 mb-4">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">Identity verification (KYC)</h2>
                                            <p class="small text-muted mb-0">Complete your KYC to keep your account unrestricted after high-value deposits.</p>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Status:</strong>
                                        <span class="badge bg-secondary">{{ ucfirst(Auth::user()->kyc_status ?? 'unverified') }}</span>
                                    </div>

                                    @if ($kycSubmission && $kycSubmission->status === 'rejected')
                                        <div class="alert alert-danger">
                                            <strong>Submission rejected.</strong>
                                            <div class="mt-2">{{ $kycSubmission->rejection_reasons }}</div>
                                            @if ($kycSubmission->admin_notes)
                                                <div class="mt-2 small text-muted">Admin notes: {{ $kycSubmission->admin_notes }}</div>
                                            @endif
                                        </div>
                                    @elseif ($kycSubmission && in_array($kycSubmission->status, ['submitted', 'pending'], true))
                                        <div class="alert alert-info">
                                            Your submission is under review. We will email you once it is approved or if anything needs to be corrected.
                                        </div>
                                    @elseif (Auth::user()->kyc_status === 'verified')
                                        <div class="alert alert-success">Your KYC is verified. Thank you.</div>
                                    @endif

                                    @if (Auth::user()->kyc_status !== 'verified' && Auth::user()->kyc_status !== 'submitted')
                                        <form method="POST" action="{{ route('account.kyc.submit') }}" enctype="multipart/form-data" class="row g-3">
                                            @csrf
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold" for="kycFullName">Full name</label>
                                                <input class="form-control @error('full_name') is-invalid @enderror" id="kycFullName" name="full_name" value="{{ old('full_name', trim(Auth::user()->fName . ' ' . Auth::user()->lName)) }}" required>
                                                @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold" for="kycIdType">ID type</label>
                                                <select class="form-select @error('id_type') is-invalid @enderror" id="kycIdType" name="id_type" required>
                                                    <option value="National ID">National ID</option>
                                                    <option value="Passport">Passport</option>
                                                    <option value="Driver's License">Driver's License</option>
                                                    <option value="Voter's Card">Voter's Card</option>
                                                </select>
                                                @error('id_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold" for="kycIdNumber">ID number</label>
                                                <input class="form-control @error('id_number') is-invalid @enderror" id="kycIdNumber" name="id_number" value="{{ old('id_number') }}" required>
                                                @error('id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold" for="kycAddress">Address</label>
                                                <input class="form-control @error('address') is-invalid @enderror" id="kycAddress" name="address" value="{{ old('address') }}">
                                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold" for="kycDocument">ID document (image/PDF)</label>
                                                <input class="form-control @error('document') is-invalid @enderror" id="kycDocument" type="file" name="document" accept=".jpg,.jpeg,.png,.pdf">
                                                @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-12 d-grid">
                                                <button class="btn btn-primary" type="submit">Submit KYC</button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- ============ API TOKENS TAB ============ --}}
                            <div class="tab-pane fade" id="api-tokens" role="tabpanel" aria-labelledby="api-tokens-tab">
                                @if ($plainTextToken)
                                    <div class="token-output alert alert-warning">
                                        <div class="d-flex gap-3">
                                            <i class="fas fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                                            <div class="flex-grow-1">
                                                <strong>Copy your token now</strong>
                                                <p class="small mb-2">For security, the full token is shown only once. Store it somewhere safe; do not share it publicly.</p>
                                                <code class="token-value">{{ $plainTextToken }}</code>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="tokens-panel bg-white shadow-md rounded p-4 mb-4">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-plus" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">Create a token</h2>
                                            <p class="small text-muted mb-0">Choose a name and limit access with specific abilities.</p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('account.api-tokens.store') }}" class="row g-3">
                                        @csrf
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" for="token-name">Token name</label>
                                            <input class="form-control @error('name') is-invalid @enderror" id="token-name" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="e.g. Reseller integration">
                                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" for="token-abilities">Abilities <span class="fw-normal text-muted">(comma separated)</span></label>
                                            <input class="form-control @error('abilities') is-invalid @enderror" id="token-abilities" name="abilities" value="{{ old('abilities', '*') }}" maxlength="500" placeholder="e.g. orders:read, wallet:read">
                                            @error('abilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            <small class="form-text text-muted">Use <code>*</code> to grant all abilities.</small>
                                        </div>
                                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            <small class="text-muted"><i class="fas fa-shield-halved me-1" aria-hidden="true"></i>Only create tokens with the access your integration needs.</small>
                                            <button class="btn btn-primary" type="submit"><i class="fas fa-key me-1" aria-hidden="true"></i>Create token</button>
                                        </div>
                                    </form>
                                </div>

                                <div class="tokens-panel bg-white shadow-md rounded p-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                        <div>
                                            <h2 class="h5 mb-1">Active tokens</h2>
                                            <p class="small text-muted mb-0">Revoke credentials that are no longer in use.</p>
                                        </div>
                                        <span class="badge bg-light text-dark">{{ number_format($tokens->count()) }} active</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle tokens-table mb-0">
                                            <thead><tr><th>Token</th><th>Abilities</th><th>Last used</th><th>Created</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                                            <tbody>
                                            @forelse ($tokens as $token)
                                                <tr>
                                                    <td><div class="fw-semibold">{{ $token->name }}</div><small class="text-muted">ID {{ $token->id }}</small></td>
                                                    <td class="small token-abilities">
                                                        @foreach ($token->abilities ?? ['*'] as $ability)
                                                            <span class="badge bg-light text-dark me-1 mb-1">{{ $ability }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td class="text-nowrap">
                                                        @if ($token->last_used_at)
                                                            <div>{{ $token->last_used_at->format('M d, Y') }}</div><small class="text-muted">{{ $token->last_used_at->format('H:i') }}</small>
                                                        @else
                                                            <span class="text-muted">Never</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap">{{ $token->created_at?->format('M d, Y') ?: '—' }}</td>
                                                    <td>
                                                        <form method="POST" action="{{ route('account.api-tokens.destroy', $token->id) }}" onsubmit="return confirm('Revoke this token? Any integration using it will lose access.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fas fa-ban me-1" aria-hidden="true"></i>Revoke</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center text-muted py-5">
                                                    <i class="fas fa-key fa-2x d-block mb-3" aria-hidden="true"></i>
                                                    <span class="fw-semibold d-block text-dark">No API tokens yet</span>
                                                    Create a token above to connect an integration.
                                                </td></tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tokens-panel bg-white shadow-md rounded p-4 mt-4" id="api-reference">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">API reference</h2>
                                            <p class="small text-muted mb-0">Authenticate every protected request with your token as a bearer credential.</p>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Base URL</div>
                                            <code class="d-block p-2 bg-light rounded text-break">{{ url('/api') }}</code>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Authorization header</div>
                                            <code class="d-block p-2 bg-light rounded text-break">Authorization: Bearer &lt;your-token&gt;</code>
                                        </div>
                                    </div>

                                    <div class="table-responsive mb-3">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead><tr><th>Method</th><th>Endpoint</th><th>Purpose</th></tr></thead>
                                            <tbody>
                                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/auth/signin</code></td><td class="small">Sign in and obtain an API token.</td></tr>
                                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/dashboard</code></td><td class="small">Greeting, wallet balance and recent activity.</td></tr>
                                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/profile</code></td><td class="small">Read the signed-in account profile.</td></tr>
                                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/airtime</code></td><td class="small">Buy airtime from the wallet.</td></tr>
                                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/dataplan</code></td><td class="small">List available data plans (filter with <code>?network=MTN</code>).</td></tr>
                                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/data</code></td><td class="small">Buy a data bundle from the wallet.</td></tr>
                                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/electric/providers</code></td><td class="small">List electricity providers and their service IDs.</td></tr>
                                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/electric/validate</code></td><td class="small">Verify a meter number before paying.</td></tr>
                                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/electric</code></td><td class="small">Pay an electricity bill from the wallet.</td></tr>
                                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/transactions/search</code></td><td class="small">Search your transactions by order ID or reference.</td></tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-lg-6">
                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Buy data</div>
<pre class="bg-dark text-white rounded p-3 small mb-0"><code>curl -X POST {{ url('/api/data') }} \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -d "number=08031234567" \
  -d "network=MTN" \
  -d "productCode=mtn-1gb" \
  -d "email=you@example.com"</code></pre>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Pay electricity</div>
<pre class="bg-dark text-white rounded p-3 small mb-0"><code>curl -X POST {{ url('/api/electric') }} \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -d "meternumber=12345678901" \
  -d "provider=Ikeja Electric" \
  -d "amount=5000" \
  -d "mobile=08031234567" \
  -d "email=you@example.com"</code></pre>
                                        </div>
                                    </div>

                                    <div class="alert alert-light border small mt-3 mb-0">
                                        <i class="fas fa-circle-info me-1" aria-hidden="true"></i>
                                        Purchases are charged to your wallet. Requests without a valid bearer token return <code>401</code>; insufficient balance returns <code>400</code>. All responses are JSON and include a <code>success</code> flag and a human-readable <code>message</code>.
                                    </div>
                                </div>
                            </div>

                            {{-- ============ API USAGE TAB ============ --}}
                            <div class="tab-pane fade" id="api-usage" role="tabpanel" aria-labelledby="api-usage-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <div class="d-flex align-items-center gap-3 mb-4">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-chart-bar" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">API usage</h2>
                                            <p class="small text-muted mb-0">Requests made with each of your API tokens.</p>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead><tr><th>Token</th><th>Hits</th><th>Last hit</th></tr></thead>
                                            <tbody>
                                            @forelse ($tokens as $token)
                                                @php($row = $usage->get($token->id))
                                                <tr>
                                                    <td>{{ $token->name }}</td>
                                                    <td>{{ number_format($row->hits ?? 0) }}</td>
                                                    <td>{{ $row ? \Carbon\Carbon::parse($row->last_hit)->format('M d, Y H:i') : '—' }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3" class="text-center text-muted py-4">No tokens.</td></tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- ============ WEBHOOKS TAB ============ --}}
                            <div class="tab-pane fade" id="webhooks" role="tabpanel" aria-labelledby="webhooks-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <div class="d-flex align-items-center gap-3 mb-4">
                                        <span class="profile-mark bg-light text-primary"><i class="fas fa-plug" aria-hidden="true"></i></span>
                                        <div>
                                            <h2 class="h5 mb-1">Webhooks</h2>
                                            <p class="small text-muted mb-0">Receive notifications when account events happen.</p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('account.webhooks.store') }}" class="row g-3 mb-4">
                                        @csrf
                                        <div class="col-md-8">
                                            <input class="form-control @error('url') is-invalid @enderror" name="url" type="url" placeholder="https://example.com/webhook" required>
                                            @error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4 d-grid">
                                            <button class="btn btn-primary" type="submit">Add webhook</button>
                                        </div>
                                    </form>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead><tr><th>URL</th><th>Events</th><th>Active</th><th></th></tr></thead>
                                            <tbody>
                                            @forelse ($webhooks as $webhook)
                                                <tr>
                                                    <td class="text-break">{{ $webhook->url }}</td>
                                                    <td class="small">{{ implode(', ', $webhook->events ?? []) }}</td>
                                                    <td>{{ $webhook->active ? 'Yes' : 'No' }}</td>
                                                    <td>
                                                        <form method="POST" action="{{ route('account.webhooks.destroy', $webhook->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="text-center text-muted py-4">No webhooks configured.</td></tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
        $(function () {
            'use strict';

            var allowedTabs = ['#profile-info', '#changepass', '#kyc', '#api-tokens', '#api-usage', '#webhooks'];

            // ---- Open the requested tab, or the password tab when its fields fail validation ----
            var hash = window.location.hash;
            @if ($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation'))
                hash = '#changepass';
            @endif
            @if ($errors->has('full_name') || $errors->has('id_type') || $errors->has('id_number') || $errors->has('address') || $errors->has('document'))
                hash = '#kyc';
            @endif
            @if ($errors->has('name') || $errors->has('abilities') || $plainTextToken)
                hash = '#api-tokens';
            @endif
            @if ($errors->has('url'))
                hash = '#webhooks';
            @endif
            if (allowedTabs.indexOf(hash) !== -1) {
                var trigger = document.querySelector('[data-bs-toggle="tab"][href="' + hash + '"]');
                if (trigger) new bootstrap.Tab(trigger).show();
            }

            // ---- Change password: confirm field must match ----
            var newPassword = document.getElementById('newPassword');
            var confirmPassword = document.getElementById('confirmPassword');
            function checkMatch() {
                confirmPassword.setCustomValidity(
                    confirmPassword.value && confirmPassword.value !== newPassword.value
                        ? 'Passwords do not match'
                        : ''
                );
            }
            newPassword.addEventListener('input', checkMatch);
            confirmPassword.addEventListener('input', checkMatch);
        });
    </script>
</body>

</html>
