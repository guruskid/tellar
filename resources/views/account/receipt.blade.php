<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ !empty($shared) ? 'Shared receipt' : 'Receipt' }} {{ $transaction->order_id }} - Tellar</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <style>
        body { background: #f5f7fa; }
        .receipt { max-width: 720px; margin: 3rem auto; }
        @media print { body { background: #fff; } .no-print { display: none !important; } .receipt { margin: 0 auto; } }
    </style>
</head>
<body>
<main class="receipt card shadow-sm p-4 p-md-5">
    @if (!empty($shared))
        <div class="alert alert-info py-2 small">
            This is a shared receipt. Recipient details are partly hidden to protect the account owner's privacy.
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="Tellar" width="130">
            <h1 class="h3 mt-4">Transaction receipt</h1>
        </div>
        <span class="badge text-bg-secondary">{{ ucfirst($transaction->status) }}</span>
    </div>
    <hr>
    <dl class="row mb-0">
        <dt class="col-sm-4">Order reference</dt><dd class="col-sm-8 text-break">{{ $transaction->order_id }}</dd>
        <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $transaction->type }}</dd>
        <dt class="col-sm-4">Recipient</dt><dd class="col-sm-8">{{ $transaction->customer ?: 'Not recorded' }}</dd>
        <dt class="col-sm-4">Amount</dt><dd class="col-sm-8">₦{{ number_format((float) $transaction->amount, 2) }}</dd>
        <dt class="col-sm-4">Payment channel</dt><dd class="col-sm-8">{{ $transaction->channel ?: 'Not recorded' }}</dd>
        <dt class="col-sm-4">Provider reference</dt><dd class="col-sm-8 text-break">{{ $transaction->reference ?: 'Not available' }}</dd>
        <dt class="col-sm-4">Date</dt><dd class="col-sm-8">{{ $transaction->created_at?->format('M d, Y h:i A') ?: 'Not available' }}</dd>
    </dl>

    @if (empty($shared) && $transaction->events->isNotEmpty())
        <hr>
        <h2 class="h6">Transaction timeline</h2>
        <ol class="list-unstyled mb-0">
            @foreach ($transaction->events as $event)
                <li class="mb-2">
                    <strong class="small d-block">{{ $event->title }}</strong>
                    @if ($event->description)<span class="small text-muted d-block">{{ $event->description }}</span>@endif
                    <small class="text-muted">{{ $event->created_at?->format('M d, Y h:i A') }}</small>
                </li>
            @endforeach
        </ol>
    @endif

    <p class="small text-muted mt-4 mb-0">This receipt records the transaction status shown above. Keep it for your records.</p>
    <div class="mt-4 d-flex flex-wrap gap-2 no-print">
        <button class="btn btn-primary" type="button" onclick="window.print()">Print / Save as PDF</button>
        @if (!empty($shareUrl))
            <button class="btn btn-outline-primary" type="button" id="copy-receipt-link"
                data-share-url="{{ $shareUrl }}">Copy share link</button>
            <a class="btn btn-outline-success" target="_blank" rel="noopener"
                href="https://wa.me/?text={{ urlencode('Tellar receipt: ' . $shareUrl) }}">Share via WhatsApp</a>
        @endif
        @if (empty($shared))
            @php($receiptType = strtolower((string) $transaction->type))
            @if ($transaction->customer && (str_contains($receiptType, 'airtime') || str_contains($receiptType, 'data') || str_contains($receiptType, 'electricity')))
                <form method="POST" action="{{ route('account.transactions.repeat', $transaction->id) }}">
                    @csrf
                    <button class="btn btn-outline-primary" type="submit">Buy again</button>
                </form>
            @endif
            <a class="btn btn-outline-secondary" href="{{ route('account.tracker') }}">Back to tracker</a>
        @else
            <a class="btn btn-outline-secondary" href="{{ url('/') }}">Go to Tellar</a>
        @endif
    </div>
</main>
@include('account.partials.telegram-chat')
<script>
    @if (request()->boolean('print'))
        window.addEventListener('load', function () { window.print(); });
    @endif
    (function () {
        var button = document.getElementById('copy-receipt-link');
        if (!button) return;
        button.addEventListener('click', async function () {
            var url = button.getAttribute('data-share-url');
            try {
                await navigator.clipboard.writeText(url);
                button.textContent = 'Link copied';
            } catch (error) {
                window.prompt('Copy this receipt link', url);
            }
            setTimeout(function () { button.textContent = 'Copy share link'; }, 2000);
        });
    })();
</script>
</body>
</html>

