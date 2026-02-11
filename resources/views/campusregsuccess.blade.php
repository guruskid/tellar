<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" />
    <title>Campus Ambassador Program - Tellar</title>
    <meta name="description" content="Tellar Campus Ambassador - Empowering students through opportunities in airtime, data, and bill payment services">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

    <!-- Web Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        /* Hide the registration form initially */
        #registration-form {
            display: none;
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

    <div id="main-wrapper" class="h-100">
        <!-- Header -->
        <header id="header" class="bg-transparent header-text-light border-0 py-1">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <!-- Logo -->
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a> </div>
                        <!-- Logo end -->
                    </div>
                    <div class="header-column justify-content-end">
                        <div class="d-flex flex-column">
                            <ul class="social-icons social-icons-colored justify-content-center">
                                <li class="social-icons-twitter"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                <li class="social-icons-facebook"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="social-icons-instagram"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header End -->

        <!-- Main Content -->
        <section class="d-flex flex-column min-vh-100 bg-white">
            <div class="container my-auto py-5 text-center">
                <h2 class="text-success">Registration Successful!</h2>
                <p class="lead">Thank you for signing up to become a Tellar Campus Ambassador.</p>

                <p>We're excited to have you on board and will review your application shortly. You can expect positive
                    feedback from us soon!</p>

                <div class="mt-4">
                    <h5>Tell a Friend!</h5>
                    <p>Know someone who would be a great fit for the Tellar Campus Ambassador program? Spread the word
                        and invite them to join us!</p>
                    {{-- <a href="#" class="btn btn-primary">Invite a Friend</a> --}}
                    <a href="{{URL('/')}}" class="btn btn-primary shadow-none px-5 m-2">Home</a>
                    <!-- Adjust the link or implement a referral system -->
                </div>
            </div>

            <div class="container-fluid shadow bg-white py-2">
                <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
            </div>
        </section>
    </div>

    <!-- Back to Top -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
</body>

</html>
