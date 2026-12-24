
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Login | Smart Campus Parking</title>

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

        .btn-login {
            background: #142B4A;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #294F78;
            color: white;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand-icon">
        <i class="bi bi-car-front-fill"></i>
    </div>

    <div class="mb-4">
        <span class="badge text-bg-success mb-2">STUDENT & STAFF PORTAL</span>

        <h3 class="fw-bold mb-2">Welcome back</h3>

        <p class="text-muted small mb-0">
            Sign in to access Smart Campus Parking.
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

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">UiTM Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Enter your UiTM email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Password</label>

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

        <div class="text-end mb-3">
            <a href="{{ route('password.request') }}"
               class="text-decoration-none small fw-semibold">
                Forgot Password?
            </a>
        </div>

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

        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Sign In
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-2">
            Don't have an account?
        </p>

        <a href="{{ route('register') }}" class="text-decoration-none small fw-semibold">
            Create an account
        </a>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('guest.access') }}" class="text-decoration-none small">
            Continue as Guest
        </a>
    </div>

    <div class="text-center mt-4 pt-3 border-top">
        <p class="small text-muted mb-2">
            System administrator?
        </p>

        <a href="{{ route('admin.login') }}" class="text-decoration-none small fw-semibold">
            <i class="bi bi-shield-lock me-1"></i>
            Administrator Login
        </a>
    </div>

</div>

</body>
</html>
