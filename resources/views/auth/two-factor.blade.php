<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-factor verification - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
<div class="container py-5" style="max-width:480px">
    <h1 class="h3 mb-3">Two-factor verification</h1>
    <p class="text-muted">Enter the 6-digit code sent to your email to finish signing in.</p>
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf
        <input type="hidden" name="challenge" value="{{ $challenge }}">
        <div class="mb-3">
            <label class="form-label" for="code">Verification code</label>
            <input class="form-control" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus>
        </div>
        <button class="btn btn-primary" type="submit">Verify</button>
        <a class="btn btn-outline-secondary ms-2" href="{{ route('signin') }}">Back to sign in</a>
    </form>
</div>
</body>
</html>
