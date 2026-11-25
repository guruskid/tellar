<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Status - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
<div class="container mt-5 mb-5">
    <h1 class="h2 mb-4">Service status</h1>
    <p class="text-muted">Live provider health for Tellar services.</p>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Provider</th><th>Service</th><th>Status</th><th>Last success</th><th>Details</th></tr></thead>
            <tbody>
            @forelse ($statuses as $status)
                @php
                    $badge = match ($status->status) {
                        'healthy' => 'success',
                        'degraded' => 'warning text-dark',
                        'down' => 'danger',
                        default => 'secondary',
                    };
                @endphp
                <tr>
                    <td>{{ $status->provider }}</td>
                    <td>{{ $status->service }}</td>
                    <td><span class="badge bg-{{ $badge }}">{{ ucfirst($status->status) }}</span></td>
                    <td>{{ $status->last_success_at?->format('M d, Y H:i') ?: '—' }}</td>
                    <td class="small text-muted">
                        {{ $status->status === 'healthy' ? 'Operating normally' : 'The provider reported a service issue.' }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No provider health records yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
