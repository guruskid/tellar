<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign out - Tellar</title>
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="bg-white shadow-md rounded p-4">
                    <h1 class="h4">Sign out</h1>
                    <p>Are you sure you want to sign out?</p>
                    <form method="POST" action="{{ route('signout.store') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Sign out</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
