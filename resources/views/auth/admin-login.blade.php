
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | Smart Campus Parking</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 12px 40px rgba(20,43,74,.08);
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #E5EDF7;
            color: #244B76;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 22px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 9px;
        }

        .btn-admin {
            background: #142B4A;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-admin:hover {
            background: #294F78;
            color: white;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        a {
            color: #244B76;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand-icon">
        <i class="bi bi-shield-lock-fill"></i>
    </div>

    <div class="mb-4">
        <span class="badge text-bg-primary mb-2">
            ADMINISTRATOR PORTAL
        </span>

        <h3 class="fw-bold mb-2">Welcome back</h3>

        <p class="text-muted small mb-0">
            Sign in to manage Smart Campus Parking.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <!-- Administrator Email -->
        <div class="mb-3">
            <label for="email" class="form-label">
                Administrator Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Enter administrator email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
        </div>

        <!-- Admin Access Key -->
        <div class="mb-3">
            <label for="access_key" class="form-label">
                Admin Access Key
            </label>

            <input
                type="password"
                id="access_key"
                name="access_key"
                class="form-control"
                placeholder="Enter Admin Access Key"
                autocomplete="off"
                required
            >

            @error('access_key')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="remember"
                value="1"
                id="remember"
                class="form-check-input"
            >

            <label for="remember" class="form-check-label small">
                Remember me
            </label>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-admin w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Sign In as Administrator
        </button>
    </form>

    <!-- Admin Registration Link -->
    <div class="text-center mt-4">
        <p class="small text-muted mb-1">
            New administrator?
        </p>

        <a
            href="{{ route('admin.register') }}"
            class="text-decoration-none small fw-semibold"
        >
            <i class="bi bi-person-plus-fill me-1"></i>
            Register Admin Account
        </a>
    </div>

    <!-- User Login Link -->
    <div class="text-center mt-3">
        <p class="small text-muted mb-2">
            Not an administrator?
        </p>

        <a
            href="{{ route('login') }}"
            class="text-decoration-none small fw-semibold"
        >
            Go to User Login
        </a>
    </div>

    <div class="text-center mt-4 pt-3 border-top">
        <small class="text-muted">
            Smart Campus Parking Management System
        </small>
    </div>

</div>

</body>
</html>
