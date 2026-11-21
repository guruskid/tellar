<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>{{ $noticeTitle ?? 'Order Notice' }} - Tellar</title>
    <meta name="description" content="Tellar - Recharge & Bill Payment">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.theme.default.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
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

    <div id="main-wrapper" class="h-100">
        <header id="header" class="bg-transparent border-0">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <div class="logo">
                            <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a>
                        </div>
                    </div>

                    <div class="header-column justify-content-end">
                        @include('partials.public-navigation')

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                @guest
                                    @if (Route::has('signin'))
                                        <li><a href="{{ route('signin')}}">Sign In</a></li>
                                    @endif
                                    @if (Route::has('signup'))
                                        <li class="align-items-center h-auto ms-sm-2">
                                            <a class="btn btn-sm btn-primary" href="{{Route('signup')}}">Sign Up</a>
                                        </li>
                                    @endif
                                @else
                                    <li class="align-items-center h-auto ms-sm-2">
                                        <a class="btn btn-sm btn-primary" href="{{Route('account')}}">Dashboard</a>
                                    </li>
                                @endguest
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <section class="d-flex flex-column min-vh-100 bg-white" style="padding-top: 70px;">
            <div class="container my-auto">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 text-center">
                        <p class="text-warning text-14 lh-1 mb-3"><i class="fas fa-circle-info"></i></p>
                        <h2 class="text-7 mb-3">{{ $noticeTitle ?? 'Order notice' }}</h2>
                        <p class="lead">{{ $noticeMessage ?? '' }}</p>

                        @if (! empty($noticeDetails))
                            <div class="bg-light-3 rounded p-3 text-start mt-4">
                                @foreach ($noticeDetails as $label => $value)
                                    <div class="row">
                                        <p class="col-sm text-muted mb-0 mb-sm-2">{{ $label }}:</p>
                                        <p class="col-sm text-sm-end fw-500 mb-sm-2">{{ $value }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                            @if (! empty($backUrl))
                                <a href="{{ $backUrl }}" class="btn btn-primary">{{ $backLabel ?? 'Go back' }}</a>
                            @endif
                            <a href="{{ route('account.teams') }}" class="btn btn-outline-primary">Manage team</a>
                            <a href="{{ URL('/') }}" class="btn btn-link">Back home</a>
                        </div>

                        <p class="small text-muted mt-4 mb-0">No money was taken from your wallet for this attempt.</p>
                    </div>
                </div>
            </div>

            <div class="container-fluid shadow bg-white py-2 mt-5">
                <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
            </div>
        </section>
    </div>

    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>
