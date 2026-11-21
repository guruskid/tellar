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
        .campus-page {
            background: #fff;
            color: #182b49;
        }

        .campus-page #header {
            position: relative;
            top: auto;
            left: auto;
            z-index: 1;
            width: 100%;
            padding: 1.25rem 0 0 !important;
            background: transparent;
        }

        .campus-page #header > .container {
            padding: 0.65rem 1.5rem;
            border: 1px solid #e8edf5;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 26px rgba(20, 42, 75, 0.07);
        }

        .campus-page #header .header-row {
            min-height: 3.5rem;
        }

        .campus-page .social-icons {
            margin-bottom: 0;
        }

        .campus-intro {
            padding: clamp(3.5rem, 8vw, 6.5rem) 0;
            background:
                radial-gradient(ellipse at 92% 10%, rgba(198, 222, 248, 0.5), transparent 34%),
                linear-gradient(135deg, #f7f9fd 0%, #edf4fb 100%);
        }

        .campus-intro-copy {
            max-width: 580px;
        }

        .campus-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            color: #2563a8;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .campus-eyebrow::before {
            width: 1.5rem;
            height: 2px;
            background: #2a78c5;
            content: "";
        }

        .campus-intro h1 {
            max-width: 540px;
            color: #142a49;
            font-size: clamp(2.4rem, 5vw, 4rem);
            font-weight: 700;
            line-height: 1.08;
        }

        .campus-intro h1 span {
            color: #2874bd;
        }

        .campus-intro-copy > p {
            max-width: 520px;
            color: #5b6b82;
            font-size: 1.08rem;
            line-height: 1.75;
        }

        .campus-photo-wrap {
            position: relative;
            padding: 0 0 1.5rem 1.5rem;
        }

        .campus-photo-wrap::before {
            position: absolute;
            top: -1rem;
            right: -0.5rem;
            width: 45%;
            height: 45%;
            border-top: 2px solid rgba(42, 120, 197, 0.3);
            border-right: 2px solid rgba(42, 120, 197, 0.3);
            border-radius: 0 1.5rem 0 0;
            content: "";
        }

        .campus-photo {
            position: relative;
            min-height: 410px;
            overflow: hidden;
            border-radius: 1.25rem 1.25rem 4.5rem 1.25rem;
            background: #dce7f3 url('{{ URL('images/campus.jpg') }}') no-repeat center / cover;
            box-shadow: 0 24px 60px rgba(20, 42, 75, 0.18);
        }

        .campus-photo::after {
            position: absolute;
            inset: 45% 0 0;
            background: linear-gradient(180deg, transparent, rgba(13, 35, 62, 0.55));
            content: "";
        }

        .campus-photo-note {
            position: absolute;
            z-index: 1;
            right: 1.5rem;
            bottom: 1.5rem;
            left: 3rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 1rem 1.15rem;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 0.9rem;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 12px 30px rgba(13, 35, 62, 0.16);
        }

        .campus-photo-note i {
            display: grid;
            width: 2.75rem;
            height: 2.75rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
            background: #e8f2fc;
            color: #2672bd;
        }

        .campus-photo-note strong,
        .campus-photo-note span {
            display: block;
        }

        .campus-photo-note strong {
            color: #182b49;
            font-size: 0.95rem;
        }

        .campus-photo-note > div > span {
            color: #66758a;
            font-size: 0.85rem;
        }

        .campus-photo-note i + div {
            flex: 1;
        }

        .campus-photo-note > span {
            color: #2672bd;
            font-size: 1.2rem;
        }

        .campus-benefits {
            position: relative;
            padding: clamp(3rem, 6vw, 5rem) 0;
        }

        .campus-benefits-heading {
            max-width: 520px;
            margin-bottom: 2rem;
        }

        .campus-benefit {
            height: 100%;
            padding: 1.35rem;
            border: 1px solid #e8edf5;
            border-radius: 0.9rem;
            background: #fff;
            transition: border-color 160ms ease, transform 160ms ease, box-shadow 160ms ease;
        }

        .campus-benefit:hover {
            transform: translateY(-3px);
            border-color: #cbdced;
            box-shadow: 0 12px 28px rgba(20, 42, 75, 0.08);
        }

        .campus-benefit-icon {
            display: grid;
            width: 2.8rem;
            height: 2.8rem;
            margin-bottom: 1.15rem;
            place-items: center;
            border-radius: 0.8rem;
            background: #edf5fd;
            color: #2672bd;
            font-size: 1.1rem;
        }

        .campus-benefit h3 {
            color: #182b49;
            font-size: 1rem;
            font-weight: 600;
        }

        .campus-benefit p {
            margin-bottom: 0;
            color: #66758a;
            font-size: 0.92rem;
        }

        .campus-intro .campus-apply-button {
            box-shadow: 0 8px 18px rgba(38, 114, 189, 0.23);
        }

        .campus-intro .campus-apply-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 11px 22px rgba(38, 114, 189, 0.28);
        }

        @media (max-width: 767.98px) {
            .campus-page #header {
                padding: 0.75rem 0 0 !important;
            }

            .campus-page #header > .container {
                padding: 0.5rem 1rem;
            }

            .campus-page #header .logo img {
                width: 105px;
            }

            .campus-intro {
                padding: 3rem 0;
            }

            .campus-photo-wrap {
                padding-left: 0.75rem;
            }

            .campus-photo {
                min-height: 280px;
            }

            .campus-photo-note {
                right: 1rem;
                bottom: 1rem;
                left: 1.5rem;
                padding: 0.8rem;
            }
        }

        .campus-page .campus-apply-button {
            min-height: 48px;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }

    </style>
</head>

<body class="campus-page">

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
        <header id="header" class="bg-transparent header-text-light border-0 py-4">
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
        <main class="d-flex flex-column min-vh-100">
            <section class="campus-intro">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="campus-intro-copy">
                                <span class="campus-eyebrow text-uppercase">Tellar Campus Ambassador Program</span>
                                <h1 class="mt-3 mb-4">Bring more to <span>your campus.</span></h1>
                                <p class="mb-4">Help students discover easy airtime, data, and bill payments with Tellar. Lead campus activities, earn commission, and gain experience that goes beyond the classroom.</p>
                                <a href="{{ route('campus.apply') }}" class="btn btn-primary campus-apply-button">
                                    Apply to become an ambassador <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="campus-photo-wrap">
                                <div class="campus-photo" role="img" aria-label="Students on a university campus"></div>
                                <div class="campus-photo-note">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <div>
                                        <strong>Make your mark</strong>
                                        <span>Bring Tellar to your community</span>
                                    </div>
                                    <span aria-hidden="true">&rarr;</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="campus-benefits">
                <div class="container">
                    <div class="campus-benefits-heading">
                        <span class="campus-eyebrow text-uppercase">Why join</span>
                        <h2 class="text-8 mt-2 mb-3">A role that grows with you.</h2>
                        <p class="text-muted mb-0">Build skills, relationships, and opportunities while studying.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-sm-6 col-lg-3">
                            <div class="campus-benefit">
                                <span class="campus-benefit-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></span>
                                <h3>Lead and learn</h3>
                                <p>Grow your leadership and communication skills through real campus experience.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="campus-benefit">
                                <span class="campus-benefit-icon"><i class="fas fa-coins" aria-hidden="true"></i></span>
                                <h3>Earn commission</h3>
                                <p>Receive commission from transactions made by your Tellar referrals.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="campus-benefit">
                                <span class="campus-benefit-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                                <h3>Meet your network</h3>
                                <p>Connect with student ambassadors and enjoy Tellar merchandise.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="campus-benefit">
                                <span class="campus-benefit-icon"><i class="fas fa-briefcase" aria-hidden="true"></i></span>
                                <h3>Explore opportunities</h3>
                                <p>Work around your studies and be considered for internship opportunities.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="container-fluid shadow bg-white py-2">
                <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
            </div>
        </main>
    </div>

    <!-- Back to Top -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
</body>

</html>
