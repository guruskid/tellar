<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>{{ $plan->name }} - eSIM Plan | Tellar</title>
    <meta name="description" content="Buy the {{ $plan->name }} eSIM plan for {{ $plan->country }}. Data, calls and SMS options with instant activation.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>

<body>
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

    <div id="main-wrapper">
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <div class="logo">
                            <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar" width="120" /></a>
                        </div>
                    </div>
                    <div class="header-column justify-content-end">
                        @include('partials.public-navigation')
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span>
                        </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                @guest
                                    <li><a href="{{ route('signin')}}">Sign In</a></li>
                                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary" href="{{ route('signup')}}">Sign Up</a></li>
                                @else
                                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary" href="{{ route('account')}}">Dashboard</a></li>
                                @endguest
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <section class="section py-5">
            <div class="container" style="max-width: 820px;">
                <a href="{{ route('esim') }}" class="text-muted small d-inline-block mb-3">
                    <i class="fas fa-arrow-left me-1"></i> Back to all eSIM plans
                </a>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <span class="badge bg-primary mb-2">{{ $plan->country ?: 'Global' }}</span>
                                <h1 class="h3 mb-1">{{ $plan->name }}</h1>
                                <p class="text-muted mb-0">
                                    {{ $plan->region ?: 'Worldwide coverage' }}
                                    @if ($plan->code)
                                        · Plan code {{ $plan->code }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="h3 mb-0">₦{{ number_format((float) $plan->price, 2) }}</div>
                                <small class="text-muted">one-time purchase</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6 col-lg-3">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small">Data</div>
                                    <div class="fw-semibold">{{ $plan->data_mb ? number_format($plan->data_mb) . ' MB' : 'Data only' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small">Voice</div>
                                    <div class="fw-semibold">{{ $plan->voice_minutes ? $plan->voice_minutes . ' minutes' : 'Not included' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small">SMS</div>
                                    <div class="fw-semibold">{{ $plan->sms_count ? $plan->sms_count . ' messages' : 'Not included' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small">Validity</div>
                                    <div class="fw-semibold">{{ $plan->validity_days ? $plan->validity_days . ' days' : 'As described' }}</div>
                                </div>
                            </div>
                        </div>

                        @if (is_array($plan->metadata) && count($plan->metadata))
                            <div class="mb-4">
                                <h2 class="h6">Plan details</h2>
                                <ul class="list-unstyled small text-muted mb-0">
                                    @foreach ($plan->metadata as $key => $value)
                                        @if (is_scalar($value))
                                            <li class="mb-1"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2">
                            @auth
                                <form method="POST" action="{{ route('esim.purchase', $plan->id) }}">
                                    @csrf
                                    <button class="btn btn-primary" type="submit">Buy this eSIM</button>
                                </form>
                            @else
                                <a class="btn btn-primary" href="{{ route('signin') }}">Sign in to buy</a>
                            @endauth
                            <a class="btn btn-outline-secondary" href="{{ route('esim') }}">Compare other plans</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer id="footer">
            <div class="container">
                <div class="footer-copyright">
                    <p class="copyright-text">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i class="fa fa-chevron-up"></i></a>

    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>
