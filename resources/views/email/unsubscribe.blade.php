<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Email preferences - Tellar</title><link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}"></head>
<body><main class="container py-5" style="max-width:640px">
    <h1 class="h3">Email preferences</h1>
    <p>Unsubscribe {{ $user->email }} from Tellar campaign emails?</p>
    <p>Account and transaction service emails will continue.</p>
    <form method="POST" action="{{ request()->fullUrl() }}">@csrf<button class="btn btn-primary" type="submit">Unsubscribe from campaigns</button></form>
</main></body>
</html>
