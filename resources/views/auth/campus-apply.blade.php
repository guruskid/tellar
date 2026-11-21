<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" />
    <title>Apply - Tellar Campus Ambassador Program</title>
    <meta name="description" content="Review the application details and apply to become a Tellar Campus Ambassador.">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .campus-apply-page {
            min-height: 100vh;
            overflow: hidden;
            background: #fff;
            color: #182b49;
            font-family: Poppins, sans-serif;
        }

        .campus-apply-header {
            position: relative;
            z-index: 2;
            height: 72px;
            padding: 0 clamp(1.25rem, 5vw, 4.5rem);
            border-bottom: 1px solid #edf0f5;
            background: #fff;
        }

        .campus-apply-header-inner {
            display: flex;
            width: 100%;
            max-width: 1600px;
            height: 100%;
            align-items: center;
            justify-content: space-between;
            margin: 0 auto;
        }

        .campus-apply-header img {
            display: block;
            width: 112px;
            height: auto;
        }

        .campus-apply-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 0.85rem;
            border: 1px solid #e3eaf2;
            border-radius: 0.55rem;
            color: #52657e;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: border-color 150ms ease, color 150ms ease, background 150ms ease;
        }

        .campus-apply-back:hover {
            border-color: #c9d9e9;
            background: #f7faff;
            color: #2167aa;
        }

        .campus-apply-info {
            position: relative;
            display: flex;
            min-height: 0;
            align-items: end;
            overflow-x: hidden;
            overflow-y: auto;
            padding: clamp(2rem, 4vw, 4rem);
            background: #14365e;
            color: #fff;
        }

        .campus-apply-info::before {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(10, 31, 57, 0.62) 0%, rgba(10, 31, 57, 0.74) 45%, rgba(10, 31, 57, 0.98) 100%),
                url('{{ URL('images/campus.jpg') }}') no-repeat center center / cover;
            content: "";
        }

        .campus-apply-info-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .campus-apply-eyebrow {
            color: #b7dcff;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .campus-apply-info h1 {
            color: #fff;
            font-size: clamp(2rem, 3.5vw, 3.15rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .campus-apply-info-content > p {
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.98rem;
            line-height: 1.7;
        }

        .campus-apply-details {
            display: grid;
            gap: 0.55rem;
            margin-top: 1.35rem;
        }

        .campus-apply-detail {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            padding: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 0.7rem;
            background: rgba(10, 31, 57, 0.28);
        }

        .campus-apply-detail i {
            display: grid;
            width: 2rem;
            height: 2rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 0.55rem;
            background: rgba(255, 255, 255, 0.13);
            color: #c8e4ff;
        }

        .campus-apply-detail strong {
            display: block;
            margin-bottom: 0.15rem;
            color: #fff;
            font-size: 0.9rem;
        }

        .campus-apply-detail span {
            color: rgba(255, 255, 255, 0.74);
            font-size: 0.83rem;
        }

        .campus-apply-form-panel {
            min-height: 0;
            overflow-y: auto;
            padding: clamp(1.5rem, 4vw, 4rem);
            overscroll-behavior: contain;
            scrollbar-color: #b7c8db transparent;
            scrollbar-width: thin;
            background: #fff;
        }

        .campus-apply-form-panel .campus-form-card {
            max-width: 700px;
            margin: 0 auto;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .campus-apply-form-panel .campus-form-card > div:first-child {
            margin-bottom: 1.75rem !important;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #edf0f5;
        }

        .campus-apply-form-panel .campus-form-card > div:first-child > span {
            color: #2573b9 !important;
            letter-spacing: 0.1em;
        }

        .campus-apply-form-panel .campus-form-card h2 {
            margin-top: 0.45rem;
            color: #142a49;
            font-size: clamp(1.6rem, 2.5vw, 2rem);
            font-weight: 650;
        }

        .campus-apply-form-panel .campus-form-card > div:first-child p {
            color: #68788c !important;
        }

        .campus-apply-form-panel .form-control,
        .campus-apply-form-panel .form-select {
            min-height: 48px;
            border-color: #dce3ed;
            border-radius: 0.5rem;
        }

        .campus-apply-form-panel textarea.form-control {
            min-height: 120px;
        }

        .campus-apply-form-panel .form-control:focus,
        .campus-apply-form-panel .form-select:focus {
            border-color: #3974c6;
            box-shadow: 0 0 0 0.2rem rgba(57, 116, 198, 0.14);
        }

        .campus-apply-form-panel .field-error {
            display: block;
            min-height: 1.25rem;
            margin-top: 0.25rem;
        }

        .campus-apply-form-panel .form-alert:empty {
            display: none;
        }

        .campus-apply-form-panel .campus-apply-button {
            min-height: 48px;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        .campus-apply-form-panel .campus-form-card form > .col-12:last-child {
            padding-top: 1.25rem;
        }

        .campus-apply-workspace {
            display: grid;
            width: 100%;
            height: calc(100vh - 72px);
            grid-template-columns: minmax(330px, 0.86fr) minmax(0, 1.14fr);
            gap: 0;
            margin: 0 auto;
        }

        @media (max-width: 991.98px) {
            .campus-apply-workspace {
                grid-template-columns: minmax(280px, 0.8fr) minmax(0, 1.2fr);
            }

            .campus-apply-info {
                padding: 2rem;
            }

            .campus-apply-form-panel {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .campus-apply-page {
                overflow: auto;
            }

            .campus-apply-header {
                height: 68px;
                padding: 0 1.25rem;
            }

            .campus-apply-header img {
                width: 104px;
            }

            .campus-apply-workspace {
                display: grid;
                height: auto;
                grid-template-columns: 1fr;
            }

            .campus-apply-info {
                min-height: 0;
                padding: 3rem 1.5rem 2rem;
            }

            .campus-apply-info h1 {
                font-size: 1.9rem;
            }

            .campus-apply-form-panel {
                overflow: visible;
                padding: 2rem 1.25rem;
            }

            .campus-apply-form-panel .campus-form-card {
                max-width: 560px;
            }
        }
    </style>
</head>

<body class="campus-apply-page">
    <header class="campus-apply-header">
        <div class="campus-apply-header-inner">
            <a href="{{ route('campus') }}" aria-label="Tellar Campus Ambassador home">
                <img src="{{ URL('/images/logo.png') }}" alt="Tellar">
            </a>
            <a href="{{ route('campus') }}" class="campus-apply-back">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Program overview
            </a>
        </div>
    </header>

    <main class="campus-apply-workspace">
        <aside class="campus-apply-info">
            <div class="campus-apply-info-content">
                <span class="campus-apply-eyebrow text-uppercase">Tellar Campus Ambassador</span>
                <h1 class="mt-2 mb-3">Bring opportunity to your campus.</h1>
                <p>Represent Tellar at your institution, introduce students to useful everyday services, and build experience while you study.</p>
                <div class="campus-apply-details">
                    <div class="campus-apply-detail">
                        <i class="fas fa-user-graduate" aria-hidden="true"></i>
                        <div><strong>Who can apply</strong><span>University, polytechnic, and college students.</span></div>
                    </div>
                    <div class="campus-apply-detail">
                        <i class="fas fa-id-card" aria-hidden="true"></i>
                        <div><strong>What to prepare</strong><span>Contact, institution, and matriculation details. Student ID is optional.</span></div>
                    </div>
                </div>
            </div>
        </aside>

        <section class="campus-apply-form-panel" aria-label="Campus ambassador application form">
            @include('auth.partials.campus-application-form')
            <p class="text-center text-muted small mt-4 mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
        </section>
    </main>

    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        $(function () {
            $('#campusForm').on('submit', function (e) {
                e.preventDefault();

                const form = this;
                const formData = new FormData(form);
                const $submitButton = $('#submitCampusForm');
                const $alert = $('#campus-form-alert');
                const fieldNames = [
                    'first_name',
                    'last_name',
                    'email',
                    'phone',
                    'university',
                    'year_of_study',
                    'matriculation_number',
                    'motivation'
                ];

                $alert.empty().addClass('d-none');
                $('.field-error').empty();
                fieldNames.forEach(function (name) {
                    $('#' + name).removeClass('is-invalid').attr('aria-invalid', 'false');
                });
                $submitButton.prop('disabled', true).text('Submitting...');

                $.ajax({
                    type: 'POST',
                    url: $(form).attr('action'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success && response.redirect_url) {
                            window.location.href = response.redirect_url;
                            return;
                        }

                        $alert.text('We could not confirm your application. Please try again.').removeClass('d-none');
                        $submitButton.prop('disabled', false).text('Submit application');
                    },
                    error: function (response) {
                        const errors = response.responseJSON && response.responseJSON.errors
                            ? response.responseJSON.errors
                            : {};
                        let hasValidationErrors = false;

                        fieldNames.forEach(function (name) {
                            if (errors[name]) {
                                $('#' + name + '-error').text(errors[name][0]);
                                $('#' + name).addClass('is-invalid').attr('aria-invalid', 'true');
                                hasValidationErrors = true;
                            }
                        });

                        if (!hasValidationErrors) {
                            $alert.text('Your application could not be submitted. Please try again.').removeClass('d-none');
                        }
                        $submitButton.prop('disabled', false).text('Submit application');
                    }
                });
            });
        });
    </script>
</body>

</html>
