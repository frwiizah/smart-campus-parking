<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Access | Smart Campus Parking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-card">
        <h3>Guest Parking Access</h3>
        <p class="text-muted">
            Enter your details to continue as a campus visitor.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('guest.access.submit') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Last 4 Digits of IC</label>
                <input type="text" name="ic_last4" class="form-control"
                       maxlength="4" pattern="[0-9]{4}" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Continue as Guest
            </button>
        </form>

        <div class="auth-links">
            <a href="{{ route('login') }}">Back to Login</a>
        </div>
    </div>
</div>

</body>
</html>