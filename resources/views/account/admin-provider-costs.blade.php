<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Provider Cost Dashboard - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'provider-costs'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <h1 class="h3 mb-3">Provider cost dashboard</h1>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Network</th><th>Service ID</th><th>Plans</th><th>Min price</th><th>Max price</th></tr></thead>
                            <tbody>
                            @forelse ($groups as $group)
                                <tr>
                                    <td>{{ $group->network }}</td>
                                    <td>{{ $group->service_id }}</td>
                                    <td>{{ $group->plans }}</td>
                                    <td>₦{{ number_format($group->min_price, 2) }}</td>
                                    <td>₦{{ number_format($group->max_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No price data.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-white shadow-md rounded p-4">
                    <h2 class="h5 mb-3">Provider health</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Provider</th><th>Service</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse ($health as $status)
                                <tr>
                                    <td>{{ $status->provider }}</td>
                                    <td>{{ $status->service }}</td>
                                    <td>{{ ucfirst($status->status) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No health records.</td></tr>
                            @endforelse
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
