<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>KYC Review - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'kyc'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4">
                    <h1 class="h3 mb-3">KYC review</h1>
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>User</th><th>Name</th><th>ID type</th><th>ID number</th><th>Status</th><th>Submitted</th><th>Actions</th></tr></thead>
                            <tbody>
                            @forelse ($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->user?->email }}</td>
                                    <td>{{ $submission->full_name }}</td>
                                    <td>{{ $submission->id_type }}</td>
                                    <td>{{ $submission->id_number }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($submission->status) }}</span></td>
                                    <td>{{ $submission->submitted_at?->format('M d, Y H:i') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.kyc.review', $submission->id) }}" class="row g-2">
                                            @csrf
                                            <div class="col-12">
                                                <textarea class="form-control form-control-sm" name="admin_notes" placeholder="Admin notes"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <textarea class="form-control form-control-sm" name="rejection_reasons" placeholder="Rejection reasons (if rejecting)"></textarea>
                                            </div>
                                            <div class="col-6 d-grid">
                                                <button class="btn btn-sm btn-success" name="action" value="approve" type="submit">Approve</button>
                                            </div>
                                            <div class="col-6 d-grid">
                                                <button class="btn btn-sm btn-danger" name="action" value="reject" type="submit">Reject</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No KYC submissions.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $submissions->links() }}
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
