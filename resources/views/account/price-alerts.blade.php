<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Price Alerts - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'price-alerts'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <h1 class="h3 mb-3">Price-drop alerts</h1>
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    <form method="POST" action="{{ route('account.price-alerts.store') }}" class="row g-3 mb-4">
                        @csrf
                        <div class="col-md-4">
                            <select class="form-select" name="network" required>
                                @foreach ($networks as $network)
                                    <option value="{{ $network }}">{{ $network }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input class="form-control" type="number" name="threshold_price" placeholder="Alert when price <= (NGN)" min="1" required>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button class="btn btn-primary" type="submit">Add alert</button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Network</th><th>Threshold</th><th>Active</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($alerts as $alert)
                                <tr>
                                    <td>{{ $alert->network }}</td>
                                    <td>₦{{ number_format($alert->threshold_price, 2) }}</td>
                                    <td>{{ $alert->active ? 'Yes' : 'No' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('account.price-alerts.destroy', $alert->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No price alerts.</td></tr>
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
