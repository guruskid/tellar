<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Announcements - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'announcements'])</aside>
            <section class="col-lg-9">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <h1 class="h3 mb-1">Announcements</h1>
                    <p class="text-muted small mb-4">
                        Publish news that pops up when users open the app. The newest active announcement is shown once per device.
                    </p>

                    <form method="POST" action="{{ route('admin.announcements.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold" for="announcement-title">Title</label>
                                <input id="announcement-title" name="title" class="form-control" maxlength="160" required value="{{ old('title') }}" placeholder="New: cheaper data bundles">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="announcement-audience">Audience</label>
                                <select id="announcement-audience" name="audience" class="form-select" required>
                                    <option value="all" @selected(old('audience') === 'all')>Everyone</option>
                                    <option value="users" @selected(old('audience') === 'users')>Signed-in users</option>
                                    <option value="guests" @selected(old('audience') === 'guests')>Guests only</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="announcement-body">Message</label>
                                <textarea id="announcement-body" name="body" class="form-control" rows="4" maxlength="5000" required placeholder="Tell users what is new or important.">{{ old('body') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="announcement-image">Image URL (optional)</label>
                                <input id="announcement-image" name="image_url" type="url" class="form-control" maxlength="2048" value="{{ old('image_url') }}" placeholder="https://...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold" for="announcement-action-label">Button label</label>
                                <input id="announcement-action-label" name="action_label" class="form-control" maxlength="60" value="{{ old('action_label') }}" placeholder="See offers">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold" for="announcement-action-route">Button route</label>
                                <input id="announcement-action-route" name="action_route" class="form-control" maxlength="120" value="{{ old('action_route') }}" placeholder="transactions">
                                <div class="form-text">e.g. transactions, teams, automation, data-pins, wallet</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="announcement-starts">Starts at</label>
                                <input id="announcement-starts" name="starts_at" type="datetime-local" class="form-control" value="{{ old('starts_at') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="announcement-ends">Ends at</label>
                                <input id="announcement-ends" name="ends_at" type="datetime-local" class="form-control" value="{{ old('ends_at') }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100">Publish announcement</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow-md rounded p-4">
                    <h2 class="h5 mb-3">Published announcements</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr><th>Title</th><th>Audience</th><th>Window</th><th>Status</th><th></th></tr>
                            </thead>
                            <tbody>
                            @forelse ($announcements as $announcement)
                                <tr>
                                    <td>
                                        <strong>{{ $announcement->title }}</strong>
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($announcement->body, 80) }}</div>
                                    </td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $announcement->audience) }}</td>
                                    <td class="small text-muted">
                                        {{ $announcement->starts_at?->format('M d, H:i') ?? 'Now' }}
                                        →
                                        {{ $announcement->ends_at?->format('M d, H:i') ?? 'No end' }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $announcement->active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $announcement->active ? 'Active' : 'Paused' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form class="d-inline" method="POST" action="{{ route('admin.announcements.toggle', $announcement->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary">
                                                {{ $announcement->active ? 'Pause' : 'Enable' }}
                                            </button>
                                        </form>
                                        <form class="d-inline" method="POST" action="{{ route('admin.announcements.destroy', $announcement->id) }}" onsubmit="return confirm('Delete this announcement?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No announcements yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $announcements->links() }}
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
