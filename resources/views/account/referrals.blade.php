<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Referral Leaderboard - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'referrals'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4">
                    <h1 class="h3 mb-3">Referral leaderboard</h1>
                    <p>Your rank: <strong>#{{ $rank }}</strong> with {{ number_format($user->referral_count) }} referrals.</p>
                    <p class="text-muted small">Your code: <code>{{ $user->referral }}</code></p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Rank</th><th>Name</th><th>Referrals</th><th>Tier</th></tr></thead>
                            <tbody>
                            @foreach ($leaders as $index => $leader)
                                @php
                                    $tier = $leader->referral_count >= 50 ? 'Gold' : ($leader->referral_count >= 20 ? 'Silver' : 'Bronze');
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ trim($leader->fName.' '.$leader->lName) }}</td>
                                    <td>{{ number_format($leader->referral_count) }}</td>
                                    <td>{{ $tier }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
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
