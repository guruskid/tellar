<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Loyalty Points - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'loyalty'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4">
                    <h1 class="h3 mb-3">Loyalty points</h1>
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    <p>You have <strong>{{ number_format($user->loyalty_points) }}</strong> points.</p>
                    <p class="text-muted small">Earn 1 point per NGN 100 spent. Redeem 100 points = NGN 100 wallet credit.</p>
                    <form method="POST" action="{{ route('account.loyalty.redeem') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <input class="form-control" type="number" name="points" min="100" step="100" value="100" required>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button class="btn btn-primary" type="submit">Redeem</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
</body>
</html>
