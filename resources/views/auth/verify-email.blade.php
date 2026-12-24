<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | Smart Campus Parking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-card text-center">
        <i class="bi bi-envelope-check display-3"></i>
        <h3 class="mt-3">Verify Your Email</h3>

        <p class="text-muted">
            We have sent a verification link to your institutional email.
            Please verify your account before accessing the parking dashboard.
        </p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary w-100">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline-secondary w-100">
                Log Out
            </button>
        </form>
    </div>
</div>

</body>
</html>