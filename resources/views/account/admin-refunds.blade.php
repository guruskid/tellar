<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Refund Queue - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'refunds'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4">
                    <h1 class="h3 mb-3">Refund queue</h1>
                    <p class="text-muted small">Failed or cancelled transactions awaiting refund.</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Order</th><th>User</th><th>Type</th><th>Amount</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->order_id }}</td>
                                    <td>{{ $transaction->user?->email ?? $transaction->email }}</td>
                                    <td>{{ $transaction->type }}</td>
                                    <td>₦{{ number_format($transaction->amount, 2) }}</td>
                                    <td>{{ ucfirst($transaction->status) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary refund-btn" data-id="{{ $transaction->id }}">Refund</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No pending refunds.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $transactions->links() }}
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
<script>
    document.querySelectorAll('.refund-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-id');
            if (!confirm('Refund this transaction to the user wallet?')) return;
            fetch('/account/transactions/refund/' + id, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            }).then(function (r) { return r.json(); }).then(function (data) {
                if (data.error) { alert(data.error); } else { location.reload(); }
            });
        });
    });
</script>
</body>
</html>
